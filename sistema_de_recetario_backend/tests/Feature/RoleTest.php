<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Role;
use PHPUnit\Framework\Attributes\Test;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_crear_un_rol()
    {
        $response = $this->postJson('/api/roles', [
            'nombre_rol' => 'Moderador',
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nombre_rol' => 'Moderador']);
        
        $this->assertDatabaseHas('roles', ['nombre_rol' => 'Moderador']);
    }

    #[Test]
    public function puede_listar_roles()
    {
        Role::factory()->create(['nombre_rol' => 'Administrador']);
        Role::factory()->create(['nombre_rol' => 'Chef']);

        $response = $this->getJson('/api/roles');

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre_rol' => 'Administrador'])
                 ->assertJsonFragment(['nombre_rol' => 'Chef']);
    }

    #[Test]
    public function puede_ver_un_rol()
    {
        $rol = Role::factory()->create(['nombre_rol' => 'Usuario']);

        $response = $this->getJson("/api/roles/{$rol->id_rol}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre_rol' => 'Usuario']);
    }

    #[Test]
    public function puede_actualizar_un_rol()
    {
        $rol = Role::factory()->create(['nombre_rol' => 'Consulta']);

        $response = $this->putJson("/api/roles/{$rol->id_rol}", [
            'nombre_rol' => 'Consulta Actualizada',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre_rol' => 'Consulta Actualizada']);

        $this->assertDatabaseHas('roles', ['nombre_rol' => 'Consulta Actualizada']);
    }

    #[Test]
    public function puede_eliminar_un_rol()
    {
        $rol = Role::factory()->create(['nombre_rol' => 'Eliminar']);

        $response = $this->deleteJson("/api/roles/{$rol->id_rol}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['mensaje' => 'Rol eliminado correctamente']);

        $this->assertDatabaseMissing('roles', ['id_rol' => $rol->id_rol]);
    }
}
