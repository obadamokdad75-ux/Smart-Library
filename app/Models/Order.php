<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'payment_status',
        'location_info',
        'payment_info',
        'payment_method',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(Order_item::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    public function books()
    {
        return $this->belongsToMany(Book::class, 'order_items')
            ->withPivot(['quantity', 'unit_price', 'return_date'])
            ->withTimestamps();
    }
}
