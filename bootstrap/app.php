<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Identificar tenant antes que cualquier otro middleware
        $middleware->prepend(\App\Http\Middleware\InitializeTenancy::class);

        $middleware->alias([
            'role'       => \App\Http\Middleware\CheckRole::class,
            'superadmin' => \App\Http\Middleware\CheckSuperAdmin::class,
            'module'     => \App\Http\Middleware\CheckModule::class,
        ]);

        // MercadoPago/TusFacturas no mandan token CSRF de Laravel — se validan por firma/token
        // propio en WebhookController en su lugar.
        $middleware->validateCsrfTokens(except: [
            'webhooks/mercadopago',
            'webhooks/tusfacturas',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
