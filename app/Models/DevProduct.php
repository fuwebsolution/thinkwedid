<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DevProduct extends Model
{
    use SoftDeletes;

    protected $table = 'developer_products';

    protected $fillable = [
        'product_title',
        'slug',
        'product_category',
        'product_images',
        'product_video',
        'ssl_secured',
        'award_winner',
        'price',
        'discount',
        'pricing_type',
        'monthly_price',
        'yearly_price',
        'lifetime_price',
        'product_description',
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
        'faqs',
        'compare',
        'feature_competitions',
        'product_link',
        'status',
        'developer_id'
    ];

    protected $casts = [
        'product_images' => 'array',
        'platforms'      => 'array',
        'faqs'           => 'array',
        'ssl_secured'    => 'boolean',
        'award_winner'   => 'boolean',
        'price'          => 'decimal:2',
        'discount'       => 'decimal:2',
        'monthly_price'  => 'decimal:2',
        'yearly_price'   => 'decimal:2',
        'lifetime_price' => 'decimal:2',
    ];
    public function developer()
{
    return $this->belongsTo(User::class, 'developer_id');
}

}
