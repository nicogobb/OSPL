@extends('layouts.app')
@section('title', 'Edición no disponible')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <i class='fa-solid fa-triangle-exclamation'></i> Edición no disponible
    </div>
    <div class="card-body text-center">
        <div class="alert alert-info text-left">
            <h5>Cambio en el proceso de autorizaciones</h5>
            <p class="mb-3">
                Las autorizaciones se finalizan automáticamente al ser cargadas.
                <strong>Ya no es posible editar las órdenes una vez creadas.</strong>
            </p>
            <p class="mb-2">Si detectaste un error en la carga de la autorización #{{ $autorizacion->ID_DOCUMENTO }}, debés:</p>
            <ol class="text-left mb-0">
                <li><strong>Invalidarla</strong>, indicando el motivo</li>
                <li><strong>Cargar una nueva</strong> autorización desde cero</li>
            </ol>
        </div>
        <a href="{{ route('autorizaciones.home') }}" class="btn btn-secondary mr-2">
            <i class='fa-solid fa-house'></i> Volver al inicio
        </a>
        <a href="{{ route('autorizaciones.show', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-primary">
            <i class='fa-solid fa-eye'></i> Ver autorización
        </a>
    </div>
</div>
</div>
</div>
@endsection
