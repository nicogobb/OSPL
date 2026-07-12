<div class="card shadow-sm mb-4">
    <div class="card-header"><i class='fa-solid fa-magnifying-glass'></i> Buscar Afiliado</div>
    <div class="card-body">
        <div class="input-group">
            <input type="text" id="afiliadoSearch" class="form-control"
                   placeholder="Nombre, apellido o DNI..." autocomplete="off">
            <div class="input-group-append">
                <button class="btn btn-primary" type="button" id="btnSearch">
                    <i class='fa-solid fa-magnifying-glass'></i> Buscar
                </button>
            </div>
        </div>
        <div id="searchResults" class="mt-2"></div>
    </div>
</div>

@push('scripts')
<script>
function buscarAfiliado() {
    const q = $('#afiliadoSearch').val().trim();
    if (q.length < 2) return;
    $('#searchResults').html('<div class="text-center text-muted py-2"><i class="fa-solid fa-spinner bx-spin"></i> Buscando...</div>');
    $.get('{{ route("api.afiliados.buscar") }}', { q }, function(data) {
        if (!data.length) {
            $('#searchResults').html('<p class="text-muted small mt-2">Sin resultados.</p>');
            return;
        }
        let html = '<div class="list-group mt-2">';
        data.forEach(a => {
            html += `<a href="{{ url('/${modulePrefix}/afiliados') }}/${a.NRO_DOC}" class="list-group-item list-group-item-action py-2">
                <strong>${a.APELLIDO_NOMBRE}</strong>
                <span class="text-muted ml-2">DNI: ${a.NRO_DOC}</span>
                <span class="badge badge-secondary ml-2">${a.PRESTACION ?? ''}</span>
            </a>`;
        });
        html += '</div>';
        $('#searchResults').html(html);
    });
}
$('#btnSearch').on('click', buscarAfiliado);
$('#afiliadoSearch').on('keypress', e => { if (e.which === 13) buscarAfiliado(); });
</script>
@endpush
