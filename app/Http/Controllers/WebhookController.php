<?php

namespace App\Http\Controllers;

use App\Services\FacturacionService;
use App\Services\MercadoPagoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    // MercadoPago solo notifica que "algo pasó" (type=payment, data.id=...); el detalle del
    // pago se consulta aparte en MercadoPagoService::procesarPago(). Antes de tocar nada se
    // valida la firma: si no es válida, se rechaza sin procesar — cualquiera podría pegarle a
    // esta URL simulando un pago aprobado si no se verificara esto.
    public function mercadopago(Request $request, MercadoPagoService $mercadoPago)
    {
        if (!$this->firmaMercadoPagoValida($request)) {
            Log::warning('Webhook MercadoPago: firma inválida', [
                'url'     => $request->fullUrl(),
                'query'   => $request->query(),
                'body'    => $request->getContent(),
                'headers' => $request->headers->all(),
            ]);
            return response('firma inválida', 401);
        }

        if ($request->input('type') === 'payment') {
            $paymentId = data_get($request->input('data'), 'id');
            if ($paymentId) {
                $mercadoPago->procesarPago((string) $paymentId);
            }
        }

        return response('ok', 200);
    }

    private function firmaMercadoPagoValida(Request $request): bool
    {
        $secret = config('services.mercadopago.webhook_secret');
        if (!$secret) {
            // Sin secret configurado no hay forma de validar — mejor rechazar que aceptar a ciegas.
            return false;
        }

        $header = $request->header('x-signature', '');
        $requestId = $request->header('x-request-id', '');
        // MercadoPago manda "?data.id=..." en la URL, pero PHP reemplaza los puntos por
        // guiones bajos en los nombres de parámetros de query al parsearlos — por eso se lee
        // "data_id" y no "data.id" literal.
        $dataId = $request->query('data_id', '');

        $partes = [];
        foreach (explode(',', $header) as $par) {
            [$k, $v] = array_pad(explode('=', $par, 2), 2, null);
            if ($k !== null) {
                $partes[trim($k)] = trim((string) $v);
            }
        }

        $ts = $partes['ts'] ?? null;
        $v1 = $partes['v1'] ?? null;
        if (!$ts || !$v1) {
            return false;
        }

        $template = "id:{$dataId};request-id:{$requestId};ts:{$ts};";
        $esperado = hash_hmac('sha256', $template, $secret);

        return hash_equals($esperado, $v1);
    }

    // TusFacturas.app notifica el resultado de una factura encolada (evento: encolado|emitido|error).
    public function tusfacturas(Request $request, FacturacionService $facturacion)
    {
        $token = config('services.tusfacturas.webhook_token');
        if (!$token || $request->header('TF-WebhookToken') !== $token) {
            Log::warning('Webhook TusFacturas: token inválido');
            return response('token inválido', 401);
        }

        $facturacion->procesarNotificacion($request->all());

        return response('ok', 200);
    }
}
