<?php

namespace App\Http\Controllers;

use App\Services\ArchivoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArchivoController extends Controller
{
    public function __construct(private ArchivoService $archivos) {}

    public function download(Request $request)
    {
        $path = $request->query('path');

        // Seguridad: solo permitir paths dentro de autorizaciones/
        if (!str_starts_with($path, 'autorizaciones/')) {
            abort(403);
        }

        if (!Storage::disk('tenant')->exists($path)) {
            abort(404, 'Archivo no encontrado.');
        }

        return Storage::disk('tenant')->download($path, basename($path));
    }

    public function destroy(Request $request)
    {
        $path = $request->query('path');
        if (!str_starts_with($path, 'autorizaciones/')) abort(403);
        $this->archivos->eliminar($path);
        return back()->with('success', 'Archivo eliminado.');
    }

    public function upload(Request $request, int $id, string $tipo = 'autorizacion')
    {
        $request->validate(['archivos.*' => 'file|max:10240']);
        if ($request->hasFile('archivos')) {
            $this->archivos->guardar($request->file('archivos'), $id, $tipo);
        }
        return back()->with('success', 'Archivos subidos correctamente.');
    }
}
