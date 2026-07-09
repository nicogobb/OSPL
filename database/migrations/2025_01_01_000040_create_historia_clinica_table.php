<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('historia_clinica')) {
            return;
        }

        Schema::create('historia_clinica', function (Blueprint $table) {
            $table->id('ID');
            $table->string('NRO_DOC', 8)->index();
            $table->string('OBSERVACIONES', 500)->default('');
            $table->string('FECHA_CARGA', 20)->default('');
            $table->string('USER_ID', 20)->default('');
            $table->timestamps();
        });

        Schema::create('medicacion', function (Blueprint $table) {
            $table->id('ID');
            $table->string('NRO_DOC', 100)->index();
            $table->string('FECHA_ORDEN', 30)->default('');
            $table->string('LOCALIDAD', 50)->default('');
            $table->string('ESTADO', 20)->default('pendiente');
            $table->string('FECHA_CARGA', 30)->default('');
            $table->string('FECHA_AUTORIZADO', 30)->default('');
            $table->timestamps();
        });

        Schema::create('patologias', function (Blueprint $table) {
            $table->id();
            $table->string('fecha_nacimiento', 500)->default('');
            $table->string('sexo', 500)->default('');
            $table->integer('edad')->default(0);
            $table->string('localidad', 500)->default('');
            $table->string('provincia', 500)->default('');
            $table->string('fecha_cronicidad', 500)->default('');
            $table->string('patologia', 500)->default('');
            $table->string('medicamentos', 500)->default('');
            $table->string('presentacion', 500)->default('');
            $table->string('fecha_receta', 500)->default('');
            $table->timestamps();
        });

        Schema::create('internaciones', function (Blueprint $table) {
            $table->id('ID');
            $table->string('NRO_DOC', 255)->index();
            $table->string('PRESTACION', 255)->default('');
            $table->string('OBSERVACIONES', 255)->default('');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internaciones');
        Schema::dropIfExists('patologias');
        Schema::dropIfExists('medicacion');
        Schema::dropIfExists('historia_clinica');
    }
};
