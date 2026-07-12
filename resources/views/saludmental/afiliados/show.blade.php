@extends('layouts.app')
@section('title', 'Afiliado')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center">
        <h2 class="page-title mb-0 mr-2">
            <i class='fa-solid fa-user'></i> {{ $afiliado->APELLIDO_NOMBRE }}
            <small class="text-muted" style="font-size:.65em">DNI {{ $afiliado->NRO_DOC }}</small>
        </h2>
        @if($afiliado->isBaja())
            <span class="badge badge-danger" style="font-size:.85rem">BAJA</span>
        @else
            <span class="badge badge-success" style="font-size:.85rem">ACTIVO</span>
        @endif
    </div>
    <a href="{{ route('saludmental.afiliados') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($afiliado->isBaja())
<div class="alert alert-danger">
    <i class='fa-solid fa-circle-exclamation'></i>
    Este afiliado está <strong>dado de baja</strong>.
</div>
@endif

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header"><i class='fa-solid fa-id-card'></i> Datos</div>
            <div class="card-body">
                @foreach([
                    'CUIL' => $afiliado->CUIL,
                    'Provincia' => $afiliado->PROVINCIA,
                    'Domicilio' => $afiliado->DOMICILIO,
                    'Celular' => $afiliado->CELULAR ?: $afiliado->TELEFONO,
                    'Email' => $afiliado->EMAIL,
                    'Prestación' => $afiliado->PRESTACION,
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
        <div class="card shadow-sm h-100">
            <div class="card-header"><i class='fa-solid fa-notes-medical'></i> Salud Mental</div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('saludmental.hc', $afiliado->NRO_DOC) }}" class="btn btn-dark">
                    <i class='fa-solid fa-file-medical'></i> Historia clínica
                </a>
                <a href="{{ route('saludmental.evolucion', $afiliado->NRO_DOC) }}" class="btn btn-dark mt-2">
                    <i class='fa-solid fa-chart-line'></i> Evolución
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
