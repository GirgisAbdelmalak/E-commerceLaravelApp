<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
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
                'reviews'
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
                'products'=>$products
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        //
        $this->authorize('create', Product::class);

        $product = Product::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'category_id'=>$request->category_id,
            'user_id'=>$request->user()->id
        ]);

        $images = $request->file('images');
        $primary_index = $request->primary_image_index;

        foreach($images as $index => $image){
            $path = $image->store("products/{$product->id}", 'public');

            $product->productImages()->create([
                'image'=>$path,
                'is_primary'=> $index == $primary_index
            ]);
        }

        if($request->filled('variants')){
            foreach($request->variants as $variant){
                $product->productVariants()->create([
                    'size_id'=>$variant['size_id'],
                    'color_id'=>$variant['color_id'],
                    'stock_quantity'=>$variant['stock_quantity'],
                    'unit_price'=>$variant['unit_price']
                ]);
            }
        }

        return response()->json([
            'message'=>'Product created successfully',
            'data'=>[
                'product'=>$product->load(['product_images', 'variants'])
            ]
        ],201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
