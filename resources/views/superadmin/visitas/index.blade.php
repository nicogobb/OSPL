@extends('superadmin.layout')
@section('title', 'Visitas desde mails a prospectos')

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <span class="badge badge-secondary mr-1">{{ $conteos['total'] }} visitas totales</span>
        <span class="badge badge-success mr-1">{{ $conteos['hoy'] }} hoy</span>
        <span class="badge badge-dark">{{ $conteos['escaneos'] }} posibles escaneos</span>
    </div>
</div>
<p class="small text-muted">
    Solo se registran las visitas que llegan por el link <code>?p={id}</code> que manda el mail de
    contacto a un prospecto — no se trackea el tráfico general de la landing. Las marcadas
    <span class="badge badge-secondary">posible escaneo</span> tienen un Chrome con build "0.0"
    (ej. <code>Chrome/113.0.0.0</code>), algo que ningún browser real reporta — típico de un
    escaneo automático de seguridad de mail (Microsoft Safe Links, Proofpoint, etc.) que abre el
    link antes de que la persona lo vea, no de una visita humana. Es una heurística: no marca
    todos los escaneos (algunos usan un user-agent más prolijo), pero lo que marca no da falsos
    positivos.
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
                    <td class="small text-muted" style="max-width: 320px; overflow-wrap: anywhere;">
                        {{ $v->user_agent ?: '—' }}
                        @if($v->pareceEscaneoAutomatico())
                            <span class="badge badge-secondary d-block mt-1" style="width: fit-content;" title="Chrome con build en cero — ningún browser real reporta eso">
                                <i class="fa-solid fa-robot fa-fw"></i> posible escaneo
                            </span>
                        @endif
                    </td>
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
