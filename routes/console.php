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

// Prospección de SaludAR (enviar-lote + enviar-seguimiento) pausada el 2026-09-19 por el
// reclamo de marca de "Saludar Digital" (INPI, ver planning/TRADEMARK_REBRAND_CONTINGENCY_PLAN.md
// y CLAUDE.md) — se decidió dar de baja el sitio/demo público bajo este nombre, no tiene sentido
// seguir mandando mails de prospección que lo promocionan. No borrar los comandos: si en el
// futuro se retoma con otro nombre/dominio, reactivar acá.
//
// Schedule::command('prospectos:enviar-lote --cantidad=2')->everyThreeMinutes()->weekdays()->between('09:00', '19:00');
//
// Schedule::command('prospectos:enviar-seguimiento --cantidad=1')
//     ->everyTenMinutes()
//     ->weekdays()
//     ->between('09:00', '19:00')
//     ->when(fn () => now()->greaterThanOrEqualTo('2026-08-24'));

// Oferta de diseño web (nicogobb, ver EnviarLoteOfertaWeb) — campaña de negocio aparte de
// SaludAR, sobre los mismos prospectos pero filtrando por "sin web". Va por Gmail personal
// (MAIL_NICOGOBB_*), no por Zoho, así que arranca bastante más conservador que el ritmo de
// arriba: una cuenta de Gmail personal tiene mucho menos margen de reputación que un dominio de
// negocio, y si Google la marca por patrón de spam es mucho peor que un hold de Zoho (es la
// cuenta personal de Nicolás, no algo descartable). 1 cada 15 min en horario hábil (~4/hora,
// ~40/día) — validado a mano el 2026-08-18 con 3 envíos reales sin fallos antes de prender esto.
// No hay Schedule::everyTwentyMinutes() en Laravel (ver ManagesFrequencies), por eso 15 y no 20.
// Subir el ritmo más adelante si no hay rebotes/fallos, mismo criterio que se usó con SaludAR
// (20/hora -> 30/hora -> 40/hora subiendo de a poco). Backoff propio si Gmail bloquea (ver
// EnviarLoteOfertaWeb), no comparte cupo ni pausa con los dos comandos de SaludAR de arriba.
Schedule::command('oferta-web:enviar-lote --cantidad=1')->everyFifteenMinutes()->weekdays()->between('09:00', '19:00');
