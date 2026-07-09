<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = DB::select("SHOW INDEX FROM autorizaciones");
        $existing = collect($indexes)->pluck('Key_name')->toArray();

        Schema::table('autorizaciones', function (Blueprint $table) use ($existing) {
            if (!in_array('idx_aut_estado_id', $existing)) {
                $table->index(['ESTADO', 'ID_DOCUMENTO'], 'idx_aut_estado_id');
            }
            if (!in_array('idx_aut_nro_doc', $existing)) {
                $table->index('NRO_DOC', 'idx_aut_nro_doc');
            }
            if (!in_array('idx_aut_destino', $existing)) {
                $table->index('DESTINO', 'idx_aut_destino');
            }
            if (!in_array('idx_aut_fecha_autorizado', $existing)) {
                $table->index('FECHA_AUTORIZADO', 'idx_aut_fecha_autorizado');
            }
        });

        $intIndexes = collect(DB::select("SHOW INDEX FROM internaciones"))->pluck('Key_name')->toArray();
        Schema::table('internaciones', function (Blueprint $table) use ($intIndexes) {
            if (!in_array('idx_int_nro_doc', $intIndexes)) {
                $table->index('NRO_DOC', 'idx_int_nro_doc');
            }
        });

        $trasIndexes = collect(DB::select("SHOW INDEX FROM traslados"))->pluck('Key_name')->toArray();
        Schema::table('traslados', function (Blueprint $table) use ($trasIndexes) {
            if (!in_array('idx_tras_estado', $trasIndexes)) {
                $table->index('ESTADO', 'idx_tras_estado');
            }
        });

        $ftIndexes = collect(DB::select("SHOW INDEX FROM afiliados"))->pluck('Key_name')->toArray();
        if (!in_array('idx_ft_apellido_nombre', $ftIndexes)) {
            DB::statement('ALTER TABLE afiliados ADD FULLTEXT idx_ft_apellido_nombre (APELLIDO_NOMBRE)');
        }
    }

    public function down(): void
    {
        Schema::table('autorizaciones', function (Blueprint $table) {
            $table->dropIndex('idx_aut_estado_id');
            $table->dropIndex('idx_aut_nro_doc');
            $table->dropIndex('idx_aut_destino');
            $table->dropIndex('idx_aut_fecha_autorizado');
        });

        Schema::table('internaciones', function (Blueprint $table) {
            $table->dropIndex('idx_int_nro_doc');
        });

        Schema::table('traslados', function (Blueprint $table) {
            $table->dropIndex('idx_tras_estado');
        });

        DB::statement('ALTER TABLE afiliados DROP INDEX idx_ft_apellido_nombre');
    }
};
