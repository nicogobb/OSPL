@extends('layouts.app')

@section('title', 'Auditoría')

@section('content')
<h2 class="page-title"><i class='fa-solid fa-bell'></i> Panel de Auditoría</h2>

<div class="row mb-3">
    <div class="col">
        <a href="{{ route('auditoria.urgentes.nueva') }}" class="btn btn-primary mr-2">
            <i class='fa-solid fa-plus'></i> Nueva Autorización Urgente
        </a>
        <a href="{{ route('auditoria.urgentes') }}" class="btn btn-outline-secondary">
            <i class='fa-solid fa-list-ul'></i> Ver Urgentes
        </a>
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
