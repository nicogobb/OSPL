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

    // Debe coincidir con SuperAdmin\TenantController::DATABASES_RESERVADAS
    private const DATABASES_RESERVADAS = [
        'zenda', 'padron_raw', 'mysql', 'information_schema', 'performance_schema', 'sys',
    ];

    public function handle(): int
    {
        $slug = $this->argument('slug');

        $tenant = Tenant::on('landlord')->where('slug', $slug)->first();

        if (!$tenant) {
            $this->error("No existe un tenant con slug \"{$slug}\".");
            $this->line("Creá el tenant primero desde el panel: /superadmin/tenants/nuevo");
            return 1;
        }

        if (in_array(strtolower($tenant->database), self::DATABASES_RESERVADAS, true)) {
            $this->error("La DB \"{$tenant->database}\" es un nombre reservado del sistema — me niego a correr migraciones ahí.");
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

        // 4. Crear usuario admin inicial (si no existe ya — evita duplicar si se re-corre el comando)
        if (User::on('tenant')->where('username', 'admin')->exists()) {
            $this->warn("  → Ya existe un usuario 'admin' en esta DB, no se creó uno nuevo (¿ya estaba provisionado?).");
        } else {
            $this->line("  → Creando usuario admin...");
            $password = Str::random(12);

            User::on('tenant')->create([
                'username'  => 'admin',
                'password'  => md5($password),
                'role'      => 'admin',
                'APEYNOM'   => 'Administrador',
                'INICIALES' => 'ADM',
                'FIRST'     => 'SI',
                'email'     => '',
            ]);
            $this->info("    ✓ Usuario admin creado.");

            $this->newLine();
            $this->table(
                ['Campo', 'Valor'],
                [
                    ['Usuario', 'admin'],
                    ['Contraseña', $password],
                ]
            );
            $this->warn("  Guardá esta contraseña ahora — no se vuelve a mostrar. El sistema pedirá cambiarla al primer login.");
        }

        $this->info("✓ Tenant \"{$tenant->name}\" provisionado correctamente.");
        $this->line("  URL: {$tenant->url()}");

        return 0;
    }
}
