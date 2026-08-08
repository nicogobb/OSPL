@extends('superadmin.layout')
@section('title', 'Convenios')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header font-weight-bold">Nuevo convenio</div>
    <div class="card-body">
        <form method="POST" action="{{ route('superadmin.convenios.store') }}" class="form-row align-items-end">
            @csrf
            <div class="col-md-4 form-group mb-2">
                <label>Tenant A</label>
                <select name="tenant_a_id" class="form-control" required>
                    <option value="">Elegir...</option>
                    @foreach($tenants as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->slug }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 form-group mb-2">
                <label>Tenant B</label>
                <select name="tenant_b_id" class="form-control" required>
                    <option value="">Elegir...</option>
                    @foreach($tenants as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->slug }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 form-group mb-2">
                <label>Notas (opcional)</label>
                <input type="text" name="notas" class="form-control" placeholder="Términos del convenio...">
            </div>
            <div class="col-md-1 form-group mb-2">
                <button type="submit" class="btn btn-za btn-block"><i class="fa-solid fa-plus"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Tenant A</th>
                    <th>Tenant B</th>
                    <th>Estado</th>
                    <th>Notas</th>
                    <th>Creado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($convenios as $c)
                <tr>
                    <td class="font-weight-bold">{{ $c->tenantA->name ?? '—' }}</td>
                    <td class="font-weight-bold">{{ $c->tenantB->name ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $c->activo ? 'success' : 'secondary' }}">
                            {{ $c->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $c->notas ?: '—' }}</td>
                    <td class="small text-muted">{{ $c->created_at?->format('d/m/Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('superadmin.convenios.toggle', $c->id) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-{{ $c->activo ? 'secondary' : 'success' }}">
                                {{ $c->activo ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('superadmin.convenios.destroy', $c->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este convenio?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay convenios cargados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
