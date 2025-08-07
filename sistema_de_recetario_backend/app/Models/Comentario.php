<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    protected $primaryKey = 'id_comentario';
    protected $fillable = ['id_usuario', 'id_receta', 'comentario'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }

    // Extra: alias para evitar errores si el frontend espera `texto`
    public function getTextoAttribute()
    {
        return $this->comentario;
    }
}
