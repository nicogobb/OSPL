<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prestaciones')) {
            return;
        }

        Schema::create('prestaciones', function (Blueprint $table) {
            $table->id('ID');
            $table->string('CODIGO', 150)->nullable();
            $table->string('DETALLE', 150)->nullable();
            $table->timestamps();
        });

        Schema::create('prestadores', function (Blueprint $table) {
            $table->id('ID');
            $table->string('NOMBRE', 100)->default('');
            $table->string('DIRECCION', 100)->default('');
            $table->string('LOCALIDAD', 100)->default('');
            $table->string('TELEFONO', 100)->default('');
            $table->timestamps();
        });

        Schema::create('profesionales', function (Blueprint $table) {
            $table->id('ID');
            $table->string('NOMBRE', 255)->default('');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profesionales');
        Schema::dropIfExists('prestadores');
        Schema::dropIfExists('prestaciones');
    }
};
