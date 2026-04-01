<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'product_id',
        'product_name',
        'product_link',
        'product_price',
        'date_subscribed',
        'subscription_type',
        'user_id',
    ];

    protected $casts = [
        'date_subscribed' => 'date',
    ];

     // Relationship: A subscription belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: A subscription belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
