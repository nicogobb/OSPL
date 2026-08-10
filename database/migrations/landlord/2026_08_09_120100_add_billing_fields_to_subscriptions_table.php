<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->table('subscriptions', function (Blueprint $table) {
            // Datos del cliente necesarios para emitir la Factura C — se cargan una vez al dar
            // de alta la suscripción y se reutilizan en cada cobro mensual automático.
            $table->string('payer_email');
            $table->string('cliente_cuit', 11)->nullable();
            $table->string('cliente_razon_social');
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['payer_email', 'cliente_cuit', 'cliente_razon_social']);
        });
    }
};
