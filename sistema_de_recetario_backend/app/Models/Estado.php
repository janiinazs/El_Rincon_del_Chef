<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Estado",
 *     type="object",
 *     title="Estado",
 *     required={"id_estado", "nombre_estado"},
 *     @OA\Property(
 *         property="id_estado",
 *         type="integer",
 *         example=1
 *     ),
 *     @OA\Property(
 *         property="nombre_estado",
 *         type="string",
 *         example="Disponible"
 *     )
 * )
 */
class Estado extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_estado';
    public $timestamps = false;

    protected $fillable = ['nombre_estado'];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_estado');
    }
}     