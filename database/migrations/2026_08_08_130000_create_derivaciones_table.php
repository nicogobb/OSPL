<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('derivaciones')) {
            return;
        }

        Schema::create('derivaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('autorizacion_id');
            // Referencia al tenant destino en el landlord — no es FK real (otra DB), se
            // denormaliza el nombre por si el tenant se borra o cambia de nombre despues.
            $table->unsignedBigInteger('tenant_destino_id');
            $table->string('tenant_destino_nombre', 255);
            $table->text('observaciones')->nullable();
            $table->string('derivado_por', 100)->nullable();
            $table->timestamps();

            $table->index('autorizacion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('derivaciones');
    }
};
