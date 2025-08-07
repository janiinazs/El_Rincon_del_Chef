<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggleFollow(Usuario $usuario)
    {
        $authUsuario = auth()->user();

        if ($authUsuario->id_usuario === $usuario->id_usuario) {
            return response()->json(['error' => 'No puedes seguirte a ti mismo'], 400);
        }

        if ($authUsuario->siguiendo()->where('usuarios.id_usuario', $usuario->id_usuario)->exists()) {
            $authUsuario->siguiendo()->detach($usuario->id_usuario);
            $message = 'Has dejado de seguir a ' . $usuario->nombre;
        } else {
            $authUsuario->siguiendo()->attach($usuario->id_usuario);
            $message = 'Ahora sigues a ' . $usuario->nombre;
        }

        return response()->json(['message' => $message]);
    }

    public function seguidores($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        $seguidores = $usuario->seguidores()->get(); // ← uso correcto
        return response()->json($seguidores);
    }

    public function siguiendo($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        $siguiendo = $usuario->siguiendo()->get(); // ← uso correcto
        return response()->json($siguiendo);
    }
}
