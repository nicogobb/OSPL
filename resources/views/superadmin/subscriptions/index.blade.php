@extends('superadmin.layout')
@section('title', 'Suscripciones')

@section('content')
@if(session('checkout_url'))
<div class="alert alert-info">
    <strong>Link de pago generado.</strong> Mandaselo al cliente para que cargue su tarjeta:<br>
    <code>{{ session('checkout_url') }}</code>
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Estado</th>
                    <th>Monto</th>
                    <th>Inicio</th>
                    <th>Próximo vencimiento</th>
                    <th>Último pago</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $tenant)
                @php $sub = $tenant->subscription; $vencida = $sub?->estaVencida(); @endphp
                <tr>
                    <td class="font-weight-bold">{{ $tenant->name }} <span class="text-muted small">({{ $tenant->slug }})</span></td>
                    <td>
                        @if($vencida)
                            <span class="badge badge-danger">Vencida</span>
                        @elseif($sub)
                            <span class="badge badge-{{ ['activa' => 'success', 'pendiente' => 'warning', 'pausada' => 'secondary', 'cancelada' => 'danger'][$sub->status] ?? 'secondary' }}">
                                {{ ucfirst($sub->status) }}
                            </span>
                        @else
                            <span class="badge badge-light">Sin suscripción</span>
                        @endif
                    </td>
                    <td>{{ $sub ? '$'.number_format($sub->monto, 0, ',', '.') : '—' }}</td>
                    <td class="small text-muted">{{ $sub?->fecha_inicio?->format('d/m/Y') ?: '—' }}</td>
                    <td class="small {{ $vencida ? 'text-danger font-weight-bold' : 'text-muted' }}">
                        {{ $sub?->proximo_vencimiento?->format('d/m/Y') ?: '—' }}
                    </td>
                    <td class="small text-muted">
                        @php $ultimoPago = $sub?->payments->first(); @endphp
                        @if($ultimoPago)
                            {{ $ultimoPago->pagado_at?->format('d/m/Y') ?: 'pendiente' }}
                            @if($ultimoPago->tusfacturas_pdf_url)
                                — <a href="{{ $ultimoPago->tusfacturas_pdf_url }}" target="_blank">factura</a>
                            @endif
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if(!$sub || $sub->status !== 'activa')
                        <button type="button" class="btn btn-sm btn-za" data-toggle="modal" data-target="#modal-sub-{{ $tenant->id }}">
                            {{ $sub ? 'Regenerar link' : 'Generar link de pago' }}
                        </button>
                        @endif
                    </td>
                </tr>

                <div class="modal fade" id="modal-sub-{{ $tenant->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('superadmin.subscriptions.store', $tenant->id) }}">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Suscripción — {{ $tenant->name }}</h5>
                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Monto mensual (ARS)</label>
                                        <input type="number" name="monto" class="form-control" step="0.01" min="1"
                                               value="{{ $sub->monto ?? '' }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Email de facturación</label>
                                        <input type="email" name="payer_email" class="form-control"
                                               value="{{ $sub->payer_email ?? '' }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Razón social</label>
                                        <input type="text" name="cliente_razon_social" class="form-control"
                                               value="{{ $sub->cliente_razon_social ?? $tenant->name }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>CUIT (opcional)</label>
                                        <input type="text" name="cliente_cuit" class="form-control" maxlength="11"
                                               value="{{ $sub->cliente_cuit ?? '' }}" placeholder="Sin guiones">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-za">Generar link</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay tenants cargados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
