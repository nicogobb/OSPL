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
        $badge        = $this->estadoBadge($autorizacion->ESTADO);

        // Imágenes adjuntas — convertir a base64 para embeber en el PDF
        $imagenes = $this->imagenesBase64($id, 'autorizacion');

        $pdf = Pdf::loadView('pdf.autorizacion', compact(
                'autorizacion', 'afiliado', 'prestador', 'imagenes', 'badge'
            ))
            ->setPaper('a4', 'portrait');

        return $pdf->download("autorizacion_{$id}.pdf");
    }

    public function urgente(int $id)
    {
        $urgente  = AutUrgente::findOrFail($id);
        $afiliado = Afiliado::where('NRO_DOC', $urgente->NRO_DOC)->first();
        $imagenes = $this->imagenesBase64($id, 'urgente');
        $badge    = $this->estadoBadge($urgente->ESTADO);

        $pdf = Pdf::loadView('pdf.urgente', compact('urgente', 'afiliado', 'imagenes', 'badge'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("urgente_{$id}.pdf");
    }

    public function traslado(int $id)
    {
        $traslado = Traslado::findOrFail($id);
        $imagenes = $this->imagenesBase64($id, 'traslado');
        $badge    = $this->estadoBadge($traslado->ESTADO);

        $pdf = Pdf::loadView('pdf.traslado', compact('traslado', 'imagenes', 'badge'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("traslado_{$id}.pdf");
    }

    // Mismo criterio de color en los 3 PDFs (autorización / urgente / traslado): todos comparten
    // el enum ESTADO pendiente|autorizado|rechazado|invalidada|finalizado.
    private function estadoBadge(?string $estado): array
    {
        $estado = strtoupper($estado ?? 'PENDIENTE');

        return match (true) {
            in_array($estado, ['AUTORIZADO', 'FINALIZADO']) => ['bg' => '#008687', 'fg' => '#f9fcff', 'label' => ucfirst(strtolower($estado))],
            in_array($estado, ['RECHAZADO', 'INVALIDADA']) => ['bg' => '#e7000b', 'fg' => '#f9fcff', 'label' => ucfirst(strtolower($estado))],
            default => ['bg' => '#f4ead5', 'fg' => '#875800', 'label' => 'Pendiente'],
        };
    }

    // Devuelve ['src' => data-uri, 'w' => ancho real, 'h' => alto real] por adjunto — el ancho/alto
    // real hace falta para calcular en la vista un width/height explícito por miniatura (atributos
    // HTML, no max-width/max-height por CSS): dompdf no calcula bien el alto del contenedor cuando
    // el tamaño de la imagen depende de max-width/max-height, y las miniaturas terminaban
    // pisándose con el título de la sección siguiente.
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
                $tamano = @getimagesizefromstring($contenido);
                $imgs[] = [
                    'src' => 'data:' . $mime . ';base64,' . base64_encode($contenido),
                    'w'   => $tamano[0] ?? 150,
                    'h'   => $tamano[1] ?? 150,
                ];
            } catch (\Exception) {
                // Archivo no accesible, se omite
            }
        }

        return $imgs;
    }
}
