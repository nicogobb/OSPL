@extends('layouts.app')
@section('title', 'Traslados')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-arrows-rotate'></i> Traslados</h2>
    <a href="{{ route('autorizaciones.traslados.nueva') }}" class="btn btn-primary">
        <i class='fa-solid fa-plus'></i> Nuevo traslado
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaTraslados">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Paciente</th><th>Desde</th><th>Hasta</th><th>Fecha</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($traslados as $t)
                <tr>
                    <td>{{ $t->ID }}</td>
                    <td>{{ $t->NRO_DOC }}</td>
                    <td>{{ $t->APEYNOM }}</td>
                    <td>{{ $t->DESDE_LOCALIDAD }}</td>
                    <td>{{ $t->HASTA_LOCALIDAD }}</td>
                    <td>{{ $t->FECHA_TRASLADO }}</td>
                    <td><span class="badge badge-{{ in_array($t->ESTADO, ['FINALIZADO','AUTORIZADO']) ? 'success' : 'warning text-dark' }}">{{ strtoupper($t->ESTADO) }}</span></td>
                    <td>
                        <a href="{{ route('autorizaciones.traslados.show', $t->ID) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaTraslados');</script>
@endpush
