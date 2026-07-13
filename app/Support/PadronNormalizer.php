<?php

namespace App\Support;

class PadronNormalizer
{
    // El esquema de columnas de la DB externa de padrones cambia entre 2021 y 2022 (verificado
    // contra el legacy): años viejos usan APEYNOM/PRESTADOR, años nuevos APELLIDO_NOMBRE/NOMBRE+APELLIDO.
    public static function normalizar(string $periodo, int $anio, array $fila): array
    {
        if ($anio <= 2021) {
            return [
                'PERIODO'   => $periodo,
                'NRO_DOC'   => (string) ($fila['NRO_DOC'] ?? ''),
                'NOMBRE'    => $fila['APEYNOM'] ?? '',
                'PRESTADOR' => $fila['PRESTADOR'] ?? '',
            ];
        }

        return [
            'PERIODO'   => $periodo,
            'NRO_DOC'   => (string) ($fila['NRO_DOC'] ?? ''),
            'NOMBRE'    => $fila['APELLIDO_NOMBRE'] ?? '',
            'PRESTADOR' => trim(($fila['NOMBRE'] ?? '') . ' ' . ($fila['APELLIDO'] ?? '')) ?: ($fila['PRESTACION'] ?? ''),
        ];
    }
}
