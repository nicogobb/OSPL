@extends('superadmin.layout')
@section('title', 'Visitas a la landing')

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <span class="badge badge-secondary mr-1">{{ $conteos['total'] }} visitas totales</span>
        <span class="badge badge-info mr-1">{{ $conteos['con_prospecto'] }} desde un mail a prospecto</span>
        <span class="badge badge-success">{{ $conteos['hoy'] }} hoy</span>
    </div>
</div>
<p class="small text-muted">
    Se registra cada visita a la landing pública (dominio raíz, sin subdominio de tenant). Las que vienen
    de un link enviado por mail a un prospecto llevan <code>?p={id}</code> y quedan asociadas más abajo.
</p>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Prospecto</th>
                    <th>IP</th>
                    <th>Referer</th>
                    <th>User agent</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitas as $v)
                <tr>
                    <td class="small text-nowrap">{{ $v->created_at->format('d/m/Y H:i') }}</td>
                    <td class="small">
                        @if($v->prospecto)
                            <span class="badge badge-info">{{ $v->prospecto->nombre }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $v->ip ?: '—' }}</td>
                    <td class="small text-muted" style="max-width: 260px; overflow-wrap: anywhere;">{{ $v->referer ?: '—' }}</td>
                    <td class="small text-muted" style="max-width: 320px; overflow-wrap: anywhere;">{{ $v->user_agent ?: '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Todavía no hay visitas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $visitas->links() }}</div>
@endsection
