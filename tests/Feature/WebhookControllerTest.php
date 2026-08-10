<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebhookControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.mercadopago.webhook_secret' => 'test-secret']);
        config(['services.tusfacturas.webhook_token'  => 'test-tf-token']);
    }

    private function firmaValida(string $dataId, string $requestId, string $ts): string
    {
        $template = "id:{$dataId};request-id:{$requestId};ts:{$ts};";
        $v1 = hash_hmac('sha256', $template, 'test-secret');

        return "ts={$ts},v1={$v1}";
    }

    public function test_webhook_mercadopago_rechaza_firma_invalida(): void
    {
        $this->postJson('/webhooks/mercadopago?data.id=123', ['type' => 'payment', 'data' => ['id' => '123']], [
            'x-signature'  => 'ts=1,v1=firmatrucha',
            'x-request-id' => 'req-1',
        ])->assertStatus(401);
    }

    public function test_webhook_mercadopago_procesa_pago_aprobado_con_firma_valida(): void
    {
        $tenant = Tenant::on('landlord')->create([
            'name' => 'Tenant webhook test', 'slug' => 'test-wh-'.uniqid(),
            'database' => 'test_wh_db', 'is_active' => true, 'config' => [],
        ]);
        $subscription = Subscription::create([
            'tenant_id' => $tenant->id, 'monto' => 450000, 'status' => 'pendiente',
            'payer_email' => 'facturacion@ospl.org.ar', 'cliente_razon_social' => 'OSPL',
        ]);

        try {
            Http::fake([
                'api.mercadopago.com/v1/payments/*' => Http::response([
                    'id' => 555, 'status' => 'approved', 'transaction_amount' => 450000,
                    'external_reference' => (string) $tenant->id,
                ], 200),
                'tusfacturas.app/*' => Http::response(['error' => false], 200),
            ]);

            $ts = (string) time();
            $requestId = 'req-abc';
            $signature = $this->firmaValida('555', $requestId, $ts);

            $this->postJson('/webhooks/mercadopago?data.id=555', ['type' => 'payment', 'data' => ['id' => '555']], [
                'x-signature'  => $signature,
                'x-request-id' => $requestId,
            ])->assertStatus(200);

            $this->assertDatabaseHas('subscription_payments', [
                'mercadopago_payment_id' => '555',
                'status'                 => 'aprobado',
            ], 'landlord');
        } finally {
            SubscriptionPayment::where('subscription_id', $subscription->id)->delete();
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_webhook_tusfacturas_rechaza_token_invalido(): void
    {
        $this->postJson('/webhooks/tusfacturas', ['evento' => 'emitido'], [
            'TF-WebhookToken' => 'token-trucho',
        ])->assertStatus(401);
    }

    public function test_webhook_tusfacturas_acepta_token_valido(): void
    {
        $this->postJson('/webhooks/tusfacturas', ['evento' => 'encolado', 'external_reference' => '0'], [
            'TF-WebhookToken' => 'test-tf-token',
        ])->assertStatus(200);
    }
}
