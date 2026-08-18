@extends('superadmin.layout')
@section('title', 'Prospectos')

@section('content')
@php
    // Compone el filtro que se clickea con los otros dos que ya estén activos (prioridad/fuente/estado
    // conviven en la URL), en vez de pisarlos — así se pueden combinar (ej. Prioridad A + Contactado).
    $filterUrl = fn (array $overrides) => route('superadmin.prospectos', array_filter(
        array_merge(request()->only(['q', 'prioridad', 'fuente', 'estado', 'sin_contacto', 'con_formulario', 'oferta_web_pendiente', 'oferta_web_estado']), $overrides),
        fn ($v) => $v !== null && $v !== ''
    ));
@endphp

<form method="GET" class="form-inline mb-3">
    @foreach(request()->except(['q', 'page']) as $key => $value)
    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
    <input type="text" name="q" class="form-control form-control-sm mr-2" style="width: 280px"
           value="{{ request('q') }}" placeholder="Buscar por nombre, email, teléfono o web...">
    <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-magnifying-glass fa-fw"></i> Buscar</button>
    @if(request('q'))
    <a href="{{ $filterUrl(['q' => null]) }}" class="btn btn-sm btn-link text-muted">Limpiar búsqueda</a>
    @endif
</form>

<div class="mb-3">
    <span class="text-muted small mr-2">{{ $conteos['total'] }} en total</span>
    <span class="badge badge-secondary mr-1">{{ $conteos['sin_contactar'] }} sin contactar</span>
    <span class="badge badge-info mr-1">{{ $conteos['contactado'] }} contactados</span>
    <span class="badge badge-warning mr-1">{{ $conteos['en_conversacion'] }} en conversación</span>
    <span class="badge badge-danger mr-1">{{ $conteos['rebotado'] }} rebotados</span>
    <span class="badge badge-dark mr-1">{{ $conteos['descartado'] }} descartados</span>
    <span class="badge badge-success">{{ $conteos['convertido'] }} convertidos</span>
</div>

{{-- Cada <option> lleva la URL completa como value (compone con $filterUrl, arriba) — un solo
     <select onchange="location=this.value"> reemplaza lo que antes eran 4-7 botones en fila por
     filtro. Evita meter un <form> aparte solo para esto. --}}
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="form-row">
            <div class="form-group col-6 col-md-3 mb-2">
                <label class="small text-muted mb-1">Fuente</label>
                <select class="form-control form-control-sm" onchange="location = this.value">
                    <option value="{{ $filterUrl(['fuente' => null]) }}" {{ !request('fuente') ? 'selected' : '' }}>Todas las fuentes</option>
                    <option value="{{ $filterUrl(['fuente' => 'RNAS-SSSalud']) }}" {{ request('fuente') === 'RNAS-SSSalud' ? 'selected' : '' }}>Obras sociales (RNAS)</option>
                    <option value="{{ $filterUrl(['fuente' => 'INAES-Mutuales']) }}" {{ request('fuente') === 'INAES-Mutuales' ? 'selected' : '' }}>Mutuales (INAES)</option>
                    <option value="{{ $filterUrl(['fuente' => 'INAES-Cooperativas']) }}" {{ request('fuente') === 'INAES-Cooperativas' ? 'selected' : '' }}>Cooperativas (INAES)</option>
                    <option value="{{ $filterUrl(['fuente' => 'RNEMP-Prepagas']) }}" {{ request('fuente') === 'RNEMP-Prepagas' ? 'selected' : '' }}>Prepagas (RNEMP)</option>
                </select>
            </div>
            <div class="form-group col-6 col-md-2 mb-2">
                <label class="small text-muted mb-1">Prioridad</label>
                <select class="form-control form-control-sm" onchange="location = this.value">
                    <option value="{{ $filterUrl(['prioridad' => null]) }}" {{ !request('prioridad') ? 'selected' : '' }}>Todas</option>
                    <option value="{{ $filterUrl(['prioridad' => 'A']) }}" {{ request('prioridad') === 'A' ? 'selected' : '' }}>A</option>
                    <option value="{{ $filterUrl(['prioridad' => 'B']) }}" {{ request('prioridad') === 'B' ? 'selected' : '' }}>B</option>
                    <option value="{{ $filterUrl(['prioridad' => 'C']) }}" {{ request('prioridad') === 'C' ? 'selected' : '' }}>C</option>
                </select>
            </div>
            <div class="form-group col-6 col-md-3 mb-2">
                <label class="small text-muted mb-1">Estado (SaludAR)</label>
                <select class="form-control form-control-sm" onchange="location = this.value">
                    <option value="{{ $filterUrl(['estado' => null]) }}" {{ !request('estado') ? 'selected' : '' }}>Todos los estados</option>
                    @foreach(\App\Models\Prospecto::ESTADOS as $estado)
                    <option value="{{ $filterUrl(['estado' => $estado]) }}" {{ request('estado') === $estado ? 'selected' : '' }}>{{ str_replace('_', ' ', ucfirst($estado)) }} ({{ $conteos[$estado] }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-6 col-md-4 mb-2">
                <label class="small text-muted mb-1">Estado (oferta web — nicogobb)</label>
                <select class="form-control form-control-sm" onchange="location = this.value">
                    <option value="{{ $filterUrl(['oferta_web_estado' => null, 'oferta_web_pendiente' => null]) }}" {{ !request('oferta_web_estado') && !request()->boolean('oferta_web_pendiente') ? 'selected' : '' }}>Todos</option>
                    <option value="{{ $filterUrl(['oferta_web_pendiente' => 1, 'oferta_web_estado' => null]) }}" {{ request()->boolean('oferta_web_pendiente') ? 'selected' : '' }}>Pendientes reales ({{ $conteos['oferta_web_pendiente'] }})</option>
                    @foreach(\App\Models\Prospecto::ESTADOS as $estado)
                    <option value="{{ $filterUrl(['oferta_web_estado' => $estado, 'oferta_web_pendiente' => null]) }}" {{ request('oferta_web_estado') === $estado ? 'selected' : '' }}>{{ str_replace('_', ' ', ucfirst($estado)) }} ({{ $conteosOfertaWeb[$estado] }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <a href="{{ $filterUrl(['sin_contacto' => request()->boolean('sin_contacto') ? null : 1]) }}"
               class="btn btn-sm {{ request()->boolean('sin_contacto') ? 'btn-danger' : 'btn-outline-danger' }}"
               title="Sin email cargado — para buscarlo a mano (tengan web declarada o no)">
                <i class="fa-solid fa-magnifying-glass fa-fw"></i> Sin email ({{ $conteos['sin_contacto'] }})
            </a>
            <a href="{{ $filterUrl(['con_formulario' => request()->boolean('con_formulario') ? null : 1]) }}"
               class="btn btn-sm {{ request()->boolean('con_formulario') ? 'btn-info' : 'btn-outline-info' }}"
               title="Sin email, pero se les puede escribir por el formulario de contacto del sitio">
                <i class="fa-solid fa-file-lines fa-fw"></i> Con formulario ({{ $conteos['con_formulario'] }})
            </a>
            <span class="small text-muted">
                <i class="fa-solid fa-circle-info fa-fw"></i>
                RNAS declara web oficialmente; INAES no (la columna "Contacto" la infiere del dominio del email, puede fallar); RNEMP trae web pero casi nunca email.
            </span>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0 prospectos-table" id="tablaProspectos">
            <colgroup>
                <col style="width: 28%;">
                <col style="width: 23%;">
                <col style="width: 21%;">
                <col style="width: 18%;">
                <col style="width: 64px;">
            </colgroup>
            <thead>
                <tr>
                    <th>Entidad</th>
                    <th>Contacto</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($prospectos as $p)
                @php
                    [$asuntoDefault, $mensajeDefault] = $p->asuntoYMensajeDefault();
                @endphp
                <tr class="prioridad-{{ strtolower($p->prioridad) }}" title="Prioridad {{ $p->prioridad }}">
                    <td class="align-middle">
                        <div class="text-truncate">
                            <span class="font-weight-bold" title="{{ $p->nombre }}">{{ $p->nombre }}</span>
                        </div>
                        <div class="small text-muted text-truncate">
                            {{ ['RNAS-SSSalud' => 'Obra social', 'INAES-Mutuales' => 'Mutual', 'INAES-Cooperativas' => 'Cooperativa', 'RNEMP-Prepagas' => 'Prepaga'][$p->fuente] ?? $p->fuente }}
                            @if($p->localidad || $p->provincia)
                                &middot; {{ $p->localidad }}{{ $p->localidad && $p->provincia ? ', ' : '' }}{{ $p->provincia }}
                            @endif
                        </div>
                    </td>
                    <td class="align-middle small">
                        @if($p->email)<div class="text-truncate" title="{{ $p->email }}"><i class="fa-solid fa-envelope fa-fw text-muted"></i> <a href="mailto:{{ $p->email }}">{{ $p->email }}</a></div>@endif
                        @if($p->telefono)<div class="text-truncate text-muted" title="{{ $p->telefono }}"><i class="fa-solid fa-phone fa-fw"></i> {{ $p->telefono }}</div>@endif
                        @if($p->web)<div class="text-truncate" title="{{ $p->web }}"><i class="fa-solid fa-globe fa-fw text-muted"></i> <a href="https://{{ preg_replace('#^https?://#', '', $p->web) }}" target="_blank" rel="noopener">{{ preg_replace('#^https?://#', '', $p->web) }}</a></div>@endif
                        @if(!$p->email && !$p->telefono && !$p->web)<span class="text-muted">&mdash;</span>@endif
                    </td>
                    <td class="align-middle small text-muted text-truncate" title="{{ $p->motivo }}">{{ $p->motivo ?: '—' }}</td>
                    <td class="align-middle">
                        <span class="badge badge-{{ ['sin_contactar' => 'secondary', 'contactado' => 'info', 'en_conversacion' => 'warning', 'rebotado' => 'danger', 'descartado' => 'dark', 'convertido' => 'success'][$p->estado] ?? 'secondary' }}">
                            {{ str_replace('_', ' ', ucfirst($p->estado)) }}
                        </span>
                        @if(!$p->web || $p->oferta_web_estado !== 'sin_contactar')
                        <span class="badge badge-outline-primary border border-primary text-primary" title="Estado de la oferta de diseño web (nicogobb)">
                            <i class="fa-solid fa-laptop-code fa-fw"></i> {{ str_replace('_', ' ', ucfirst($p->oferta_web_estado)) }}
                        </span>
                        @endif
                        @if($p->notas)
                        <div class="small text-muted text-truncate mt-1" title="{{ $p->notas }}">{{ \Illuminate\Support\Str::of($p->notas)->trim()->afterLast("\n") }}</div>
                        @endif
                        @if($p->oferta_web_notas)
                        <div class="small text-muted text-truncate mt-1" title="{{ $p->oferta_web_notas }}"><i class="fa-solid fa-laptop-code fa-fw"></i> {{ \Illuminate\Support\Str::of($p->oferta_web_notas)->trim()->afterLast("\n") }}</div>
                        @endif
                    </td>
                    <td class="align-middle">
                        <div class="d-flex" style="gap:4px;">
                            @if($p->email)
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="modal" data-target="#modal-mail-{{ $p->id }}" title="Enviar mail">
                                <i class="fa-solid fa-envelope fa-fw"></i>
                            </button>
                            @endif
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-copiar-mensaje" data-mensaje-id="mensaje-copiar-{{ $p->id }}" title="Copiar asunto + mensaje (para pegar en un formulario de contacto, por ejemplo)">
                                <i class="fa-solid fa-copy fa-fw"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-za" data-toggle="modal" data-target="#modal-prospecto-{{ $p->id }}" title="Actualizar estado">
                                <i class="fa-solid fa-pen-to-square fa-fw"></i>
                            </button>
                        </div>
                        <textarea id="mensaje-copiar-{{ $p->id }}" class="d-none">{{ $asuntoDefault }}

{{ $mensajeDefault }}</textarea>
                    </td>
                </tr>

                @if($p->email)
                <div class="modal fade" id="modal-mail-{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('superadmin.prospectos.contactar', $p->id) }}">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Enviar mail a {{ $p->nombre }} <small class="text-muted">({{ $p->email }})</small></h5>
                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Asunto</label>
                                        <input type="text" name="asunto" class="form-control" required
                                               value="{{ $asuntoDefault }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Mensaje</label>
                                        <textarea name="mensaje" class="form-control" rows="8" required>{{ $mensajeDefault }}</textarea>
                                    </div>
                                    <p class="small text-muted mb-0">Al enviar, este prospecto pasa a "Contactado" automáticamente (si todavía estaba "Sin contactar").</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-za"><i class="fa-solid fa-paper-plane"></i> Enviar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                <div class="modal fade" id="modal-prospecto-{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('superadmin.prospectos.update', $p->id) }}">
                                @csrf
                                @method('PATCH')
                                <div class="modal-header">
                                    <h5 class="modal-title">{{ $p->nombre }}</h5>
                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-8">
                                            <label>Estado</label>
                                            <select name="estado" class="form-control">
                                                @foreach(\App\Models\Prospecto::ESTADOS as $estado)
                                                <option value="{{ $estado }}" @selected($p->estado === $estado)>{{ str_replace('_', ' ', ucfirst($estado)) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Prioridad</label>
                                            <select name="prioridad" class="form-control">
                                                @foreach(['A', 'B', 'C'] as $prioridad)
                                                <option value="{{ $prioridad }}" @selected($p->prioridad === $prioridad)>{{ $prioridad }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ $p->email }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Web</label>
                                        <input type="text" name="web" class="form-control" value="{{ $p->web }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Notas</label>
                                        <textarea name="notas" class="form-control" rows="4" placeholder="Quién atendió, qué se habló, próximo paso...">{{ $p->notas }}</textarea>
                                    </div>
                                    @if($p->contactado_at)
                                    <p class="small text-muted mb-0">Último contacto: {{ $p->contactado_at->format('d/m/Y H:i') }}</p>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-za">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No hay prospectos con este filtro.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $prospectos->links() }}</div>

<style>
    .prospectos-table { table-layout: fixed; }
    .prospectos-table td, .prospectos-table th { vertical-align: middle; }
    .prospectos-table .text-truncate { max-width: 100%; }
    /* Prioridad marcada con un borde de color en vez de una letra en el texto — así no se
       mete en el medio cuando seleccionás el nombre/contacto para copiarlo. El borde va en el
       primer <td>, no en el <tr>: con border-collapse:separate (default de las tablas) un
       border puesto directo en <tr> no se pinta en la mayoría de los browsers. */
    .prospectos-table tbody tr > td:first-child { border-left: 4px solid transparent; }
    .prospectos-table tbody tr.prioridad-a > td:first-child { border-left-color: #dc3545; }
    .prospectos-table tbody tr.prioridad-b > td:first-child { border-left-color: #ffc107; }
    .prospectos-table tbody tr.prioridad-c > td:first-child { border-left-color: #adb5bd; }
</style>

@push('scripts')
<script>
initDT('#tablaProspectos', {
    order: [],
    paging: false,
    info: false,
    searching: false,
    responsive: false,
    columnDefs: [
        { orderable: false, targets: [1, 4] }
    ]
});

// Copia asunto + mensaje al portapapeles — pensado para pegar a mano en el formulario de
// contacto de un sitio cuando el prospecto no tiene email cargado.
document.querySelectorAll('.btn-copiar-mensaje').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var texto = document.getElementById(btn.dataset.mensajeId).value;
        navigator.clipboard.writeText(texto).then(function () {
            var icono = btn.querySelector('i');
            var claseOriginal = icono.className;
            icono.className = 'fa-solid fa-check fa-fw text-success';
            setTimeout(function () { icono.className = claseOriginal; }, 1500);
        });
    });
});
</script>
@endpush
@endsection
