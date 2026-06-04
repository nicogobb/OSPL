@extends('layouts.app')
@section('title', 'Autorizaciones')
@section('content')
<h2 class="page-title"><i class='bx bx-file'></i> Autorizaciones</h2>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAuts">
            <thead>
                <tr>
                    <th>#</th><th>DNI</th><th>Título</th><th>Tipo</th>
                    <th>Prestador</th><th>Fecha</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($autorizaciones as $a)
                <tr>
                    <td>{{ $a->ID_DOCUMENTO }}</td>
                    <td>{{ $a->NRO_DOC }}</td>
                    <td>{{ $a->TITULO }}</td>
                    <td>{{ $a->TIPO_GESTION }}</td>
                    <td>{{ $a->PRESTADOR }}</td>
                    <td>{{ $a->FECHA_CARGA }}</td>
                    <td>
                        <span class="badge badge-{{ $a->ESTADO === 'FINALIZADO' ? 'success' : ($a->ESTADO === 'pendiente' ? 'warning text-dark' : 'secondary') }}">
                            {{ $a->ESTADO }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.autorizaciones.show', $a->ID_DOCUMENTO) }}" class="btn btn-sm btn-primary">
                            <i class='bx bx-show'></i>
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
<script>$('#tablaAuts').DataTable({ order: [[0,'desc']] });</script>
@endpush
