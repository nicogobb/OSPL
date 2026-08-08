<?php

namespace App\Tenancy;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

        // Aislar los archivos (adjuntos de autorizaciones, afiliados, etc.) por tenant.
        // Sin esto, dos tenants con el mismo ID_DOCUMENTO pisarían los archivos del otro.
        config(['filesystems.disks.tenant.root' => storage_path('app/tenants/'.$tenant->slug)]);
        Storage::forgetDisk('tenant');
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

        config(['filesystems.disks.tenant.root' => storage_path('app')]);
        Storage::forgetDisk('tenant');
    }
}
