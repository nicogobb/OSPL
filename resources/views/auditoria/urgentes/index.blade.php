@extends('layouts.app')
@section('title', 'Autorizaciones Urgentes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-bell'></i> Autorizaciones Urgentes</h2>
    <a href="{{ route('auditoria.urgentes.nueva') }}" class="btn btn-primary">
        <i class='fa-solid fa-plus'></i> Nueva urgente
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaUrgentes">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Paciente</th><th>Título</th><th>Prestador</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($urgentes as $u)
                <tr>
                    <td>{{ $u->ID_DOCUMENTO }}</td>
                    <td>{{ $u->NRO_DOC }}</td>
                    <td>{{ $u->APELLIDO_NOMBRE }}</td>
                    <td>{{ $u->TITULO }}</td>
                    <td>{{ $u->PRESTADOR }}</td>
                    <td>{{ $u->FECHA_CARGA }}</td>
                    <td><span class="badge badge-{{ $u->ESTADO === 'FINALIZADO' ? 'success' : ($u->ESTADO === 'pendiente' ? 'warning text-dark' : 'secondary') }}">{{ strtoupper($u->ESTADO) }}</span></td>
                    <td>
                        <a href="{{ route('auditoria.urgentes.show', $u->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaUrgentes');</script>
@endpush
