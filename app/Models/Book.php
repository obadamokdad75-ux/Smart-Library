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
    'cover_image',
];

    public function ratings()
    {
        return $this->hasMany(BookRating::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(Order_item::class);
    }
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }
    public function orders()
{
    return $this->belongsToMany(Order::class, 'order_items')
        ->withPivot(['quantity', 'unit_price', 'return_date'])
        ->withTimestamps();
}
}
