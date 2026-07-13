@extends('layouts.app')
@section('title', $afiliado->APELLIDO_NOMBRE)
@section('content')
<div class="d-flex align-items-center mb-3">
    <a href="{{ route('recupero.afiliados') }}" class="btn btn-sm btn-outline-secondary mr-2">
        <i class='fa-solid fa-arrow-left'></i>
    </a>
    <h2 class="page-title mb-0 mr-2"><i class='fa-solid fa-id-card'></i> {{ $afiliado->APELLIDO_NOMBRE }}</h2>
    @if($afiliado->isBaja())
        <span class="badge badge-danger" style="font-size:.85rem">BAJA</span>
    @else
        <span class="badge badge-success" style="font-size:.85rem">ACTIVO</span>
    @endif
    <a href="{{ route('recupero.afiliados.hc', $afiliado->NRO_DOC) }}" class="btn btn-secondary btn-sm ml-auto">
        <i class='fa-solid fa-folder-open'></i> Historia clínica
    </a>
</div>

@if($afiliado->isBaja())
<div class="alert alert-danger">
    <i class='fa-solid fa-circle-exclamation'></i> Este afiliado está <strong>dado de baja</strong>.
</div>
@endif

<div class="row mb-3">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header">Datos del afiliado</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">DNI</dt><dd class="col-sm-7">{{ $afiliado->NRO_DOC }}</dd>
                    <dt class="col-sm-5">CUIL</dt><dd class="col-sm-7">{{ $afiliado->CUIL }}</dd>
                    <dt class="col-sm-5">Prestación</dt><dd class="col-sm-7">{{ $afiliado->PRESTACION }}</dd>
                    <dt class="col-sm-5">Parentesco</dt><dd class="col-sm-7">{{ $afiliado->PARENTESCO }}</dd>
                    <dt class="col-sm-5">Domicilio</dt><dd class="col-sm-7">{{ $afiliado->DOMICILIO }}</dd>
                    <dt class="col-sm-5">Localidad</dt><dd class="col-sm-7">{{ $afiliado->DEPARTAMENTO }}</dd>
                    <dt class="col-sm-5">Provincia</dt><dd class="col-sm-7">{{ $afiliado->PROVINCIA }}</dd>
                    <dt class="col-sm-5">Teléfono</dt><dd class="col-sm-7">{{ $afiliado->TELEFONO }}</dd>
                    <dt class="col-sm-5">F. nacimiento</dt><dd class="col-sm-7">{{ $afiliado->FECHA_NACIMIENTO }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-bed'></i> Internaciones ({{ $internaciones->count() }})</div>
            <div class="card-body p-0">
                @if($internaciones->isEmpty())
                    <p class="text-muted p-3 mb-0">Sin internaciones registradas.</p>
                @else
                <table class="table table-sm table-hover mb-0" id="tablaInt">
                    <thead>
                        <tr><th>#</th><th>Prestación</th><th>Observaciones</th><th>Detalle</th></tr>
                    </thead>
                    <tbody>
                        @foreach($internaciones as $i)
                        <tr>
                            <td>{{ $i->ID }}</td>
                            <td>{{ $i->PRESTACION }}</td>
                            <td>{{ Str::limit($i->OBSERVACIONES, 60) }}</td>
                            <td>
                                <a href="{{ route('recupero.internaciones.show', $i->ID) }}" class="btn btn-sm btn-primary">
                                    <i class='fa-solid fa-eye'></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-file'></i> Autorizaciones ({{ $autorizaciones->count() }})</div>
            <div class="card-body p-0">
                @if($autorizaciones->isEmpty())
                    <p class="text-muted p-3 mb-0">Sin autorizaciones registradas.</p>
                @else
                <table class="table table-sm table-hover mb-0" id="tablaAuts">
                    <thead>
                        <tr><th>#</th><th>Título</th><th>Prestador</th><th>Estado</th><th>Fecha</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($autorizaciones as $a)
                        <tr>
                            <td>{{ $a->ID_DOCUMENTO }}</td>
                            <td>{{ $a->TITULO }}</td>
                            <td>{{ $a->PRESTADOR }}</td>
                            <td>
                                <span class="badge badge-{{ $a->ESTADO === 'FINALIZADO' ? 'success' : ($a->ESTADO === 'AUTORIZADO' ? 'success' : ($a->ESTADO === 'PENDIENTE' ? 'warning text-dark' : 'secondary')) }}">
                                    {{ strtoupper($a->ESTADO) }}
                                </span>
                            </td>
                            <td>{{ $a->FECHA_CARGA }}</td>
                            <td>
                                @if(!in_array($a->ESTADO, ['INVALIDADA','RECHAZADO']))
                                <button class="btn btn-xs btn-danger" onclick="confirmarRechazo('{{ route('recupero.autorizaciones.invalidar', $a->ID_DOCUMENTO) }}')">
                                    <i class='fa-solid fa-circle-xmark'></i>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>

@include('partials.motivo-rechazo-modal')
@endsection
@push('scripts')
<script>initDT('#tablaInt', {paging: false, info: false}); initDT('#tablaAuts');</script>
@endpush
