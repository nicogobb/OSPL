<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\MercadoPagoService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with(['subscription.payments' => fn ($q) => $q->latest()->limit(5)])
            ->orderBy('name')
            ->get();

        return view('superadmin.subscriptions.index', compact('tenants'));
    }

    public function store(Request $request, Tenant $tenant, MercadoPagoService $mercadoPago)
    {
        $request->validate([
            'monto'                 => 'required|numeric|min:1',
            'payer_email'           => 'required|email',
            'cliente_razon_social'  => 'required|string|max:255',
            'cliente_cuit'          => 'nullable|digits:11',
        ]);

        try {
            $subscription = $mercadoPago->crearSuscripcion(
                tenant: $tenant,
                monto: (float) $request->monto,
                payerEmail: $request->payer_email,
                clienteRazonSocial: $request->cliente_razon_social,
                clienteCuit: $request->cliente_cuit,
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('superadmin.subscriptions')
            ->with('success', 'Suscripción creada.')
            ->with('checkout_url', $subscription->checkout_url);
    }
}
