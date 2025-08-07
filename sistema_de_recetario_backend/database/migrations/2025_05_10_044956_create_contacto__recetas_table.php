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
        Schema::create('contacto__recetas', function (Blueprint $table) {
            $table->id('id_contacto');
            $table->foreignId('id_receta')->constrained('recetas', 'id_receta');
            $table->string('nombre_contacto');
            $table->string('correo_contacto');
            $table->text('mensaje');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacto__recetas');
    }
};
