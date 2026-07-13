<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ArchivoService
{
    // Directorios por tipo, igual que el sistema legacy
    const DIRS = [
        'autorizacion' => 'autorizaciones/archivos',
        'urgente'      => 'autorizaciones/urgentes',
        'hc'           => 'autorizaciones/hc',
        'traslado'     => 'autorizaciones/traslados',
        'turno'        => 'autorizaciones/turnos',
        'internacion'  => 'autorizaciones/internacion',
        'medicacion'   => 'autorizaciones/medicacion',
    ];

    public function guardar(array $archivos, int $id, string $tipo = 'autorizacion'): array
    {
        $base = self::DIRS[$tipo] ?? self::DIRS['autorizacion'];
        $dir  = "{$base}/{$id}";

        Storage::disk('tenant')->makeDirectory($dir);

        $guardados = [];
        foreach ($archivos as $archivo) {
            if (!$archivo instanceof UploadedFile || !$archivo->isValid()) continue;

            $nombre = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $archivo->getClientOriginalName());
            $archivo->storeAs($dir, $nombre, 'tenant');
            $guardados[] = $nombre;
        }

        return $guardados;
    }

    public function listar(int $id, string $tipo = 'autorizacion'): array
    {
        $base = self::DIRS[$tipo] ?? self::DIRS['autorizacion'];
        $dir  = "{$base}/{$id}";

        if (!Storage::disk('tenant')->exists($dir)) return [];

        return collect(Storage::disk('tenant')->files($dir))
            ->map(fn($path) => [
                'nombre' => basename($path),
                'path'   => $path,
                'url'    => route('archivos.download', ['path' => $path]),
                'size'   => Storage::disk('tenant')->size($path),
                'ext'    => strtolower(pathinfo($path, PATHINFO_EXTENSION)),
            ])->all();
    }

    public function eliminar(string $path): bool
    {
        return Storage::disk('tenant')->delete($path);
    }
}
