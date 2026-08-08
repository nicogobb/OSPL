<?php

namespace App\Support;

class PadronNormalizer
{
    // El esquema de columnas de la DB externa de padrones cambio 3 veces (verificado contra el
    // legacy real, tabla por tabla, no por año — el corte por anio no coincidia con la realidad):
    //   2019-01 a 2022-02: APEYNOM (nombre completo) + PRESTADOR
    //   2022-03 a 2026-02: APELLIDO + NOMBRE separados (son los del afiliado, no de un prestador;
    //                       la tabla es un snapshot de `afiliados`) — no hay campo de prestador,
    //                       se usa PRESTACION como mejor dato disponible.
    //   2026-03 en adelante: APELLIDO_NOMBRE combinado, misma logica de PRESTACION.
    // Se detecta la era por las columnas presentes en la fila, no por el anio.
    public static function normalizar(string $periodo, int $anio, array $fila): array
    {
        $nroDoc = (string) ($fila['NRO_DOC'] ?? '');

        if (array_key_exists('APEYNOM', $fila)) {
            return [
                'PERIODO'   => $periodo,
                'NRO_DOC'   => $nroDoc,
                'NOMBRE'    => $fila['APEYNOM'] ?? '',
                'PRESTADOR' => $fila['PRESTADOR'] ?? '',
            ];
        }

        if (array_key_exists('APELLIDO', $fila) && array_key_exists('NOMBRE', $fila)) {
            return [
                'PERIODO'   => $periodo,
                'NRO_DOC'   => $nroDoc,
                'NOMBRE'    => trim(($fila['APELLIDO'] ?? '') . ' ' . ($fila['NOMBRE'] ?? '')),
                'PRESTADOR' => $fila['PRESTACION'] ?? '',
            ];
        }

        return [
            'PERIODO'   => $periodo,
            'NRO_DOC'   => $nroDoc,
            'NOMBRE'    => $fila['APELLIDO_NOMBRE'] ?? '',
            'PRESTADOR' => $fila['PRESTACION'] ?? '',
        ];
    }
}
