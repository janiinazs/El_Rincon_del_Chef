<?php

namespace Database\Factories;

use App\Models\Estado;
use Illuminate\Database\Eloquent\Factories\Factory;

class EstadoFactory extends Factory
{
    protected $model = Estado::class;

    public function definition(): array
    {
        return [
            'nombre_estado' => $this->faker->randomElement([
                'Disponible',
                'En revisión',
                'Suspendido',
                'Eliminado',
                'Activo',
                'En proceso',
                'Otro',
            ]),
        ];
    }
}
