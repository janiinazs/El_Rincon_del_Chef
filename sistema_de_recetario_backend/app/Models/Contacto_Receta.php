<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto_Receta extends Model
{   //Permite enviar un mensaje relacionado con una receta.
    //Relación muchos a uno.
    protected $primaryKey = 'id_contacto';
    protected $fillable = ['id_receta', 'nombre_contacto', 'correo_contacto', 'mensaje'];
    public function receta() { return $this->belongsTo(Receta::class, 'id_receta'); }
}
