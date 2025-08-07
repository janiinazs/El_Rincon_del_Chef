<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
public function login(Request $request)
{
    $request->validate([
        'correo' => 'required|email',
        'contrasena' => 'required', // <-- Aquí el cambio
    ]);

    $usuario = Usuario::where('correo', $request->correo)->first();

    if (!$usuario || !Hash::check($request->contrasena, $usuario->contrasena)) {
        return response()->json(['mensaje' => 'Credenciales inválidas'], 401);
    }

    $token = $usuario->createToken('token-recetas')->plainTextToken;

    return response()->json([
        'token' => $token,
        'usuario' => [
            'id_usuario' => $usuario->id_usuario,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
        ]
    ]);
}

}
