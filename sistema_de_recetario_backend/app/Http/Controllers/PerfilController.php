<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function show(Usuario $usuario)
    {
    $isFollowing = false;

    if(auth()->check()) {
        $isFollowing = auth()->usuario()->following()->where('followed_id', $usuario->id)->exists();
    }

    $posts = $usuario->posts()->latest()->get();

    return view('perfil.show', compact('usuario', 'posts', 'isFollowing'));
    }

    public function edit(Usuario $user)
{
    $this->authorize('update', $user); // Asegúrate de definir política de autorización
    return view('perfil.edit', compact('user'));
}

public function update(Request $request, Usuario $user)
{
    $this->authorize('update', $user);

    $data = $request->validate([
        'name' => 'required|string|max:255',
        'bio' => 'nullable|string|max:500',
        'profile_photo' => 'nullable|image|max:2048'
    ]);

    if ($request->hasFile('profile_photo')) {
        $path = $request->file('profile_photo')->store('profiles', 'public');
        $data['profile_photo'] = $path;
    }

    $user->update($data);

    return redirect()->route('perfil.show', $user)->with('success', 'Perfil actualizado');
}

}
