@extends('layouts.app')
@section('title', 'Autorizaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-file'></i> Autorizaciones</h2>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAuts">
            <thead>
                <tr>
                    <th>#</th><th>DNI</th><th>Título</th><th>Tipo</th>
                    <th>Prestador</th><th>Fecha</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
// Server-side: la tabla tiene decenas de miles de filas, no se cargan todas al HTML.
initDT('#tablaAuts', {
    serverSide: true,
    processing: true,
    ajax: '{{ route('admin.autorizaciones.data') }}',
    order: [[0, 'desc']],
    columns: [
        { data: 'ID_DOCUMENTO' },
        { data: 'NRO_DOC' },
        { data: 'TITULO' },
        { data: 'TIPO_GESTION' },
        { data: 'PRESTADOR' },
        { data: 'FECHA_CARGA' },
        {
            data: 'ESTADO',
            render: (data, type, row) => type === 'display'
                ? `<span class="badge badge-${row.estado_badge}">${data}</span>`
                : data,
        },
        {
            data: 'show_url',
            orderable: false,
            searchable: false,
            render: (data) => `<a href="${data}" class="btn btn-sm btn-primary"><i class="fa-solid fa-eye"></i></a>`,
        },
    ],
});
</script>
@endpush
