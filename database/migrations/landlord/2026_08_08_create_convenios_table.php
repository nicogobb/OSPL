<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->create('convenios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_a_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('tenant_b_id')->constrained('tenants')->cascadeOnDelete();
            $table->boolean('activo')->default(true);
            $table->text('notas')->nullable();
            $table->timestamps();

            // Un solo registro por par de tenants (sin importar el orden a/b)
            $table->unique(['tenant_a_id', 'tenant_b_id']);
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->dropIfExists('convenios');
    }
};
