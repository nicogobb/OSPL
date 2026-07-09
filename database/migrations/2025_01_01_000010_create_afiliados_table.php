<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('afiliados')) {
            return;
        }

        Schema::create('afiliados', function (Blueprint $table) {
            $table->id();
            $table->string('SEXO', 8)->nullable();
            $table->string('NRO_DOC', 11)->nullable()->index();
            $table->string('APELLIDO_NOMBRE', 255)->nullable();
            $table->string('CUIL', 11)->nullable();
            $table->string('CUIL_TITULAR', 11)->nullable()->index();
            $table->string('PARENTESCO', 20)->nullable();
            $table->string('DEPARTAMENTO', 50)->nullable();
            $table->string('DOMICILIO', 100)->nullable();
            $table->string('TELEFONO', 30)->nullable();
            $table->string('CELULAR', 30)->nullable();
            $table->string('CELULAR2', 30)->nullable();
            $table->string('TS_BEGIN', 10)->nullable();
            $table->string('FECHA_NACIMIENTO', 10)->nullable();
            $table->string('FECHA_EDICION', 30)->nullable();
            $table->string('EMAIL', 100)->default('');
            $table->string('ESTADO_CIVIL', 30)->default('');
            $table->string('NACIONALIDAD', 30)->default('');
            $table->string('PROVINCIA', 40)->default('');
            $table->string('FECHA_ALTA', 20)->default('');
            $table->string('PRESTACION', 30)->default('');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('afiliados');
    }
};
