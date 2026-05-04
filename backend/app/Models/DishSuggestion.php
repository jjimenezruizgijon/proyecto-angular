<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DishSuggestion extends Model
{
    protected $fillable = ['user_id', 'category_id', 'name', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
