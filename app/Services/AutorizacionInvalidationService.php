<?php

namespace App\Services;

use App\Mail\AutorizacionRechazada;
use App\Models\Autorizacion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

// Centraliza el "invalidar()" que antes estaba copy-pasteado en 6 controllers
// (Autorizaciones, SaludMental, Liquidaciones, Recupero, Admin, Comun).
class AutorizacionInvalidationService
{
    public function __construct(private RecordService $records) {}

    // Devuelve false (sin tocar nada) si la autorizacion ya estaba invalidada/rechazada -
    // el llamador decide que mensaje mostrar en ese caso.
    public function invalidar(Autorizacion $autorizacion, string $motivo): bool
    {
        if (in_array($autorizacion->ESTADO, ['INVALIDADA', 'RECHAZADO'], true)) {
            return false;
        }

        $autorizacion->update([
            'ESTADO'         => 'INVALIDADA',
            'MOTIVO_RECHAZO' => $motivo,
            'USER_RECHAZO'   => Auth::user()->username,
        ]);

        $this->records->log('AUTORIZACIONES', $autorizacion->ID_DOCUMENTO, $autorizacion->NRO_DOC, $autorizacion->ESTADO);

        try {
            Mail::mailer('smtp_noreply')->to(MailRouterService::resolverDestinatario($autorizacion->DESTINO))
                ->send(new AutorizacionRechazada($autorizacion));
        } catch (\Exception $e) {
            Log::error('Email rechazo #' . $autorizacion->ID_DOCUMENTO . ': ' . $e->getMessage());
        }

        return true;
    }
}
