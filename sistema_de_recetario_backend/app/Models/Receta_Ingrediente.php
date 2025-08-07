<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta_Ingrediente extends Model
{   //Relaciona recetas con ingredientes específicos y sus cantidades.
    //Relación muchos a muchos entre recetas e ingredientes.
    protected $table = 'receta_ingredientes';
    protected $primaryKey = 'id'; // o el que tengas
    protected $fillable = ['id_receta', 'nombre','id_ingrediente', 'cantidad'];
    public $timestamps = false; // si tu tabla no los tiene
}
