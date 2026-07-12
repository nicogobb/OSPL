@extends('layouts.app')
@section('title', 'Editar Usuario')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class='fa-solid fa-pen'></i> Editar usuario — <strong>{{ $usuario->username }}</strong>
    </h2>
    <a href="{{ route('admin.usuarios') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nombre de usuario <span class="text-danger">*</span></label>
                    <input type="text" name="username"
                           class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username', $usuario->username) }}" required>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Apellido y Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="APEYNOM"
                           class="form-control @error('APEYNOM') is-invalid @enderror"
                           value="{{ old('APEYNOM', $usuario->APEYNOM) }}" required>
                    @error('APEYNOM')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Iniciales</label>
                    <input type="text" name="INICIALES" class="form-control" maxlength="5"
                           value="{{ old('INICIALES', $usuario->INICIALES) }}">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $usuario->email) }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Rol <span class="text-danger">*</span></label>
                    <select name="role" class="form-control" required>
                        @foreach($roles as $rol)
                        <option value="{{ $rol }}" {{ old('role', $usuario->role) == $rol ? 'selected' : '' }}>
                            {{ ucfirst($rol) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" name="PUEDE_EDITAR_AUTORIZACIONES" value="1" class="form-check-input" id="puedeEditar"
                           {{ old('PUEDE_EDITAR_AUTORIZACIONES', $usuario->PUEDE_EDITAR_AUTORIZACIONES) ? 'checked' : '' }}>
                    <label class="form-check-label" for="puedeEditar">Puede editar autorizaciones ya cargadas</label>
                    <small class="d-block text-muted">Solo aplica al rol "autorizaciones". Por defecto, una orden queda finalizada al cargarla y ya no se puede editar (solo invalidar + cargar de nuevo). Habilitá esto para usuarios que necesiten poder corregirlas directamente.</small>
                </div>

                <div class="card mt-3" style="border: 1px solid #dee2e6">
                    <div class="card-header py-2 small text-muted">
                        <i class='fa-solid fa-circle-info'></i> Información
                    </div>
                    <div class="card-body py-2">
                        <div class="row mb-1">
                            <div class="col-5 text-muted small">Estado primer login</div>
                            <div class="col-7">
                                @if($usuario->FIRST === 'SI')
                                    <span class="badge badge-warning text-dark">Pendiente</span>
                                @else
                                    <span class="badge badge-success">Completado</span>
                                @endif
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-5 text-muted small">Para cambiar contraseña</div>
                            <div class="col-7 small">Usá el botón <i class='fa-solid fa-lock-open'></i> en la lista de usuarios.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class='fa-solid fa-floppy-disk'></i> Guardar cambios
            </button>
        </div>
        </form>
    </div>
</div>

@endsection
