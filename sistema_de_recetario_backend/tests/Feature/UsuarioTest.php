<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Usuario;
use App\Models\Role;
use App\Models\Estado;
use Illuminate\Support\Facades\Hash;

class UsuarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_un_usuario()
    {
        $rol = Role::factory()->create();
        $estado = Estado::factory()->create();

        $response = $this->postJson('/api/usuarios', [
            'nombre' => 'Juan Pérez',
            'correo' => 'juan@example.com',
            'contrasena' => 'secreto123',
            'id_rol' => $rol->id_rol,
            'id_estado' => $estado->id_estado,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['correo' => 'juan@example.com']);

        $this->assertDatabaseHas('usuarios', ['correo' => 'juan@example.com']);
    }

    public function test_puede_listar_usuarios()
    {
        Usuario::factory()->count(3)->create();

        $response = $this->getJson('/api/usuarios');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    public function test_puede_ver_un_usuario()
    {
        $usuario = Usuario::factory()->create();

        $response = $this->getJson("/api/usuarios/{$usuario->id_usuario}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['correo' => $usuario->correo]);
    }

    public function test_puede_actualizar_un_usuario()
    {
        $usuario = Usuario::factory()->create();
        $nuevoRol = Role::factory()->create();
        $nuevoEstado = Estado::factory()->create();

        $response = $this->putJson("/api/usuarios/{$usuario->id_usuario}", [
            'nombre' => 'Nuevo Nombre',
            'correo' => 'nuevo@example.com',
            'id_rol' => $nuevoRol->id_rol,
            'id_estado' => $nuevoEstado->id_estado,
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['correo' => 'nuevo@example.com']);

        $this->assertDatabaseHas('usuarios', ['correo' => 'nuevo@example.com']);
    }

    public function test_puede_actualizar_la_contrasena()
    {
        $usuario = Usuario::factory()->create([
            'contrasena' => 'vieja123'
        ]);

        $response = $this->putJson("/api/usuarios/{$usuario->id_usuario}/contrasena", [
            'contrasena' => 'nueva456'
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['mensaje' => 'Contraseña actualizada correctamente']);
        
        $usuario->refresh();
        $this->assertTrue(Hash::check('nueva456', $usuario->contrasena));
    }

    public function test_puede_eliminar_un_usuario()
    {
        $usuario = Usuario::factory()->create();

        $response = $this->deleteJson("/api/usuarios/{$usuario->id_usuario}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['mensaje' => 'Usuario eliminado correctamente']);

        $this->assertDatabaseMissing('usuarios', ['id_usuario' => $usuario->id_usuario]);
    }
}
