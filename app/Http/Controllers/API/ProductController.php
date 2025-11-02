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

        if($product->isEmpty()){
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
    public function store(Request $request)
    {
        //
        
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
