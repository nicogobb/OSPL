@extends('layouts.app')
@section('title', 'Editar Autorización')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-pen'></i> Editar #{{ $autorizacion->ID_DOCUMENTO }}</h2>
    <a href="{{ route('saludmental.autorizaciones.show', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('saludmental.autorizaciones.update', $autorizacion->ID_DOCUMENTO) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="form-group"><label>Estado</label>
                    <select name="ESTADO" class="form-control">
                        @foreach(['pendiente','FINALIZADO','rechazada'] as $e)
                        <option value="{{ $e }}" {{ $autorizacion->ESTADO == $e ? 'selected':'' }}>{{ strtoupper($e) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Diagnóstico</label>
                    <input type="text" name="DIAGNOSTICO" class="form-control" value="{{ old('DIAGNOSTICO', $autorizacion->DIAGNOSTICO) }}">
                </div>
                <div class="form-group"><label>Descripción</label>
                    <textarea name="DESCRIPCION" class="form-control" rows="4">{{ old('DESCRIPCION', $autorizacion->DESCRIPCION) }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group"><label>Fecha vencimiento</label>
                    <input type="text" name="FECHA_VENCIMIENTO" class="form-control" value="{{ old('FECHA_VENCIMIENTO', $autorizacion->FECHA_VENCIMIENTO) }}">
                </div>
                <div class="form-group"><label>Observaciones</label>
                    <textarea name="OBSERVACIONES" class="form-control" rows="4">{{ old('OBSERVACIONES', $autorizacion->OBSERVACIONES) }}</textarea>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-ospl"><i class='fa-solid fa-floppy-disk'></i> Guardar</button>
        </div>
        </form>
    </div>
</div>
@endsection
