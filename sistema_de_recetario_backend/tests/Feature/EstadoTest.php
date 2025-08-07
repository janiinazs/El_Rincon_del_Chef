<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Estado;

class EstadoTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_un_estado(): void
    {
        $response = $this->postJson('/api/estados', [
            'nombre_estado' => 'Disponible',
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nombre_estado' => 'Disponible']);

        $this->assertDatabaseHas('estados', ['nombre_estado' => 'Disponible']);
    }

    public function test_puede_listar_estados(): void
    {
        Estado::factory()->create(['nombre_estado' => 'Activo']);
        Estado::factory()->create(['nombre_estado' => 'Suspendido']);

        $response = $this->getJson('/api/estados');

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre_estado' => 'Activo'])
                 ->assertJsonFragment(['nombre_estado' => 'Suspendido']);
    }

    public function test_puede_ver_un_estado(): void
    {
        $estado = Estado::factory()->create(['nombre_estado' => 'En proceso']);

        $response = $this->getJson("/api/estados/{$estado->id_estado}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre_estado' => 'En proceso']);
    }

    public function test_puede_actualizar_un_estado(): void
    {
        $estado = Estado::factory()->create(['nombre_estado' => 'Otro']);

        $response = $this->putJson("/api/estados/{$estado->id_estado}", [
            'nombre_estado' => 'Eliminado',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre_estado' => 'Eliminado']);

        $this->assertDatabaseHas('estados', ['nombre_estado' => 'Eliminado']);
    }

    public function test_puede_eliminar_un_estado(): void
    {
        $estado = Estado::factory()->create(['nombre_estado' => 'Temporal']);

        $response = $this->deleteJson("/api/estados/{$estado->id_estado}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['mensaje' => 'Estado eliminado correctamente']);

        $this->assertDatabaseMissing('estados', ['id_estado' => $estado->id_estado]);
    }
}
