<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\MercadoPagoService;
use Illuminate\Console\Command;

class SincronizarSuscripciones extends Command
{
    protected $signature   = 'subscriptions:sync';
    protected $description = 'Reconcilia el estado local de cada suscripción contra la API de MercadoPago (respaldo por si un webhook no llega)';

    public function handle(MercadoPagoService $mercadoPago): int
    {
        $subscriptions = Subscription::whereNotIn('status', ['cancelada'])
            ->whereNotNull('mercadopago_preapproval_id')
            ->get();

        foreach ($subscriptions as $subscription) {
            $estadoPrevio = $subscription->status;
            $mercadoPago->sincronizarEstado($subscription);

            if ($subscription->fresh()->status !== $estadoPrevio) {
                $this->info("Tenant #{$subscription->tenant_id}: {$estadoPrevio} → {$subscription->fresh()->status}");
            }
        }

        $this->info("Sincronizadas {$subscriptions->count()} suscripciones.");

        return 0;
    }
}
