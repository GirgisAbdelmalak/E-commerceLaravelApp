<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ColorController;
use App\Http\Controllers\API\SizeController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\API\CartController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
    Route::apiResource('/products', ProductController::class)->except('show', 'index');
    Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
    Route::apiResource('reviews', ReviewController::class)->except(['show']);
    Route::apiResource('colors', ColorController::class);
    Route::apiResource('sizes', SizeController::class);
    Route::get('cart', [CartController::class, 'index']);

    // cart
    Route::get('/cart', [CartController::class, 'index']);           
    Route::get('/cart/{id}', [CartController::class, 'show']);       
    Route::delete('/cart/clear', [CartController::class, 'destroyAll']); 
    Route::post('/cart/items', [CartController::class, 'store']);       
    Route::put('/cart/items/{id}', [CartController::class, 'update']);  
    Route::delete('/cart/items/{id}', [CartController::class, 'destroy']); 
});

Route::apiResource('/products', ProductController::class)->only('show', 'index');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::apiResource('categories', CategoryController::class)->only(['index','show']);
Route::apiResource('reviews', ReviewController::class)->only(['show']);
Route::get('products/{product}/reviews', [ReviewController::class, 'index']);
