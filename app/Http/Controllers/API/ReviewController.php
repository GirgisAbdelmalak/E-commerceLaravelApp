<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Requests\ReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;

class ReviewController extends Controller
{
    use AuthorizesRequests;
    /**
     * Store a newly created resource in storage.
     */
    public function index($productId){
        $product = Product::find($productId);
        if(!$product){
            return response()->json([
                'message'=>'Product not found',
            ],404);
        }

        $reviews = $product->reviews()->with('user')->get();
        if($reviews->isEmpty()){
            return response()->json([
                'message'=>'No reviews found for this product',
                'data'=>[]
            ],404);
        }
        return response()->json([
            'message'=>'Reviews fetched successfully',
            'data'=>[
                'reviews'=> ReviewResource::collection($reviews)
            ]
        ]);
    }

    public function store(ReviewRequest $request)
    {
        //
        try{
            $this->authorize('create', Review::class);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to create a review',
            ],403);
        }
        $review = Review::create([
            'product_id'=> $request->product_id,
            'user_id'=> auth()->id(),
            'comment' => $request->comment,
            'rating'=>$request->rating
        ]);

        return response()->json([
            'message'=>'Review created successfully',
            'data'=>[
                'review'=>new ReviewResource($review)
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $review = Review::find($id);
        if(!$review){
            return response()->json([
                'message'=>'Review not found',
                'data'=> null
            ],404);
        }

        return response()->json([
            'message'=>'Review fetched successfully',
            'data'=>[
                'review'=>new ReviewResource($review)
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReviewRequest $request, string $id)
    {
        //
        $review = Review::with(['user', 'product'])->find($id);
        if(!$review){
            return response()->json([
                'message'=>'Review not found'
            ],404);
        }
        try{
            $this->authorize('update', $review);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to update a review'
            ],403);
        }
        $review->update([
            'comment'=>$request->comment?? $review->comment, 
            'rating'=>$request->rating?? $review->rating
        ]);

        return response()->json([
            'message'=>'Review updated successfully',
            'data'=>[
                'review'=> new ReviewResource($review)
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $review = Review::find($id);
        try{
            $this->authorize('delete', $review);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'you are not authorized to delete a review'
            ]);
        }
        $review->delete();
        return response()->json([
            'message' => 'Review deleted successfully',
            'data' => null
        ]);
    }
}
