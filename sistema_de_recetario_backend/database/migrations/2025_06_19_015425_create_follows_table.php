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
        Schema::create('follows', function (Blueprint $table) {
            $table->id();

            // Claves foráneas corregidas
            $table->foreignId('seguidor_id')
                ->constrained('usuarios', 'id_usuario')
                ->onDelete('cascade');

            $table->foreignId('siguiendo_id')
                ->constrained('usuarios', 'id_usuario')
                ->onDelete('cascade');

            $table->timestamps();

            // Evita duplicados de relaciones
            $table->unique(['seguidor_id', 'siguiendo_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
