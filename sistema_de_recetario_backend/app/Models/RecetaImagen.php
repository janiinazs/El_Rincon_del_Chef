<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Receta;

class RecetaImagen extends Model
{
    // Tabla con nombre personalizado (con doble guión bajo)
    protected $table = 'receta__imagenes';

    protected $primaryKey = 'id_imagen';

    public $timestamps = false;

    protected $fillable = [
        'id_receta',
        'url_imagen',
        'descripcion',
    ];

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }
}
