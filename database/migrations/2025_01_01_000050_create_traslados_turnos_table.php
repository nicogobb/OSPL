<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('traslados')) {
            return;
        }

        Schema::create('traslados', function (Blueprint $table) {
            $table->id('ID');
            $table->integer('tamanio')->default(0);
            $table->string('tipo', 150)->default('');
            $table->string('nombre_archivo', 255)->default('');
            $table->string('EMPRESA_SOLICITANTE', 50)->default('');
            $table->string('SOLICITANTE', 50)->default('');
            $table->string('OBRA_SOCIAL', 50)->default('');
            $table->string('APEYNOM', 100)->default('');
            $table->string('NRO_DOC', 8)->index();
            $table->string('PISO', 50)->default('');
            $table->string('HABITACION', 50)->default('');
            $table->string('CAMA', 50)->default('');
            $table->string('TIPO_AMBULANCIA', 50)->default('');
            $table->string('MOTIVO_TRASLADO', 100)->default('');
            $table->string('DIAGNOSTICO', 500)->default('');
            $table->string('CON_ESPERA', 2)->default('');
            $table->string('CON_RETORNO', 2)->default('');
            $table->string('CAMILLA', 20)->default('');
            $table->string('DESDE', 50)->default('');
            $table->string('DESDE_LOCALIDAD', 50)->default('');
            $table->string('HASTA', 50)->default('');
            $table->string('HASTA_LOCALIDAD', 50)->default('');
            $table->string('FECHA_TRASLADO', 50)->default('');
            $table->string('HORA_DESTINO', 50)->default('');
            $table->string('MEDICO_SOLICITANTE', 50)->default('');
            $table->string('MEDICO_RECEPTOR', 50)->default('');
            $table->string('OBSERVACIONES', 1000)->default('');
            $table->string('FECHA_ORDEN', 20)->default('');
            $table->string('USER_ID', 20)->default('');
            $table->string('USERNAME', 20)->default('');
            $table->string('ESTADO', 25)->default('pendiente')->index();
            $table->string('FECHA_AUTORIZADO', 20)->default('');
            $table->string('AUDITOR', 50)->default('');
            $table->string('INICIALES', 5)->default('');
            $table->string('ESPECIFICAR_AMB', 100)->default('');
            $table->string('MOTIVO_RECHAZO', 1000)->default('');
            $table->timestamps();
        });

        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->string('nro_doc', 100)->index();
            $table->string('practica', 255)->default('');
            $table->string('profesional', 255)->default('');
            $table->string('dia', 100)->default('');
            $table->string('hora', 100)->default('');
            $table->string('username', 25)->default('');
            $table->string('user_id', 20)->default('');
            $table->string('descripcion', 255)->default('');
            $table->string('email', 255)->default('');
            $table->string('ESTADO', 20)->default('pendiente');
            $table->string('FECHA_CARGA', 30)->default('');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos');
        Schema::dropIfExists('traslados');
    }
};
