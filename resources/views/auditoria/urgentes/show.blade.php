@extends('layouts.app')
@section('title')
Urgente #{{ $urgente->ID_DOCUMENTO }}
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class='fa-solid fa-bell'></i> Urgente #{{ $urgente->ID_DOCUMENTO }}
        <span class="badge badge-{{ in_array($urgente->ESTADO, ['FINALIZADO','AUTORIZADO']) ? 'success' : ($urgente->ESTADO === 'pendiente' ? 'warning text-dark' : 'secondary') }} ml-2" style="font-size:.5em;vertical-align:middle">
            {{ strtoupper($urgente->ESTADO) }}
        </span>
    </h2>
    <div>
        <a href="{{ route('pdf.urgente', $urgente->ID_DOCUMENTO) }}" class="btn btn-secondary mr-2" target="_blank">
            <i class='fa-solid fa-print'></i> PDF
        </a>
        @if(auth()->user()->puedeEditarAutorizaciones() && !in_array($urgente->ESTADO, ['INVALIDADA']))
        <a href="{{ route('auditoria.urgentes.edit', $urgente->ID_DOCUMENTO) }}" class="btn btn-warning mr-2">
            <i class='fa-solid fa-pen'></i> Editar
        </a>
        @endif
        @if(!in_array($urgente->ESTADO, ['INVALIDADA']))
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
                    'Título' => $urgente->TITULO,
                    'Diagnóstico' => $urgente->DIAGNOSTICO,
                    'Prestador' => $urgente->PRESTADOR,
                    'Fecha carga' => $urgente->FECHA_CARGA,
                    'Fecha autorizado' => $urgente->FECHA_AUTORIZADO,
                    'Auditor' => $urgente->AUDITOR . ($urgente->INICIALES ? ' (' . $urgente->INICIALES . ')' : ''),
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

@if($urgente->MOTIVO_RECHAZO && $urgente->ESTADO === 'INVALIDADA')
<div class="alert alert-danger">
    <strong>Rechazo:</strong> {{ $urgente->MOTIVO_RECHAZO }}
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
            <form method="POST" action="{{ route('archivos.upload', [$urgente->ID_DOCUMENTO, 'urgente']) }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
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

@include('partials.motivo-rechazo-modal')
@endsection
