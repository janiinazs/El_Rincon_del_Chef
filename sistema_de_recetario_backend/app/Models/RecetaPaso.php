<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecetaPaso extends Model
{
    protected $table = 'receta_pasos';
    protected $primaryKey = 'id_paso';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'id_receta',
        'numero_orden',
        'descripcion',
        'imagen',
    ];
}

