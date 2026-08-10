@extends('layouts.app')
@section('title', 'Afiliado')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center">
        <h2 class="page-title mb-0 mr-2">
            <i class='fa-solid fa-user'></i> {{ $afiliado->APELLIDO_NOMBRE }}
            <small class="text-muted" style="font-size:.65em">DNI {{ $afiliado->NRO_DOC }}</small>
        </h2>
        @if($afiliado->isBaja())
            <span class="badge badge-danger" style="font-size:.85rem">BAJA</span>
        @else
            <span class="badge badge-success" style="font-size:.85rem">ACTIVO</span>
        @endif
    </div>
    <div>
        <a href="{{ route('auditoria.afiliados.edit', $afiliado->NRO_DOC) }}" class="btn btn-warning mr-2">
            <i class='fa-solid fa-pen'></i> Editar
        </a>
        <a href="{{ route('auditoria.afiliados.hc', $afiliado->NRO_DOC) }}" class="btn btn-secondary mr-2">
            <i class='fa-solid fa-folder-open'></i> Historia clínica
        </a>
        <a href="{{ route('auditoria.afiliados') }}" class="btn btn-secondary">
            <i class='fa-solid fa-arrow-left'></i> Volver
        </a>
    </div>
</div>

@if($afiliado->isBaja())
<div class="alert alert-danger">
    <i class='fa-solid fa-circle-exclamation'></i>
    Este afiliado está <strong>dado de baja</strong>.
</div>
@endif

<div class="row mb-3">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header"><i class='fa-solid fa-id-card'></i> Datos</div>
            <div class="card-body">
                @foreach([
                    'CUIL' => $afiliado->CUIL,
                    'Provincia' => $afiliado->PROVINCIA,
                    'Domicilio' => $afiliado->DOMICILIO,
                    'Celular' => $afiliado->CELULAR ?: $afiliado->TELEFONO,
                    'Email' => $afiliado->EMAIL,
                    'Prestación' => $afiliado->PRESTACION,
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class='fa-solid fa-file'></i> Autorizaciones</span>
                <span class="badge badge-secondary">{{ $autorizaciones->count() }}</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0" id="tablaAuts">
                    <thead>
                        <tr><th>#</th><th>Título</th><th>Prestador</th><th>Fecha</th><th>Estado</th></tr>
                    </thead>
                    <tbody>
                        @forelse($autorizaciones as $a)
                        <tr>
                            <td>{{ $a->ID_DOCUMENTO }}</td>
                            <td>{{ $a->TITULO }}</td>
                            <td>{{ $a->PRESTADOR }}</td>
                            <td>{{ $a->FECHA_CARGA }}</td>
                            <td>
                                <span class="badge badge-{{ in_array($a->ESTADO, ['FINALIZADO','AUTORIZADO']) ? 'success' : ($a->ESTADO === 'PENDIENTE' ? 'warning text-dark' : 'secondary') }}">
                                    {{ strtoupper($a->ESTADO) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Sin autorizaciones.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class='fa-solid fa-triangle-exclamation'></i> Urgentes</span>
                <span class="badge badge-secondary">{{ $urgentes->count() }}</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0" id="tablaUrg">
                    <thead>
                        <tr><th>#</th><th>Título</th><th>Prestador</th><th>Fecha</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($urgentes as $u)
                        <tr>
                            <td>{{ $u->ID_DOCUMENTO }}</td>
                            <td>{{ $u->TITULO }}</td>
                            <td>{{ $u->PRESTADOR }}</td>
                            <td>{{ $u->FECHA_CARGA }}</td>
                            <td>
                                <span class="badge badge-{{ $u->ESTADO === 'FINALIZADO' ? 'success' : 'secondary' }}">
                                    {{ strtoupper($u->ESTADO) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('auditoria.urgentes.show', $u->ID_DOCUMENTO) }}" class="btn btn-xs btn-primary">
                                    <i class='fa-solid fa-eye'></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Sin urgentes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaAuts'); initDT('#tablaUrg');</script>
@endpush
