@extends('superadmin.layout')
@section('title', 'Prospectos')

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <span class="text-muted small mr-2">{{ $conteos['total'] }} en total</span>
        <span class="badge badge-secondary mr-1">{{ $conteos['sin_contactar'] }} sin contactar</span>
        <span class="badge badge-info mr-1">{{ $conteos['contactado'] }} contactados</span>
        <span class="badge badge-warning mr-1">{{ $conteos['en_conversacion'] }} en conversación</span>
        <span class="badge badge-success">{{ $conteos['convertido'] }} convertidos</span>
    </div>
    <div class="btn-group">
        <a href="{{ route('superadmin.prospectos') }}" class="btn btn-sm btn-outline-secondary {{ !request('prioridad') ? 'active' : '' }}">Todas</a>
        <a href="{{ route('superadmin.prospectos', ['prioridad' => 'A']) }}" class="btn btn-sm btn-outline-danger {{ request('prioridad') === 'A' ? 'active' : '' }}">Prioridad A</a>
        <a href="{{ route('superadmin.prospectos', ['prioridad' => 'B']) }}" class="btn btn-sm btn-outline-warning {{ request('prioridad') === 'B' ? 'active' : '' }}">Prioridad B</a>
        <a href="{{ route('superadmin.prospectos', ['prioridad' => 'C']) }}" class="btn btn-sm btn-outline-secondary {{ request('prioridad') === 'C' ? 'active' : '' }}">Prioridad C</a>
        <a href="{{ route('superadmin.prospectos', ['estado' => 'descartado']) }}" class="btn btn-sm btn-outline-secondary {{ request('estado') === 'descartado' ? 'active' : '' }}">Descartados</a>
    </div>
</div>

<div class="mb-3 btn-group">
    <a href="{{ route('superadmin.prospectos') }}" class="btn btn-sm btn-outline-dark {{ !request('fuente') ? 'active' : '' }}">Todas las fuentes</a>
    <a href="{{ route('superadmin.prospectos', ['fuente' => 'RNAS-SSSalud']) }}" class="btn btn-sm btn-outline-dark {{ request('fuente') === 'RNAS-SSSalud' ? 'active' : '' }}">Obras sociales (RNAS)</a>
    <a href="{{ route('superadmin.prospectos', ['fuente' => 'INAES-Mutuales']) }}" class="btn btn-sm btn-outline-dark {{ request('fuente') === 'INAES-Mutuales' ? 'active' : '' }}">Mutuales (INAES)</a>
</div>
<p class="small text-muted">
    Las mutuales (INAES) no declaran sitio web en el registro — la columna "Contacto" infiere
    la web a partir del dominio del email, así que puede fallar (dominio de un estudio contable
    tercero, etc.). Las obras sociales (RNAS) sí declaran su web oficialmente.
</p>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th></th>
                    <th>Entidad</th>
                    <th>Fuente</th>
                    <th>Contacto</th>
                    <th>Ubicación</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($prospectos as $p)
                <tr>
                    <td>
                        <span class="badge badge-{{ ['A' => 'danger', 'B' => 'warning', 'C' => 'secondary'][$p->prioridad] ?? 'secondary' }}">{{ $p->prioridad }}</span>
                    </td>
                    <td class="font-weight-bold">{{ $p->nombre }}</td>
                    <td class="small text-muted">{{ $p->fuente === 'RNAS-SSSalud' ? 'Obra social' : 'Mutual' }}</td>
                    <td class="small">
                        @if($p->email)<div><a href="mailto:{{ $p->email }}">{{ $p->email }}</a></div>@endif
                        @if($p->telefono)<div class="text-muted">{{ $p->telefono }}</div>@endif
                        @if($p->web)<div><a href="https://{{ preg_replace('#^https?://#', '', $p->web) }}" target="_blank" rel="noopener">{{ $p->web }}</a></div>@endif
                        @if(!$p->email && !$p->telefono && !$p->web)<span class="text-muted">—</span>@endif
                    </td>
                    <td class="small text-muted">{{ $p->localidad }}{{ $p->localidad && $p->provincia ? ', ' : '' }}{{ $p->provincia }}</td>
                    <td class="small text-muted" style="max-width: 260px;">{{ $p->motivo }}</td>
                    <td>
                        <span class="badge badge-{{ ['sin_contactar' => 'secondary', 'contactado' => 'info', 'en_conversacion' => 'warning', 'descartado' => 'dark', 'convertido' => 'success'][$p->estado] ?? 'secondary' }}">
                            {{ str_replace('_', ' ', ucfirst($p->estado)) }}
                        </span>
                        @if($p->notas)
                        <div class="small text-muted mt-1" style="max-width: 220px; white-space: pre-wrap;">{{ $p->notas }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex" style="gap:6px;">
                            @if($p->email)
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="modal" data-target="#modal-mail-{{ $p->id }}">
                                <i class="fa-solid fa-envelope"></i> Mail
                            </button>
                            @endif
                            <button type="button" class="btn btn-sm btn-za" data-toggle="modal" data-target="#modal-prospecto-{{ $p->id }}">
                                Actualizar
                            </button>
                        </div>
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
                                               value="SaludAR — gestión digital para obras sociales y mutuales">
                                    </div>
                                    <div class="form-group">
                                        <label>Mensaje</label>
                                        <textarea name="mensaje" class="form-control" rows="8" required>Buenos días,

Somos SaludAR. Ayudamos a obras sociales y mutuales a digitalizar la gestión de afiliados, autorizaciones y liquidaciones — sin instalar nada, sin depender de un equipo de IT propio.

Podés ver cómo funciona en una demo online, con datos de prueba, sin necesidad de registrarte: https://saludar.com.ar/?p={{ $p->id }}

Si te interesa conocerlo con más detalle, podemos coordinar una llamada breve.

Saludos,
Equipo SaludAR</textarea>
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
                                    <div class="form-group">
                                        <label>Estado</label>
                                        <select name="estado" class="form-control">
                                            @foreach(\App\Models\Prospecto::ESTADOS as $estado)
                                            <option value="{{ $estado }}" @selected($p->estado === $estado)>{{ str_replace('_', ' ', ucfirst($estado)) }}</option>
                                            @endforeach
                                        </select>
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
                <tr><td colspan="8" class="text-center text-muted py-4">No hay prospectos con este filtro.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
