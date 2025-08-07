<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Ingrediente;

class IngredienteTest extends TestCase
{
    use RefreshDatabase;

    public function test_se_puede_crear_un_ingrediente()
    {
        $response = $this->postJson('/api/ingredientes', [
            'nombre' => 'Sal',
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nombre' => 'Sal']);

        $this->assertDatabaseHas('ingredientes', ['nombre' => 'Sal']);
    }

    public function test_se_puede_listar_ingredientes()
    {
        Ingrediente::factory()->create(['nombre' => 'Pimienta']);
        Ingrediente::factory()->create(['nombre' => 'Cúrcuma']);

        $response = $this->getJson('/api/ingredientes');

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre' => 'Pimienta'])
                 ->assertJsonFragment(['nombre' => 'Cúrcuma']);
    }

    public function test_se_puede_mostrar_un_ingrediente()
    {
        $ingrediente = Ingrediente::factory()->create(['nombre' => 'Ajo']);

        $response = $this->getJson("/api/ingredientes/{$ingrediente->id_ingrediente}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre' => 'Ajo']);
    }

    public function test_se_puede_actualizar_un_ingrediente()
    {
        $ingrediente = Ingrediente::factory()->create(['nombre' => 'Cebolla']);

        $response = $this->putJson("/api/ingredientes/{$ingrediente->id_ingrediente}", [
            'nombre' => 'Cebolla morada',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre' => 'Cebolla morada']);

        $this->assertDatabaseHas('ingredientes', ['nombre' => 'Cebolla morada']);
    }

    public function test_se_puede_eliminar_un_ingrediente()
    {
        $ingrediente = Ingrediente::factory()->create(['nombre' => 'Orégano']);

        $response = $this->deleteJson("/api/ingredientes/{$ingrediente->id_ingrediente}");

        $response->assertStatus(200)
                 ->assertJson(['mensaje' => 'Ingrediente eliminado correctamente']);

        $this->assertDatabaseMissing('ingredientes', ['nombre' => 'Orégano']);
    }
}

