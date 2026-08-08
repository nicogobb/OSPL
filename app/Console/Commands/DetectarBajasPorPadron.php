<?php

namespace App\Console\Commands;

use App\Models\Afiliado;
use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DetectarBajasPorPadron extends Command
{
    protected $signature   = 'padron:detectar-bajas {tenant : Slug del tenant (ej: ospl)} {--aplicar : Sin esta opcion solo lista, no modifica nada}';
    protected $description = 'Marca como BAJA a los afiliados ACTIVO que no aparecen en el ultimo periodo de padron_historico';

    public function handle(): int
    {
        $slug = $this->argument('tenant');

        $tenant = Tenant::on('landlord')->where('slug', $slug)->first();
        if (!$tenant) {
            $this->error("No existe un tenant con slug \"{$slug}\".");
            return 1;
        }

        config(['database.connections.tenant.database' => $tenant->database]);
        DB::purge('tenant');
        DB::setDefaultConnection('tenant');

        $ultimoPeriodo = DB::table('padron_historico')->max('PERIODO');
        if (!$ultimoPeriodo) {
            $this->warn('No hay datos en padron_historico para este tenant. Nada para comparar.');
            return 1;
        }

        $candidatos = Afiliado::where('ESTADO', 'ACTIVO')
            ->whereNotIn('NRO_DOC', function ($q) use ($ultimoPeriodo) {
                $q->select('NRO_DOC')->from('padron_historico')->where('PERIODO', $ultimoPeriodo);
            })
            ->get();

        if ($candidatos->isEmpty()) {
            $this->info("Todos los afiliados ACTIVO aparecen en el ultimo periodo ({$ultimoPeriodo}) del padron. Nada para hacer.");
            return 0;
        }

        $this->info("Ultimo periodo en padron_historico: {$ultimoPeriodo}");
        $this->info("Afiliados ACTIVO que no aparecen ahi: {$candidatos->count()}");

        foreach ($candidatos->take(20) as $a) {
            $ultimaAparicion = DB::table('padron_historico')
                ->where('NRO_DOC', $a->NRO_DOC)->max('PERIODO');
            $this->line("  {$a->NRO_DOC} - {$a->APELLIDO_NOMBRE} (visto por ultima vez: {$ultimaAparicion})");
        }
        if ($candidatos->count() > 20) {
            $this->line('  ... (' . ($candidatos->count() - 20) . ' mas)');
        }

        if (!$this->option('aplicar')) {
            $this->warn('Modo simulacion (sin --aplicar): no se modifico nada.');
            return 0;
        }

        Afiliado::whereIn('NRO_DOC', $candidatos->pluck('NRO_DOC'))->update(['ESTADO' => 'BAJA']);

        $this->info("Listo: {$candidatos->count()} afiliados marcados como BAJA.");
        return 0;
    }
}
