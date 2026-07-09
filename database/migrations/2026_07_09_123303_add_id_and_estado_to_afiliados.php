<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // En OSPL (legacy): la tabla no tenía PK ni id, NRO_DOC era KEY regular.
        // En tenants nuevos: create_afiliados_table ya incluye id y el índice
        // se llama 'afiliados_nro_doc_index' (convención Laravel).
        if (!Schema::hasColumn('afiliados', 'id')) {
            DB::statement('ALTER TABLE afiliados
                ADD COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
                DROP KEY NRO_DOC,
                ADD UNIQUE KEY uq_nro_doc (NRO_DOC)
            ');
        } else {
            // Fresh tenant: convertir el índice regular a unique si todavía no lo es
            try {
                DB::statement('ALTER TABLE afiliados
                    DROP INDEX afiliados_nro_doc_index,
                    ADD UNIQUE KEY uq_nro_doc (NRO_DOC)
                ');
            } catch (\Throwable) {
                // Ya es unique o el índice tiene otro nombre — sin acción
            }
        }

        if (!Schema::hasColumn('afiliados', 'ESTADO')) {
            Schema::table('afiliados', function (Blueprint $table) {
                $table->enum('ESTADO', ['ACTIVO', 'BAJA'])
                      ->default('ACTIVO')
                      ->after('PRESTACION');
                $table->index('ESTADO', 'idx_afi_estado');
            });
        }
    }

    public function down(): void
    {
        Schema::table('afiliados', function (Blueprint $table) {
            $table->dropIndex('idx_afi_estado');
            $table->dropColumn('ESTADO');
        });

        DB::statement('ALTER TABLE afiliados
            DROP PRIMARY KEY,
            DROP COLUMN id,
            DROP KEY uq_nro_doc,
            ADD KEY NRO_DOC (NRO_DOC)
        ');
    }
};
