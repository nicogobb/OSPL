@extends('layouts.app')

@section('title', 'Auditoría')

@section('content')
<h2 class="page-title"><i class='fa-solid fa-bell'></i> Panel de Auditoría</h2>

<div class="d-flex flex-wrap mb-3" style="gap:8px;">
    <a href="{{ route('auditoria.autorizaciones') }}" class="btn btn-primary">
        <i class='fa-solid fa-clipboard-check'></i> Ver autorizaciones pendientes
        @if($pendientes->count())<span class="badge badge-light ml-1">{{ $pendientes->count() }}</span>@endif
    </a>
    <a href="{{ route('auditoria.urgentes.nueva') }}" class="btn btn-outline-primary">
        <i class='fa-solid fa-plus'></i> Nueva Autorización Urgente
    </a>
    <a href="{{ route('auditoria.urgentes') }}" class="btn btn-outline-secondary">
        <i class='fa-solid fa-list-ul'></i> Ver Urgentes
    </a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-header">Autorizaciones pendientes de revisión</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Afiliado (DNI)</th><th>Título</th><th>Fecha carga</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendientes as $aut)
                <tr>
                    <td>{{ $aut->ID_DOCUMENTO }}</td>
                    <td>{{ $aut->NRO_DOC }}</td>
                    <td>{{ $aut->TITULO }}</td>
                    <td>{{ $aut->FECHA_CARGA }}</td>
                    <td>
                        <a href="{{ route('auditoria.autorizaciones.show', $aut->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i> Revisar
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">No hay autorizaciones pendientes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Últimas urgentes pendientes</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Afiliado (DNI)</th><th>Título</th><th>Fecha carga</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($urgentes as $aut)
                <tr>
                    <td>{{ $aut->ID_DOCUMENTO }}</td>
                    <td>{{ $aut->NRO_DOC }}</td>
                    <td>{{ $aut->TITULO }}</td>
                    <td>{{ $aut->FECHA_CARGA }}</td>
                    <td><span class="badge badge-warning">{{ $aut->ESTADO }}</span></td>
                    <td>
                        <a href="{{ route('auditoria.urgentes.show', $aut->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No hay urgentes pendientes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
