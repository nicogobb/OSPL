<?php

namespace App\Services;

class MailRouterService
{
    // Igual que el sistema legacy
    const DESTINOS = [
        'GRUPO_SUR'          => 'autorizaciongrupodelsur@gmail.com',
        'MED_ROSARIO'        => 'cmautorizacion2@gmail.com',
    ];

    const FALLBACK = 'bandeja-entrada@c2210027.ferozo.com';

    public static function resolverDestinatario(string $destino): string
    {
        return self::DESTINOS[$destino] ?? self::FALLBACK;
    }

    public static function esDestinoExterno(string $destino): bool
    {
        return array_key_exists($destino, self::DESTINOS);
    }
}
