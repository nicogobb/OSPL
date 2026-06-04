<?php

namespace App\Http\Controllers;

use App\Models\Autorizacion;
use App\Models\AutUrgente;
use App\Models\Afiliado;
use App\Services\ArchivoService;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function __construct(private ArchivoService $archivos) {}

    public function autorizacion(int $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $afiliado     = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        $archivos     = $this->archivos->listar($id, 'autorizacion');

        $pdf = Pdf::loadView('pdf.autorizacion', compact('autorizacion', 'afiliado', 'archivos'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("autorizacion_{$id}.pdf");
    }

    public function urgente(int $id)
    {
        $urgente  = AutUrgente::findOrFail($id);
        $afiliado = Afiliado::where('NRO_DOC', $urgente->NRO_DOC)->first();

        $pdf = Pdf::loadView('pdf.urgente', compact('urgente', 'afiliado'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("urgente_{$id}.pdf");
    }
}
