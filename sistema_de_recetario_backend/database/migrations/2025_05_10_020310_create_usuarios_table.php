<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre', 50);
            $table->string('correo', 50)->unique();
            $table->string('contrasena', 255); // corregido: sin ñ
            $table->foreignId('id_rol')->constrained('roles', 'id_rol');
            $table->foreignId('id_estado')->constrained('estados', 'id_estado');
            $table->timestamps();
            $table->string('profile_photo')->nullable();
            $table->text('bio')->nullable();
        });

        // ✅ Insertar el usuario automáticamente
        DB::table('usuarios')->insert([
            'nombre' => 'Janina Zambrano',
            'correo' => 'chefjanina@gmail.com',
            'contrasena' => Hash::make('chefjanina'),  // siempre hasheada
            'id_rol' => 1,
            'id_estado' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
