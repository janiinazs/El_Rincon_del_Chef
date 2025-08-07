<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('recetas', function (Blueprint $table) {
    $table->id('id_receta');
    $table->string('titulo', 100);
    $table->string('descripcion', 500)->nullable(); // corregido
    $table->string('imagen')->nullable();           // NUEVA columna para la imagen
    $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recetas');
    }
};
