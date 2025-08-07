<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Asegúrate de importar esto
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory; // Esto habilita el uso de factories

    protected $primaryKey = 'id_categoria';
    public $timestamps = false;

    protected $fillable = ['nombre', 'subcategoria'];

    public function sub()
    {
        return $this->belongsTo(Categoria::class, 'subcategoria');
    }
}

