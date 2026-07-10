@extends('layouts.app')
@section('title')
Urgente #{{ $urgente->ID_DOCUMENTO }}
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class='fa-solid fa-bell'></i> Urgente #{{ $urgente->ID_DOCUMENTO }}
    </h2>
    <div>
        <a href="{{ route('pdf.urgente', $urgente->ID_DOCUMENTO) }}" class="btn btn-secondary mr-2" target="_blank">
            <i class='fa-solid fa-print'></i> PDF
        </a>
        @if(!in_array($urgente->ESTADO, ['invalidada','rechazada']))
        <button class="btn btn-danger mr-2" onclick="confirmarRechazo('{{ route('auditoria.urgentes.invalidar', $urgente->ID_DOCUMENTO) }}')">
            <i class='fa-solid fa-circle-xmark'></i> Rechazar
        </button>
        @endif
        <a href="{{ route('auditoria.urgentes') }}" class="btn btn-secondary">
            <i class='fa-solid fa-arrow-left'></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-user'></i> Afiliado</div>
            <div class="card-body">
                @foreach([
                    'Nombre' => $urgente->APELLIDO_NOMBRE,
                    'DNI' => $urgente->NRO_DOC,
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-file-lines'></i> Autorización urgente</div>
            <div class="card-body">
                @foreach([
                    'Estado' => $urgente->ESTADO,
                    'Título' => $urgente->TITULO,
                    'Diagnóstico' => $urgente->DIAGNOSTICO,
                    'Prestador' => $urgente->PRESTADOR,
                    'Fecha carga' => $urgente->FECHA_CARGA,
                    'Operador' => $urgente->USERNAME,
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@if($urgente->DESCRIPCION || $urgente->OBSERVACIONES)
<div class="card shadow-sm mb-3">
    <div class="card-body row">
        @if($urgente->DESCRIPCION)
        <div class="col-md-6">
            <p class="text-muted small mb-1">Descripción</p>
            <p>{{ $urgente->DESCRIPCION }}</p>
        </div>
        @endif
        @if($urgente->OBSERVACIONES)
        <div class="col-md-6">
            <p class="text-muted small mb-1">Observaciones</p>
            <p>{{ $urgente->OBSERVACIONES }}</p>
        </div>
        @endif
    </div>
</div>
@endif

@if($urgente->MOTIVO_RECHAZO)
<div class="alert alert-danger">
    <strong>Rechazo:</strong> {{ $urgente->MOTIVO_RECHAZO }}
</div>
@endif

@include('partials.motivo-rechazo-modal')
@endsection
