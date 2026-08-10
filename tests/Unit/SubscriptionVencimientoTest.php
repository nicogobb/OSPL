<?php

namespace Tests\Unit;

use App\Models\Subscription;
use App\Models\Tenant;
use Carbon\Carbon;
use Tests\TestCase;

class SubscriptionVencimientoTest extends TestCase
{
    private function subscripcion(string $status, ?string $proximoVencimiento): Subscription
    {
        return new Subscription([
            'status'               => $status,
            'proximo_vencimiento'  => $proximoVencimiento,
        ]);
    }

    public function test_no_esta_vencida_si_el_vencimiento_todavia_no_llego(): void
    {
        $sub = $this->subscripcion('activa', now()->addDays(10)->toDateString());
        $this->assertFalse($sub->estaVencida());
    }

    public function test_no_esta_vencida_dentro_del_margen_de_gracia_de_3_dias(): void
    {
        $sub = $this->subscripcion('activa', now()->subDays(2)->toDateString());
        $this->assertFalse($sub->estaVencida());
    }

    public function test_esta_vencida_pasado_el_margen_de_gracia(): void
    {
        $sub = $this->subscripcion('activa', now()->subDays(5)->toDateString());
        $this->assertTrue($sub->estaVencida());
    }

    public function test_no_esta_vencida_si_el_status_no_es_activa(): void
    {
        $sub = $this->subscripcion('pausada', now()->subDays(10)->toDateString());
        $this->assertFalse($sub->estaVencida());
    }

    public function test_no_esta_vencida_sin_fecha_de_vencimiento_cargada(): void
    {
        $sub = $this->subscripcion('activa', null);
        $this->assertFalse($sub->estaVencida());
    }

    public function test_tenant_esta_al_dia_con_suscripcion_activa_no_vencida(): void
    {
        $tenant = new Tenant();
        $tenant->setRelation('subscription', $this->subscripcion('activa', now()->addDays(10)->toDateString()));

        $this->assertTrue($tenant->estaAlDia());
    }

    public function test_tenant_no_esta_al_dia_con_suscripcion_vencida(): void
    {
        $tenant = new Tenant();
        $tenant->setRelation('subscription', $this->subscripcion('activa', now()->subDays(10)->toDateString()));

        $this->assertFalse($tenant->estaAlDia());
    }

    public function test_tenant_no_esta_al_dia_sin_suscripcion(): void
    {
        $tenant = new Tenant();
        $tenant->setRelation('subscription', null);

        $this->assertFalse($tenant->estaAlDia());
    }
}
