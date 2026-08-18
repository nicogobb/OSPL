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

// Seguimiento: a quien visitó la demo (link ?p={id} del primer mail) pero nunca se logueó, a los
// 3 días le mandamos un segundo mail con las credenciales puestas directo en el cuerpo — la
// hipótesis del 2026-08-17 es que el cuello de botella no es conseguir visitas (33 visitas sobre
// 548 mails, ~6%, razonable para mail frío) sino que quien entra a la landing no llega a probar
// el sistema (0 logins registrados en todo agosto). Ritmo bajo (1 cada 10 min, ~6/hora en el
// horario hábil) porque comparte cupo de reputación con el envío inicial de arriba — ambos pegan
// contra el mismo contacto@saludar.com.ar y comparten el mismo backoff por fallos (ver
// EnviarSeguimientoProspectos). Si en el futuro se agrega tracking de qué usuario logueó
// específicamente (hoy la demo tiene un solo usuario "admin" compartido entre todos los
// visitantes, no se puede saber si ESTE prospecto en particular llegó a entrar), este cron
// debería filtrar por eso en vez de por "nunca hubo ningún login" a secas.
// Arranca recién el 2026-08-24 (decisión del usuario el 2026-08-18, quería darle una semana antes
// de sumar este segundo tipo de mail automático) — el ->when() es más confiable que depender de
// acordarse de sumar el ->weekdays()->between(...) de arriba en una sesión futura.
Schedule::command('prospectos:enviar-seguimiento --cantidad=1')
    ->everyTenMinutes()
    ->weekdays()
    ->between('09:00', '19:00')
    ->when(fn () => now()->greaterThanOrEqualTo('2026-08-24'));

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
