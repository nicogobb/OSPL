@extends('layouts.app')
@section('title', 'Autorizaciones — Liquidaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-file'></i> Autorizaciones para Liquidar</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <div class="form-group mr-2">
                <label class="mr-1">Prestador</label>
                <input type="text" name="prestador" class="form-control form-control-sm" value="{{ request('prestador') }}" placeholder="Filtrar por prestador">
            </div>
            <div class="form-group mr-2">
                <label class="mr-1">Desde</label>
                <input type="date" name="desde" class="form-control form-control-sm" value="{{ request('desde') }}">
            </div>
            <div class="form-group mr-2">
                <label class="mr-1">Hasta</label>
                <input type="date" name="hasta" class="form-control form-control-sm" value="{{ request('hasta') }}">
            </div>
            <button type="submit" class="btn btn-sm btn-ospl mr-1"><i class='fa-solid fa-filter'></i> Filtrar</button>
            <a href="{{ route('liquidaciones.autorizaciones') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAutsLiq">
            <thead>
                <tr>
                    <th>#</th><th>DNI</th><th>Paciente</th><th>Título</th>
                    <th>Prestador</th><th>Fecha aut.</th><th>Auditor</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($autorizaciones as $a)
                <tr>
                    <td>{{ $a->ID_DOCUMENTO }}</td>
                    <td>{{ $a->NRO_DOC }}</td>
                    <td>{{ $a->afiliado->APELLIDO_NOMBRE ?? '—' }}</td>
                    <td>{{ $a->TITULO }}</td>
                    <td>{{ $a->PRESTADOR }}</td>
                    <td>{{ $a->FECHA_AUTORIZADO }}</td>
                    <td>{{ $a->AUDITOR }}</td>
                    <td>
                        <a href="{{ route('liquidaciones.autorizaciones.show', $a->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-3">Sin resultados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $autorizaciones->links() }}</div>
@endsection
@push('scripts')
<script>initDT('#tablaAutsLiq', {paging: false, info: false});</script>
@endpush
