@extends('layouts.app')
@section('title', 'Detalle Afiliado')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center">
        <h2 class="page-title mb-0 mr-3"><i class='fa-solid fa-user'></i> {{ $afiliado->APELLIDO_NOMBRE }}</h2>
        @if($afiliado->isBaja())
            <span class="badge badge-danger" style="font-size:.85rem">BAJA</span>
        @else
            <span class="badge badge-success" style="font-size:.85rem">ACTIVO</span>
        @endif
    </div>
    <div>
        <a href="{{ route('admin.afiliados.edit', $afiliado->id) }}" class="btn btn-warning mr-2">
            <i class='fa-solid fa-pen'></i> Editar
        </a>
        <a href="{{ route('admin.afiliados.hc', $afiliado->id) }}" class="btn btn-secondary mr-2">
            <i class='fa-solid fa-folder-open'></i> Historia clínica
        </a>
        @if($afiliado->isActivo())
        <form method="POST" action="{{ route('admin.afiliados.baja', $afiliado->id) }}" class="d-inline"
              onsubmit="return confirm('¿Dar de baja a {{ addslashes($afiliado->APELLIDO_NOMBRE) }}? No podrán cargarse nuevas autorizaciones.')">
            @csrf
            <button type="submit" class="btn btn-danger mr-2">
                <i class='fa-solid fa-user-minus'></i> Dar de baja
            </button>
        </form>
        @else
        <form method="POST" action="{{ route('admin.afiliados.reactivar', $afiliado->id) }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success mr-2">
                <i class='fa-solid fa-user-check'></i> Reactivar
            </button>
        </form>
        @endif
        <a href="{{ route('admin.afiliados') }}" class="btn btn-secondary">
            <i class='fa-solid fa-arrow-left'></i> Volver
        </a>
    </div>
</div>

@if($afiliado->isBaja())
<div class="alert alert-danger">
    <i class='fa-solid fa-circle-exclamation'></i>
    Este afiliado está <strong>dado de baja</strong>. No se permiten nuevas autorizaciones, traslados ni urgentes.
</div>
@endif

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-id-card'></i> Datos personales</div>
            <div class="card-body">
                @foreach([
                    'ID interno' => $afiliado->id,
                    'DNI' => $afiliado->NRO_DOC,
                    'CUIL' => $afiliado->CUIL,
                    'CUIL Titular' => $afiliado->CUIL_TITULAR,
                    'Parentesco' => $afiliado->PARENTESCO,
                    'Sexo' => $afiliado->SEXO,
                    'F. Nacimiento' => $afiliado->FECHA_NACIMIENTO,
                    'Estado civil' => $afiliado->ESTADO_CIVIL,
                    'Nacionalidad' => $afiliado->NACIONALIDAD,
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7 font-weight-500">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-map-location-dot'></i> Contacto y cobertura</div>
            <div class="card-body">
                @foreach([
                    'Domicilio' => $afiliado->DOMICILIO,
                    'Departamento' => $afiliado->DEPARTAMENTO,
                    'Provincia' => $afiliado->PROVINCIA,
                    'Teléfono' => $afiliado->TELEFONO,
                    'Celular' => $afiliado->CELULAR,
                    'Email' => $afiliado->EMAIL,
                    'Prestación' => $afiliado->PRESTACION,
                    'Fecha alta' => $afiliado->FECHA_ALTA,
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7 font-weight-500">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header"><i class='fa-solid fa-file'></i> Autorizaciones</div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0" id="tablaAuts">
            <thead>
                <tr><th>#</th><th>Título</th><th>Tipo</th><th>Prestador</th><th>Fecha</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($afiliado->autorizaciones()->latest('ID_DOCUMENTO')->take(50)->get() as $aut)
                <tr>
                    <td>{{ $aut->ID_DOCUMENTO }}</td>
                    <td>{{ $aut->TITULO }}</td>
                    <td>{{ $aut->TIPO_GESTION }}</td>
                    <td>{{ $aut->PRESTADOR }}</td>
                    <td>{{ $aut->FECHA_CARGA }}</td>
                    <td><span class="badge badge-{{ in_array($aut->ESTADO, ['FINALIZADO','AUTORIZADO']) ? 'success' : ($aut->ESTADO === 'PENDIENTE' ? 'warning' : 'secondary') }}">{{ strtoupper($aut->ESTADO) }}</span></td>
                    <td><a href="{{ route('admin.autorizaciones.show', $aut->ID_DOCUMENTO) }}" class="btn btn-xs btn-primary"><i class='fa-solid fa-eye'></i></a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-muted text-center py-2">Sin autorizaciones.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaAuts');</script>
@endpush
