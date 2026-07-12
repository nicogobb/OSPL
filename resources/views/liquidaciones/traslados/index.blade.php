@extends('layouts.app')
@section('title', 'Traslados — Liquidaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-car'></i> Traslados</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <div class="form-group mr-2">
                <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Nombre o DNI">
            </div>
            <div class="form-group mr-2">
                <select name="estado" class="form-control form-control-sm">
                    <option value="">Todos los estados</option>
                    <option value="AUTORIZADO" {{ request('estado') === 'AUTORIZADO' ? 'selected' : '' }}>Autorizado</option>
                    <option value="PENDIENTE" {{ request('estado') === 'PENDIENTE' ? 'selected' : '' }}>Pendiente</option>
                    <option value="RECHAZADO" {{ request('estado') === 'RECHAZADO' ? 'selected' : '' }}>Rechazado</option>
                </select>
            </div>
            <button type="submit" class="btn btn-sm btn-primary mr-1"><i class='fa-solid fa-filter'></i> Filtrar</button>
            <a href="{{ route('liquidaciones.traslados') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaTraslados">
            <thead>
                <tr>
                    <th>#</th><th>DNI</th><th>Paciente</th><th>Desde</th>
                    <th>Hasta</th><th>Fecha traslado</th><th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($traslados as $t)
                <tr>
                    <td>{{ $t->ID }}</td>
                    <td>{{ $t->NRO_DOC }}</td>
                    <td>{{ $t->APEYNOM }}</td>
                    <td>{{ $t->DESDE_LOCALIDAD }}</td>
                    <td>{{ $t->HASTA_LOCALIDAD }}</td>
                    <td>{{ $t->FECHA_TRASLADO }}</td>
                    <td>
                        <span class="badge badge-{{ $t->ESTADO === 'AUTORIZADO' ? 'success' : ($t->ESTADO === 'PENDIENTE' ? 'warning text-dark' : 'secondary') }}">
                            {{ strtoupper($t->ESTADO) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Sin resultados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $traslados->links() }}</div>
@endsection
@push('scripts')
<script>initDT('#tablaTraslados', {paging: false, info: false});</script>
@endpush
