@extends('layouts.app')
@section('title', 'Editar Afiliado')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-pen'></i> Editar — {{ $afiliado->APELLIDO_NOMBRE }}</h2>
    <a href="{{ route('auditoria.afiliados.show', $afiliado->NRO_DOC) }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('auditoria.afiliados.update', $afiliado->NRO_DOC) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nombre y Apellido</label>
                        <input type="text" name="APELLIDO_NOMBRE" class="form-control" value="{{ old('APELLIDO_NOMBRE', $afiliado->APELLIDO_NOMBRE) }}">
                    </div>
                    <div class="form-group">
                        <label>Fecha de nacimiento</label>
                        <input type="text" name="FECHA_NACIMIENTO" class="form-control" value="{{ old('FECHA_NACIMIENTO', $afiliado->FECHA_NACIMIENTO) }}">
                    </div>
                    <div class="form-group">
                        <label>Domicilio</label>
                        <input type="text" name="DOMICILIO" class="form-control" value="{{ old('DOMICILIO', $afiliado->DOMICILIO) }}">
                    </div>
                    <div class="form-group">
                        <label>Departamento</label>
                        <input type="text" name="DEPARTAMENTO" class="form-control" value="{{ old('DEPARTAMENTO', $afiliado->DEPARTAMENTO) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="TELEFONO" class="form-control" value="{{ old('TELEFONO', $afiliado->TELEFONO) }}">
                    </div>
                    <div class="form-group">
                        <label>Celular</label>
                        <input type="text" name="CELULAR" class="form-control" value="{{ old('CELULAR', $afiliado->CELULAR) }}">
                    </div>
                    <div class="form-group">
                        <label>Celular alternativo</label>
                        <input type="text" name="CELULAR2" class="form-control" value="{{ old('CELULAR2', $afiliado->CELULAR2) }}">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="EMAIL" class="form-control" value="{{ old('EMAIL', $afiliado->EMAIL) }}">
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class='fa-solid fa-floppy-disk'></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
