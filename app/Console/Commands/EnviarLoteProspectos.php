<?php

namespace App\Console\Commands;

use App\Mail\ProspectoContacto;
use App\Models\Prospecto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnviarLoteProspectos extends Command
{
    protected $signature = 'prospectos:enviar-lote {--cantidad=1} {--dry-run : Solo muestra a quién le tocaría, no manda nada}';

    protected $description = 'Manda el mail de contacto a los próximos prospectos "sin_contactar" con email, para automatizar un ritmo lento y constante (ver routes/console.php) en vez de tandas manuales en ráfaga';

    // Si 3 envíos seguidos fallan (típicamente el hold anti-abuso de Zoho, ver
    // CLAUDE.md sección "Email"), se asume que seguir insistiendo cada pocos minutos no hace más
    // que empeorar la reputación del dominio — se pausa el comando por unas horas en vez de
    // seguir golpeando la puerta.
    private const FALLOS_PARA_PAUSAR = 3;
    private const HORAS_DE_PAUSA     = 3;

    private const CACHE_FALLOS  = 'prospectos_mail_fallos_consecutivos';
    private const CACHE_PAUSADO = 'prospectos_mail_pausado_hasta';

    public function handle(): int
    {
        // config('cache.serializable_classes') está en false (hardening contra PHP object
        // injection, ver config/cache.php) — el store "database" nunca reconstruye objetos reales
        // al leer, así que la pausa se guarda como string ISO8601, no como Carbon.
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

        $prospectos = Prospecto::where('estado', 'sin_contactar')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderByRaw("FIELD(prioridad, 'A', 'B', 'C')")
            ->orderBy('nombre')
            ->limit($cantidad)
            ->get();

        if ($prospectos->isEmpty()) {
            $this->info('No hay prospectos "sin_contactar" con email pendientes.');
            return 0;
        }

        foreach ($prospectos as $i => $prospecto) {
            // Con --cantidad > 1 (ver routes/console.php) esto manda varios mails en una sola
            // corrida del cron — sin este espaciado saldrían pegados uno detrás del otro, la
            // misma ráfaga que gatilló el hold de Zoho el 2026-08-14, solo que más chica.
            if ($i > 0 && !$dryRun) {
                sleep(90);
            }

            [$asunto, $mensaje] = $prospecto->asuntoYMensajeDefault();

            if ($dryRun) {
                $this->line("[dry-run] #{$prospecto->id} {$prospecto->nombre} <{$prospecto->email}> — \"{$asunto}\"");
                continue;
            }

            try {
                Mail::to($prospecto->email)->send(new ProspectoContacto($prospecto, $asunto, $mensaje));
            } catch (\Throwable $e) {
                Log::error('Envío automático a prospecto #' . $prospecto->id . ': ' . $e->getMessage());

                // Rechazos de formato de Symfony Mailer/Mime antes de tocar la red — un dato roto
                // (típicamente una tilde en el local-part, que SMTP no admite sin SMTPUTF8, o un
                // espacio/punto final metido por error de carga), no un problema transitorio de
                // Zoho. Dos excepciones distintas caen acá: SmtpTransport tira "Invalid addresses"
                // (non-ASCII local-part) y Symfony\Mime\Address tira RfcComplianceException con
                // "does not comply with addr-spec of RFC 2822" (formato inválido en general, ej.
                // #885 el 2026-08-17: "ostig@impsat 1.com.ar."). Si se trata cualquiera de las dos
                // igual que un fallo de conexión, el prospecto queda "sin_contactar" y el cron lo
                // reintenta en cada corrida para siempre, generando alertas repetidas y pudiendo
                // gatillar la pausa global por un dato malo ajeno a la reputación del dominio.
                if ($e instanceof \Symfony\Component\Mime\Exception\RfcComplianceException
                    || str_contains($e->getMessage(), 'Invalid addresses')) {
                    $prospecto->estado = 'rebotado';
                    $registro = now()->format('d/m/Y H:i') . ' — Email inválido, no se pudo enviar: ' . $e->getMessage();
                    $prospecto->notas = trim($prospecto->notas . "\n" . $registro);
                    $prospecto->save();
                    $this->error("Email inválido #{$prospecto->id} ({$prospecto->email}) — marcado rebotado.");
                    continue;
                }

                // Cache::increment() no sirve acá: el driver "database" no crea la key si todavía
                // no existe (devuelve false en vez de arrancar en 1) — get+put explícito en su lugar.
                $fallos = (int) Cache::get(self::CACHE_FALLOS, 0) + 1;
                Cache::put(self::CACHE_FALLOS, $fallos, now()->addHours(self::HORAS_DE_PAUSA));
                $this->error("Falló #{$prospecto->id} ({$prospecto->email}): {$e->getMessage()}");

                if ($fallos >= self::FALLOS_PARA_PAUSAR) {
                    $hasta = now()->addHours(self::HORAS_DE_PAUSA);
                    Cache::put(self::CACHE_PAUSADO, $hasta->toIso8601String(), self::HORAS_DE_PAUSA * 3600);
                    Cache::forget(self::CACHE_FALLOS);
                    $this->warn("{$fallos} fallos seguidos — se pausa el envío automático hasta las {$hasta->format('H:i')}.");
                    Log::warning("prospectos:enviar-lote pausado hasta {$hasta} tras {$fallos} fallos seguidos.");
                }

                continue;
            }

            Cache::forget(self::CACHE_FALLOS);

            if ($prospecto->estado === 'sin_contactar') {
                $prospecto->estado = 'contactado';
            }
            $prospecto->contactado_at ??= now();
            $registro = now()->format('d/m/Y H:i') . ' — Mail enviado automáticamente (cron): "' . $asunto . '"';
            $prospecto->notas = trim($prospecto->notas . "\n" . $registro);
            $prospecto->save();

            $this->info("Enviado a #{$prospecto->id} {$prospecto->nombre} <{$prospecto->email}>");
        }

        return 0;
    }
}
