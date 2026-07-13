<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Support\PadronNormalizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SincronizarPadron extends Command
{
    protected $signature   = 'padron:sincronizar {tenant : Slug del tenant (ej: ospl)}';
    protected $description = 'Normaliza las tablas mensuales restauradas en la DB de staging "padron_raw" y las vuelca a padron_historico en la DB del tenant';

    public function handle(): int
    {
        $slug = $this->argument('tenant');

        $tenant = Tenant::on('landlord')->where('slug', $slug)->first();

        if (!$tenant) {
            $this->error("No existe un tenant con slug \"{$slug}\".");
            return 1;
        }

        // Misma forma de activar la conexión 'tenant' que usa tenant:provision.
        config(['database.connections.tenant.database' => $tenant->database]);
        DB::purge('tenant');

        $tablas = collect(DB::connection('padron_raw')->select('SHOW TABLES'))
            ->map(fn ($row) => array_values((array) $row)[0])
            ->filter(fn ($nombre) => preg_match('/^\d{6}$/', $nombre))
            ->sort()
            ->values();

        if ($tablas->isEmpty()) {
            $this->warn('No se encontraron tablas de período (formato AAAAMM) en la conexión "padron_raw". ¿Restauraste el dump ahí?');
            return 1;
        }

        $this->info("Encontradas {$tablas->count()} tablas de período. Sincronizando a \"{$tenant->database}\".padron_historico...");

        $totalFilas = 0;

        foreach ($tablas as $periodo) {
            $anio = (int) substr($periodo, 0, 4);

            // Tablas mensuales de nómina/liquidación — volumen chico (cientos/miles de filas),
            // no hace falta paginar la lectura; se trae entera y se sube en lotes al upsert.
            $registros = DB::connection('padron_raw')->table($periodo)->get()
                ->map(fn ($fila) => PadronNormalizer::normalizar($periodo, $anio, (array) $fila))
                ->filter(fn ($r) => $r['NRO_DOC'] !== '')
                ->values();

            foreach ($registros->chunk(500) as $lote) {
                DB::connection('tenant')->table('padron_historico')
                    ->upsert($lote->all(), ['PERIODO', 'NRO_DOC'], ['NOMBRE', 'PRESTADOR']);
            }

            $this->line("  → {$periodo}: {$registros->count()} filas");
            $totalFilas += $registros->count();
        }

        $this->info("✓ Sincronización completa: {$tablas->count()} períodos, {$totalFilas} filas procesadas.");

        return 0;
    }
}
