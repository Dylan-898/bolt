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
        Schema::create('seguimiento', function (Blueprint $table) {
            $table->integer('id_seguimiento', true);
            $table->integer('id_asignacion')->index('fk_seg_asignacion');
            $table->integer('id_usuario')->index('fk_seg_usuario');
            $table->dateTime('fecha')->useCurrent();
            $table->enum('estado_nuevo', ['registrada', 'asignada', 'en_atencion', 'cerrada', 'cancelada']);
            $table->text('comentario')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seguimiento');
    }
};
