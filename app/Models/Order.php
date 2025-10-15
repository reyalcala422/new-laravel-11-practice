<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    //
    protected $fillable = [
        'user_id',
        'email',
        'user_address_id',
        'shipping_price',
        'tax',
        'grand_total',
        'qty',
        'shipping_method_id',
        'payment_method_id',
        'order_status',
        'payment_status'
    ];

    
    function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
