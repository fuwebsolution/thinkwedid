<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'profile_image',
        'subscription_plan',
        'payment_method',
        'payment_details',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function developer()
    {
        return $this->belongsTo(User::class, 'developer_id'); // or adjust based on your DB
    }

}
