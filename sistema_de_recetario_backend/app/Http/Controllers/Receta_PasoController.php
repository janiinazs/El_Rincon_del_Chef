<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RecetaPaso;
use Illuminate\Support\Facades\Storage;

class Receta_PasoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_receta' => 'required|exists:recetas,id_receta',
        ]);

        $index = 0;
        while ($request->has("pasos.$index.descripcion")) {
            $descripcion = $request->input("pasos.$index.descripcion");
            $imagen = $request->file("pasos.$index.imagen");

            $rutaImagen = null;
            if ($imagen) {
                $rutaImagen = $imagen->store('pasos', 'public');
            }

            RecetaPaso::create([
                'id_receta' => $request->id_receta,
                'numero_orden' => $index + 1,
                'descripcion' => $descripcion,
                'imagen' => $rutaImagen,
            ]);

            $index++;
        }

        return response()->json(['mensaje' => '✅ Pasos guardados correctamente'], 201);
    }
}
