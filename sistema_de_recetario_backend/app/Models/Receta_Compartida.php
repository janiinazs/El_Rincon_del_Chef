<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta_Compartida extends Model
{   //Registra quién compartió una receta y en qué plataforma.
    //Relación muchos a muchos.
    protected $primaryKey = 'id_compartido';
    public $timestamps = false;
    protected $fillable = ['id_usuario', 'id_receta', 'plataforma', 'fecha'];
    public function usuario() { return $this->belongsTo(Usuario::class, 'id_usuario'); }
    public function receta() { return $this->belongsTo(Receta::class, 'id_receta'); }
}
