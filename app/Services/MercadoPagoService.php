<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MercadoPagoService
{
    private const BASE_URL = 'https://api.mercadopago.com';

    // Crea una suscripción sin plan asociado ("con pago pendiente"): MercadoPago devuelve un
    // init_point (URL de checkout hosteada por ellos) para que el cliente cargue su tarjeta.
    // A partir de ahí MP cobra solo, todos los meses, sin que este sistema tenga que disparar nada.
    public function crearSuscripcion(
        Tenant $tenant,
        float $monto,
        string $payerEmail,
        string $clienteRazonSocial,
        ?string $clienteCuit = null,
    ): Subscription {
        $response = Http::withToken(config('services.mercadopago.access_token'))
            ->post(self::BASE_URL.'/preapproval', [
                'reason'             => "Suscripción SaludAR — {$tenant->name}",
                'external_reference' => (string) $tenant->id,
                'payer_email'        => $payerEmail,
                'back_url'           => $tenant->url(),
                'auto_recurring'     => [
                    'frequency'      => 1,
                    'frequency_type' => 'months',
                    'transaction_amount' => $monto,
                    'currency_id'    => 'ARS',
                ],
            ]);

        if ($response->failed()) {
            Log::error('MercadoPago: fallo al crear preapproval', [
                'tenant_id' => $tenant->id,
                'status'    => $response->status(),
                'body'      => $response->body(),
            ]);
            throw new \RuntimeException('No se pudo crear la suscripción en MercadoPago: '.$response->body());
        }

        $data = $response->json();

        return Subscription::updateOrCreate(
            ['tenant_id' => $tenant->id],
            [
                'mercadopago_preapproval_id' => $data['id'] ?? null,
                'monto'                => $monto,
                'status'                => 'pendiente',
                'checkout_url'          => $data['init_point'] ?? null,
                'payer_email'           => $payerEmail,
                'cliente_cuit'          => $clienteCuit,
                'cliente_razon_social'  => $clienteRazonSocial,
            ]
        );
    }

    // Dado el data.id de un webhook de tipo "payment" ya validado (firma verificada en
    // WebhookController), busca el pago contra la API de MP y refleja el resultado localmente.
    // Si el pago está aprobado, dispara la emisión de la factura.
    public function procesarPago(string $mercadopagoPaymentId): void
    {
        $response = Http::withToken(config('services.mercadopago.access_token'))
            ->get(self::BASE_URL."/v1/payments/{$mercadopagoPaymentId}");

        if ($response->failed()) {
            Log::error('MercadoPago: fallo al consultar payment', [
                'payment_id' => $mercadopagoPaymentId,
                'status'     => $response->status(),
                'body'       => $response->body(),
            ]);
            return;
        }

        $payment = $response->json();
        $tenantId = (int) ($payment['external_reference'] ?? 0);

        $subscription = Subscription::where('tenant_id', $tenantId)->first();
        if (!$subscription) {
            Log::warning('MercadoPago: payment sin tenant/suscripción asociada', ['payment' => $payment]);
            return;
        }

        $status = match ($payment['status'] ?? null) {
            'approved' => 'aprobado',
            'rejected' => 'rechazado',
            default    => 'pendiente',
        };

        $subscriptionPayment = SubscriptionPayment::updateOrCreate(
            ['mercadopago_payment_id' => $mercadopagoPaymentId],
            [
                'subscription_id' => $subscription->id,
                'tenant_id'       => $tenantId,
                'monto'           => $payment['transaction_amount'] ?? $subscription->monto,
                'status'          => $status,
                'pagado_at'       => $status === 'aprobado' ? now() : null,
            ]
        );

        if ($status === 'aprobado' && $subscription->status !== 'activa') {
            $subscription->update(['status' => 'activa']);
        }

        // La facturación automática vía TusFacturas es opcional: requiere un plan API pago que
        // hoy no está contratado (no se justifica el costo fijo con un solo cliente). Mientras
        // no haya credenciales cargadas, el pago queda registrado como aprobado igual — la
        // factura de ese cobro se sigue haciendo a mano como siempre, hasta activarlo más
        // adelante con más clientes.
        if ($status === 'aprobado'
            && !$subscriptionPayment->tusfacturas_comprobante_id
            && config('services.tusfacturas.api_key')) {
            app(FacturacionService::class)->emitirFactura($subscription->tenant, $subscriptionPayment);
        }
    }

    // Reconciliación de respaldo: el webhook es la vía normal para enterarse de cambios, pero
    // no cubre todo por sí solo — el cliente puede autorizar la tarjeta (status "authorized" en
    // MercadoPago) sin que eso dispare ningún webhook de pago, porque el primer cobro real recién
    // ocurre en el siguiente ciclo mensual. Sin esto, la suscripción queda mostrando "pendiente"
    // localmente durante todo ese tiempo aunque ya esté autorizada. Este método consulta el
    // estado real contra la API y lo refleja, sea cual sea la causa del desfasaje (autorización
    // recién hecha, un webhook que se perdió, etc.). Pensado para correr periódicamente.
    public function sincronizarEstado(Subscription $subscription): void
    {
        if (!$subscription->mercadopago_preapproval_id) {
            return;
        }

        $response = Http::withToken(config('services.mercadopago.access_token'))
            ->get(self::BASE_URL."/preapproval/{$subscription->mercadopago_preapproval_id}");

        if ($response->failed()) {
            Log::error('MercadoPago: fallo al sincronizar preapproval', [
                'subscription_id' => $subscription->id,
                'status'          => $response->status(),
                'body'            => $response->body(),
            ]);
            return;
        }

        $status = match ($response->json('status')) {
            'authorized' => 'activa',
            'paused'     => 'pausada',
            'cancelled'  => 'cancelada',
            default      => 'pendiente',
        };

        $cambios = [];
        if ($status !== $subscription->status) {
            $cambios['status'] = $status;
        }

        // fecha_inicio se fija una sola vez (la primera vez que queda autorizada); no se pisa en
        // sincronizaciones posteriores aunque MercadoPago siga mandando el mismo date_created.
        if ($status === 'activa' && !$subscription->fecha_inicio && $response->json('date_created')) {
            $cambios['fecha_inicio'] = $response->json('date_created');
        }

        if ($response->json('next_payment_date')) {
            $cambios['proximo_vencimiento'] = $response->json('next_payment_date');
        }

        if ($cambios) {
            $subscription->update($cambios);
        }
    }
}
