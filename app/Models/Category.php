<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    const TYPES = [
        'food', 'kebab', 'stew', 'rice', 'sandwich', 'burger', 'pizza', 'seafood', 'chicken', 'grill',
        'appetizer', 'soup', 'salad', 'fries',
        'drink', 'hot_drink', 'cold_drink', 'juice', 'soda',
        'dessert', 'ice_cream', 'cake',
        'coffee', 'tea', 'milkshake', 'smoothie',
        'kids', 'diet', 'vegan'
    ];
    
    public function get_product()
    {
        return $this->hasMany(Product::class,'category_id' , 'id');
    }


    public function products()
{
    return $this->hasMany(Product::class, 'category_id');
}


}
