<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'quantity' => $this->quantity,
        'product' => [
            'id' => $this->product->id,
            'name' => $this->product->name,
            'description' => $this->product->description,
            'primary_image' => $this->product->primaryImage ? $this->product->primaryImage->image : null,
        ],
        'variant' => $this->productVariant ? [
            'id' => $this->productVariant->id,
            'size' => $this->productVariant->size ? $this->productVariant->size->size_value : null,
            'color' => $this->productVariant->color ? $this->productVariant->color->name : null,
            'unit_price' => $this->productVariant->unit_price,
            'stock_quantity' => $this->productVariant->stock_quantity,
        ] : null,
    ];
}

}
