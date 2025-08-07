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
Schema::create('receta_pasos', function (Blueprint $table) {
    $table->id('id_paso');
    $table->foreignId('id_receta')->constrained('recetas', 'id_receta')->onDelete('cascade');
    $table->integer('numero_orden');
    $table->text('descripcion');
    $table->string('imagen')->nullable(); // Agregar si vas a subir imagen por paso
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receta__pasos');
    }
};
