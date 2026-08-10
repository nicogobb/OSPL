<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->create('landing_visits', function (Blueprint $table) {
            $table->id();
            // Si la visita trae ?p={id} (el link que mandamos en los mails de prospección) y ese
            // id existe en prospectos, queda asociada acá — así se puede ver si un envío generó
            // visitas reales. Nullable porque la mayoría del tráfico a la landing no viene de ahí.
            $table->foreignId('prospecto_id')->nullable()->constrained('prospectos')->nullOnDelete();
            $table->string('path')->default('/');
            $table->string('ip', 45)->nullable();
            $table->string('referer')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->dropIfExists('landing_visits');
    }
};
