<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Receta;
use App\Models\Usuario;

class RecetaMegusta extends Model
{
    // Nombre correcto de la tabla según tu base de datos
    protected $table = 'receta__megustas';

    // Clave primaria
    protected $primaryKey = 'id_megusta';

    // La tabla no usa timestamps
    public $timestamps = false;

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'id_receta',
        'id_usuario',
        'fecha', // ✅ ¡AGREGADO!
    ];

    // Relación con receta
    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }

    // Relación con usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
