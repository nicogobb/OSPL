@extends('layouts.app')
@section('title', 'Autorizaciones — Liquidaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-file'></i> Autorizaciones para Liquidar</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form id="formFiltros" class="form-inline" onsubmit="return false">
            <div class="form-group mr-2">
                <label class="mr-1">Prestador</label>
                <input type="text" name="prestador" id="fPrestador" class="form-control form-control-sm" placeholder="Filtrar por prestador">
            </div>
            <div class="form-group mr-2">
                <label class="mr-1">Desde</label>
                <input type="date" name="desde" id="fDesde" class="form-control form-control-sm">
            </div>
            <div class="form-group mr-2">
                <label class="mr-1">Hasta</label>
                <input type="date" name="hasta" id="fHasta" class="form-control form-control-sm">
            </div>
            <button type="button" id="btnFiltrar" class="btn btn-sm btn-primary mr-1"><i class='fa-solid fa-filter'></i> Filtrar</button>
            <button type="button" id="btnLimpiar" class="btn btn-sm btn-outline-secondary">Limpiar</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAutsLiq">
            <thead>
                <tr>
                    <th>#</th><th>DNI</th><th>Paciente</th><th>Título</th>
                    <th>Prestador</th><th>Fecha aut.</th><th>Auditor</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
const tabla = initDT('#tablaAutsLiq', {
    serverSide: true,
    processing: true,
    order: [[0, 'desc']],
    ajax: {
        url: '{{ route('liquidaciones.autorizaciones.data') }}',
        data: (d) => {
            d.prestador = $('#fPrestador').val();
            d.desde = $('#fDesde').val();
            d.hasta = $('#fHasta').val();
        },
    },
    columns: [
        { data: 'ID_DOCUMENTO' },
        { data: 'NRO_DOC' },
        { data: 'APELLIDO_NOMBRE' },
        { data: 'TITULO' },
        { data: 'PRESTADOR' },
        { data: 'FECHA_AUTORIZADO' },
        { data: 'AUDITOR' },
        {
            data: 'show_url',
            orderable: false,
            searchable: false,
            render: (data) => `<a href="${data}" class="btn btn-sm btn-primary"><i class="fa-solid fa-eye"></i></a>`,
        },
    ],
});

$('#btnFiltrar').on('click', () => tabla.draw());
$('#btnLimpiar').on('click', () => {
    $('#fPrestador').val('');
    $('#fDesde').val('');
    $('#fHasta').val('');
    tabla.draw();
});
</script>
@endpush
