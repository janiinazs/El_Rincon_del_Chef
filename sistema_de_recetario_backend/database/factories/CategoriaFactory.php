<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->word(),
            'subcategoria' => null, // Puedes asignar esto manualmente luego si necesitas relaciones.
        ];
    }

    /**
     * Opcional: define una subcategoría asociada aleatoriamente.
     */
    public function withSubcategoria()
    {
        return $this->state(function () {
            return [
                'subcategoria' => Categoria::factory(),
            ];
        });
    }
}

