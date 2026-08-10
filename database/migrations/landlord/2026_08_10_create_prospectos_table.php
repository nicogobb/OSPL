<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->create('prospectos', function (Blueprint $table) {
            $table->id();
            // Identificador en la fuente de origen (ej. "RNAS-1508", "INAES-123-CORDOBA") —
            // permite reimportar sin duplicar ni pisar el seguimiento manual. Prefijado por
            // fuente porque los códigos no son únicos entre registros distintos (RNAS/INAES/etc).
            $table->string('fuente_id')->unique();
            $table->string('fuente')->default('RNAS-SSSalud');
            $table->string('nombre');
            $table->string('provincia')->nullable();
            $table->string('localidad')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->string('web')->nullable();
            // A/B/C — prioridad calculada por la herramienta de research (ver
            // ~/Desktop/prospeccion-obras-sociales) según señales de sitio desactualizado/ausente.
            $table->string('prioridad', 1)->default('C');
            $table->text('motivo')->nullable();
            $table->enum('estado', ['sin_contactar', 'contactado', 'en_conversacion', 'descartado', 'convertido'])
                ->default('sin_contactar');
            $table->text('notas')->nullable();
            $table->timestamp('contactado_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->dropIfExists('prospectos');
    }
};
