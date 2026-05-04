<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = ['user_id', 'message', 'cv_path'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
