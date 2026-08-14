<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Re-siembra la demo pública (tenant "test") con datos ficticios cada madrugada — es una DB
// compartida entre todos los visitantes, así que se resetea sola en vez de depender de que
// alguien la limpie a mano. Requiere que el cron del servidor tenga
// "* * * * * php artisan schedule:run" corriendo (ver CLAUDE.md, sección "Demo pública").
Schedule::command('tenant:seed-demo test')->dailyAt('05:00');

// Monitoreo basico: HTTP, disco, vencimiento SSL, errores nuevos en el log.
// Avisa por mail (MONITOR_ALERT_EMAIL en .env) solo cuando hay algo para reportar.
Schedule::command('monitor:check')->everyFifteenMinutes();

// Respaldo del webhook de MercadoPago: reconcilia el estado real de cada suscripción por si
// algún webhook no llegó (o, como pasa con la autorización inicial, directamente no dispara
// ninguno hasta el primer cobro del ciclo siguiente).
Schedule::command('subscriptions:sync')->everyThirtyMinutes();

// Prospección: 1 mail cada 2 minutos = ~30/hora, en vez de tandas manuales en ráfaga — el burst
// del 2026-08-14 (50 mails de una) fue lo que gatilló el hold anti-abuso de Zoho en contacto@
// (ver CLAUDE.md, sección "Email"). Subido de 3 a 2 minutos el mismo día tras el primer prospecto
// respondiendo (abrió el link de la demo) — sin señal de que el ritmo de 20/hora causara problema.
// Solo en horario hábil de lunes a viernes: 9-19h Argentina = 12-22h UTC (app.timezone es UTC, sin
// override — server y app corren en UTC, ver "between"). El comando tiene su propio backoff si
// Zoho vuelve a bloquear (ver EnviarLoteProspectos).
Schedule::command('prospectos:enviar-lote')->everyTwoMinutes()->weekdays()->between('12:00', '22:00');
