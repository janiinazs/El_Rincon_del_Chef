<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Role",
 *     type="object",
 *     title="Role",
 *     required={"id_rol", "nombre_rol"},
 *     @OA\Property(property="id_rol", type="integer", example=1),
 *     @OA\Property(property="nombre_rol", type="string", example="Administrador")
 * )
 */
class Role extends Model
{   
    use HasFactory;

    protected $primaryKey = 'id_rol';
    public $timestamps = false;
    protected $fillable = ['nombre_rol'];

    public function usuarios() {
        return $this->hasMany(Usuario::class, 'id_rol');
    }

    public function asignaciones() {
        return $this->hasMany(Asignacion::class, 'id_rol');
    }
}



