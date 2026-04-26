<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'cart_items' => 'array',
    ];

    function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    function product()
    {
        return $this->belongsTo(Product::class)->withDefault();
    }
}
