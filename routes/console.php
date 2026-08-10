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
