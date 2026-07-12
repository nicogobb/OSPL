@extends('layouts.app')

@section('title', 'Autorizaciones')

@section('content')
<h2 class="page-title"><i class='fa-solid fa-file'></i> Autorizaciones Médicas</h2>

<div class="row mb-3">
    <div class="col">
        <a href="{{ route('autorizaciones.nueva') }}" class="btn btn-primary mr-2">
            <i class='fa-solid fa-plus'></i> Nueva Autorización
        </a>
        <a href="{{ route('autorizaciones.afiliados') }}" class="btn btn-outline-secondary mr-2">
            <i class='fa-solid fa-magnifying-glass'></i> Buscar Afiliado
        </a>
        <a href="{{ route('autorizaciones.traslados') }}" class="btn btn-outline-secondary">
            <i class='fa-solid fa-arrows-rotate'></i> Traslados
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Últimas autorizaciones pendientes</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaPendientes">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Afiliado (DNI)</th>
                    <th>Título</th>
                    <th>Prestador</th>
                    <th>Fecha carga</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendientes as $aut)
                <tr>
                    <td>{{ $aut->ID_DOCUMENTO }}</td>
                    <td>{{ $aut->NRO_DOC }}</td>
                    <td>{{ $aut->TITULO }}</td>
                    <td>{{ $aut->PRESTADOR }}</td>
                    <td>{{ $aut->FECHA_CARGA }}</td>
                    <td><span class="badge badge-pendiente">{{ $aut->ESTADO }}</span></td>
                    <td>
                        <a href="{{ route('autorizaciones.show', $aut->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">No hay autorizaciones pendientes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#tablaPendientes').DataTable({ searching: false, paging: false, info: false });
</script>
@endpush
