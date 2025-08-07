<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Categoria;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario demo si no existe
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password')
            ]
        );

        // Crear 5 categorías sin subcategorías
        Categoria::factory()->count(5)->create();

        // Crear 3 subcategorías ligadas a las 5 anteriores
        Categoria::factory()->count(3)->create()->each(function ($subcategoria) {
            $subcategoria->subcategoria = rand(1, 5); // id de una categoría existente
            $subcategoria->save();
        });

        // Ejecutar seeder de ingredientes predeterminados
        $this->call([
            IngredienteSeeder::class,
        ]);
    }
}
