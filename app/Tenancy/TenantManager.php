<?php

namespace App\Tenancy;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class TenantManager
{
    private ?Tenant $current = null;

    public function initialize(Tenant $tenant): void
    {
        $this->current = $tenant;

        // Cambiar la base de datos de la conexión tenant
        config(['database.connections.tenant.database' => $tenant->database]);

        // Purgar solo si la DB cambió (evita romper transacciones en tests)
        if (DB::getDefaultConnection() !== 'tenant' ||
            DB::connection('tenant')->getDatabaseName() !== $tenant->database) {
            DB::purge('tenant');
        }

        DB::setDefaultConnection('tenant');
    }

    public function current(): ?Tenant
    {
        return $this->current;
    }

    public function initialized(): bool
    {
        return $this->current !== null;
    }

    public function end(): void
    {
        $this->current = null;
        DB::setDefaultConnection(config('database.default', 'mysql'));
    }
}
