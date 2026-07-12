@extends('layouts.app')
@section('title', 'Historia Clínica — ' . $afiliado->APELLIDO_NOMBRE)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class="fa-solid fa-folder-open"></i> Historia clínica — {{ $afiliado->APELLIDO_NOMBRE }}
    </h2>
    <a href="{{ route('saludmental.autorizaciones') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-header">Datos del afiliado</div>
    <div class="card-body row">
        <div class="col-md-3 mb-1"><span class="text-muted small">DNI:</span><br>{{ $afiliado->NRO_DOC }}</div>
        <div class="col-md-3 mb-1"><span class="text-muted small">Teléfono:</span><br>{{ $afiliado->TELEFONO ?: '—' }}</div>
        <div class="col-md-3 mb-1"><span class="text-muted small">Celular:</span><br>{{ $afiliado->CELULAR ?: '—' }}</div>
        <div class="col-md-3 mb-1"><span class="text-muted small">Email:</span><br>{{ $afiliado->EMAIL ?: '—' }}</div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Registros de historia clínica</div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0" id="tablaHC">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Observaciones</th>
                    <th>Fecha carga</th>
                    <th>Cargado por</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historias as $h)
                <tr>
                    <td>{{ $h->ID }}</td>
                    <td>{{ $h->OBSERVACIONES ?: '—' }}</td>
                    <td>{{ $h->FECHA_CARGA }}</td>
                    <td>{{ $h->USER_ID }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Sin registros de historia clínica.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex gap-2 mt-3">
    <a href="{{ route('saludmental.evolucion', $afiliado->NRO_DOC) }}" class="btn btn-secondary">
        <i class="fa-solid fa-chart-line"></i> Ver evolución
    </a>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaHC', {order: [[0, 'desc']]});</script>
@endpush
