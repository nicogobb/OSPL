<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'PUEDE_EDITAR_AUTORIZACIONES')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('PUEDE_EDITAR_AUTORIZACIONES')->default(false)->after('role');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'PUEDE_EDITAR_AUTORIZACIONES')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('PUEDE_EDITAR_AUTORIZACIONES');
            });
        }
    }
};
