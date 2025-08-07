<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store(Request $request, Usuario $user)
{
    $this->authorize('update', $user);

    $data = $request->validate([
        'image' => 'required|image|max:4096',
        'caption' => 'nullable|string|max:255',
    ]);

    $path = $request->file('image')->store('posts', 'public');

    $user->posts()->create([
        'image_path' => $path,
        'caption' => $data['caption'] ?? null,
    ]);

    return redirect()->route('perfil.show', $user)->with('success', 'Foto subida correctamente');
}

}
