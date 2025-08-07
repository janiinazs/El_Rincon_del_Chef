<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Receta;
use App\Models\Usuario;

class RecetaFactory extends Factory
{
    protected $model = Receta::class;

    public function definition()
    {
        return [
            'titulo' => $this->faker->sentence(3),  // título con 3 palabras
            'descripcion' => $this->faker->paragraph(),  // descripción tipo párrafo
            'id_usuario' => Usuario::factory(),  // Relación con un usuario creado automáticamente
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
