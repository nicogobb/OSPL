@extends('layouts.app')
@section('title', 'Autorizaciones pendientes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-clipboard-check'></i> Autorizaciones pendientes de revisión</h2>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAutorizacionesPendientes">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Título</th><th>Prestador</th><th>Fecha carga</th><th>Cargada por</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($pendientes as $aut)
                <tr>
                    <td>{{ $aut->ID_DOCUMENTO }}</td>
                    <td>{{ $aut->NRO_DOC }}</td>
                    <td>{{ $aut->TITULO }}</td>
                    <td>{{ $aut->PRESTADOR }}</td>
                    <td>{{ $aut->FECHA_CARGA }}</td>
                    <td>{{ $aut->USERNAME }}</td>
                    <td>
                        <a href="{{ route('auditoria.autorizaciones.show', $aut->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i> Revisar
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay autorizaciones pendientes de revisión.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaAutorizacionesPendientes');</script>
@endpush
