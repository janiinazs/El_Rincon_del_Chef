<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/estados",
     *     tags={"Estados"},
     *     summary="Listar todos los estados",
     *     @OA\Response(
     *         response=200,
     *         description="Lista de estados",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Estado")
     *         )
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Estado::all(), 200);
    }

    /**
     * @OA\Post(
     *     path="/api/estados",
     *     tags={"Estados"},
     *     summary="Crear un nuevo estado",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre_estado"},
     *             @OA\Property(property="nombre_estado", type="string", maxLength=50, example="Disponible")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Estado creado",
     *         @OA\JsonContent(ref="#/components/schemas/Estado")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validación fallida"
     *     )
     * )
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_estado' => 'required|string|max:50|unique:estados,nombre_estado',
        ]);

        $estado = Estado::create([
            'nombre_estado' => $request->nombre_estado,
        ]);

        return response()->json($estado, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/estados/{id}",
     *     tags={"Estados"},
     *     summary="Mostrar un estado específico",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del estado",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Estado encontrado",
     *         @OA\JsonContent(ref="#/components/schemas/Estado")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Estado no encontrado"
     *     )
     * )
     */
    public function show($id)
    {
        $estado = Estado::find($id);

        if (!$estado) {
            return response()->json(['mensaje' => 'Estado no encontrado'], 404);
        }

        return response()->json($estado);
    }

    /**
     * @OA\Put(
     *     path="/api/estados/{id}",
     *     tags={"Estados"},
     *     summary="Actualizar un estado",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del estado",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre_estado"},
     *             @OA\Property(property="nombre_estado", type="string", maxLength=50, example="En revisión")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Estado actualizado",
     *         @OA\JsonContent(ref="#/components/schemas/Estado")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Estado no encontrado"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validación fallida"
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $estado = Estado::find($id);

        if (!$estado) {
            return response()->json(['mensaje' => 'Estado no encontrado'], 404);
        }

        $request->validate([
            'nombre_estado' => 'required|string|max:50|unique:estados,nombre_estado,' . $id . ',id_estado',
        ]);

        $estado->update([
            'nombre_estado' => $request->nombre_estado,
        ]);

        return response()->json($estado);
    }

    /**
     * @OA\Delete(
     *     path="/api/estados/{id}",
     *     tags={"Estados"},
     *     summary="Eliminar un estado",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del estado",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Estado eliminado correctamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="mensaje", type="string", example="Estado eliminado correctamente")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Estado no encontrado"
     *     )
     * )
     */
    public function destroy($id)
    {
        $estado = Estado::find($id);

        if (!$estado) {
            return response()->json(['mensaje' => 'Estado no encontrado'], 404);
        }

        $estado->delete();

        return response()->json(['mensaje' => 'Estado eliminado correctamente']);
    }
}



