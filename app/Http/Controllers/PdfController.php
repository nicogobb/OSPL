<?php

namespace App\Http\Controllers;

use App\Models\Autorizacion;
use App\Models\AutUrgente;
use App\Models\Traslado;
use App\Models\Afiliado;
use App\Models\Prestador;
use App\Services\ArchivoService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function __construct(private ArchivoService $archivos) {}

    public function autorizacion(int $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $afiliado     = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        $prestador    = Prestador::where('NOMBRE', $autorizacion->PRESTADOR)->first();

        // Imágenes adjuntas — convertir a base64 para embeber en el PDF
        $imagenes = $this->imagenesBase64($id, 'autorizacion');

        $pdf = Pdf::loadView('pdf.autorizacion', compact(
                'autorizacion', 'afiliado', 'prestador', 'imagenes'
            ))
            ->setPaper('a4', 'portrait');

        return $pdf->download("autorizacion_{$id}.pdf");
    }

    public function urgente(int $id)
    {
        $urgente  = AutUrgente::findOrFail($id);
        $afiliado = Afiliado::where('NRO_DOC', $urgente->NRO_DOC)->first();
        $imagenes = $this->imagenesBase64($id, 'urgente');

        $pdf = Pdf::loadView('pdf.urgente', compact('urgente', 'afiliado', 'imagenes'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("urgente_{$id}.pdf");
    }

    public function traslado(int $id)
    {
        $traslado = Traslado::findOrFail($id);
        $imagenes = $this->imagenesBase64($id, 'traslado');

        $pdf = Pdf::loadView('pdf.traslado', compact('traslado', 'imagenes'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("traslado_{$id}.pdf");
    }

    private function imagenesBase64(int $id, string $tipo): array
    {
        $archivos = $this->archivos->listar($id, $tipo);
        $imgs = [];

        foreach ($archivos as $arch) {
            if (!in_array($arch['ext'], ['jpg','jpeg','png','gif'])) continue;

            try {
                $contenido = Storage::disk('tenant')->get($arch['path']);
                $mime = match($arch['ext']) {
                    'png'  => 'image/png',
                    'gif'  => 'image/gif',
                    default => 'image/jpeg',
                };
                $imgs[] = 'data:' . $mime . ';base64,' . base64_encode($contenido);
            } catch (\Exception) {
                // Archivo no accesible, se omite
            }
        }

        return $imgs;
    }
}
