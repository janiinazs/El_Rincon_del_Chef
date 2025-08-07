<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ingrediente;

class IngredienteSeeder extends Seeder
{
    public function run(): void
    {
        $ingredientes = [
            'Harina', 'Huevos', 'Azúcar', 'Sal', 'Leche', 'Agua', 'Aceite',
            'Mantequilla', 'Queso', 'Pollo', 'Carne molida', 'Tomate', 'Cebolla',
            'Ajo', 'Pimiento', 'Perejil', 'Pan rallado', 'Vainilla', 'Chocolate',
            'Banano', 'Papa', 'Yuca', 'Camarón', 'Maíz', 'Fréjol'
        ];

        foreach ($ingredientes as $nombre) {
            Ingrediente::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
