<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('patologias')) {
            return;
        }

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
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patologias');
    }
};
