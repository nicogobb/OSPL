@extends('layouts.app')
@section('title', 'Autorización #' . $autorizacion->ID_DOCUMENTO)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class="fa-solid fa-file-medical"></i> Autorización #{{ $autorizacion->ID_DOCUMENTO }}</h2>
    <div class="d-flex gap-2">
        @if(in_array($autorizacion->ESTADO, ['pendiente','PENDIENTE']))
        <a href="{{ route('saludmental.autorizaciones.edit', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square"></i> Procesar
        </a>
        @endif
        @if(!in_array($autorizacion->ESTADO, ['INVALIDADA','RECHAZADO']))
        <button class="btn btn-danger" onclick="confirmarRechazo('{{ route('saludmental.autorizaciones.invalidar', $autorizacion->ID_DOCUMENTO) }}')">
            <i class="fa-solid fa-circle-xmark"></i> Invalidar
        </button>
        @endif
        <a href="{{ route('saludmental.autorizaciones') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

@if($afiliado)
<div class="card shadow-sm mb-3">
    <div class="card-header"><i class="fa-solid fa-user"></i> Afiliado</div>
    <div class="card-body row">
        <div class="col-md-6 mb-2"><span class="text-muted small">Nombre:</span><br>{{ $afiliado->APELLIDO_NOMBRE }}</div>
        <div class="col-md-6 mb-2"><span class="text-muted small">DNI:</span><br>{{ $afiliado->NRO_DOC }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">Teléfono:</span><br>{{ $afiliado->TELEFONO ?: '—' }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">Celular:</span><br>{{ $afiliado->CELULAR ?: '—' }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">Email:</span><br>{{ $afiliado->EMAIL ?: '—' }}</div>
    </div>
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body row">
        @foreach([
            'DNI'           => $autorizacion->NRO_DOC,
            'Prestación'    => $autorizacion->TITULO,
            'Estado'        => $autorizacion->ESTADO,
            'Tipo gestión'  => $autorizacion->TIPO_GESTION,
            'Prestador'     => $autorizacion->PRESTADOR,
            'Profesional'   => $autorizacion->PROFESIONAL,
            'Diagnóstico'   => $autorizacion->DIAGNOSTICO,
            'Fecha orden'   => $autorizacion->FECHA_ORDEN,
            'Fecha venc.'   => $autorizacion->FECHA_VENCIMIENTO,
            'Auditor'       => $autorizacion->AUDITOR,
            'Cargado por'   => $autorizacion->USERNAME,
            'Observaciones' => $autorizacion->OBSERVACIONES,
        ] as $label => $value)
        <div class="col-md-6 mb-2">
            <span class="text-muted small">{{ $label }}:</span><br>
            <span>{{ $value ?: '—' }}</span>
        </div>
        @endforeach

        @if($autorizacion->MOTIVO_RECHAZO && in_array($autorizacion->ESTADO, ['INVALIDADA','RECHAZADO']))
        <div class="col-12 mt-2">
            <div class="alert alert-danger mb-0">
                <strong>Motivo de rechazo:</strong> {{ $autorizacion->MOTIVO_RECHAZO }}
            </div>
        </div>
        @endif
    </div>
</div>

@if($afiliado)
<div class="d-flex gap-2 mt-3">
    <a href="{{ route('saludmental.evolucion', $autorizacion->NRO_DOC) }}" class="btn btn-secondary">
        <i class="fa-solid fa-chart-line"></i> Evolución
    </a>
    <a href="{{ route('saludmental.hc', $autorizacion->NRO_DOC) }}" class="btn btn-secondary">
        <i class="fa-solid fa-folder-open"></i> Historia clínica
    </a>
</div>
@endif

@include('partials.motivo-rechazo-modal')
@endsection
