<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\SizeResource;
use Illuminate\Http\Request;
use App\Http\Requests\SizeRequest;
use App\Models\Size;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class SizeController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $sizes = Size::all();
        if($sizes->isEmpty()){
            return response()->json([
                'message'=>'No sizes found',
                'data'=>[]
            ],404);
        }
        
        return response()->json([
                'message'=>'Sizes fetched successfully',
                'data'=>[
                    'sizes'=> SizeResource::collection($sizes)
                ]
            ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SizeRequest $request)
    {
        //
        try{
            $this->authorize('create', Size::class);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to create a size'
            ],403);
        }
        $size = Size::create([
            'size_value'=>$request->size_value
        ]);

        return response()->json([
            'message'=>'Size created successfully',
            'data'=>[
                'size'=> new SizeResource($size)
            ]
            ],201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $size = Size::find($id);
        if(! $size){
            return response()->json([
                'message'=>'Size not found',
                'data'=>[]
            ],404);
        }
        return response()->json([
            'message'=>'Size fetched successfully',
            'data'=>[
                'size'=>new SizeResource($size)
            ]
        ],404);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SizeRequest $request, string $id)
    {
        //
        $size = Size::find($id);
        if(! $size){
            return response()->json([
                'message'=>'Size not found',
                'data'=>[]
            ],404);
        }
        try{
            $this->authorize('update', $size);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to update a size'
            ],403);
        }
        
        $size->update([
            'size_value'=>$request->size_value
        ]);

        return response()->json([
            'message'=>'Size updated successfully',
            'data'=>[
                'size'=>new SizeResource($size)
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $size = Size::find($id);
        if(! $size){
            return response()->json([
                'message'=>'Size not found',
                'data'=>[]
            ],404);
        }
        try{
            $this->authorize('delete', $size);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to delete a size'
            ],403);
        }

        $size->delete();

        return response()->json([
            'message'=>'Size deleted successfully',
        ]);
    }
}
