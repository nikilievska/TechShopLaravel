<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'brand', 'description', 'image_Url', 'price', 'brand', 'categories_id'];
    use HasFactory;

    public function productCategory()
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }
    

    public function orderItems()
    {
        return $this->hasMany(OrderItems::class);
    }

    public function cartItems() {
        return $this->hasMany(ItemsInCart::class);
    }
    
}
