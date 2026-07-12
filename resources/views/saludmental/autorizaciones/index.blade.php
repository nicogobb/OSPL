@extends('layouts.app')
@section('title', 'Autorizaciones Pendientes — Salud Mental')
@section('content')
<h2 class="page-title"><i class="fa-solid fa-brain"></i> Autorizaciones pendientes — Salud Mental</h2>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAuts">
            <thead>
                <tr>
                    <th>#</th>
                    <th>DNI</th>
                    <th>Prestación</th>
                    <th>Observaciones</th>
                    <th>Fecha orden</th>
                    <th>Cargado por</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($autorizaciones as $a)
                <tr>
                    <td>{{ $a->ID_DOCUMENTO }}</td>
                    <td>{{ $a->NRO_DOC }}</td>
                    <td>{{ $a->TITULO }}</td>
                    <td>{{ Str::limit($a->OBSERVACIONES, 60) }}</td>
                    <td>{{ $a->FECHA_ORDEN }}</td>
                    <td>{{ $a->USERNAME }}</td>
                    <td>
                        <a href="{{ route('saludmental.autorizaciones.edit', $a->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-pen-to-square"></i> Procesar
                        </a>
                        <a href="{{ route('saludmental.autorizaciones.show', $a->ID_DOCUMENTO) }}" class="btn btn-sm btn-secondary">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="fa-solid fa-check-circle fa-2x mb-2 d-block text-success"></i>
                        No hay autorizaciones pendientes de Salud Mental.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaAuts', {order: [[0, 'desc']]});</script>
@endpush
