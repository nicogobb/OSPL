<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected $connection = 'landlord';

    // Tracking separado de la oferta de diseño web (nicogobb, ver CLAUDE.md) sobre los mismos
    // prospectos de SaludAR: reusa la tabla porque es la misma base de contactos, pero necesita su
    // propio estado — un prospecto puede estar "contactado" para SaludAR sin haber recibido nunca
    // este otro mail, y viceversa. Mismo set de estados que `estado` (Prospecto::ESTADOS) para no
    // reinventar el vocabulario, default 'sin_contactar' aunque solo aplica de verdad a quienes no
    // tienen `web` cargada (el resto simplemente nunca entra en la selección del comando de envío).
    public function up(): void
    {
        DB::connection('landlord')->statement("
            ALTER TABLE prospectos
            ADD COLUMN oferta_web_estado ENUM('sin_contactar', 'contactado', 'en_conversacion', 'rebotado', 'descartado', 'convertido')
                NOT NULL DEFAULT 'sin_contactar' AFTER estado,
            ADD COLUMN oferta_web_contactado_at TIMESTAMP NULL DEFAULT NULL AFTER seguimiento_enviado_at
        ");
    }

    public function down(): void
    {
        DB::connection('landlord')->statement('
            ALTER TABLE prospectos DROP COLUMN oferta_web_estado, DROP COLUMN oferta_web_contactado_at
        ');
    }
};
