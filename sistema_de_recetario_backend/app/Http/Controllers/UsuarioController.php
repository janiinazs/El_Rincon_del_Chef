<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UsuarioController extends Controller
{   /**
     * @OA\Get(
     *     path="/api/usuarios",
     *     summary="Listar todos los usuarios",
     *     tags={"Usuarios"},
     *     @OA\Response(response=200, description="Lista de usuarios")
     * )
     */
    public function index()
    {
        return response()->json(Usuario::with(['rol', 'estado'])->get());
    }
     /**
     * @OA\Post(
     *     path="/api/usuarios",
     *     summary="Crear un nuevo usuario",
     *     tags={"Usuarios"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nombre","correo","contraseña","id_rol","id_estado"},
     *             @OA\Property(property="nombre", type="string"),
     *             @OA\Property(property="correo", type="string", format="email"),
     *             @OA\Property(property="contraseña", type="string"),
     *             @OA\Property(property="id_rol", type="integer"),
     *             @OA\Property(property="id_estado", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Usuario creado correctamente"),
     *     @OA\Response(response=422, description="Datos inválidos")
     * )
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required|string|min:6',
            'id_rol' => 'required|exists:roles,id_rol',
            'id_estado' => 'required|exists:estados,id_estado',
        ]);
        // Encriptar la contraseña antes de guardar
        $usuario = Usuario::create([
        'nombre' => $request->nombre,
        'correo' => $request->correo,
        'contrasena' => Hash::make($request->contrasena), // Encriptar la contraseña
        'id_rol' => $request->id_rol,
        'id_estado' => $request->id_estado,
        ]);

        return response()->json($usuario, 201);
    }
    /**
     * @OA\Get(
     *     path="/api/usuarios/{id}",
     *     summary="Ver detalles de un usuario",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Datos del usuario"),
     *     @OA\Response(response=404, description="Usuario no encontrado")
     * )
     */
    public function show($id)
    {
        $usuario = Usuario::with(['rol', 'estado'])->find($id);

        if (!$usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
        }
        $usuario->foto_url = $usuario->foto
        ? asset('storage/' . $usuario->foto)
        : null;

        return response()->json($usuario);
    }
    /**
     * @OA\Put(
     *     path="/api/usuarios/{id}",
     *     summary="Actualizar los datos de un usuario",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="nombre", type="string"),
     *             @OA\Property(property="correo", type="string", format="email"),
     *             @OA\Property(property="id_rol", type="integer"),
     *             @OA\Property(property="id_estado", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Usuario actualizado correctamente"),
     *     @OA\Response(response=404, description="Usuario no encontrado")
     * )
     */
    public function update(Request $request, $id)
{
    $usuario = Usuario::find($id);

    if (!$usuario) {
        return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
    }

    $request->validate([
        'nombre' => 'string|max:100',
        'correo' => 'email|unique:usuarios,correo,' . $id . ',id_usuario',
        'id_rol' => 'exists:roles,id_rol',
        'id_estado' => 'exists:estados,id_estado',
        'foto' => 'nullable|image|max:2048', // El nombre que recibe el input
    ]);

    // Actualiza los datos básicos
    $usuario->fill($request->only(['nombre', 'correo', 'id_rol', 'id_estado']));

    // Si se envió una nueva foto
    if ($request->hasFile('foto')) {
        // Borra la anterior si existe
        if ($usuario->profile_photo && Storage::exists(str_replace('storage/', 'public/', $usuario->profile_photo))) {
            Storage::delete(str_replace('storage/', 'public/', $usuario->profile_photo));
        }

        $foto = $request->file('foto');
        $nombreFoto = time() . '_' . $foto->getClientOriginalName();
        $foto->storeAs('public/fotos', $nombreFoto);

        // Guardamos solo la ruta relativa
        $usuario->profile_photo = 'storage/fotos/' . $nombreFoto;
    }

    $usuario->save();

    // Devolver al frontend la ruta completa de la imagen
    $usuario->foto_url = $usuario->profile_photo ? asset($usuario->profile_photo) : null;

    return response()->json($usuario);
}
    /**
     * @OA\Put(
     *     path="/api/usuarios/{id}/contrasena",
     *     summary="Actualizar la contraseña de un usuario",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"contrasena"},
     *             @OA\Property(property="contrasena", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Contraseña actualizada correctamente"),
     *     @OA\Response(response=404, description="Usuario no encontrado")
     * )
     */
    public function updateContrasena(Request $request, $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
        }

        $request->validate([
            'contrasena' => 'required|string|min:6',
        ]);

        $usuario->contrasena = $request->contrasena;
        $usuario->save();

        return response()->json(['mensaje' => 'Contraseña actualizada correctamente']);
    }
    /**
     * @OA\Delete(
     *     path="/api/usuarios/{id}",
     *     summary="Eliminar un usuario",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Usuario eliminado correctamente"),
     *     @OA\Response(response=404, description="Usuario no encontrado")
     * )
     */
    public function destroy($id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 404);
        }

        $usuario->delete();

        return response()->json(['mensaje' => 'Usuario eliminado correctamente']);
    }
}
