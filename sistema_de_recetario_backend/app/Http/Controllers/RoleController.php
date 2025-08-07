<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/roles",
     *     summary="Listar todos los roles",
     *     tags={"Roles"},
     *     @OA\Response(
     *         response=200,
     *         description="Lista de roles",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Role")
     *         )
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Role::all(), 200);
    }

    /**
     * @OA\Post(
     *     path="/api/roles",
     *     summary="Crear un nuevo rol",
     *     tags={"Roles"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre_rol"},
     *             @OA\Property(property="nombre_rol", type="string", maxLength=50, example="Moderador")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Rol creado",
     *         @OA\JsonContent(ref="#/components/schemas/Role")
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
            'nombre_rol' => 'required|string|max:50|unique:roles,nombre_rol',
        ]);

        $rol = Role::create([
            'nombre_rol' => $request->nombre_rol,
        ]);

        return response()->json($rol, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/roles/{id}",
     *     summary="Mostrar un rol específico",
     *     tags={"Roles"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del rol",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rol encontrado",
     *         @OA\JsonContent(ref="#/components/schemas/Role")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Rol no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="mensaje", type="string", example="Rol no encontrado")
     *         )
     *     )
     * )
     */
    public function show($id)
    {
        $rol = Role::find($id);

        if (!$rol) {
            return response()->json(['mensaje' => 'Rol no encontrado'], 404);
        }

        return response()->json($rol);
    }

    /**
     * @OA\Put(
     *     path="/api/roles/{id}",
     *     summary="Actualizar un rol",
     *     tags={"Roles"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del rol",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre_rol"},
     *             @OA\Property(property="nombre_rol", type="string", maxLength=50, example="Administrador Actualizado")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rol actualizado",
     *         @OA\JsonContent(ref="#/components/schemas/Role")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Rol no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="mensaje", type="string", example="Rol no encontrado")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validación fallida"
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $rol = Role::find($id);

        if (!$rol) {
            return response()->json(['mensaje' => 'Rol no encontrado'], 404);
        }

        $request->validate([
            'nombre_rol' => 'required|string|max:50|unique:roles,nombre_rol,' . $id . ',id_rol',
        ]);

        $rol->update([
            'nombre_rol' => $request->nombre_rol,
        ]);

        return response()->json($rol);
    }

    /**
     * @OA\Delete(
     *     path="/api/roles/{id}",
     *     summary="Eliminar un rol",
     *     tags={"Roles"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del rol",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rol eliminado correctamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="mensaje", type="string", example="Rol eliminado correctamente")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Rol no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="mensaje", type="string", example="Rol no encontrado")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        $rol = Role::find($id);

        if (!$rol) {
            return response()->json(['mensaje' => 'Rol no encontrado'], 404);
        }

        $rol->delete();

        return response()->json(['mensaje' => 'Rol eliminado correctamente']);
    }
}
