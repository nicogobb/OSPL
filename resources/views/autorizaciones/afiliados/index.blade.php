@extends('layouts.app')
@section('title', 'Buscar Afiliado')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-magnifying-glass'></i> Buscar Afiliado</h2>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="input-group">
            <input type="text" id="afiliadoSearch" class="form-control form-control-lg"
                   placeholder="Ingresá nombre, apellido o DNI..." autocomplete="off">
            <div class="input-group-append">
                <button class="btn btn-primary btn-lg" type="button" id="btnSearch">
                    <i class='fa-solid fa-magnifying-glass'></i> Buscar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="searchResults"></div>
@endsection

@push('scripts')
<script>
function buscarAfiliado() {
    const q = $('#afiliadoSearch').val().trim();
    if (q.length < 2) return;
    $('#searchResults').html('<div class="text-center py-4 text-muted"><i class="fa-solid fa-spinner bx-spin" style="font-size:2rem"></i></div>');
    $.get('{{ route("api.afiliados.buscar") }}', { q }, function(data) {
        if (!data.length) {
            $('#searchResults').html('<div class="alert alert-info">No se encontraron afiliados para "<strong>' + q + '</strong>".</div>');
            return;
        }
        let html = '<div class="card shadow-sm"><div class="card-body p-0"><table class="table table-hover mb-0" id="tablaResultados"><thead><tr><th>DNI</th><th>Nombre y Apellido</th><th>CUIL</th><th>Estado</th><th>Acción</th></tr></thead><tbody>';
        data.forEach(a => {
            const baja    = a.ESTADO === 'BAJA';
            const rowCls  = baja ? 'table-secondary text-muted' : '';
            const badge   = baja
                ? `<span class="badge badge-danger">BAJA</span>`
                : `<span class="badge badge-success">ACTIVO</span>`;
            const btn     = baja
                ? `<a href="{{ url('autorizaciones/afiliados') }}/${a.NRO_DOC}" class="btn btn-sm btn-secondary">
                       <i class='fa-solid fa-eye'></i> Ver historial
                   </a>`
                : `<a href="{{ url('autorizaciones/afiliados') }}/${a.NRO_DOC}" class="btn btn-sm btn-primary">
                       <i class='fa-solid fa-eye'></i> Ver autorizaciones
                   </a>`;
            html += `<tr class="${rowCls}">
                <td>${a.NRO_DOC}</td>
                <td>${a.APELLIDO_NOMBRE ?? ''}</td>
                <td>${a.CUIL ?? ''}</td>
                <td>${badge}</td>
                <td>${btn}</td>
            </tr>`;
        });
        html += '</tbody></table></div></div>';
        $('#searchResults').html(html);
        $('#tablaResultados').DataTable({ searching: false, paging: false, info: false });
    });
}
$('#btnSearch').on('click', buscarAfiliado);
$('#afiliadoSearch').on('keypress', e => { if (e.which === 13) buscarAfiliado(); });
$('#afiliadoSearch').focus();
</script>
@endpush
