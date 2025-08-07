<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{   //Esta tabla permite registrar la asignación de roles a usuarios con fecha.
    //Relación muchos a muchos entre usuarios y roles (usando la tabla intermedia asignacion).
    protected $primaryKey = 'id_asignacion';
    public $timestamps = false;
    protected $fillable = ['id_usuario', 'id_rol', 'fecha_asignacion'];
    public function usuario() { return $this->belongsTo(Usuario::class, 'id_usuario'); }
    public function rol() { return $this->belongsTo(Rol::class, 'id_rol'); }
}
