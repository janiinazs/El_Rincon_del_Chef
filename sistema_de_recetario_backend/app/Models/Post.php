<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['usuario_id', 'image_path', 'caption'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
