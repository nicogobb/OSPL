@extends('layouts.app')
@section('title', 'Nueva Patología')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-notes-medical'></i> Nueva Patología</h2>
    <a href="{{ route('autorizaciones.patologias') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('autorizaciones.patologias.store') }}">
@csrf
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-user'></i> Datos del paciente</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Fecha de nacimiento <span class="text-danger">*</span></label>
                    <input type="text" name="fecha_nacimiento" class="form-control" required value="{{ old('fecha_nacimiento') }}">
                </div>
                <div class="form-group">
                    <label>Sexo <span class="text-danger">*</span></label>
                    <select name="sexo" class="form-control" required>
                        <option value="">—</option>
                        <option value="M" {{ old('sexo') === 'M' ? 'selected' : '' }}>M</option>
                        <option value="F" {{ old('sexo') === 'F' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Edad <span class="text-danger">*</span></label>
                    <input type="number" name="edad" class="form-control" required value="{{ old('edad') }}">
                </div>
                <div class="form-group">
                    <label>Localidad <span class="text-danger">*</span></label>
                    <input type="text" name="localidad" class="form-control" required value="{{ old('localidad') }}">
                </div>
                <div class="form-group">
                    <label>Provincia <span class="text-danger">*</span></label>
                    <input type="text" name="provincia" class="form-control" required value="{{ old('provincia') }}">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-file-lines'></i> Datos de la patología</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Patología <span class="text-danger">*</span></label>
                    <input type="text" name="patologia" class="form-control" required value="{{ old('patologia') }}">
                </div>
                <div class="form-group">
                    <label>Fecha de cronicidad</label>
                    <input type="text" name="fecha_cronicidad" class="form-control" value="{{ old('fecha_cronicidad') }}">
                </div>
                <div class="form-group">
                    <label>Medicamentos</label>
                    <input type="text" name="medicamentos" class="form-control" value="{{ old('medicamentos') }}">
                </div>
                <div class="form-group">
                    <label>Presentación</label>
                    <input type="text" name="presentacion" class="form-control" value="{{ old('presentacion') }}">
                </div>
                <div class="form-group">
                    <label>Fecha de receta</label>
                    <input type="text" name="fecha_receta" class="form-control" value="{{ old('fecha_receta') }}">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-primary btn-lg"><i class='fa-solid fa-floppy-disk'></i> Guardar</button>
</div>
</form>
@endsection
