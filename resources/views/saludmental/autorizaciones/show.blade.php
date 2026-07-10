@extends('layouts.app')
@section('title', 'Autorización')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-file'></i> Autorización #{{ $autorizacion->ID_DOCUMENTO }}</h2>
    <div>
        <a href="{{ route('saludmental.autorizaciones.edit', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-warning mr-2">
            <i class='fa-solid fa-pen'></i> Editar
        </a>
        <a href="{{ route('saludmental.evolucion', $autorizacion->NRO_DOC) }}" class="btn btn-secondary mr-2">
            <i class='fa-solid fa-chart-line'></i> Evolución
        </a>
        <a href="{{ route('saludmental.autorizaciones') }}" class="btn btn-secondary">
            <i class='fa-solid fa-arrow-left'></i> Volver
        </a>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body row">
        @foreach([
            'DNI' => $autorizacion->NRO_DOC,
            'Título' => $autorizacion->TITULO,
            'Estado' => $autorizacion->ESTADO,
            'Tipo gestión' => $autorizacion->TIPO_GESTION,
            'Prestador' => $autorizacion->PRESTADOR,
            'Profesional' => $autorizacion->PROFESIONAL,
            'Diagnóstico' => $autorizacion->DIAGNOSTICO,
            'Fecha orden' => $autorizacion->FECHA_ORDEN,
            'Fecha venc.' => $autorizacion->FECHA_VENCIMIENTO,
            'Operador' => $autorizacion->USERNAME,
            'Descripción' => $autorizacion->DESCRIPCION,
            'Observaciones' => $autorizacion->OBSERVACIONES,
        ] as $label => $value)
        <div class="col-md-6 mb-2">
            <span class="text-muted small">{{ $label }}: </span>
            <span>{{ $value ?: '—' }}</span>
        </div>
        @endforeach
    </div>
</div>
@endsection
