<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('mercadopago_preapproval_id')->nullable()->unique();
            $table->decimal('monto', 12, 2);
            $table->enum('status', ['pendiente', 'activa', 'pausada', 'cancelada'])->default('pendiente');
            $table->text('checkout_url')->nullable();
            $table->timestamps();

            // Un tenant tiene a lo sumo una suscripción vigente a la vez
            $table->unique('tenant_id');
        });

        Schema::connection('landlord')->create('subscription_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            // Denormalizado a propósito para no tener que joinear subscriptions en los listados del panel
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('mercadopago_payment_id')->unique();
            $table->decimal('monto', 12, 2);
            $table->enum('status', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->string('tusfacturas_comprobante_id')->nullable();
            $table->text('tusfacturas_pdf_url')->nullable();
            $table->timestamp('pagado_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->dropIfExists('subscription_payments');
        Schema::connection('landlord')->dropIfExists('subscriptions');
    }
};
