<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    //

    protected $fillable = [
        'color_id',
        'size_id',
        'stock_quantity',
        'unit_price'
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function size(){
        return $this->belongsTo(Size::class);
    }

    public function color(){
        return $this->belongsTo(Color::class);
    }
    
    public function cartItems(){
        return $this->hasMany(CartItem::class);
    }

}
