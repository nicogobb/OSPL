<?php

namespace App\Console\Commands;

use App\Mail\ProspectoContacto;
use App\Models\Prospecto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnviarSeguimientoProspectos extends Command
{
    protected $signature = 'prospectos:enviar-seguimiento {--cantidad=1} {--dias=3} {--dry-run : Solo muestra a quién le tocaría, no manda nada}';

    protected $description = 'Manda un mail de seguimiento (con las credenciales de la demo) a quien visitó la landing desde el primer mail de prospección pero nunca se logueó, ver EnviarLoteProspectos';

    // Comparte el mismo par de claves de cache que EnviarLoteProspectos a propósito: ambos
    // comandos pegan contra el mismo dominio/casilla de Zoho (contacto@saludar.com.ar), así que
    // un hold anti-abuso disparado por uno tiene que frenar al otro también — si cada comando
    // llevara su propia cuenta de fallos, uno podría seguir insistiendo mientras el otro está
    // pausado y reactivar el mismo bloqueo.
    private const FALLOS_PARA_PAUSAR = 3;
    private const HORAS_DE_PAUSA     = 3;

    private const CACHE_FALLOS  = 'prospectos_mail_fallos_consecutivos';
    private const CACHE_PAUSADO = 'prospectos_mail_pausado_hasta';

    public function handle(): int
    {
        $pausadoHastaRaw = Cache::get(self::CACHE_PAUSADO);
        if ($pausadoHastaRaw) {
            $pausadoHasta = \Carbon\Carbon::parse($pausadoHastaRaw);
            if (now()->lt($pausadoHasta)) {
                $this->warn("En pausa por fallos de envío hasta las {$pausadoHasta->format('H:i')} — no se intenta nada.");
                return 0;
            }
        }

        $cantidad = (int) $this->option('cantidad');
        $dias     = (int) $this->option('dias');
        $dryRun   = (bool) $this->option('dry-run');

        $prospectos = Prospecto::where('estado', 'contactado')
            ->whereNull('seguimiento_enviado_at')
            ->whereHas('visitas', function ($q) use ($dias) {
                $q->where('created_at', '<=', now()->subDays($dias));
            })
            ->orderByRaw("FIELD(prioridad, 'A', 'B', 'C')")
            ->orderBy('nombre')
            ->limit($cantidad)
            ->get();

        if ($prospectos->isEmpty()) {
            $this->info('No hay prospectos con visita a la demo pendientes de seguimiento.');
            return 0;
        }

        foreach ($prospectos as $i => $prospecto) {
            if ($i > 0 && !$dryRun) {
                sleep(90);
            }

            [$asunto, $mensaje] = $prospecto->asuntoYMensajeSeguimiento();

            if ($dryRun) {
                $this->line("[dry-run] #{$prospecto->id} {$prospecto->nombre} <{$prospecto->email}> — \"{$asunto}\"");
                continue;
            }

            try {
                Mail::to($prospecto->email)->send(new ProspectoContacto($prospecto, $asunto, $mensaje));
            } catch (\Throwable $e) {
                Log::error('Seguimiento automático a prospecto #' . $prospecto->id . ': ' . $e->getMessage());

                // A diferencia de EnviarLoteProspectos, acá no marcamos "rebotado" ante un email
                // con formato inválido: si el prospecto ya está en "contactado" es porque el primer
                // mail a esa misma dirección salió bien, así que un rechazo de formato en el
                // seguimiento sería rarísimo (más probable un problema transitorio) — mejor
                // reintentarlo en la próxima corrida que descartar el prospecto por las dudas.
                $fallos = (int) Cache::get(self::CACHE_FALLOS, 0) + 1;
                Cache::put(self::CACHE_FALLOS, $fallos, now()->addHours(self::HORAS_DE_PAUSA));
                $this->error("Falló #{$prospecto->id} ({$prospecto->email}): {$e->getMessage()}");

                if ($fallos >= self::FALLOS_PARA_PAUSAR) {
                    $hasta = now()->addHours(self::HORAS_DE_PAUSA);
                    Cache::put(self::CACHE_PAUSADO, $hasta->toIso8601String(), self::HORAS_DE_PAUSA * 3600);
                    Cache::forget(self::CACHE_FALLOS);
                    $this->warn("{$fallos} fallos seguidos — se pausa el envío automático hasta las {$hasta->format('H:i')}.");
                    Log::warning("prospectos:enviar-seguimiento pausado hasta {$hasta} tras {$fallos} fallos seguidos.");
                }

                continue;
            }

            Cache::forget(self::CACHE_FALLOS);

            $prospecto->seguimiento_enviado_at = now();
            $registro = now()->format('d/m/Y H:i') . ' — Seguimiento enviado automáticamente (cron): "' . $asunto . '"';
            $prospecto->notas = trim($prospecto->notas . "\n" . $registro);
            $prospecto->save();

            $this->info("Seguimiento enviado a #{$prospecto->id} {$prospecto->nombre} <{$prospecto->email}>");
        }

        return 0;
    }
}
