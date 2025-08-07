<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Registro
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required|string|min:6',
            'id_rol' => 'required|exists:roles,id_rol',
            'id_estado' => 'required|exists:estados,id_estado',
        ]);

        try {
            $usuario = Usuario::create([
                'nombre' => $validated['nombre'],
                'correo' => $validated['correo'],
                'contrasena' => Hash::make($validated['contrasena']),
                'id_rol' => $validated['id_rol'],
                'id_estado' => $validated['id_estado'],
            ]);

            return response()->json($usuario, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'No se pudo registrar el usuario', 'detalles' => $e->getMessage()], 500);
        }
    }

    // Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required',
        ]);

        $loginData = [
            'correo' => $credentials['correo'],
            'password' => $credentials['contrasena'], // Laravel espera este key
        ];

        if (!Auth::attempt($loginData)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('web')->plainTextToken;

        return response()->json([
            'usuario' => [
                'id_usuario' => $user->id_usuario,
                'nombre' => $user->nombre,
                'correo' => $user->correo,
            ],
            'token' => $token
        ]);
    }

    // Obtener usuario autenticado
    public function user(Request $request)
    {
        return $request->user();
    }
}
