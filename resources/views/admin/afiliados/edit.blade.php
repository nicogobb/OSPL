@extends('layouts.app')
@section('title', 'Editar Afiliado')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-pen'></i> Editar — {{ $afiliado->APELLIDO_NOMBRE }}</h2>
    <a href="{{ route('admin.afiliados.show', $afiliado->id) }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.afiliados.update', $afiliado->NRO_DOC) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nombre y Apellido</label>
                        <input type="text" name="APELLIDO_NOMBRE" class="form-control" value="{{ old('APELLIDO_NOMBRE', $afiliado->APELLIDO_NOMBRE) }}">
                    </div>
                    <div class="form-group">
                        <label>DNI</label>
                        <input type="text" name="NRO_DOC" class="form-control" value="{{ old('NRO_DOC', $afiliado->NRO_DOC) }}">
                    </div>
                    <div class="form-group">
                        <label>CUIL</label>
                        <input type="text" name="CUIL" class="form-control" value="{{ old('CUIL', $afiliado->CUIL) }}">
                    </div>
                    <div class="form-group">
                        <label>CUIL Titular</label>
                        <input type="text" name="CUIL_TITULAR" class="form-control" value="{{ old('CUIL_TITULAR', $afiliado->CUIL_TITULAR) }}">
                    </div>
                    <div class="form-group">
                        <label>Sexo</label>
                        <select name="SEXO" class="form-control">
                            <option value="">—</option>
                            @foreach(['M','F'] as $s)
                            <option value="{{ $s }}" {{ $afiliado->SEXO == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fecha de nacimiento</label>
                        <input type="text" name="FECHA_NACIMIENTO" class="form-control" value="{{ old('FECHA_NACIMIENTO', $afiliado->FECHA_NACIMIENTO) }}">
                    </div>
                    <div class="form-group">
                        <label>Parentesco</label>
                        <input type="text" name="PARENTESCO" class="form-control" value="{{ old('PARENTESCO', $afiliado->PARENTESCO) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Domicilio</label>
                        <input type="text" name="DOMICILIO" class="form-control" value="{{ old('DOMICILIO', $afiliado->DOMICILIO) }}">
                    </div>
                    <div class="form-group">
                        <label>Departamento</label>
                        <input type="text" name="DEPARTAMENTO" class="form-control" value="{{ old('DEPARTAMENTO', $afiliado->DEPARTAMENTO) }}">
                    </div>
                    <div class="form-group">
                        <label>Provincia</label>
                        <input type="text" name="PROVINCIA" class="form-control" value="{{ old('PROVINCIA', $afiliado->PROVINCIA) }}">
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="TELEFONO" class="form-control" value="{{ old('TELEFONO', $afiliado->TELEFONO) }}">
                    </div>
                    <div class="form-group">
                        <label>Celular</label>
                        <input type="text" name="CELULAR" class="form-control" value="{{ old('CELULAR', $afiliado->CELULAR) }}">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="EMAIL" class="form-control" value="{{ old('EMAIL', $afiliado->EMAIL) }}">
                    </div>
                    <div class="form-group">
                        <label>Prestación</label>
                        <input type="text" name="PRESTACION" class="form-control" value="{{ old('PRESTACION', $afiliado->PRESTACION) }}">
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Estado del afiliado</label>
                        <select name="ESTADO" class="form-control">
                            <option value="ACTIVO" {{ old('ESTADO', $afiliado->ESTADO) === 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                            <option value="BAJA"   {{ old('ESTADO', $afiliado->ESTADO) === 'BAJA'   ? 'selected' : '' }}>BAJA</option>
                        </select>
                        <small class="text-muted">Los afiliados dados de baja no pueden recibir nuevas autorizaciones.</small>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-ospl">
                    <i class='fa-solid fa-floppy-disk'></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
