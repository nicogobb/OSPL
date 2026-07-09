<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('aut_urgentes')) {
            return;
        }

        Schema::create('aut_urgentes', function (Blueprint $table) {
            $table->id('ID_DOCUMENTO');
            $table->string('TITULO', 150)->nullable();
            $table->mediumText('DESCRIPCION')->nullable();
            $table->string('NRO_DOC', 8)->index();
            $table->string('APELLIDO_NOMBRE', 255)->nullable();
            $table->string('FECHA_CARGA', 30)->default('');
            $table->string('FECHA_ORDEN', 20)->default('');
            $table->string('FECHA_VENCIMIENTO', 50)->default('');
            $table->string('TIPO_GESTION', 50)->default('');
            $table->string('FECHA_AUTORIZADO', 20)->default('');
            $table->string('AUDITOR', 50)->default('');
            $table->string('INICIALES', 5)->default('');
            $table->string('ESTADO', 20)->default('pendiente')->index();
            $table->string('USER_ID', 50)->default('');
            $table->string('USERNAME', 50)->default('');
            $table->string('ORIGEN', 100)->default('');
            $table->string('DESTINO', 30)->default('');
            $table->string('PRESTADOR', 50)->default('');
            $table->string('IMPRESO', 2)->default('');
            $table->string('DIAGNOSTICO', 100)->default('');
            $table->string('PROFESIONAL', 100)->default('');
            $table->string('MOTIVO_RECHAZO', 500)->default('');
            $table->string('USER_RECHAZO', 50)->default('');
            $table->string('ESPECIFICACION', 1000)->default('');
            $table->string('ESPECIFICACION_PREST', 1000)->default('');
            $table->string('OBSERVACIONES', 1000)->default('');
            $table->string('URGENTE', 2)->default('SI');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aut_urgentes');
    }
};
