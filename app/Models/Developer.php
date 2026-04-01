<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    protected $fillable = [
        'user_id',
        'portfolio_link',
        'skills',
        'experience',
        'network_type',
        'github_link',
        'payment_method',
        'payment_details',
        'about',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
