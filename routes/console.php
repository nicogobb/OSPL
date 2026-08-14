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

// Prospección: ~40/hora (2 mails cada 3 minutos, espaciados 90s entre sí dentro del comando —
// ver EnviarLoteProspectos), en vez de tandas manuales en ráfaga — el burst del 2026-08-14 (50
// mails de una) fue lo que gatilló el hold anti-abuso de Zoho en contacto@ (ver CLAUDE.md,
// sección "Email"). Historial de ritmo el mismo día: 20/hora -> 30/hora -> 40/hora, subiendo de
// a poco mientras no haya fallos (113 mandados sin problema a 30/hora antes de este último salto).
// No hay Schedule::everyNinetySeconds() en Laravel (el mínimo salto entre everyMinute=60/h y
// everyTwoMinutes=30/h), por eso 2 por tick en vez de 1 cada 90s exactos.
// Solo en horario hábil de lunes a viernes: 9-19h Argentina (app.timezone = America/Argentina/Buenos_Aires
// desde el 2026-08-15 — antes esto estaba en "12:00"-"22:00" para compensar que la app corría en
// UTC; si se vuelve a tocar el timezone global, hay que reajustar esta ventana también). El
// comando tiene su propio backoff si Zoho vuelve a bloquear (ver EnviarLoteProspectos).
Schedule::command('prospectos:enviar-lote --cantidad=2')->everyThreeMinutes()->weekdays()->between('09:00', '19:00');
