@extends('layouts.app')
@section('title', 'Medicación pendiente')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-pills'></i> Medicación pendiente</h2>
    <a href="{{ route('autorizaciones.medicacion.nueva') }}" class="btn btn-primary">
        <i class='fa-solid fa-circle-plus'></i> Nueva medicación
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaMedicacion">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Paciente</th><th>Localidad</th><th>Fecha orden</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($medicaciones as $m)
                <tr>
                    <td>{{ $m->ID }}</td>
                    <td>{{ $m->NRO_DOC }}</td>
                    <td>{{ $m->afiliado->APELLIDO_NOMBRE ?? '—' }}</td>
                    <td>{{ $m->LOCALIDAD }}</td>
                    <td>{{ $m->FECHA_ORDEN }}</td>
                    <td><span class="badge badge-warning text-dark">{{ strtoupper($m->ESTADO) }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('autorizaciones.medicacion.finalizar', $m->ID) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class='fa-solid fa-check'></i> Finalizar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Sin medicaciones pendientes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaMedicacion', {paging: false, info: false});</script>
@endpush
