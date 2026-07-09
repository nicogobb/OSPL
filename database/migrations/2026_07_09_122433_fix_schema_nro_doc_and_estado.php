<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Normalizar ESTADO a mayúsculas consistentes
        // Hay 1 fila con 'autorizada' (minúscula) que rompe los badges del sistema
        DB::table('autorizaciones')
            ->where('ESTADO', 'autorizada')
            ->update(['ESTADO' => 'AUTORIZADA']);

        // 2. Normalizar NRO_DOC a varchar(11) en todas las tablas
        // varchar(8) es demasiado corto (algunos DNI tienen 8 dígitos + el campo se usa como CUIL en algunos casos)
        // varchar(255/100) es innecesariamente grande
        // Ampliar es seguro (no hay pérdida de datos)
        Schema::table('autorizaciones', function (Blueprint $table) {
            $table->string('NRO_DOC', 11)->change();
        });
        Schema::table('traslados', function (Blueprint $table) {
            $table->string('NRO_DOC', 11)->change();
        });
        Schema::table('historia_clinica', function (Blueprint $table) {
            $table->string('NRO_DOC', 11)->change();
        });
        Schema::table('internaciones', function (Blueprint $table) {
            $table->string('NRO_DOC', 11)->change();
        });
        Schema::table('medicacion', function (Blueprint $table) {
            $table->string('NRO_DOC', 11)->change();
        });
    }

    public function down(): void
    {
        // Revertir ESTADO (solo si la fila sigue existiendo)
        DB::table('autorizaciones')
            ->where('ESTADO', 'AUTORIZADA')
            ->update(['ESTADO' => 'autorizada']);

        // Revertir NRO_DOC — no revertimos el ancho porque reducir puede truncar datos
        // down() intencional: no-op en los varchar para evitar pérdida de datos
    }
};
