<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // autorizaciones (48k filas, 15MB, sin índices secundarios)
        Schema::table('autorizaciones', function (Blueprint $table) {
            // Cubre: listados paginados filtrados por estado ordenados por ID
            $table->index(['ESTADO', 'ID_DOCUMENTO'], 'idx_aut_estado_id');
            // Cubre: afiliado->autorizaciones() y búsqueda por DNI
            $table->index('NRO_DOC', 'idx_aut_nro_doc');
            // Cubre: routing de emails por destino
            $table->index('DESTINO', 'idx_aut_destino');
            // Cubre: filtro de fechas en liquidaciones (formato ISO YYYY-MM-DD, ordenable como string)
            $table->index('FECHA_AUTORIZADO', 'idx_aut_fecha_autorizado');
        });

        // internaciones (5k filas, sin índices secundarios)
        Schema::table('internaciones', function (Blueprint $table) {
            // Cubre: Internacion::where('NRO_DOC', $nro_doc) en detalle de afiliado
            $table->index('NRO_DOC', 'idx_int_nro_doc');
        });

        // traslados (1k filas, sin índices secundarios)
        Schema::table('traslados', function (Blueprint $table) {
            // Cubre: filtro por ESTADO en liquidaciones
            $table->index('ESTADO', 'idx_tras_estado');
        });

        // afiliados: índice FULLTEXT para búsqueda por nombre
        // Reemplaza el LIKE '%..%' que hace full scan sobre 7k filas
        DB::statement('ALTER TABLE afiliados ADD FULLTEXT idx_ft_apellido_nombre (APELLIDO_NOMBRE)');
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
