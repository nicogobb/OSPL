<?php

namespace Tests\Unit;

use App\Mail\FacturaGenerada;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\Tenant;
use App\Services\FacturacionService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FacturacionServiceTest extends TestCase
{
    private function tenantConSuscripcionYPago(): array
    {
        $tenant = Tenant::on('landlord')->create([
            'name'      => 'Tenant de prueba Facturacion',
            'slug'      => 'test-fact-'.uniqid(),
            'database'  => 'test_fact_db',
            'is_active' => true,
            'config'    => [],
        ]);

        $subscription = Subscription::create([
            'tenant_id'            => $tenant->id,
            'monto'                => 450000,
            'status'               => 'activa',
            'payer_email'          => 'facturacion@ospl.org.ar',
            'cliente_razon_social' => 'OSPL',
            'cliente_cuit'         => '30123456789',
        ]);

        $pago = SubscriptionPayment::create([
            'subscription_id'         => $subscription->id,
            'tenant_id'               => $tenant->id,
            'mercadopago_payment_id'  => 'MP-999',
            'monto'                   => 450000,
            'status'                  => 'aprobado',
            'pagado_at'               => now(),
        ]);

        return [$tenant, $subscription, $pago];
    }

    public function test_emitir_factura_encola_el_comprobante_con_los_datos_del_cliente(): void
    {
        [$tenant, $subscription, $pago] = $this->tenantConSuscripcionYPago();

        try {
            Http::fake([
                'tusfacturas.app/*' => Http::response(['error' => false], 200),
            ]);

            app(FacturacionService::class)->emitirFactura($tenant, $pago);

            Http::assertSent(fn ($request) => $request['cliente']['razon_social'] === 'OSPL'
                && $request['cliente']['documento_nro'] === '30123456789'
                && $request['comprobante']['total'] === '450000.00');
        } finally {
            $pago->delete();
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_procesar_notificacion_emitido_guarda_el_comprobante_y_manda_el_mail(): void
    {
        Mail::fake();
        [$tenant, $subscription, $pago] = $this->tenantConSuscripcionYPago();

        try {
            app(FacturacionService::class)->procesarNotificacion([
                'external_reference'   => (string) $pago->id,
                'evento'                => 'emitido',
                'comprobante_nro'       => '0001-00001234',
                'comprobante_pdf_url'   => 'https://tusfacturas.app/comprobantes/abc.pdf',
            ]);

            $pago->refresh();
            $this->assertSame('0001-00001234', $pago->tusfacturas_comprobante_id);
            $this->assertSame('https://tusfacturas.app/comprobantes/abc.pdf', $pago->tusfacturas_pdf_url);

            Mail::assertSent(FacturaGenerada::class, fn ($mail) => $mail->pago->id === $pago->id);
        } finally {
            $pago->delete();
            $subscription->delete();
            $tenant->delete();
        }
    }

    public function test_procesar_notificacion_evento_desconocido_no_rompe_ni_manda_mail(): void
    {
        Mail::fake();
        [$tenant, $subscription, $pago] = $this->tenantConSuscripcionYPago();

        try {
            app(FacturacionService::class)->procesarNotificacion([
                'external_reference' => (string) $pago->id,
                'evento'             => 'encolado',
            ]);

            $pago->refresh();
            $this->assertNull($pago->tusfacturas_comprobante_id);
            Mail::assertNothingSent();
        } finally {
            $pago->delete();
            $subscription->delete();
            $tenant->delete();
        }
    }
}
