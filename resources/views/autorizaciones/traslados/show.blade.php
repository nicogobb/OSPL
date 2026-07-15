@extends('layouts.app')
@section('title')
Traslado #{{ $traslado->ID }}
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class='fa-solid fa-truck-medical'></i> Traslado #{{ $traslado->ID }}
        <span class="badge badge-{{ in_array($traslado->ESTADO, ['FINALIZADO','AUTORIZADO']) ? 'success' : 'warning text-dark' }} ml-2" style="font-size:.5em;vertical-align:middle">
            {{ strtoupper($traslado->ESTADO) }}
        </span>
    </h2>
    <div>
        <a href="{{ route('pdf.traslado', $traslado->ID) }}" class="btn btn-secondary mr-2" target="_blank">
            <i class='fa-solid fa-print'></i> PDF
        </a>
        <a href="{{ route('autorizaciones.traslados') }}" class="btn btn-secondary">
            <i class='fa-solid fa-arrow-left'></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-user'></i> Paciente</div>
            <div class="card-body">
                @foreach([
                    'Nombre' => $traslado->APEYNOM,
                    'DNI' => $traslado->NRO_DOC,
                    'Obra Social' => $traslado->OBRA_SOCIAL,
                    'Piso' => $traslado->PISO,
                    'Habitación' => $traslado->HABITACION,
                    'Cama' => $traslado->CAMA,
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
            <div class="card-header"><i class='fa-solid fa-truck-medical'></i> Traslado</div>
            <div class="card-body">
                @foreach([
                    'Empresa solicitante' => $traslado->EMPRESA_SOLICITANTE,
                    'Solicitante' => $traslado->SOLICITANTE,
                    'Tipo ambulancia' => $traslado->TIPO_AMBULANCIA,
                    'Especificar ambulancia' => $traslado->ESPECIFICAR_AMB,
                    'Camilla' => $traslado->CAMILLA,
                    'Con espera' => $traslado->CON_ESPERA,
                    'Con retorno' => $traslado->CON_RETORNO,
                    'Desde' => $traslado->DESDE . ' — ' . $traslado->DESDE_LOCALIDAD,
                    'Hasta' => $traslado->HASTA . ' — ' . $traslado->HASTA_LOCALIDAD,
                    'Fecha traslado' => $traslado->FECHA_TRASLADO,
                    'Hora destino' => $traslado->HORA_DESTINO,
                    'Fecha autorizado' => $traslado->FECHA_AUTORIZADO,
                    'Auditor' => $traslado->AUDITOR . ($traslado->INICIALES ? ' (' . $traslado->INICIALES . ')' : ''),
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7">{{ trim($value, ' —') !== '' ? $value : '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@if($traslado->MOTIVO_TRASLADO || $traslado->DIAGNOSTICO || $traslado->MEDICO_SOLICITANTE || $traslado->MEDICO_RECEPTOR || $traslado->OBSERVACIONES)
<div class="card shadow-sm mb-3">
    <div class="card-header"><i class='fa-solid fa-comment'></i> Detalle</div>
    <div class="card-body row">
        @if($traslado->MOTIVO_TRASLADO)
        <div class="col-md-4"><p class="text-muted small mb-1">Motivo traslado</p><p>{{ $traslado->MOTIVO_TRASLADO }}</p></div>
        @endif
        @if($traslado->DIAGNOSTICO)
        <div class="col-md-4"><p class="text-muted small mb-1">Diagnóstico</p><p>{{ $traslado->DIAGNOSTICO }}</p></div>
        @endif
        @if($traslado->MEDICO_SOLICITANTE)
        <div class="col-md-4"><p class="text-muted small mb-1">Médico solicitante</p><p>{{ $traslado->MEDICO_SOLICITANTE }}</p></div>
        @endif
        @if($traslado->MEDICO_RECEPTOR)
        <div class="col-md-4"><p class="text-muted small mb-1">Médico receptor</p><p>{{ $traslado->MEDICO_RECEPTOR }}</p></div>
        @endif
        @if($traslado->OBSERVACIONES)
        <div class="col-md-4"><p class="text-muted small mb-1">Observaciones</p><p>{{ $traslado->OBSERVACIONES }}</p></div>
        @endif
    </div>
</div>
@endif

@if($traslado->MOTIVO_RECHAZO && !in_array($traslado->ESTADO, ['FINALIZADO','AUTORIZADO']))
<div class="alert alert-danger">
    <strong><i class='fa-solid fa-circle-xmark'></i> Rechazo:</strong> {{ $traslado->MOTIVO_RECHAZO }}
</div>
@endif

<div class="card shadow-sm mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class='fa-solid fa-paperclip'></i> Archivos adjuntos</span>
        <button class="btn btn-sm btn-outline-primary" data-toggle="collapse" data-target="#uploadForm">
            <i class='fa-solid fa-upload'></i> Subir más
        </button>
    </div>
    <div id="uploadForm" class="collapse">
        <div class="card-body border-bottom">
            <form method="POST" action="{{ route('archivos.upload', [$traslado->ID, 'traslado']) }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                @csrf
                <input type="file" name="archivos[]" class="form-control-file mr-3" multiple accept=".pdf,.jpg,.jpeg,.png">
                <button type="submit" class="btn btn-sm btn-primary ml-2">
                    <i class='fa-solid fa-upload'></i> Subir
                </button>
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        @if(count($archivos) > 0)
        <table class="table table-sm mb-0">
            <thead><tr><th>Archivo</th><th>Tamaño</th><th></th></tr></thead>
            <tbody>
            @foreach($archivos as $arch)
            <tr>
                <td>
                    @if(in_array($arch['ext'], ['jpg','jpeg','png']))
                        <i class='fa-solid fa-image text-info'></i>
                    @elseif($arch['ext'] === 'pdf')
                        <i class='fa-solid fa-file-pdf text-danger'></i>
                    @else
                        <i class='fa-solid fa-file text-muted'></i>
                    @endif
                    {{ $arch['nombre'] }}
                </td>
                <td class="text-muted">{{ round($arch['size'] / 1024, 1) }} KB</td>
                <td>
                    <a href="{{ $arch['url'] }}" class="btn btn-xs btn-outline-secondary" target="_blank">
                        <i class='fa-solid fa-download'></i>
                    </a>
                    <form method="POST" action="{{ route('archivos.destroy') }}?path={{ urlencode($arch['path']) }}" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class='fa-solid fa-trash'></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @else
        <p class="text-muted text-center py-3 mb-0">Sin archivos adjuntos.</p>
        @endif
    </div>
</div>
@endsection
