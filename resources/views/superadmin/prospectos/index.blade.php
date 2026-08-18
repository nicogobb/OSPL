@extends('superadmin.layout')
@section('title', 'Prospectos')

@section('content')
@php
    // Compone el filtro que se clickea con los otros dos que ya estén activos (prioridad/fuente/estado
    // conviven en la URL), en vez de pisarlos — así se pueden combinar (ej. Prioridad A + Contactado).
    $filterUrl = fn (array $overrides) => route('superadmin.prospectos', array_filter(
        array_merge(request()->only(['prioridad', 'fuente', 'estado', 'sin_contacto', 'con_formulario', 'oferta_web_pendiente', 'oferta_web_estado']), $overrides),
        fn ($v) => $v !== null && $v !== ''
    ));
@endphp

<div class="mb-3">
    <span class="text-muted small mr-2">{{ $conteos['total'] }} en total</span>
    <span class="badge badge-secondary mr-1">{{ $conteos['sin_contactar'] }} sin contactar</span>
    <span class="badge badge-info mr-1">{{ $conteos['contactado'] }} contactados</span>
    <span class="badge badge-warning mr-1">{{ $conteos['en_conversacion'] }} en conversación</span>
    <span class="badge badge-danger mr-1">{{ $conteos['rebotado'] }} rebotados</span>
    <span class="badge badge-dark mr-1">{{ $conteos['descartado'] }} descartados</span>
    <span class="badge badge-success">{{ $conteos['convertido'] }} convertidos</span>
</div>

<div class="mb-3 d-flex flex-wrap justify-content-end">
    <div class="btn-group">
        <a href="{{ $filterUrl(['prioridad' => null]) }}" class="btn btn-sm btn-outline-secondary {{ !request('prioridad') ? 'active' : '' }}">Todas</a>
        <a href="{{ $filterUrl(['prioridad' => 'A']) }}" class="btn btn-sm btn-outline-danger {{ request('prioridad') === 'A' ? 'active' : '' }}">Prioridad A</a>
        <a href="{{ $filterUrl(['prioridad' => 'B']) }}" class="btn btn-sm btn-outline-warning {{ request('prioridad') === 'B' ? 'active' : '' }}">Prioridad B</a>
        <a href="{{ $filterUrl(['prioridad' => 'C']) }}" class="btn btn-sm btn-outline-secondary {{ request('prioridad') === 'C' ? 'active' : '' }}">Prioridad C</a>
    </div>
</div>

<div class="mb-3 btn-group flex-wrap">
    <a href="{{ $filterUrl(['fuente' => null]) }}" class="btn btn-sm btn-outline-dark {{ !request('fuente') ? 'active' : '' }}">Todas las fuentes</a>
    <a href="{{ $filterUrl(['fuente' => 'RNAS-SSSalud']) }}" class="btn btn-sm btn-outline-dark {{ request('fuente') === 'RNAS-SSSalud' ? 'active' : '' }}">Obras sociales (RNAS)</a>
    <a href="{{ $filterUrl(['fuente' => 'INAES-Mutuales']) }}" class="btn btn-sm btn-outline-dark {{ request('fuente') === 'INAES-Mutuales' ? 'active' : '' }}">Mutuales (INAES)</a>
    <a href="{{ $filterUrl(['fuente' => 'INAES-Cooperativas']) }}" class="btn btn-sm btn-outline-dark {{ request('fuente') === 'INAES-Cooperativas' ? 'active' : '' }}">Cooperativas (INAES)</a>
    <a href="{{ $filterUrl(['fuente' => 'RNEMP-Prepagas']) }}" class="btn btn-sm btn-outline-dark {{ request('fuente') === 'RNEMP-Prepagas' ? 'active' : '' }}">Prepagas (RNEMP)</a>
</div>

<div class="mb-3">
    <a href="{{ $filterUrl(['sin_contacto' => request()->boolean('sin_contacto') ? null : 1]) }}"
       class="btn btn-sm {{ request()->boolean('sin_contacto') ? 'btn-danger' : 'btn-outline-danger' }}">
        <i class="fa-solid fa-magnifying-glass fa-fw"></i>
        Sin email ({{ $conteos['sin_contacto'] }})
    </a>
    <span class="small text-muted ml-1">— para buscarles el email a mano (tengan web declarada o no)</span>
    <a href="{{ $filterUrl(['con_formulario' => request()->boolean('con_formulario') ? null : 1]) }}"
       class="btn btn-sm ml-2 {{ request()->boolean('con_formulario') ? 'btn-info' : 'btn-outline-info' }}">
        <i class="fa-solid fa-file-lines fa-fw"></i>
        Con formulario de contacto ({{ $conteos['con_formulario'] }})
    </a>
    <span class="small text-muted ml-1">— sin email, pero se les puede escribir por el formulario del sitio</span>
</div>

<div class="mb-3">
    <a href="{{ $filterUrl(['oferta_web_pendiente' => request()->boolean('oferta_web_pendiente') ? null : 1, 'oferta_web_estado' => null]) }}"
       class="btn btn-sm {{ request()->boolean('oferta_web_pendiente') ? 'btn-primary' : 'btn-outline-primary' }}">
        <i class="fa-solid fa-laptop-code fa-fw"></i>
        Oferta web pendiente ({{ $conteos['oferta_web_pendiente'] }})
    </a>
    <span class="small text-muted ml-1">— sin web, todavía sin recibir el mail de nicogobb (campaña aparte de SaludAR)</span>
    <div class="btn-group ml-2 flex-wrap">
        <a href="{{ $filterUrl(['oferta_web_estado' => null, 'oferta_web_pendiente' => null]) }}" class="btn btn-sm btn-outline-secondary {{ !request('oferta_web_estado') && !request()->boolean('oferta_web_pendiente') ? 'active' : '' }}">Oferta web: todos</a>
        @foreach(\App\Models\Prospecto::ESTADOS as $estado)
        <a href="{{ $filterUrl(['oferta_web_estado' => $estado, 'oferta_web_pendiente' => null]) }}" class="btn btn-sm btn-outline-secondary {{ request('oferta_web_estado') === $estado ? 'active' : '' }}">{{ str_replace('_', ' ', ucfirst($estado)) }} ({{ $conteosOfertaWeb[$estado] }})</a>
        @endforeach
    </div>
</div>

<div class="mb-3 btn-group flex-wrap">
    <a href="{{ $filterUrl(['estado' => null]) }}" class="btn btn-sm btn-outline-secondary {{ !request('estado') ? 'active' : '' }}">Todos los estados</a>
    <a href="{{ $filterUrl(['estado' => 'sin_contactar']) }}" class="btn btn-sm btn-outline-secondary {{ request('estado') === 'sin_contactar' ? 'active' : '' }}">Sin contactar</a>
    <a href="{{ $filterUrl(['estado' => 'contactado']) }}" class="btn btn-sm btn-outline-info {{ request('estado') === 'contactado' ? 'active' : '' }}">Contactados</a>
    <a href="{{ $filterUrl(['estado' => 'en_conversacion']) }}" class="btn btn-sm btn-outline-warning {{ request('estado') === 'en_conversacion' ? 'active' : '' }}">En conversación</a>
    <a href="{{ $filterUrl(['estado' => 'rebotado']) }}" class="btn btn-sm btn-outline-danger {{ request('estado') === 'rebotado' ? 'active' : '' }}">Rebotados</a>
    <a href="{{ $filterUrl(['estado' => 'descartado']) }}" class="btn btn-sm btn-outline-dark {{ request('estado') === 'descartado' ? 'active' : '' }}">Descartados</a>
    <a href="{{ $filterUrl(['estado' => 'convertido']) }}" class="btn btn-sm btn-outline-success {{ request('estado') === 'convertido' ? 'active' : '' }}">Convertidos</a>
</div>
<p class="small text-muted">
    Las mutuales y cooperativas (INAES) no declaran sitio web en el registro — la columna
    "Contacto" infiere la web a partir del dominio del email, así que puede fallar (dominio de un
    estudio contable tercero, etc.). Las obras sociales (RNAS) sí declaran su web oficialmente.
    Entre las cooperativas hay algunas que son prestadoras directas de servicios médicos (no
    administran un padrón de afiliados como una obra social/mutual) — revisar el nombre antes de
    contactar si el fit no es obvio. Las prepagas (RNEMP) son al revés: el padrón oficial trae
    web pero no email — muchas van a aparecer sin "Mail" disponible, solo con teléfono.
</p>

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
