@extends('layouts.app')
@section('title', 'Internaciones — Liquidaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-bed'></i> Internaciones</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <div class="form-group mr-2">
                <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Nombre o DNI">
            </div>
            <button type="submit" class="btn btn-sm btn-ospl mr-1"><i class='fa-solid fa-filter'></i> Filtrar</button>
            <a href="{{ route('liquidaciones.internaciones') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaInternaciones">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Paciente</th><th>Prestación</th><th>Observaciones</th></tr>
            </thead>
            <tbody>
                @forelse($internaciones as $i)
                <tr>
                    <td>{{ $i->ID }}</td>
                    <td>{{ $i->NRO_DOC }}</td>
                    <td>{{ $i->afiliado->APELLIDO_NOMBRE ?? '—' }}</td>
                    <td>{{ $i->PRESTACION }}</td>
                    <td>{{ $i->OBSERVACIONES }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Sin resultados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $internaciones->links() }}</div>
@endsection
@push('scripts')
<script>initDT('#tablaInternaciones', {paging: false, info: false});</script>
@endpush
