<?php

namespace App\Services;

use App\Mail\FacturaGenerada;
use App\Models\SubscriptionPayment;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FacturacionService
{
    private const BASE_URL = 'https://www.tusfacturas.app/app/api/v2/facturacion';

    // TusFacturas.app factura de forma ASINCRÓNICA: esto solo la encola. La confirmación
    // (con CAE y PDF) llega después por su propio webhook — ver procesarNotificacion().
    //
    // NOTA: el shape exacto de "cliente"/"comprobante" está armado según la documentación
    // pública de TusFacturas (Referencia API AFIP ARCA), pero conviene confirmarlo contra una
    // llamada real en su sandbox antes de production — son nombres de campo de un tercero que
    // puede haber cambiado algo desde que se escribió esto.
    public function emitirFactura(Tenant $tenant, SubscriptionPayment $pago): void
    {
        $subscription = $pago->subscription;

        $response = Http::post(self::BASE_URL.'/nuevo_encla', [
            'apikey'   => config('services.tusfacturas.api_key'),
            'apitoken' => config('services.tusfacturas.api_token'),
            'cuit'     => config('services.tusfacturas.cuit'),
            'external_reference' => (string) $pago->id,
            'cliente' => [
                'documento_tipo'  => $subscription->cliente_cuit ? 'CUIT' : 'DNI',
                'documento_nro'   => $subscription->cliente_cuit ?: '0',
                'razon_social'    => $subscription->cliente_razon_social,
                'condicion_iva'   => 'Consumidor Final',
                'email'           => $subscription->payer_email,
            ],
            'comprobante' => [
                'tipo'            => 'FACTURA C',
                'operacion'       => 'V',
                'fecha'           => now()->format('d/m/Y'),
                'moneda'          => 'PES',
                'cotizacion'      => '1',
                'comprobante_nro' => '0',
                'rubro'           => 'Servicios',
                'total'           => (string) $pago->monto,
                'detalle'         => [[
                    'cantidad'  => '1',
                    'producto'  => [
                        'descripcion'            => "Suscripción mensual SaludAR — {$tenant->name}",
                        'codigo'                 => 'SUSCRIPCION-SAAS',
                        'precio_unitario_sin_iva' => (string) $pago->monto,
                    ],
                ]],
            ],
        ]);

        if ($response->failed()) {
            Log::error('TusFacturas: fallo al encolar comprobante', [
                'subscription_payment_id' => $pago->id,
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
        }

        // No se actualiza el status acá — queda "pendiente" hasta que llegue el webhook
        // "emitido" (o "error") de TusFacturas.
    }

    // Payload del webhook de TusFacturas: { external_reference, evento: encolado|emitido|error, ... }
    public function procesarNotificacion(array $payload): void
    {
        $pago = SubscriptionPayment::find($payload['external_reference'] ?? null);
        if (!$pago) {
            Log::warning('TusFacturas: webhook sin subscription_payment asociado', ['payload' => $payload]);
            return;
        }

        $evento = $payload['evento'] ?? null;

        if ($evento === 'emitido') {
            $pago->update([
                'tusfacturas_comprobante_id' => $payload['comprobante_nro'] ?? $payload['cae'] ?? null,
                'tusfacturas_pdf_url'        => $payload['comprobante_pdf_url'] ?? null,
            ]);

            if ($pago->tusfacturas_pdf_url) {
                Mail::mailer('smtp_noreply')->to($pago->subscription->payer_email)->send(new FacturaGenerada($pago));
            }
        }

        if ($evento === 'error') {
            Log::error('TusFacturas: error al emitir comprobante', [
                'subscription_payment_id' => $pago->id,
                'payload' => $payload,
            ]);
        }
    }
}
