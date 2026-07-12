@extends('layouts.app')
@section('title', 'Internaciones — Recupero')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-bed'></i> Internaciones</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form id="formFiltros" class="form-inline" onsubmit="return false">
            <div class="form-group mr-2">
                <input type="text" id="fQ" class="form-control form-control-sm" placeholder="Nombre, DNI o prestación">
            </div>
            <button type="button" id="btnFiltrar" class="btn btn-sm btn-primary mr-1"><i class='fa-solid fa-filter'></i> Filtrar</button>
            <button type="button" id="btnLimpiar" class="btn btn-sm btn-outline-secondary">Limpiar</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaInt">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Paciente</th><th>Prestación</th><th>Observaciones</th><th>Acciones</th></tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
const tabla = initDT('#tablaInt', {
    serverSide: true,
    processing: true,
    order: [[0, 'desc']],
    ajax: {
        url: '{{ route('recupero.internaciones.data') }}',
        data: (d) => { d.q = $('#fQ').val(); },
    },
    columns: [
        { data: 'ID' },
        { data: 'NRO_DOC' },
        { data: 'APELLIDO_NOMBRE', orderable: false },
        { data: 'PRESTACION' },
        { data: 'OBSERVACIONES' },
        {
            data: 'show_url',
            orderable: false,
            searchable: false,
            render: (data) => `<a href="${data}" class="btn btn-sm btn-primary"><i class="fa-solid fa-eye"></i></a>`,
        },
    ],
});

$('#btnFiltrar').on('click', () => tabla.draw());
$('#fQ').on('keypress', e => { if (e.which === 13) tabla.draw(); });
$('#btnLimpiar').on('click', () => { $('#fQ').val(''); tabla.draw(); });
</script>
@endpush
