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
            // Se completan al sincronizar contra MercadoPago (ver MercadoPagoService::sincronizarEstado).
            $table->timestamp('fecha_inicio')->nullable();
            $table->date('proximo_vencimiento')->nullable();
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['fecha_inicio', 'proximo_vencimiento']);
        });
    }
};
