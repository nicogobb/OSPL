@extends('layouts.app')
@section('title', 'Internación #' . $internacion->ID)
@section('content')
<div class="d-flex align-items-center mb-3">
    <a href="{{ route('recupero.internaciones') }}" class="btn btn-sm btn-outline-secondary mr-2">
        <i class='fa-solid fa-arrow-left'></i>
    </a>
    <h2 class="page-title mb-0"><i class='fa-solid fa-bed'></i> Internación #{{ $internacion->ID }}</h2>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Datos de la internación</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">DNI</dt><dd class="col-sm-8">{{ $internacion->NRO_DOC }}</dd>
                    <dt class="col-sm-4">Prestación</dt><dd class="col-sm-8">{{ $internacion->PRESTACION }}</dd>
                    <dt class="col-sm-4">Observaciones</dt><dd class="col-sm-8">{{ $internacion->OBSERVACIONES }}</dd>
                </dl>
            </div>
        </div>

        @if($internacion->afiliado)
        <div class="card shadow-sm mb-3">
            <div class="card-header">Afiliado</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nombre</dt><dd class="col-sm-8">{{ $internacion->afiliado->APELLIDO_NOMBRE }}</dd>
                    <dt class="col-sm-4">DNI</dt><dd class="col-sm-8">{{ $internacion->afiliado->NRO_DOC }}</dd>
                    <dt class="col-sm-4">CUIL</dt><dd class="col-sm-8">{{ $internacion->afiliado->CUIL }}</dd>
                    <dt class="col-sm-4">Prestación</dt><dd class="col-sm-8">{{ $internacion->afiliado->PRESTACION }}</dd>
                    <dt class="col-sm-4">Domicilio</dt><dd class="col-sm-8">{{ $internacion->afiliado->DOMICILIO }}</dd>
                    <dt class="col-sm-4">Teléfono</dt><dd class="col-sm-8">{{ $internacion->afiliado->TELEFONO }}</dd>
                </dl>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">Autorizaciones del afiliado</div>
            <div class="card-body p-0">
                @if($autorizaciones->isEmpty())
                    <p class="text-muted p-3 mb-0">Sin autorizaciones registradas.</p>
                @else
                <table class="table table-sm table-hover mb-0" id="tablaAuts">
                    <thead>
                        <tr><th>#</th><th>Título</th><th>Estado</th><th>Fecha</th></tr>
                    </thead>
                    <tbody>
                        @foreach($autorizaciones as $a)
                        <tr>
                            <td>{{ $a->ID_DOCUMENTO }}</td>
                            <td>{{ $a->TITULO }}</td>
                            <td>
                                <span class="badge badge-{{ $a->ESTADO === 'FINALIZADO' ? 'success' : ($a->ESTADO === 'AUTORIZADO' ? 'success' : ($a->ESTADO === 'PENDIENTE' ? 'warning text-dark' : 'secondary')) }}">
                                    {{ strtoupper($a->ESTADO) }}
                                </span>
                            </td>
                            <td>{{ $a->FECHA_CARGA }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaAuts');</script>
@endpush
