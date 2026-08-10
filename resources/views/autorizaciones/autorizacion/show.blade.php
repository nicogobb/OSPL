@extends('layouts.app')
@section('title')
Autorización #{{ $autorizacion->ID_DOCUMENTO }}
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class='fa-solid fa-file'></i> Autorización #{{ $autorizacion->ID_DOCUMENTO }}
        <span class="badge badge-{{ in_array($autorizacion->ESTADO, ['FINALIZADO','AUTORIZADO']) ? 'success' : ($autorizacion->ESTADO === 'PENDIENTE' ? 'warning text-dark' : 'secondary') }} ml-2" style="font-size:.5em;vertical-align:middle">
            {{ strtoupper($autorizacion->ESTADO) }}
        </span>
    </h2>
    <div>
        <a href="{{ route('pdf.autorizacion', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-secondary mr-2" target="_blank">
            <i class='fa-solid fa-print'></i> PDF
        </a>
        @if(auth()->user()->puedeEditarAutorizaciones())
        <a href="{{ route('autorizaciones.edit', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-warning mr-2">
            <i class='fa-solid fa-pen'></i> Editar
        </a>
        @endif
        @if(!in_array($autorizacion->ESTADO, ['INVALIDADA','RECHAZADO']))
        <button class="btn btn-danger mr-2" onclick="confirmarRechazo('{{ route('autorizaciones.invalidar', $autorizacion->ID_DOCUMENTO) }}')">
            <i class='fa-solid fa-circle-xmark'></i> Rechazar
        </button>
        @endif
        <a href="{{ $afiliado ? route('autorizaciones.afiliados.show', $autorizacion->NRO_DOC) : route('autorizaciones.home') }}" class="btn btn-secondary">
            <i class='fa-solid fa-arrow-left'></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-user'></i> Afiliado</div>
            <div class="card-body">
                @if($afiliado)
                @foreach([
                    'Nombre' => $afiliado->APELLIDO_NOMBRE,
                    'DNI' => $afiliado->NRO_DOC,
                    'CUIL' => $afiliado->CUIL,
                    'Provincia' => $afiliado->PROVINCIA,
                    'Celular' => $afiliado->CELULAR ?: $afiliado->TELEFONO,
                    'Prestación' => $afiliado->PRESTACION,
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
                @else
                <p class="text-muted">DNI: {{ $autorizacion->NRO_DOC }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-file-lines'></i> Autorización</div>
            <div class="card-body">
                @foreach([
                    'Título' => $autorizacion->TITULO,
                    'Tipo gestión' => $autorizacion->TIPO_GESTION,
                    'Prestador' => $autorizacion->PRESTADOR,
                    'Profesional' => $autorizacion->PROFESIONAL,
                    'Diagnóstico' => $autorizacion->DIAGNOSTICO,
                    'Destino' => $autorizacion->DESTINO,
                    'Fecha orden' => $autorizacion->FECHA_ORDEN,
                    'Fecha vencimiento' => $autorizacion->FECHA_VENCIMIENTO,
                    'Fecha carga' => $autorizacion->FECHA_CARGA,
                    'Operador' => $autorizacion->USERNAME . ' (' . $autorizacion->INICIALES . ')',
                    'Urgente' => $autorizacion->URGENTE,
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

@if($autorizacion->DESCRIPCION || $autorizacion->ESPECIFICACION || $autorizacion->OBSERVACIONES)
<div class="card shadow-sm mb-3">
    <div class="card-header"><i class='fa-solid fa-comment'></i> Detalle</div>
    <div class="card-body row">
        @if($autorizacion->DESCRIPCION)
        <div class="col-md-4">
            <p class="text-muted small mb-1">Descripción</p>
            <p>{{ $autorizacion->DESCRIPCION }}</p>
        </div>
        @endif
        @if($autorizacion->ESPECIFICACION)
        <div class="col-md-4">
            <p class="text-muted small mb-1">Especificación</p>
            <p>{{ $autorizacion->ESPECIFICACION }}</p>
        </div>
        @endif
        @if($autorizacion->OBSERVACIONES)
        <div class="col-md-4">
            <p class="text-muted small mb-1">Observaciones</p>
            <p>{{ $autorizacion->OBSERVACIONES }}</p>
        </div>
        @endif
    </div>
</div>
@endif

@if($autorizacion->MOTIVO_RECHAZO && in_array($autorizacion->ESTADO, ['INVALIDADA','RECHAZADO']))
<div class="alert alert-danger">
    <strong><i class='fa-solid fa-circle-xmark'></i> Rechazo:</strong> {{ $autorizacion->MOTIVO_RECHAZO }}
    <span class="text-muted ml-2">por {{ $autorizacion->USER_RECHAZO }}</span>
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
            <form method="POST" action="{{ route('archivos.upload', [$autorizacion->ID_DOCUMENTO, 'autorizacion']) }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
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

@if($tenantsConveniados->count() || $derivaciones->count())
<div class="card shadow-sm mt-3">
    <div class="card-header"><i class='fa-solid fa-handshake'></i> Convenios</div>
    <div class="card-body">
        @if($derivaciones->count())
        <table class="table table-sm mb-3">
            <thead><tr><th>Derivada a</th><th>Cuándo</th><th>Por</th><th>Observaciones</th></tr></thead>
            <tbody>
            @foreach($derivaciones as $d)
                <tr>
                    <td>{{ $d->tenant_destino_nombre }}</td>
                    <td class="text-muted">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $d->derivado_por ?: '—' }}</td>
                    <td>{{ $d->observaciones ?: '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif

        @if($tenantsConveniados->count())
        <form method="POST" action="{{ route('autorizaciones.derivar', $autorizacion->ID_DOCUMENTO) }}" class="form-inline">
            @csrf
            <label class="mr-2">Derivar a:</label>
            <select name="tenant_destino_id" class="form-control mr-2" required>
                <option value="">Elegir obra social conveniada...</option>
                @foreach($tenantsConveniados as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
            <input type="text" name="observaciones" class="form-control mr-2" placeholder="Observaciones (opcional)" style="min-width:220px">
            <button type="submit" class="btn btn-za">
                <i class='fa-solid fa-paper-plane'></i> Derivar
            </button>
        </form>
        <small class="text-muted d-block mt-2">
            Se le manda un mail al contacto de la obra social elegida con los datos de esta autorización — el caso queda
            a cargo de ellos desde ese momento, esto no crea nada en su sistema, es solo una notificación.
        </small>
        @else
        <p class="text-muted mb-0">No hay ninguna obra social con convenio activo — se gestionan desde el panel de superadmin.</p>
        @endif
    </div>
</div>
@endif

@include('partials.motivo-rechazo-modal')
@endsection
