<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Resources\CategoryResource;


class CategoryController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categories = Category::all();
        if ($categories->isEmpty()) {
            return response()->json([
                'message' => 'No categories found',
                'data' => []
            ], 404);
        }
        return response()->json([
            'message'=>'Categories fetched successfully',
            'data'=>[
                'categories'=> CategoryResource::collection($categories)
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        //
        try{
            $this->authorize('create', Category::class);
        }
        catch(\Illuminate\Auth\Access\AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to create categories'
            ],403);
        }
        $category = Category::create([
            'name'=> $request->name,
            'description' => $request->description
        ]);
        
        return response()->json([
            'message'=>'Category created successfully',
            'data'=>[
                'category'=>new CategoryResource($category)
            ]
        ],201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $category = Category::find($id);
        if($category==null){
            return response()->json([
                'message'=>'Category not found'
            ],404);
        }
        
        return response()->json([
            'message' => "Category with id {$category->id} fetched successfully",
            'data' => [
                'category' => new CategoryResource($category)
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $id)
    {
        //
        $category = Category::find($id);
        try{
           $this->authorize('update', $category);
        }
        catch(\Illuminate\Auth\Access\AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to update categories'
            ],403);
        }
        if($category == null){
            return response()->json([
                'message'=>'Category not found'
            ],404);
        }

        $category->update([
            'name'=> $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'message' => "Category with id {$category->id} updated successfully",
            'data'=>[
                'category'=> new CategoryResource($category)
            ]
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'message' => 'Category not found'
            ], 404);
        }

        try {
            $this->authorize('delete', $category);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'message' => 'You are not authorized to delete categories'
            ], 403);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category successfully deleted'
        ]);
    }

}
