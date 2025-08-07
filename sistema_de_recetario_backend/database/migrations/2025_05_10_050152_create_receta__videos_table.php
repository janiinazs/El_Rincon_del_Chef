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
        Schema::create('receta__videos', function (Blueprint $table) {
            $table->id('id_video');
            $table->foreignId('id_receta')->constrained('recetas', 'id_receta');
            $table->text('url_video');
            $table->text('descripcion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receta__videos');
    }
};
