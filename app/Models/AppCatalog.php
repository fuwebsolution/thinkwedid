<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppCatalog extends Model
{
    //
    protected $table = 'apps';
    protected $fillable = [
    'name', 'description', 'category', 'pricing_tier', 'logo', 'screenshots'
];

}
