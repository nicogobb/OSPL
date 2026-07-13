<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('padron_historico')) {
            return;
        }

        Schema::create('padron_historico', function (Blueprint $table) {
            $table->id();
            $table->string('PERIODO', 6); // "AAAAMM"
            $table->string('NRO_DOC', 20)->index();
            $table->string('NOMBRE', 255)->default('');
            $table->string('PRESTADOR', 255)->default('');
            $table->unique(['PERIODO', 'NRO_DOC']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('padron_historico');
    }
};
