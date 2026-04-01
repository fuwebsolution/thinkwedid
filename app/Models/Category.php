<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['title', 'description', 'image'];
    
public function products()
{
    return $this->hasMany(Product::class, 'product_category');
}

public function devProducts()
{
    return $this->hasMany(\App\Models\DevProduct::class, 'product_category', 'title');
}


}
