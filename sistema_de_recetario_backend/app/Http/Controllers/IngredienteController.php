<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Ingredientes",
 *     description="Ingredientes"
 * )
 */

class IngredienteController extends Controller
{   
    /**
     * @OA\Get(
     *     path="/api/ingredientes",
     *     tags={"Ingredientes"},
     *     summary="Listar todos los ingredientes",
     *     @OA\Response(
     *         response=200,
     *         description="Lista de ingredientes"
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Ingrediente::all(), 200);
    }
    /**
     * @OA\Post(
     *     path="/api/ingredientes",
     *     tags={"Ingredientes"},
     *     summary="Crear un nuevo ingrediente",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre"},
     *             @OA\Property(property="nombre", type="string", example="Sal")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Ingrediente creado"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Error de validación"
     *     )
     * )
     */

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:ingredientes,nombre',
        ]);

        $ingrediente = Ingrediente::create([
            'nombre' => $request->nombre,
        ]);

        return response()->json($ingrediente, 201);
    }
    /**
     * @OA\Get(
     *     path="/api/ingredientes/{id}",
     *     tags={"Ingredientes"},
     *     summary="Mostrar un ingrediente por ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID del ingrediente",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Ingrediente encontrado"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Ingrediente no encontrado"
     *     )
     * )
     */

    public function show($id)
    {
        $ingrediente = Ingrediente::find($id);

        if (!$ingrediente) {
            return response()->json(['mensaje' => 'Ingrediente no encontrado'], 404);
        }

        return response()->json($ingrediente);
    }
    /**
     * @OA\Put(
     *     path="/api/ingredientes/{id}",
     *     tags={"Ingredientes"},
     *     summary="Actualizar un ingrediente",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID del ingrediente",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="nombre", type="string", example="Azúcar")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Ingrediente actualizado"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Ingrediente no encontrado"
     *     )
     * )
     */

    public function update(Request $request, $id)
    {
        $ingrediente = Ingrediente::find($id);

        if (!$ingrediente) {
            return response()->json(['mensaje' => 'Ingrediente no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'required|string|max:100|unique:ingredientes,nombre,' . $id . ',id_ingrediente',
        ]);

        $ingrediente->update([
            'nombre' => $request->nombre,
        ]);

        return response()->json($ingrediente);
    }
    /**
     * @OA\Delete(
     *     path="/api/ingredientes/{id}",
     *     tags={"Ingredientes"},
     *     summary="Eliminar un ingrediente",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID del ingrediente",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Ingrediente eliminado"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Ingrediente no encontrado"
     *     )
     * )
     */

    public function destroy($id)
    {
        $ingrediente = Ingrediente::find($id);

        if (!$ingrediente) {
            return response()->json(['mensaje' => 'Ingrediente no encontrado'], 404);
        }

        $ingrediente->delete();

        return response()->json(['mensaje' => 'Ingrediente eliminado correctamente']);
    }
    public function updatePorReceta(Request $request, $id)
{
    // Borra los ingredientes actuales de la receta
    IngredienteReceta::where('id_receta', $id)->delete();

    // Inserta los nuevos ingredientes
    foreach ($request->ingredientes as $ing) {
        IngredienteReceta::create([
            'id_receta' => $id,
            'id_ingrediente' => $ing['id_ingrediente'],
            'cantidad' => $ing['cantidad']
        ]);
    }

    return response()->json(['mensaje' => 'Ingredientes actualizados correctamente'], 200);
}
}

