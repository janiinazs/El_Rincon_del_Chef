<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    protected $primaryKey = 'id_ingrediente';
    public $timestamps = false;
    protected $fillable = ['nombre'];
    public function recetas() { return $this->belongsToMany(Receta::class, 'receta_ingredientes', 'id_ingrediente', 'id_receta')->withPivot('cantidad'); }
}
