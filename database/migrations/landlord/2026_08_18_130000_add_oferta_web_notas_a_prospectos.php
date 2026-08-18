<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected $connection = 'landlord';

    // `notas` es el timeline de SaludAR — separado a pedido del usuario en vez de compartirlo con
    // tag `[oferta-web]`: son dos campañas de negocio distintas y el historial de una no debería
    // vivir mezclado en el mismo texto libre que el de la otra.
    public function up(): void
    {
        DB::connection('landlord')->statement('
            ALTER TABLE prospectos
            ADD COLUMN oferta_web_notas TEXT NULL AFTER oferta_web_contactado_at
        ');
    }

    public function down(): void
    {
        DB::connection('landlord')->statement('
            ALTER TABLE prospectos DROP COLUMN oferta_web_notas
        ');
    }
};
