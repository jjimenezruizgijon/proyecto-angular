<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    /** @use HasFactory<\Database\Factories\DishFactory> */
    use HasFactory;
    protected $fillable = ['name', 'description', 'price_tapa', 'price_media', 'price_plato', 'category_id', 'image'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
