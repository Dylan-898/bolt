<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** CU-21: la novedad guarda la solución aplicada y cuándo se cerró. */
    public function up(): void
    {
        Schema::table('novedad_ambiente', function (Blueprint $table) {
            $table->text('solucion')->nullable()->after('estado');
            $table->dateTime('fecha_cierre')->nullable()->after('solucion');
        });
    }

    public function down(): void
    {
        Schema::table('novedad_ambiente', function (Blueprint $table) {
            $table->dropColumn(['solucion', 'fecha_cierre']);
        });
    }
};
