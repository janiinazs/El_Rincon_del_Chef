<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Receta;

class RecetaVideo extends Model
{
    protected $table = 'receta__videos'; // Doble guión bajo, como en tu base

    protected $primaryKey = 'id_video';

    public $timestamps = false;

    protected $fillable = [
        'id_receta',
        'url_video',
        'descripcion',
    ];

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }
}
