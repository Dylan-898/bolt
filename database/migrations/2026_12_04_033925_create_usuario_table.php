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
        Schema::create('usuario', function (Blueprint $table) {
            $table->integer('id_usuario', true);
            $table->integer('id_rol')->index('fk_usuario_rol');
            $table->string('nombre', 80);
            $table->string('apellido', 80);
            $table->string('documento', 20)->unique('documento');
            $table->string('correo', 120)->unique('correo');
            $table->string('telefono', 20)->nullable();
            $table->string('contrasena');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->string('turno', 30)->nullable();
            $table->boolean('es_tecnica')->default(false);
            $table->string('ficha', 20)->nullable();
            $table->string('jornada', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
