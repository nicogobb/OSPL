<?php

namespace App\Console\Commands;

use App\Mail\OfertaWebContacto;
use App\Models\Prospecto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnviarLoteOfertaWeb extends Command
{
    protected $signature = 'oferta-web:enviar-lote {--cantidad=1} {--dry-run : Solo muestra a quién le tocaría, no manda nada}';

    protected $description = 'Manda el mail de la oferta de diseño web de nicogobb a prospectos sin web, con su propio ritmo/backoff — no comparte cupo con la prospección de SaludAR (ver EnviarLoteProspectos), va por Gmail personal (MAIL_NICOGOBB_*), no por Zoho';

    // Cache keys propias, separadas de EnviarLoteProspectos — un fallo de Gmail no debe pausar el
    // envío de SaludAR (Zoho) ni viceversa, son reputaciones de dominio/cuenta independientes.
    private const FALLOS_PARA_PAUSAR = 3;
    private const HORAS_DE_PAUSA     = 3;

    private const CACHE_FALLOS  = 'oferta_web_mail_fallos_consecutivos';
    private const CACHE_PAUSADO = 'oferta_web_mail_pausado_hasta';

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
        $dryRun   = (bool) $this->option('dry-run');

        // Solo prospectos sin `web` cargada — a quien ya tiene sitio no le vendemos uno nuevo.
        $prospectos = Prospecto::where('oferta_web_estado', 'sin_contactar')
            ->where(function ($q) {
                $q->whereNull('web')->orWhere('web', '');
            })
            ->whereNotIn('estado', ['descartado', 'rebotado'])
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderBy('nombre')
            ->limit($cantidad)
            ->get();

        if ($prospectos->isEmpty()) {
            $this->info('No hay prospectos pendientes para la oferta de diseño web.');
            return 0;
        }

        foreach ($prospectos as $i => $prospecto) {
            // Mismo espaciado que EnviarLoteProspectos, más conservador todavía: Gmail personal
            // tiene mucho menos margen de reputación que un dominio de negocio.
            if ($i > 0 && !$dryRun) {
                sleep(90);
            }

            [$asunto, $mensaje] = $prospecto->asuntoYMensajeOfertaWeb();

            if ($dryRun) {
                $this->line("[dry-run] #{$prospecto->id} {$prospecto->nombre} <{$prospecto->email}> — \"{$asunto}\"");
                continue;
            }

            try {
                Mail::mailer('gmail_nicogobb')->to($prospecto->email)->send(
                    new OfertaWebContacto($prospecto, $asunto, $mensaje)
                );
            } catch (\Throwable $e) {
                Log::error('Envío automático oferta-web a prospecto #' . $prospecto->id . ': ' . $e->getMessage());

                if ($e instanceof \Symfony\Component\Mime\Exception\RfcComplianceException
                    || str_contains($e->getMessage(), 'Invalid addresses')) {
                    $prospecto->oferta_web_estado = 'rebotado';
                    $registro = now()->format('d/m/Y H:i') . ' — Email inválido, no se pudo enviar: ' . $e->getMessage();
                    $prospecto->oferta_web_notas = trim($prospecto->oferta_web_notas . "\n" . $registro);
                    $prospecto->save();
                    $this->error("Email inválido #{$prospecto->id} ({$prospecto->email}) — marcado rebotado.");
                    continue;
                }

                $fallos = (int) Cache::get(self::CACHE_FALLOS, 0) + 1;
                Cache::put(self::CACHE_FALLOS, $fallos, now()->addHours(self::HORAS_DE_PAUSA));
                $this->error("Falló #{$prospecto->id} ({$prospecto->email}): {$e->getMessage()}");

                if ($fallos >= self::FALLOS_PARA_PAUSAR) {
                    $hasta = now()->addHours(self::HORAS_DE_PAUSA);
                    Cache::put(self::CACHE_PAUSADO, $hasta->toIso8601String(), self::HORAS_DE_PAUSA * 3600);
                    Cache::forget(self::CACHE_FALLOS);
                    $this->warn("{$fallos} fallos seguidos — se pausa el envío automático hasta las {$hasta->format('H:i')}.");
                    Log::warning("oferta-web:enviar-lote pausado hasta {$hasta} tras {$fallos} fallos seguidos.");
                }

                continue;
            }

            Cache::forget(self::CACHE_FALLOS);

            $prospecto->oferta_web_estado = 'contactado';
            $prospecto->oferta_web_contactado_at ??= now();
            $registro = now()->format('d/m/Y H:i') . ' — Mail enviado automáticamente (cron): "' . $asunto . '"';
            $prospecto->oferta_web_notas = trim($prospecto->oferta_web_notas . "\n" . $registro);
            $prospecto->save();

            $this->info("Enviado a #{$prospecto->id} {$prospecto->nombre} <{$prospecto->email}>");
        }

        return 0;
    }
}
