@extends('layouts.app')
@section('title', 'Editar Urgente')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-pen'></i> Editar Urgente #{{ $urgente->ID_DOCUMENTO }}</h2>
    <a href="{{ route('auditoria.urgentes.show', $urgente->ID_DOCUMENTO) }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

<div class="alert alert-warning">
    <i class='fa-solid fa-triangle-exclamation'></i>
    Al guardar, la urgente se vuelve a finalizar con la fecha de hoy y quedás vos como auditor.
</div>

<form method="POST" action="{{ route('auditoria.urgentes.update', $urgente->ID_DOCUMENTO) }}">
@csrf @method('PUT')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Datos de la urgente</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Título / Práctica</label>
                    <input type="text" name="TITULO" class="form-control" value="{{ old('TITULO', $urgente->TITULO) }}"
                           list="prestacionesList" autocomplete="off">
                    <datalist id="prestacionesList">
                        @foreach($prestaciones as $p)
                        <option value="{{ $p->DETALLE }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="form-group">
                    <label>Tipo gestión</label>
                    <input type="text" name="TIPO_GESTION" class="form-control" value="{{ old('TIPO_GESTION', $urgente->TIPO_GESTION) }}">
                </div>
                <div class="form-group">
                    <label>Diagnóstico</label>
                    <input type="text" name="DIAGNOSTICO" class="form-control" value="{{ old('DIAGNOSTICO', $urgente->DIAGNOSTICO) }}">
                </div>
                <div class="form-group">
                    <label>Origen</label>
                    <input type="text" name="ORIGEN" class="form-control" value="{{ old('ORIGEN', $urgente->ORIGEN) }}">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Prestador y observaciones</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Prestador</label>
                    <input type="text" name="PRESTADOR" class="form-control" value="{{ old('PRESTADOR', $urgente->PRESTADOR) }}">
                </div>
                <div class="form-group">
                    <label>Profesional</label>
                    <input type="text" name="PROFESIONAL" class="form-control" value="{{ old('PROFESIONAL', $urgente->PROFESIONAL) }}">
                </div>
                <div class="form-group">
                    <label>Especificación</label>
                    <input type="text" name="ESPECIFICACION" class="form-control" value="{{ old('ESPECIFICACION', $urgente->ESPECIFICACION) }}">
                </div>
                <div class="form-group">
                    <label>Especificación prestador</label>
                    <input type="text" name="ESPECIFICACION_PREST" class="form-control" value="{{ old('ESPECIFICACION_PREST', $urgente->ESPECIFICACION_PREST) }}">
                </div>
                <div class="form-group">
                    <label>Fecha orden</label>
                    <input type="text" name="FECHA_ORDEN" class="form-control" value="{{ old('FECHA_ORDEN', $urgente->FECHA_ORDEN) }}">
                </div>
                <div class="form-group">
                    <label>Observaciones</label>
                    <textarea name="OBSERVACIONES" class="form-control" rows="2">{{ old('OBSERVACIONES', $urgente->OBSERVACIONES) }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-primary btn-lg">
        <i class='fa-solid fa-floppy-disk'></i> Guardar cambios
    </button>
</div>
</form>
@endsection
