<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('estados', function (Blueprint $table) {
            $table->id('id_estado');
            $table->string('nombre_estado', 50)->unique();
        });

        // Insertar los estados por defecto: Activo (1) e Inactivo (0)
        DB::table('estados')->insert([
            ['id_estado' => 1, 'nombre_estado' => 'Activo'],
            ['id_estado' => 0, 'nombre_estado' => 'Inactivo'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estados');
    }
};
