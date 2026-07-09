<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProvisionTenant extends Command
{
    protected $signature   = 'tenant:provision {slug : Slug del tenant (ej: ospl)}';
    protected $description = 'Crea la base de datos y corre las migraciones para un tenant';

    public function handle(): int
    {
        $slug = $this->argument('slug');

        $tenant = Tenant::on('landlord')->where('slug', $slug)->first();

        if (!$tenant) {
            $this->error("No existe un tenant con slug \"{$slug}\".");
            $this->line("Creá el tenant primero desde el panel: /superadmin/tenants/nuevo");
            return 1;
        }

        $this->info("Provisionando tenant: {$tenant->name} (DB: {$tenant->database})");

        // 1. Crear la base de datos si no existe
        $this->line("  → Creando base de datos '{$tenant->database}'...");
        DB::connection('landlord')->statement(
            "CREATE DATABASE IF NOT EXISTS `{$tenant->database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
        $this->info("    ✓ Base de datos lista.");

        // 2. Conectar la conexión 'tenant' a esa DB
        config(['database.connections.tenant.database' => $tenant->database]);
        DB::purge('tenant');

        // 3. Correr migraciones del dominio (excluir las de landlord/)
        $this->line("  → Corriendo migraciones...");
        $this->call('migrate', [
            '--database' => 'tenant',
            '--path'     => 'database/migrations',
            '--force'    => true,
        ]);

        // 4. Crear usuario admin inicial
        $this->line("  → Creando usuario admin...");
        $tempPassword = Str::random(10);
        User::on('tenant')->create([
            'username'  => 'admin',
            'password'  => md5($tempPassword),
            'role'      => 'admin',
            'APEYNOM'   => 'Administrador',
            'INICIALES' => 'ADM',
            'FIRST'     => 'SI',
            'email'     => '',
        ]);
        $this->info("    ✓ Usuario admin creado (deberá cambiar la contraseña al primer login).");

        $this->info("✓ Tenant \"{$tenant->name}\" provisionado correctamente.");
        $this->line("  URL: {$tenant->url()}");
        $this->newLine();
        $this->table(
            ['Campo', 'Valor'],
            [
                ['Usuario', 'admin'],
                ['Contraseña temporal', $tempPassword],
            ]
        );
        $this->warn("  Guardá estas credenciales — no se vuelven a mostrar.");

        return 0;
    }
}
