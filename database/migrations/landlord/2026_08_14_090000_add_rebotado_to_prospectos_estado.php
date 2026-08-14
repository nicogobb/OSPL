<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        DB::connection('landlord')->statement("
            ALTER TABLE prospectos
            MODIFY COLUMN estado ENUM('sin_contactar', 'contactado', 'en_conversacion', 'rebotado', 'descartado', 'convertido')
            NOT NULL DEFAULT 'sin_contactar'
        ");
    }

    public function down(): void
    {
        DB::connection('landlord')->statement("
            ALTER TABLE prospectos
            MODIFY COLUMN estado ENUM('sin_contactar', 'contactado', 'en_conversacion', 'descartado', 'convertido')
            NOT NULL DEFAULT 'sin_contactar'
        ");
    }
};
