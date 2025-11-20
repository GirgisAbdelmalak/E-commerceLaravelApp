<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request){
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'user'
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        
        $user->cart()->create();

        return response()->json([
            'message'=>'User registered successfully',
            'data'=>[
                'user'=>new UserResource($user),
                'token'=>$token
            ]
        ],201);

    }

    public function login(LoginRequest $request){
        $user = User::where('email', $request->email)->first();

        if(! $user || ! Hash::check($request->password, $user->password)){
            return response()->json([
                'message'=>'invalid credentials',
            ],401);
        }
        
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'=>'login successful',
            'data'=>[
                'user'=> new UserResource($user),
                'token'=>$token
            ]
        ]);

    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message'=>'logged out successfully'
        ]);
    }
}
