@extends('layouts.app')
@section('title', 'Nuevo Usuario')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-user-plus'></i> Nuevo usuario</h2>
    <a href="{{ route('admin.usuarios') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.usuarios.store') }}">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nombre de usuario <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username') }}" required autocomplete="off"
                           placeholder="ej: j.perez">
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Apellido y Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="APEYNOM" class="form-control @error('APEYNOM') is-invalid @enderror"
                           value="{{ old('APEYNOM') }}" required placeholder="ej: Pérez Juan">
                    @error('APEYNOM')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Iniciales</label>
                    <input type="text" name="INICIALES" class="form-control" maxlength="5"
                           value="{{ old('INICIALES') }}" placeholder="ej: JP">
                    <small class="text-muted">Se usan como firma en autorizaciones (máx. 5 caracteres).</small>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" placeholder="usuario@ejemplo.com">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Rol <span class="text-danger">*</span></label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="">Seleccionar rol...</option>
                        @foreach($roles as $rol)
                        <option value="{{ $rol }}" {{ old('role') == $rol ? 'selected' : '' }}>
                            {{ ucfirst($rol) }}
                        </option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Contraseña <span class="text-danger">*</span></label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required minlength="6">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Confirmar contraseña <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" name="PUEDE_EDITAR_AUTORIZACIONES" value="1" class="form-check-input" id="puedeEditar"
                           {{ old('PUEDE_EDITAR_AUTORIZACIONES') ? 'checked' : '' }}>
                    <label class="form-check-label" for="puedeEditar">Puede editar autorizaciones ya cargadas</label>
                    <small class="d-block text-muted">Solo aplica al rol "autorizaciones". Por defecto, una orden queda finalizada al cargarla y ya no se puede editar (solo invalidar + cargar de nuevo). Habilitá esto para usuarios que necesiten poder corregirlas directamente.</small>
                </div>
            </div>
        </div>
        <hr>
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class='fa-solid fa-user-plus'></i> Crear usuario
            </button>
        </div>
        </form>
    </div>
</div>

@endsection
