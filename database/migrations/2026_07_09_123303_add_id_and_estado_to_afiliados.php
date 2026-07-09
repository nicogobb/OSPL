<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Agregar id auto-increment como PRIMARY KEY
        // La tabla no tenía PK — NRO_DOC era solo un KEY (índice regular, no unique)
        // Como no hay duplicados en NRO_DOC, también lo convertimos a UNIQUE
        DB::statement('ALTER TABLE afiliados
            ADD COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
            DROP KEY NRO_DOC,
            ADD UNIQUE KEY uq_nro_doc (NRO_DOC)
        ');

        // 2. Agregar columna ESTADO para gestión de altas/bajas
        Schema::table('afiliados', function (Blueprint $table) {
            $table->enum('ESTADO', ['ACTIVO', 'BAJA'])
                  ->default('ACTIVO')
                  ->after('PRESTACION');
            $table->index('ESTADO', 'idx_afi_estado');
        });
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
