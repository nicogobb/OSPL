<?php

namespace App\Services;

class MailRouterService
{
    public static function resolverDestinatario(string $destino): string
    {
        $tenant   = app('tenancy')->current();
        $routing  = $tenant?->config('mail.routing', []) ?? [];
        $fallback = $tenant?->config('mail.fallback', '') ?? '';

        return $routing[$destino] ?? $fallback;
    }

    public static function esDestinoExterno(string $destino): bool
    {
        $tenant  = app('tenancy')->current();
        $routing = $tenant?->config('mail.routing', []) ?? [];

        return array_key_exists($destino, $routing);
    }
}
