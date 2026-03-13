<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $primaryKey = 'order_item_id';

    protected $fillable = [
<<<<<<< HEAD
        'order_id', 'product_id', 'variant_id', 'quantity', 'price_at_purchase',
=======
        'order_id', 'variant_id', 'quantity', 'price_at_purchase',
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        'rating', 'comment',
    ];

    protected $casts = [
        'price_at_purchase' => 'decimal:2',
        'quantity'          => 'integer',
        'rating'            => 'integer',
    ];

<<<<<<< HEAD
    // Accessor để dùng price thay cho price_at_purchase
    public function getPriceAttribute()
    {
        return $this->price_at_purchase;
    }

=======
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
<<<<<<< HEAD
    
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
=======
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
}
