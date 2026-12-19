<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'quantity',
        'price',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class);
    }

    public function orderItems()
    {
        return $this->hasMany(Order_items::class);
    }
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }
    public function orders()
{
    return $this->belongsToMany(Orders::class, 'order_items')
        ->withPivot(['quantity', 'unit_price', 'return_date'])
        ->withTimestamps();
}
}
