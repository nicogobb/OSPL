@extends('layouts.app')
@section('title', 'Editar Autorización')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-pen'></i> Editar Autorización #{{ $autorizacion->ID_DOCUMENTO }}</h2>
    <a href="{{ route('autorizaciones.show', $autorizacion->ID_DOCUMENTO) }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

<form method="POST" action="{{ route('autorizaciones.update', $autorizacion->ID_DOCUMENTO) }}">
@csrf @method('PUT')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Datos principales</div>
            <div class="card-body">
                <div class="form-group">
                    <label>DNI Afiliado</label>
                    <input type="text" name="NRO_DOC" class="form-control" value="{{ $autorizacion->NRO_DOC }}" readonly>
                </div>
                <div class="form-group">
                    <label>Título / Práctica</label>
                    <input type="text" name="TITULO" class="form-control" value="{{ old('TITULO', $autorizacion->TITULO) }}"
                           list="prestacionesList" autocomplete="off">
                    <datalist id="prestacionesList">
                        @foreach($prestaciones as $p)
                        <option value="{{ $p->DETALLE }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="form-group">
                    <label>Tipo gestión</label>
                    <select name="TIPO_GESTION" class="form-control">
                        @foreach(['NUEVA','RENOVACION','AMPLIACION','URGENTE'] as $t)
                        <option value="{{ $t }}" {{ old('TIPO_GESTION', $autorizacion->TIPO_GESTION) == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="ESTADO" class="form-control">
                        @foreach(['PENDIENTE','FINALIZADO','RECHAZADO','INVALIDADA'] as $e)
                        <option value="{{ $e }}" {{ old('ESTADO', $autorizacion->ESTADO) == $e ? 'selected' : '' }}>{{ strtoupper($e) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Diagnóstico</label>
                    <input type="text" name="DIAGNOSTICO" class="form-control" value="{{ old('DIAGNOSTICO', $autorizacion->DIAGNOSTICO) }}">
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="DESCRIPCION" class="form-control" rows="3">{{ old('DESCRIPCION', $autorizacion->DESCRIPCION) }}</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">Prestador y fechas</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Prestador</label>
                    <select name="PRESTADOR" class="form-control">
                        @foreach($prestadores as $p)
                        <option value="{{ $p->NOMBRE }}" {{ old('PRESTADOR', $autorizacion->PRESTADOR) == $p->NOMBRE ? 'selected' : '' }}>{{ $p->NOMBRE }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Profesional</label>
                    <select name="PROFESIONAL" class="form-control">
                        <option value="">—</option>
                        @foreach($profesionales as $p)
                        <option value="{{ $p->NOMBRE }}" {{ old('PROFESIONAL', $autorizacion->PROFESIONAL) == $p->NOMBRE ? 'selected' : '' }}>{{ $p->NOMBRE }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Destino</label>
                    @php $destinoDefault = $tenant?->defaultDestino() ?? 'DEPARTAMENTO_MEDICO'; @endphp
                    <select name="DESTINO" class="form-control">
                        @foreach(($tenant?->destinos() ?? [$destinoDefault]) as $d)
                        <option value="{{ $d }}" {{ old('DESTINO', $autorizacion->DESTINO) == $d ? 'selected' : '' }}>
                            {{ $d === $destinoDefault ? 'Departamento Médico (interno)' : ucwords(strtolower(str_replace('_',' ',$d))) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Fecha orden</label>
                    <input type="text" name="FECHA_ORDEN" class="form-control" value="{{ old('FECHA_ORDEN', $autorizacion->FECHA_ORDEN) }}">
                </div>
                <div class="form-group">
                    <label>Fecha vencimiento</label>
                    <input type="text" name="FECHA_VENCIMIENTO" class="form-control" value="{{ old('FECHA_VENCIMIENTO', $autorizacion->FECHA_VENCIMIENTO) }}">
                </div>
                <div class="form-group">
                    <label>Observaciones</label>
                    <textarea name="OBSERVACIONES" class="form-control" rows="2">{{ old('OBSERVACIONES', $autorizacion->OBSERVACIONES) }}</textarea>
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
