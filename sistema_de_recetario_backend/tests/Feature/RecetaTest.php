<?php

namespace Tests\Feature;

use App\Models\Receta;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecetaTest extends TestCase
{
    use RefreshDatabase;

    public function test_listar_recetas()
    {
        $usuario = Usuario::factory()->create();
        Receta::factory()->count(3)->create(['id_usuario' => $usuario->id_usuario]);

        $response = $this->getJson('/api/recetas');

        $response->assertStatus(200)->assertJsonCount(3);
    }

    public function test_crear_receta()
    {
        $usuario = Usuario::factory()->create();

        $data = [
            'titulo' => 'Receta Test',
            'descripcion' => 'Descripción de prueba',
        ];

        // Autenticar usuario
        $this->actingAs($usuario, 'api');

        $response = $this->postJson('/api/recetas', $data);

        $response->assertStatus(201)
            ->assertJsonFragment(['titulo' => 'Receta Test']);
    }

    // Más tests para show, update, delete...
}
