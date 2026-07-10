@extends('superadmin.layout')
@section('title', 'Tenants')
@section('topbar-actions')
    <a href="{{ route('superadmin.tenants.create') }}" class="btn btn-za btn-sm">
        <i class='fa-solid fa-plus'></i> Nuevo tenant
    </a>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Base de datos</th>
                    <th>Estado</th>
                    <th>Creado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $t)
                <tr>
                    <td class="text-muted small">{{ $t->id }}</td>
                    <td class="font-weight-bold">{{ $t->name }}</td>
                    <td><code>{{ $t->slug }}</code></td>
                    <td><code>{{ $t->database }}</code></td>
                    <td>
                        <span class="badge badge-{{ $t->is_active ? 'success' : 'secondary' }}">
                            {{ $t->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $t->created_at?->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('superadmin.tenants.show', $t->id) }}" class="btn btn-sm btn-outline-secondary mr-1" title="Ver">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                        <a href="{{ route('superadmin.tenants.edit', $t->id) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                            <i class='fa-solid fa-pen'></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay tenants.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
