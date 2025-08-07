<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receta;

class Receta_IngredienteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_receta' => 'required|exists:recetas,id_receta',
            'ingredientes' => 'required|array',
            'ingredientes.*.id_ingrediente' => 'required|exists:ingredientes,id_ingrediente',
            'ingredientes.*.cantidad' => 'required|string|max:255',
        ]);

        $receta = Receta::find($request->id_receta);

        foreach ($request->ingredientes as $item) {
            $receta->ingredientes()->attach($item['id_ingrediente'], [
                'cantidad' => $item['cantidad']
            ]);
        }

        return response()->json(['mensaje' => 'Ingredientes guardados correctamente'], 201);
    }
}
