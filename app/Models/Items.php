<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    use HasFactory;
    protected $fillable = [
    'itemname',
        'price',
        'qty',
            'color',
            'image',
            'itemgroupno',
    ];

    public function group()
{
    return $this->belongsTo(Itemgroup::class, 'itemgroupno');
}
public function cartItems()
{
    return $this->hasMany(Cart::class, 'product_id');
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class, 'product_id');
}

    }