<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaAndPricing extends Model
{
    //
     protected $table = 'media_and_pricing';
     protected $fillable = [
        'appLogo', 'screenshots', 'videoUrl', 'starterPrice', 'proPrice', 'enterprisePrice'
    ];

    protected $casts = [
        'screenshots' => 'array',
    ];
}
