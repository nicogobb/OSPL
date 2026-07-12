@extends('layouts.app')
@section('title', 'Medicación — Liquidaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-capsules'></i> Medicación</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <div class="form-group mr-2">
                <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="DNI">
            </div>
            <div class="form-group mr-2">
                <select name="estado" class="form-control form-control-sm">
                    <option value="">Todos los estados</option>
                    <option value="AUTORIZADO" {{ request('estado') === 'AUTORIZADO' ? 'selected' : '' }}>Autorizado</option>
                    <option value="PENDIENTE" {{ request('estado') === 'PENDIENTE' ? 'selected' : '' }}>Pendiente</option>
                </select>
            </div>
            <button type="submit" class="btn btn-sm btn-primary mr-1"><i class='fa-solid fa-filter'></i> Filtrar</button>
            <a href="{{ route('liquidaciones.medicacion') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaMedicacion">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Paciente</th><th>Localidad</th><th>Fecha orden</th><th>Fecha aut.</th><th>Estado</th></tr>
            </thead>
            <tbody>
                @forelse($medicaciones as $m)
                <tr>
                    <td>{{ $m->ID }}</td>
                    <td>{{ $m->NRO_DOC }}</td>
                    <td>{{ $m->afiliado->APELLIDO_NOMBRE ?? '—' }}</td>
                    <td>{{ $m->LOCALIDAD }}</td>
                    <td>{{ $m->FECHA_ORDEN }}</td>
                    <td>{{ $m->FECHA_AUTORIZADO }}</td>
                    <td>
                        <span class="badge badge-{{ $m->ESTADO === 'AUTORIZADO' ? 'success' : 'warning text-dark' }}">
                            {{ strtoupper($m->ESTADO) }}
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
<div class="mt-3">{{ $medicaciones->links() }}</div>
@endsection
@push('scripts')
<script>initDT('#tablaMedicacion', {paging: false, info: false});</script>
@endpush
