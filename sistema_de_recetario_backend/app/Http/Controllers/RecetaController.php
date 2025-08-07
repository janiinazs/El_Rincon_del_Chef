<?php

namespace App\Http\Controllers;

use App\Models\Receta;
use App\Models\RecetaMegusta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class RecetaController extends Controller
{
    public function index()
    {
        $recetas = Receta::with('usuario')->get();

        $recetas->transform(function ($receta) {
            $receta->imagen_url = $receta->imagen ? url('storage/' . $receta->imagen) : null;
            return $receta;
        });

        return response()->json($recetas, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['mensaje' => 'Usuario no autenticado'], 401);
        }

        $path = null;
        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('recetas', 'public');
        }

        $receta = Receta::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'imagen' => $path,
            'id_usuario' => $user->id_usuario,
        ]);

        $receta->imagen_url = $path ? url('storage/' . $path) : null;

        return response()->json([
            'receta' => $receta,
            'imagen_url' => $receta->imagen_url
        ], 201);
    }

    public function show($id)
    {
        try {
            $receta = Receta::with([
                'usuario:id_usuario,nombre,correo',
                'ingredientes',
                'pasos',
                'imagenes',
                'videos',
                'comentarios.usuario',
                'megustas'
            ])->find($id);

            if (!$receta) {
                return response()->json(['mensaje' => 'Receta no encontrada'], 404);
            }

            $receta->imagen_url = $receta->imagen ? url('storage/' . $receta->imagen) : null;

            foreach ($receta->pasos as $paso) {
                $paso->imagen_url = $paso->imagen ? url('storage/' . $paso->imagen) : null;
            }

            return response()->json($receta, 200);
        } catch (\Exception $e) {
            return response()->json([
                'mensaje' => 'Error interno del servidor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $receta = Receta::find($id);

        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada'], 404);
        }

        $user = Auth::user();
        if ($receta->id_usuario !== $user->id_usuario) {
            return response()->json(['mensaje' => 'No tienes permiso para actualizar esta receta'], 403);
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $receta->update([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
        ]);

        return response()->json($receta, 200);
    }

    public function destroy($id)
    {
        $receta = Receta::find($id);

        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada'], 404);
        }

        $user = Auth::user();
        if ($receta->id_usuario !== $user->id_usuario) {
            return response()->json(['mensaje' => 'No tienes permiso para eliminar esta receta'], 403);
        }

        $receta->delete();
        return response()->json(['mensaje' => 'Receta eliminada correctamente'], 200);
    }

    public function ingredientesPorReceta($id)
    {
        $receta = Receta::with('ingredientes')->find($id);
        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada'], 404);
        }
        return response()->json($receta->ingredientes, 200);
    }

    public function pasosPorReceta($id)
    {
        $receta = Receta::with('pasos')->find($id);
        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada'], 404);
        }

        $receta->pasos->transform(function ($paso) {
            $paso->imagen_url = $paso->imagen ? url('storage/' . $paso->imagen) : null;
            return $paso;
        });

        return response()->json($receta->pasos, 200);
    }

    public function like($id)
    {
        try {
            $usuario = Auth::user();
            if (!$usuario) {
                return response()->json(['mensaje' => 'No autenticado'], 401);
            }

            $receta = Receta::find($id);
            if (!$receta) {
                return response()->json(['mensaje' => 'Receta no encontrada'], 404);
            }

            $existe = RecetaMegusta::where('id_usuario', $usuario->id_usuario)
                                   ->where('id_receta', $id)
                                   ->first();

            if ($existe) {
                return response()->json(['mensaje' => 'Ya diste me gusta'], 409);
            }

            RecetaMegusta::create([
                'id_usuario' => $usuario->id_usuario,
                'id_receta' => $id,
                'fecha' => Carbon::now()->toDateString()
            ]);

            return response()->json(['mensaje' => 'Me gusta agregado ✅']);
        } catch (\Throwable $e) {
            return response()->json([
                'mensaje' => 'Error al dar me gusta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function unlike($id)
    {
        try {
            $usuario = Auth::user();
            if (!$usuario) {
                return response()->json(['mensaje' => 'No autenticado'], 401);
            }

            $like = RecetaMegusta::where('id_usuario', $usuario->id_usuario)
                                 ->where('id_receta', $id)
                                 ->first();

            if (!$like) {
                return response()->json(['mensaje' => 'No has dado me gusta aún'], 404);
            }

            $like->delete();

            return response()->json(['mensaje' => 'Me gusta eliminado ✅']);
        } catch (\Throwable $e) {
            return response()->json([
                'mensaje' => 'Error al quitar me gusta',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
