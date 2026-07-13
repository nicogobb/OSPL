@extends('layouts.app')
@section('title', 'Historia Clínica — ' . $afiliado->APELLIDO_NOMBRE)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class="fa-solid fa-folder-open"></i> Historia clínica — {{ $afiliado->APELLIDO_NOMBRE }}
    </h2>
    <a href="{{ route('liquidaciones.afiliados.show', $afiliado->NRO_DOC) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-header">Registros existentes</div>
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
@endsection
@push('scripts')
<script>initDT('#tablaHC', {order: [[0,'desc']]});</script>
@endpush
