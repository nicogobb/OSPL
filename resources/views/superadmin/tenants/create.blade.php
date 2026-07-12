@extends('superadmin.layout')
@section('title', 'Nuevo Tenant')

@section('content')
<div class="row justify-content-center">
<div class="col-md-7">
<div class="card shadow-sm">
    <div class="card-header font-weight-bold">Registrar nuevo tenant</div>
    <div class="card-body">
        <form method="POST" action="{{ route('superadmin.tenants.store') }}">
            @csrf

            <div class="form-group">
                <label>Nombre del cliente <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Ej: Obra Social del Ejemplo">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Slug <span class="text-danger">*</span>
                    <small class="text-muted">— define el subdominio: <code>slug.{{ config('tenancy.base_domain') }}</code></small>
                </label>
                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                       value="{{ old('slug') }}" placeholder="Ej: mi-obra-social" pattern="[a-z0-9\-_]+" style="text-transform:lowercase">
                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-muted">Solo minúsculas, números, guiones. Sin espacios.</small>
            </div>

            <div class="form-group">
                <label>Nombre de la base de datos MySQL <span class="text-danger">*</span></label>
                <input type="text" name="database" class="form-control @error('database') is-invalid @enderror"
                       value="{{ old('database') }}" placeholder="Ej: mi_obra_social">
                @error('database')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-muted">Después de crear el tenant, ejecutá: <code>php artisan tenant:provision [slug]</code></small>
            </div>

            <hr>
            <h6 class="text-muted mb-3">Email (opcional, se puede completar después)</h6>

            <div class="form-group">
                <label>Email remitente</label>
                <input type="email" name="mail_from_address" class="form-control"
                       value="{{ old('mail_from_address') }}" placeholder="Ej: contacto@cliente.com">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('superadmin.tenants') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-za">
                    <i class='fa-solid fa-plus'></i> Crear tenant
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
