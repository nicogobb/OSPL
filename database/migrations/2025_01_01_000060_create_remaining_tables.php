<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('salud_evolucion')) {
            return;
        }

        Schema::create('salud_evolucion', function (Blueprint $table) {
            $table->id('id_documento');
            $table->string('titulo', 150)->nullable();
            $table->string('descripcion', 10000)->nullable();
            $table->string('NRO_DOC', 8)->index();
            $table->string('USER_ID', 20)->default('');
            $table->string('FECHA_CARGA', 30)->default('');
            $table->timestamps();
        });

        Schema::create('cartilla', function (Blueprint $table) {
            $table->id('ID');
            $table->string('TIPO', 255)->default('');
            $table->string('NOMBRE', 255)->default('');
            $table->string('PROFESIONALES', 255)->default('');
            $table->string('CANTIDAD', 255)->default('');
            $table->string('ESPECIALIDAD', 255)->default('');
            $table->string('DOMICILIO', 255)->default('');
            $table->string('TELEFONO', 255)->default('');
            $table->string('EMAIL', 255)->default('');
            $table->string('PROVINCIA', 255)->default('');
            $table->string('LOCALIDAD', 255)->default('');
            $table->string('RADIOLOGIA', 2)->default('');
            $table->string('ECOGRAFIA', 2)->default('');
            $table->string('TOMOGRAFIA', 2)->default('');
            $table->string('RES_MAGNETICA', 2)->default('');
            $table->string('LABORATORIOS', 2)->default('');
            $table->string('MED_NUCLEAR', 2)->default('');
            $table->string('CARDIOVASCULARES', 2)->default('');
            $table->string('NEUROLOGICOS', 2)->default('');
            $table->string('ER_MEDICAS', 2)->default('');
            $table->string('ER_ODONTO', 2)->default('');
            $table->string('INT_2', 2)->default('');
            $table->string('INT_3', 2)->default('');
            $table->string('INT_2_NEO', 2)->default('');
            $table->string('INT_3_NEO', 2)->default('');
            $table->timestamps();
        });

        Schema::create('alta_prestadores', function (Blueprint $table) {
            $table->id('ID');
            $table->string('NOMBRE', 255)->default('');
            $table->string('SERVICIO', 255)->default('');
            $table->string('TELEFONO_INST', 255)->default('');
            $table->string('DOMICILIO_INST', 255)->default('');
            $table->string('HORARIOS', 255)->default('');
            $table->string('TELEFONO_CONTACTO', 255)->default('');
            $table->string('EMAIL', 255)->default('');
            $table->string('OTROS', 255)->default('');
            $table->string('CUIT', 255)->default('');
            $table->string('CONDICION_AFIP', 255)->default('');
            $table->string('CONDICION_PAGO', 255)->default('');
            $table->string('CONVENIDA', 255)->default('');
            $table->string('CUENTA_BANCARIA', 255)->default('');
            $table->string('BANCO', 255)->default('');
            $table->string('SUCURSAL', 255)->default('');
            $table->string('CBU', 255)->default('');
            $table->timestamps();
        });

        Schema::create('records', function (Blueprint $table) {
            $table->id('ID');
            $table->string('TIPO_ORDEN', 30)->default('');
            $table->string('ID_ORDEN', 10)->default('');
            $table->string('NRO_DOC', 100)->index();
            $table->string('FECHA_ESTADO', 30)->default('');
            $table->string('ESTADO', 20)->default('');
            $table->string('USERNAME', 30)->default('');
            $table->string('USER_ID', 20)->default('');
            $table->timestamps();
        });

        Schema::create('users_prestadores', function (Blueprint $table) {
            $table->id();
            $table->string('password', 100)->default('');
            $table->string('role', 100)->default('prestador');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users_prestadores');
        Schema::dropIfExists('records');
        Schema::dropIfExists('alta_prestadores');
        Schema::dropIfExists('cartilla');
        Schema::dropIfExists('salud_evolucion');
    }
};
