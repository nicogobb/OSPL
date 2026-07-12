@extends('layouts.app')
@section('title', 'Procesar Autorización #' . $autorizacion->ID_DOCUMENTO)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class="fa-solid fa-pen-to-square"></i> Procesar autorización #{{ $autorizacion->ID_DOCUMENTO }}
    </h2>
    <a href="{{ route('saludmental.autorizaciones') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

{{-- Datos del afiliado --}}
@if($afiliado)
<div class="card shadow-sm mb-3">
    <div class="card-header"><i class="fa-solid fa-user"></i> Afiliado — DNI {{ $afiliado->NRO_DOC }}</div>
    <div class="card-body row">
        <div class="col-md-4 mb-2"><span class="text-muted small">Nombre:</span><br>{{ $afiliado->APELLIDO_NOMBRE }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">F. Nacimiento:</span><br>{{ $afiliado->FECHA_NACIMIENTO ?: '—' }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">Domicilio:</span><br>{{ $afiliado->DOMICILIO ?: '—' }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">Teléfono:</span><br>{{ $afiliado->TELEFONO ?: '—' }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">Celular:</span><br>{{ $afiliado->CELULAR ?: '—' }}</div>
        <div class="col-md-4 mb-2"><span class="text-muted small">Email:</span><br>{{ $afiliado->EMAIL ?: '—' }}</div>
    </div>
</div>
@endif

{{-- Datos de la autorización --}}
<div class="card shadow-sm mb-3">
    <div class="card-header"><i class="fa-solid fa-file-medical"></i> Datos de la orden</div>
    <div class="card-body row">
        <div class="col-md-6 mb-2"><span class="text-muted small">Prestación:</span><br>{{ $autorizacion->TITULO ?: '—' }}</div>
        <div class="col-md-6 mb-2"><span class="text-muted small">Gestión:</span><br>{{ $autorizacion->TIPO_GESTION ?: '—' }}</div>
        <div class="col-md-12 mb-2"><span class="text-muted small">Especificación:</span><br>{{ $autorizacion->ESPECIFICACION ?: '—' }}</div>
        <div class="col-md-12 mb-2"><span class="text-muted small">Observaciones:</span><br>{{ $autorizacion->OBSERVACIONES ?: '—' }}</div>
        <div class="col-md-6 mb-2"><span class="text-muted small">Diagnóstico:</span><br>{{ $autorizacion->DIAGNOSTICO ?: '—' }}</div>
        <div class="col-md-6 mb-2"><span class="text-muted small">Derivado por:</span><br>{{ $autorizacion->PROFESIONAL ?: '—' }}</div>
        <div class="col-md-6 mb-2"><span class="text-muted small">Fecha orden:</span><br>{{ $autorizacion->FECHA_ORDEN ?: '—' }}</div>
    </div>
</div>

{{-- Acciones --}}
<div class="card shadow-sm mb-3">
    <div class="card-header"><i class="fa-solid fa-gavel"></i> Resolución</div>
    <div class="card-body">

        {{-- AUTORIZAR --}}
        <form method="POST" action="{{ route('saludmental.autorizaciones.update', $autorizacion->ID_DOCUMENTO) }}" class="mb-4">
        @csrf @method('PUT')
        <input type="hidden" name="accion" value="autorizar">
        <div class="form-group">
            <label><strong>Prestador</strong></label>
            <select name="PRESTADOR" class="form-control" required>
                <option value="">Seleccionar...</option>
                @foreach($prestadores as $p)
                <option value="{{ $p->NOMBRE }}" {{ $autorizacion->PRESTADOR == $p->NOMBRE ? 'selected' : '' }}>{{ $p->NOMBRE }}</option>
                @endforeach
                <option value="OTRO">OTROS</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success"
            onclick="return confirm('¿Confirmar autorización?')">
            <i class="fa-solid fa-check"></i> Autorizar
        </button>
        </form>

        <hr>

        {{-- RECHAZAR --}}
        <form method="POST" action="{{ route('saludmental.autorizaciones.update', $autorizacion->ID_DOCUMENTO) }}">
        @csrf @method('PUT')
        <input type="hidden" name="accion" value="rechazar">
        <div class="form-group">
            <label><strong>Motivo de rechazo</strong></label>
            <textarea name="MOTIVO_RECHAZO" class="form-control" rows="3" placeholder="Ingresá el motivo..." required></textarea>
        </div>
        <button type="submit" class="btn btn-danger"
            onclick="return confirm('¿Confirmar rechazo?')">
            <i class="fa-solid fa-times"></i> Rechazar
        </button>
        </form>
    </div>
</div>

@if($afiliado)
<div class="d-flex gap-2">
    <a href="{{ route('saludmental.evolucion', $autorizacion->NRO_DOC) }}" class="btn btn-secondary">
        <i class="fa-solid fa-chart-line"></i> Ver evolución
    </a>
    <a href="{{ route('saludmental.hc', $autorizacion->NRO_DOC) }}" class="btn btn-secondary">
        <i class="fa-solid fa-folder-open"></i> Historia clínica
    </a>
</div>
@endif
@endsection
