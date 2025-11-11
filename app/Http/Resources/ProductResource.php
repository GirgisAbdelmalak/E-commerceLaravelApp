<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'name'=> $this->name,
            'description'=>$this->description,
            'category'=>[
                'id'=> $this->category->id,
                'name' => $this->category->name
            ],
            'added_by' => [
                'id'=> $this->user->id,
                'name'=> $this->user->name,
            ],
            'images' => $this->productImages->map(function($image){
                return [
                    'id'=> $image->id,
                    'url' => asset('storage/products/'.$this->id.'/'.$image->image),
                    'is_primary' => (bool)$image->is_primary,
                ];
            }),

            'primary_image' => $this->primaryImage 
            ? asset('/storage/products/'.$this->id.'/'.$this->primaryImage->image)
            : null,

            'variants'=>$this->productVariants->map(function($variant){
                return [
                    'id'=> $variant->id,
                    'color' => [
                        'id'=>$variant->color->id,
                        'name'=> $variant->color->name,
                        'hex_code'=> $variant->color->hex_code,
                    ],
                    'size' =>[
                        'id'=>$variant->size->id,
                        'size_value'=>$variant->size->size_value,
                    ],
                    'stock_quantity' => $variant->stock_quantity,
                    'unit_price' => $variant->unit_price,
                    
                ];
            }),
            'reviews' => $this->reviews->map(function($review){
                return [
                    'id' => $review->id,
                    'user' => [
                        'id' => $review->user->id,
                        'name' => $review->user->name,
                    ],
                    'comment' => $review->comment,
                    'rating' => $review->rating,
                    'created_at' => $review->created_at->toDateTimeString(),
                ];
            }),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
