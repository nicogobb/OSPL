@extends('superadmin.layout')
@section('title', 'Dashboard')
@section('topbar-actions')
    <a href="{{ route('superadmin.tenants.create') }}" class="btn btn-za btn-sm">
        <i class='fa-solid fa-plus'></i> Nuevo tenant
    </a>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card text-center py-3">
            <div style="font-size:2.5rem;font-weight:700;color:#6366f1">{{ $total }}</div>
            <div class="text-muted small">Tenants totales</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-center py-3">
            <div style="font-size:2.5rem;font-weight:700;color:#22c55e">{{ $activos }}</div>
            <div class="text-muted small">Activos</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-center py-3">
            <div style="font-size:2.5rem;font-weight:700;color:#ef4444">{{ $bajas }}</div>
            <div class="text-muted small">Inactivos</div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header font-weight-bold">Tenants</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Nombre</th><th>Slug</th><th>Base de datos</th><th>Estado</th><th>URL</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($tenants as $t)
                <tr>
                    <td class="font-weight-bold">{{ $t->name }}</td>
                    <td><code>{{ $t->slug }}</code></td>
                    <td><code>{{ $t->database }}</code></td>
                    <td>
                        <span class="badge badge-{{ $t->is_active ? 'success' : 'secondary' }}">
                            {{ $t->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>
                        <small class="text-muted">{{ $t->slug }}.{{ config('tenancy.base_domain') }}</small>
                    </td>
                    <td>
                        <a href="{{ route('superadmin.tenants.show', $t->id) }}" class="btn btn-sm btn-outline-secondary">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay tenants registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
