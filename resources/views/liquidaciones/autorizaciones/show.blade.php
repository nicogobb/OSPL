@extends('layouts.app')
@section('title', 'Autorización #' . $autorizacion->ID_DOCUMENTO)
@section('content')
<div class="d-flex align-items-center mb-3">
    <a href="{{ route('liquidaciones.autorizaciones') }}" class="btn btn-sm btn-outline-secondary mr-2">
        <i class='fa-solid fa-arrow-left'></i>
    </a>
    <h2 class="page-title mb-0"><i class='fa-solid fa-file'></i> Autorización #{{ $autorizacion->ID_DOCUMENTO }}</h2>
    @if(!in_array($autorizacion->ESTADO, ['INVALIDADA','RECHAZADO']))
    <button class="btn btn-danger ml-auto" onclick="confirmarRechazo('{{ route('liquidaciones.autorizaciones.invalidar', $autorizacion->ID_DOCUMENTO) }}')">
        <i class='fa-solid fa-circle-xmark'></i> Invalidar
    </button>
    @endif
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Datos de la autorización</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Título</dt><dd class="col-sm-8">{{ $autorizacion->TITULO }}</dd>
                    <dt class="col-sm-4">Estado</dt><dd class="col-sm-8"><span class="badge badge-success">{{ $autorizacion->ESTADO }}</span></dd>
                    <dt class="col-sm-4">Prestador</dt><dd class="col-sm-8">{{ $autorizacion->PRESTADOR }}</dd>
                    <dt class="col-sm-4">Destino</dt><dd class="col-sm-8">{{ $autorizacion->DESTINO }}</dd>
                    <dt class="col-sm-4">Fecha orden</dt><dd class="col-sm-8">{{ $autorizacion->FECHA_ORDEN }}</dd>
                    <dt class="col-sm-4">Fecha aut.</dt><dd class="col-sm-8">{{ $autorizacion->FECHA_AUTORIZADO }}</dd>
                    <dt class="col-sm-4">Auditor</dt><dd class="col-sm-8">{{ $autorizacion->AUDITOR }}</dd>
                    <dt class="col-sm-4">Diagnóstico</dt><dd class="col-sm-8">{{ $autorizacion->DIAGNOSTICO }}</dd>
                    <dt class="col-sm-4">Descripción</dt><dd class="col-sm-8">{{ $autorizacion->DESCRIPCION }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        @if($autorizacion->afiliado)
        <div class="card shadow-sm mb-3">
            <div class="card-header">Afiliado</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nombre</dt><dd class="col-sm-8">{{ $autorizacion->afiliado->APELLIDO_NOMBRE }}</dd>
                    <dt class="col-sm-4">DNI</dt><dd class="col-sm-8">{{ $autorizacion->afiliado->NRO_DOC }}</dd>
                    <dt class="col-sm-4">CUIL</dt><dd class="col-sm-8">{{ $autorizacion->afiliado->CUIL }}</dd>
                    <dt class="col-sm-4">Prestación</dt><dd class="col-sm-8">{{ $autorizacion->afiliado->PRESTACION }}</dd>
                </dl>
            </div>
        </div>
        @endif
    </div>
</div>

@include('partials.motivo-rechazo-modal')
@endsection
