@extends('superadmin.layout')
@section('title', $tenant->name)
@section('topbar-actions')
    <a href="{{ route('superadmin.tenants.edit', $tenant->id) }}" class="btn btn-outline-warning btn-sm mr-2">
        <i class='fa-solid fa-pen'></i> Editar
    </a>
    <a href="{{ route('superadmin.tenants') }}" class="btn btn-outline-secondary btn-sm">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header font-weight-bold">Datos del tenant</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted small">ID</dt>
                    <dd class="col-7">{{ $tenant->id }}</dd>

                    <dt class="col-5 text-muted small">Nombre</dt>
                    <dd class="col-7 font-weight-bold">{{ $tenant->name }}</dd>

                    <dt class="col-5 text-muted small">Slug</dt>
                    <dd class="col-7"><code>{{ $tenant->slug }}</code></dd>

                    <dt class="col-5 text-muted small">Base de datos</dt>
                    <dd class="col-7"><code>{{ $tenant->database }}</code></dd>

                    <dt class="col-5 text-muted small">Estado</dt>
                    <dd class="col-7">
                        <span class="badge badge-{{ $tenant->is_active ? 'success' : 'secondary' }}">
                            {{ $tenant->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </dd>

                    <dt class="col-5 text-muted small">URL</dt>
                    <dd class="col-7">
                        <small>{{ $tenant->slug }}.{{ config('tenancy.base_domain') }}</small>
                    </dd>

                    <dt class="col-5 text-muted small">Creado</dt>
                    <dd class="col-7 small text-muted">{{ $tenant->created_at?->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header font-weight-bold">Comandos útiles</div>
            <div class="card-body">
                <p class="small text-muted mb-2">Provisionar (crear DB + migraciones):</p>
                <code class="d-block bg-light p-2 rounded mb-3">php artisan tenant:provision {{ $tenant->slug }}</code>
            </div>
        </div>

        <form method="POST" action="{{ route('superadmin.tenants.destroy', $tenant->id) }}"
              onsubmit="return confirm('¿Eliminar el tenant {{ addslashes($tenant->name) }}? La base de datos NO se borrará.')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class='fa-solid fa-trash'></i> Eliminar registro
            </button>
        </form>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header font-weight-bold">Configuración (JSON)</div>
            <div class="card-body p-0">
                <pre class="m-0 p-3" style="font-size:.8rem;background:#f8fafc;max-height:400px;overflow:auto">{{ json_encode($tenant->config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header font-weight-bold">Módulos habilitados</div>
            <div class="card-body">
                @php
                    $modules = $tenant->config('modules', []);
                    $todos = ['autorizaciones','auditoria','saludmental','liquidaciones','recupero','comun'];
                @endphp
                @foreach($todos as $mod)
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-capitalize">{{ $mod }}</span>
                    @if(data_get($modules, $mod, true))
                        <span class="badge badge-success">Activo</span>
                    @else
                        <span class="badge badge-secondary">Inactivo</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
