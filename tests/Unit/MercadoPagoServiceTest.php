<?php

namespace Tests\Unit;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\Tenant;
use App\Services\MercadoPagoService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MercadoPagoServiceTest extends TestCase
{
    // La conexión `landlord` no queda envuelta en la transacción de test — se crea/borra a mano
    // (mismo patrón que TenantModuleToggleTest).
    private function tenantDePrueba(): Tenant
    {
        return Tenant::on('landlord')->create([
            'name'      => 'Tenant de prueba MP',
            'slug'      => 'test-mp-'.uniqid(),
            'database'  => 'test_mp_db',
            'is_active' => true,
            'config'    => [],
        ]);
    }

    public function test_crear_suscripcion_guarda_el_checkout_url_devuelto_por_mercadopago(): void
    {
        $tenant = $this->tenantDePrueba();

        try {
            Http::fake([
                'api.mercadopago.com/preapproval' => Http::response([
                    'id'          => 'MP-PREAPPROVAL-123',
                    'init_point'  => 'https://mercadopago.com/checkout/MP-PREAPPROVAL-123',
                ], 201),
            ]);

            $subscription = app(MercadoPagoService::class)->crearSuscripcion(
                tenant: $tenant,
                monto: 450000,
                payerEmail: 'facturacion@ospl.org.ar',
                clienteRazonSocial: 'OSPL',
                clienteCuit: '30123456789',
            );

            $this->assertSame('MP-PREAPPROVAL-123', $subscription->mercadopago_preapproval_id);
            $this->assertSame('https://mercadopago.com/checkout/MP-PREAPPROVAL-123', $subscription->checkout_url);
            $this->assertSame('pendiente', $subscription->status);
            $this->assertSame('30123456789', $subscription->cliente_cuit);

            Http::assertSent(fn ($request) => $request->url() === 'https://api.mercadopago.com/preapproval'
                && $request['auto_recurring']['transaction_amount'] == 450000
                && $request['auto_recurring']['frequency_type'] === 'months');
        } finally {
            Subscription::where('tenant_id', $tenant->id)->delete();
            $tenant->delete();
        }
    }

    public function test_crear_suscripcion_lanza_excepcion_si_mercadopago_rechaza_la_request(): void
    {
        $tenant = $this->tenantDePrueba();

        try {
            Http::fake([
                'api.mercadopago.com/preapproval' => Http::response(['message' => 'invalid token'], 401),
            ]);

            $this->expectException(\RuntimeException::class);

            app(MercadoPagoService::class)->crearSuscripcion(
                tenant: $tenant,
                monto: 450000,
                payerEmail: 'facturacion@ospl.org.ar',
                clienteRazonSocial: 'OSPL',
            );
        } finally {
            $tenant->delete();
        }
    }

    public function test_procesar_pago_aprobado_crea_el_registro_y_dispara_la_factura_si_tusfacturas_esta_configurado(): void
    {
        Mail::fake();
        config(['services.tusfacturas.api_key' => 'test-key']);
        $tenant = $this->tenantDePrueba();
        $subscription = Subscription::create([
            'tenant_id'            => $tenant->id,
            'monto'                => 450000,
            'status'               => 'pendiente',
            'payer_email'          => 'facturacion@ospl.org.ar',
            'cliente_razon_social' => 'OSPL',
        ]);

        try {
            Http::fake([
                'api.mercadopago.com/v1/payments/*' => Http::response([
                    'id'                  => 999,
                    'status'              => 'approved',
                    'transaction_amount'  => 450000,
                    'external_reference'  => (string) $tenant->id,
                ], 200),
                // FacturacionService::emitirFactura() se dispara como consecuencia — se fakea
                // también para que el test no dependa de la disponibilidad real de TusFacturas.
                'tusfacturas.app/*' => Http::response(['error' => false], 200),
            ]);

            app(MercadoPagoService::class)->procesarPago('999');

            $subscription->refresh();
            $this->assertSame('activa', $subscription->status);

            $pago = SubscriptionPayment::where('mercadopago_payment_id', '999')->first();
            $this->assertNotNull($pago);
            $this->assertSame('aprobado', $pago->status);
            $this->assertNotNull($pago->pagado_at);

            Http::assertSent(fn ($request) => str_contains($request->url(), 'tusfacturas.app'));
        } finally {
            SubscriptionPayment::where('subscription_id', $subscription->id)->delete();
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_procesar_pago_aprobado_no_llama_a_tusfacturas_si_no_esta_configurado(): void
    {
        Mail::fake();
        config(['services.tusfacturas.api_key' => null]);
        $tenant = $this->tenantDePrueba();
        $subscription = Subscription::create([
            'tenant_id'            => $tenant->id,
            'monto'                => 450000,
            'status'               => 'pendiente',
            'payer_email'          => 'facturacion@ospl.org.ar',
            'cliente_razon_social' => 'OSPL',
        ]);

        try {
            Http::fake([
                'api.mercadopago.com/v1/payments/*' => Http::response([
                    'id'                  => 998,
                    'status'              => 'approved',
                    'transaction_amount'  => 450000,
                    'external_reference'  => (string) $tenant->id,
                ], 200),
            ]);

            app(MercadoPagoService::class)->procesarPago('998');

            $pago = SubscriptionPayment::where('mercadopago_payment_id', '998')->first();
            $this->assertNotNull($pago);
            $this->assertSame('aprobado', $pago->status);
            $this->assertNull($pago->tusfacturas_comprobante_id);

            Http::assertNotSent(fn ($request) => str_contains($request->url(), 'tusfacturas.app'));
        } finally {
            SubscriptionPayment::where('subscription_id', $subscription->id)->delete();
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_sincronizar_estado_actualiza_a_activa_cuando_mercadopago_dice_authorized(): void
    {
        $tenant = $this->tenantDePrueba();
        $subscription = Subscription::create([
            'tenant_id'                  => $tenant->id,
            'monto'                      => 1000,
            'status'                     => 'pendiente',
            'mercadopago_preapproval_id' => 'PA-123',
            'payer_email'                => 'facturacion@ospl.org.ar',
            'cliente_razon_social'       => 'OSPL',
        ]);

        try {
            Http::fake([
                'api.mercadopago.com/preapproval/PA-123' => Http::response(['status' => 'authorized'], 200),
            ]);

            app(MercadoPagoService::class)->sincronizarEstado($subscription);

            $this->assertSame('activa', $subscription->fresh()->status);
        } finally {
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_sincronizar_estado_completa_fecha_inicio_y_proximo_vencimiento(): void
    {
        $tenant = $this->tenantDePrueba();
        $subscription = Subscription::create([
            'tenant_id'                  => $tenant->id,
            'monto'                      => 1000,
            'status'                     => 'pendiente',
            'mercadopago_preapproval_id' => 'PA-456',
            'payer_email'                => 'facturacion@ospl.org.ar',
            'cliente_razon_social'       => 'OSPL',
        ]);

        try {
            Http::fake([
                'api.mercadopago.com/preapproval/PA-456' => Http::response([
                    'status'             => 'authorized',
                    'date_created'       => '2026-08-09T07:11:49.000-04:00',
                    'next_payment_date'  => '2026-09-09T07:15:12.000-04:00',
                ], 200),
            ]);

            app(MercadoPagoService::class)->sincronizarEstado($subscription);
            $subscription->refresh();

            $this->assertNotNull($subscription->fecha_inicio);
            $this->assertSame('2026-09-09', $subscription->proximo_vencimiento->toDateString());
        } finally {
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_sincronizar_estado_no_pisa_fecha_inicio_ya_cargada(): void
    {
        $tenant = $this->tenantDePrueba();
        // startOfSecond() para no comparar contra microsegundos que MySQL trunca al guardar.
        $fechaOriginal = now()->subMonth()->startOfSecond();
        $subscription = Subscription::create([
            'tenant_id'                  => $tenant->id,
            'monto'                      => 1000,
            'status'                     => 'activa',
            'mercadopago_preapproval_id' => 'PA-789',
            'payer_email'                => 'facturacion@ospl.org.ar',
            'cliente_razon_social'       => 'OSPL',
            'fecha_inicio'               => $fechaOriginal,
        ]);

        try {
            Http::fake([
                'api.mercadopago.com/preapproval/PA-789' => Http::response([
                    'status'             => 'authorized',
                    'date_created'       => now()->toIso8601String(),
                    'next_payment_date'  => now()->addMonth()->toIso8601String(),
                ], 200),
            ]);

            app(MercadoPagoService::class)->sincronizarEstado($subscription);
            $subscription->refresh();

            $this->assertTrue($subscription->fecha_inicio->equalTo($fechaOriginal));
        } finally {
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_sincronizar_estado_no_toca_nada_sin_preapproval_id(): void
    {
        $tenant = $this->tenantDePrueba();
        $subscription = Subscription::create([
            'tenant_id'            => $tenant->id,
            'monto'                => 1000,
            'status'               => 'pendiente',
            'payer_email'          => 'facturacion@ospl.org.ar',
            'cliente_razon_social' => 'OSPL',
        ]);

        try {
            Http::fake();

            app(MercadoPagoService::class)->sincronizarEstado($subscription);

            $this->assertSame('pendiente', $subscription->fresh()->status);
            Http::assertNothingSent();
        } finally {
            $subscription->delete();
            $tenant->delete();
        }
    }
}
