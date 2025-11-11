<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use App\Models\Size;
use App\Models\Color;
use App\Models\Category;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;



class ProductController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::with([
                'user',
                'category',
                'productImages',
                'primaryImage',
                'productVariants.color',
                'productVariants.size',
                'reviews.user'
            ])->get();

        if($products->isEmpty()){
            return response()->json([
                'message'=>'No products found',
                'data'=>[]
            ],404);
        }

        return response()->json([
            'message'=>'Products fetched successfully',
            'data'=>[
                'products'=>ProductResource::collection($products)
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        
        try{
            $this->authorize('create', Product::class);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to create a product'
            ],403);
        }
        $product = DB::transaction(function() use ($request) {
            if($request->category_name){
                $category = Category::firstOrCreate(
                    ['name' => $request->category_name]
                );
            }
            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description ?? null,
                'category_id' => $request->category_id,
                'user_id' => $request->user()->id,
            ]);

            $images = $request->file('images');
            $primaryIndex = $request->primary_image_index;

            if (!empty($images)) {
                foreach ($images as $index => $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $path = $image->storeAs("products/{$product->id}", $filename, 'public');

                    $product->productImages()->create([
                        'image' => $filename,
                        'is_primary' => ($index == $primaryIndex),
                    ]);
                }
            }

            if ($request->filled('variants')) {
                foreach ($request->variants as $variant) {
                    $color = Color::firstOrCreate(
                        ['name' => $variant['color_name'] ?? null],
                        ['hex_code' => $variant['color_hex'] ] 
                    );

                    $size = Size::firstOrCreate(
                        ['size_value' => $variant['size_value']]
                    );

                    $product->productVariants()->create([
                        'color_id' => $color->id,
                        'size_id' => $size->id,
                        'stock_quantity' => $variant['stock_quantity'],
                        'unit_price' => $variant['unit_price'],
                    ]);
                }
            }

            return $product;
        });

        return response()->json([
            'message' => 'Product created successfully',
            'data' => new ProductResource($product->load([
                'user',
                'category',
                'productImages',
                'primaryImage',
                'productVariants.color',
                'productVariants.size',
                'reviews.user'
            ]))
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $product = Product::with([
            'user',
            'category',
            'productImages',
            'primaryImage',
            'productVariants.color',
            'productVariants.size',
            'reviews.user',
        ])->find($id);
        
        if(!$product){
            return response()->json([
                'message'=>'Product not found',
                'data'=>[]
            ],404);
        }
        return response()->json([
            'message'=>'Product fetched successfully',
            'data'=>[
                'product'=> new ProductResource($product)
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        //
        $product = Product::find($id);
        try{
            $this->authorize('update', $product);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to update a product'
            ],403);
        }
        if(!$product){
            return response()->json([
                'message'=>'Product not found',
                'data'=>[]
            ],404); 
        }
        DB::transaction(function() use ($request, $product){
            $product->update([
                'name'=>$request->name ?? $product->name,
                'description'=>$request->description ?? $product->description,
                'category_id'=>$request->category_id ?? $product->category_id,
            ]);

            if($request->hasFile('images')){
                foreach($product->productImages as $prodImg){
                    Storage::disk('public')->delete($prodImg->image);
                    $prodImg->delete();
                }
                foreach($request->file('images') as $index => $imageFile){
                    $filename = time().'_'.$imageFile.getClientOriginalName();
                    $path = $imageFile->storeAs("products/{$product->id}",$filename,'public');

                    $product->productImages()->create([
                        'image' => $filename,
                        'is_primary' => ($index == $request->primary_image_index),
                    ]);
                }

            }

            if($request->filled('variants')){
                $product->productVariants->delete();

                foreach($request->variants as $variant){
                    $color = Color::firstOrCreate([
                        'name'=>$variant->name,
                        'hex_code'=>$variant->hex_code
                    ]);

                    $size = Size::fisrtOrCreate([
                        'size_value'=>$variant->size_value
                    ]);

                    $product->productVariants()->create([
                        'product_id'=>$product->id,
                        'color_id'=>$color->id,
                        'size_id'=>$size->id,
                        'stock_quantity'=>$variant->stock_quantity,
                        'unit_price'=>$variant->unit_price
                    ]);

                }
            }
        });

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => new ProductResource($product->load([
                'user',
                'category',
                'productImages',
                'primaryImage',
                'productVariants.color',
                'productVariants.size',
                'reviews.user'
            ]))
        ], 200);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        try{
            $this->authorize('delete', $product);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to delete a product'
            ],403);
        }
        if(!$product){
            return response()->json([
                'message'=>'Product not found',
                'data'=>[]
            ],404); 
        }

        foreach ($product->productImages as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }
}
