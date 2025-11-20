<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Resources\CartItemResource;
use App\Http\Requests\CartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\ProductVariant;

class CartController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $cart = $user->cart()->with([
            'cartItems.product.primaryImage',
            'cartItems.productVariant.size',
            'cartItems.productVariant.color',
        ])->first();

        if (!$cart || $cart->cartItems->isEmpty()) {
            return response()->json([
                'message' => 'Your cart is empty',
                'data' => []
            ]);
        }

        try {
            $this->authorize('view', $cart);
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'You are not authorized to view this cart'
            ], 403);
        }

        return response()->json([
            'message' => 'Cart fetched successfully',
            'data' => [
                'cart_id' => $cart->id,
                'items' => CartItemResource::collection($cart->cartItems),
                'total_items' => $cart->cartItems->sum('quantity'),
                'total_price' => $cart->cartItems->sum(function ($item) {
                    return $item->quantity * ($item->productVariant->unit_price ?? 0);
                }),
            ]
        ], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(CartRequest $request)
    {
        $user = auth()->user();
        $cart = $user->cart()->firstOrCreate([]);

        try {
            $this->authorize('update', $cart);
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'You are not authorized to update this cart item'
            ], 403);
        }

        $variantId = $request->product_variant_id;
        $variant = ProductVariant::with('product')->findOrFail($variantId);
        $productId = $variant->product->id;
        $quantity = $request->quantity ?? 1;

        $existingItem = $cart->cartItems()->where('product_variant_id', $variantId)->first();

        if ($existingItem) {
            $existingItem->quantity += $quantity;
            $existingItem->save();

            $message = 'Product quantity updated in cart successfully';
            $cartItem = $existingItem;
        } else {
            $cartItem = $cart->cartItems()->create([
                'product_variant_id' => $variantId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);

            $message = 'Product added to cart successfully';
        }

        return response()->json([
            'message' => $message,
            'data' => [
                'item' => new CartItemResource($cartItem),
                'cart_total_items' => $cart->cartItems()->count(),
                'cart_total_price' => $cart->cartItems->sum(function ($item) {
                    return $item->quantity * ($item->productVariant->unit_price ?? 0);
                })
            ]
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = auth()->user();

        $cart = $user->cart()->with([
            'cartItems.product.primaryImage',
            'cartItems.productVariant.size',
            'cartItems.productVariant.color',
        ])->findOrFail($id);

        try {
            $this->authorize('update', $cart);
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'You are not authorized to view this cart'
            ], 403);
        }

        return response()->json([
            'message' => 'Cart fetched successfully',
            'data' => [
                'cart_id' => $cart->id,
                'items' => CartItemResource::collection($cart->cartItems),
                'total_items' => $cart->cartItems->sum('quantity'),
                'total_price' => $cart->cartItems->sum(function ($item) {
                    return $item->quantity * ($item->productVariant->unit_price ?? 0);
                })
            ]
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCartItemRequest $request, string $id)
    {
        $cartItem = CartItem::find($id);
        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found'
            ], 404);
        }

        try {
            $this->authorize('update', $cartItem->cart);
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'You are not authorized to update this cart item'
            ], 403);
        }

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'message' => 'Cart item updated successfully',
            'data' => [
                'cart_item' => new CartItemResource(
                    $cartItem->load(['product.primaryImage', 'productVariant.size', 'productVariant.color'])
                )
            ]
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cartItem = CartItem::find($id);
        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found'
            ], 404);
        }

        $cart = $cartItem->cart; // get the related cart

        try {
            $this->authorize('delete', $cart);
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'You are not authorized to delete this cart item'
            ], 403);
        }

        $cartItem->delete();

        return response()->json([
            'message' => 'Cart item deleted successfully',
            'data' => [
                'cart_id' => $cart->id,
                'total_items' => $cart->cartItems()->sum('quantity'),
                'total_price' => $cart->cartItems()->sum(function ($item) {
                    return $item->quantity * ($item->productVariant->unit_price ?? 0);
                }),
            ]
        ], 200);
    }

    public function destroyAll()
    {
        $user = auth()->user();
        $cart = $user->cart()->firstOrFail();

        try {
            $this->authorize('delete', $cart);
        } catch (AuthorizationException $e) {
            return response()->json([
                'message' => 'You are not authorized to delete these cart items'
            ], 403);
        }

        $cart->cartItems()->delete();

        return response()->json([
            'message' => 'Cart cleared successfully',
            'data' => [
                'cart_id' => $cart->id,
                'total_items' => 0,
                'total_price' => 0
            ]
        ], 200);
    }
}
