@extends('layouts.app')
@section('title')
Autorización #{{ $autorizacion->ID_DOCUMENTO }}
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class='bx bx-file'></i> Autorización #{{ $autorizacion->ID_DOCUMENTO }}
    </h2>
    <div>
        <a href="{{ route('pdf.autorizacion', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-secondary mr-2" target="_blank">
            <i class='bx bx-printer'></i> PDF
        </a>
        @if(!in_array($autorizacion->ESTADO, ['invalidada','rechazada']))
        <button class="btn btn-danger mr-2" onclick="confirmarRechazo('{{ route('admin.autorizaciones.invalidar', $autorizacion->ID_DOCUMENTO) }}')">
            <i class='bx bx-x-circle'></i> Invalidar
        </button>
        @endif
        <a href="{{ route('admin.autorizaciones') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='bx bx-info-circle'></i> Datos de la autorización</div>
            <div class="card-body">
                @foreach([
                    'Estado' => $autorizacion->ESTADO,
                    'Título' => $autorizacion->TITULO,
                    'Tipo gestión' => $autorizacion->TIPO_GESTION,
                    'DNI Afiliado' => $autorizacion->NRO_DOC,
                    'Prestador' => $autorizacion->PRESTADOR,
                    'Profesional' => $autorizacion->PROFESIONAL,
                    'Diagnóstico' => $autorizacion->DIAGNOSTICO,
                    'Destino' => $autorizacion->DESTINO,
                    'Fecha orden' => $autorizacion->FECHA_ORDEN,
                    'Fecha vencimiento' => $autorizacion->FECHA_VENCIMIENTO,
                    'Fecha carga' => $autorizacion->FECHA_CARGA,
                    'Operador' => $autorizacion->USERNAME,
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
            <div class="card-header"><i class='bx bx-detail'></i> Detalles adicionales</div>
            <div class="card-body">
                <p class="text-muted small mb-1">Descripción</p>
                <p>{{ $autorizacion->DESCRIPCION ?: '—' }}</p>
                <p class="text-muted small mb-1">Especificación</p>
                <p>{{ $autorizacion->ESPECIFICACION ?: '—' }}</p>
                <p class="text-muted small mb-1">Observaciones</p>
                <p>{{ $autorizacion->OBSERVACIONES ?: '—' }}</p>
                @if($autorizacion->MOTIVO_RECHAZO)
                <div class="alert alert-danger mt-2 py-2">
                    <strong>Motivo rechazo:</strong> {{ $autorizacion->MOTIVO_RECHAZO }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('partials.motivo-rechazo-modal')
@endsection
