<?php

namespace Tests\Feature;

use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function puede_listar_categorias()
    {
        Categoria::factory()->count(3)->create();

        $response = $this->getJson('/api/categorias');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    /** @test */
    public function puede_crear_una_categoria()
    {
        $data = ['nombre' => 'Categoria de prueba'];

        $response = $this->postJson('/api/categorias', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment($data);

        $this->assertDatabaseHas('categorias', $data);
    }

    /** @test */
    public function puede_mostrar_una_categoria()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->getJson("/api/categorias/{$categoria->id_categoria}");

        $response->assertStatus(200)
                 ->assertJsonFragment([
                    'nombre' => $categoria->nombre,
                 ]);
    }

    /** @test */
    public function puede_actualizar_una_categoria()
    {
        $categoria = Categoria::factory()->create();

        $data = ['nombre' => 'Categoria actualizada'];

        $response = $this->putJson("/api/categorias/{$categoria->id_categoria}", $data);

        $response->assertStatus(200)
                 ->assertJsonFragment($data);

        $this->assertDatabaseHas('categorias', $data);
    }

    /** @test */
    public function puede_eliminar_una_categoria()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->deleteJson("/api/categorias/{$categoria->id_categoria}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['mensaje' => 'Categoría eliminada correctamente']);

        $this->assertDatabaseMissing('categorias', ['id_categoria' => $categoria->id_categoria]);
    }
}
