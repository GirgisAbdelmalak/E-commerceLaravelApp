<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ColorResource;
use App\Http\Requests\ColorRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Color;
use Illuminate\Auth\Access\AuthorizationException;

class ColorController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $colors = Color::all();
        if($colors->isEmpty()){
            return response()->json([
                'message'=>'No colors found',
                'data' => []
            ],404);
        }
        return response()->json([
            'message'=>'Colors fetched successfully',
            'data'=>[
                'colors'=> ColorResource::collection($colors)
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ColorRequest $request)
    {
        //

        try{
            $this->authorize('create', Color::class);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to create a color'
            ],403);
        }

        $color = Color::create([
            'name'=>$request->name,
            'hex_code'=>$request->hex_code
        ]);

        return response()->json([
            'message'=>'Color Created Successfully',
            'data'=>[
                'color'=>new ColorResource($color)
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $color = Color::find($id);
        if(!$color){
            return response()->json([
                'message'=>'Color not found'
            ],404);
        }
        return response()->json([
            'message'=>"Color fetched successfully",
            'data'=>[
                'color'=>new ColorResource($color)
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //      
        $color = Color::find($id);
        if(!$color){
            return response()->json([
                'message'=>'Color not found'
            ],404);
        }
        try{
            $this->authorize('update',$color);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to update colors'
            ],403);
        }


        $color->update([
            'name'=>$request->name,
            'hex_code'=>$request->hex_code
        ]);

        return response()->json([
            'message'=>'Color updated successfully',
            'data'=>[
                'color'=> new ColorResource($color)
            ]
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $color = Color::find($id);
        try{
            $this->authorize('delete', $color);
        }
        catch(AuthorizationException $e){
            return response()->json([
                'message'=>'You are not authorized to delete colors'
            ],403);
        }

        if(!$color){
            return response()->json([
                'message'=>'Color not found'
            ]);
        }

        $color->delete();

        return response()->json([
            'message'=>'Color deleted successfully'
        ]);
    }
}
