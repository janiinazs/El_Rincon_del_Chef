<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Role;
use App\Models\Estado;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Usuario>
 */
class UsuarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->name,
            'correo' => $this->faker->unique()->safeEmail,
            'contraseña' => 'password123', // Puedes usar Hash::make si deseas
            'id_rol' => Role::factory(),
            'id_estado' => Estado::factory(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

