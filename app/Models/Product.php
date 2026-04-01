<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_title',
        'product_link',
        'product_description',
        'pricing_type',
        'monthly_price',
        'yearly_price',
        'lifetime_price',
        'product_video',
        'product_images',
        'product_category',
        'plan_details',
        'moneyback_guarantee',
        'platforms',
        'team_size',
        'storage',
        'support',
        'free_trial',
        'setup_time',
        'api_access',
        'integration',
        'ssl_secured',
        'award_winner',
        'price',
        'discount',
        'compare',
        'feature_competitions',
        'faqs'
    ];

    protected $casts = [
        'product_images' => 'array',
        'platforms'      => 'array',
        'faqs'           => 'array'
    ];
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}