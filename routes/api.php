<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ColorController;
use App\Http\Controllers\API\SizeController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
    Route::apiResource('/products', ProductController::class);
    // Route::get('/test-auth', function (Request $request) {
    //     return response()->json([
    //         'inside_group' => true,
    //         'user' => $request->user(),
    //     ]);
    // });
    // categories
    Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
    Route::apiResource('colors', ColorController::class);
    Route::apiResource('sizes', SizeController::class);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::apiResource('categories', CategoryController::class)->only(['index','show']);
// Route::get('/whoami', function () {
//     // dd([
//     //     'user' => auth()->user(),
//     //     'policy' => app(\Illuminate\Contracts\Auth\Access\Gate::class)->getPolicyFor(\App\Models\Size::class),
//     // ]);

//     return response()->json(['user'=>auth()->user()]);
// });

// Route::middleware('auth:sanctum')->get('/check-guard', function (Request $request) {
//     return [
//         'guard' => config('auth.defaults.guard'),
//         'user' => $request->user(),
//     ];
// });
