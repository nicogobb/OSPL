<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        DB::connection('landlord')->statement('
            ALTER TABLE prospectos
            ADD COLUMN seguimiento_enviado_at TIMESTAMP NULL DEFAULT NULL AFTER contactado_at
        ');
    }

    public function down(): void
    {
        DB::connection('landlord')->statement('
            ALTER TABLE prospectos DROP COLUMN seguimiento_enviado_at
        ');
    }
};
