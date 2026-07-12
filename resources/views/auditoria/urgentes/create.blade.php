@extends('layouts.app')
@section('title', 'Nueva Autorización Urgente')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-bell'></i> Nueva Autorización Urgente</h2>
    <a href="{{ route('auditoria.urgentes') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('auditoria.urgentes.store') }}" enctype="multipart/form-data">
@csrf
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-user'></i> Afiliado</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Buscar afiliado</label>
                    <div class="input-group">
                        <input type="text" id="buscarAfiliado" class="form-control" placeholder="Nombre o DNI..." autocomplete="off">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-secondary" id="btnBuscar"><i class='fa-solid fa-magnifying-glass'></i></button>
                        </div>
                    </div>
                    <div id="resultadosBusqueda" class="mt-1"></div>
                </div>
                <div class="form-group">
                    <label>DNI <span class="text-danger">*</span></label>
                    <input type="text" name="NRO_DOC" id="NRO_DOC" class="form-control" required value="{{ old('NRO_DOC') }}">
                </div>
                <div class="form-group">
                    <label>Apellido y Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="APELLIDO_NOMBRE" id="APELLIDO_NOMBRE" class="form-control" required value="{{ old('APELLIDO_NOMBRE') }}">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-file-lines'></i> Datos de la urgente</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Título / Práctica <span class="text-danger">*</span></label>
                    <input type="text" name="TITULO" class="form-control" required value="{{ old('TITULO') }}"
                           list="prestacionesList" autocomplete="off">
                    <datalist id="prestacionesList">
                        @foreach($prestaciones as $p)
                        <option value="{{ $p->DETALLE }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="form-group">
                    <label>Diagnóstico</label>
                    <input type="text" name="DIAGNOSTICO" class="form-control" value="{{ old('DIAGNOSTICO') }}">
                </div>
                <div class="form-group">
                    <label>Prestador</label>
                    <input type="text" name="PRESTADOR" class="form-control" value="{{ old('PRESTADOR') }}">
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="DESCRIPCION" class="form-control" rows="3">{{ old('DESCRIPCION') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Fecha orden</label>
                    <input type="date" name="FECHA_ORDEN" class="form-control" value="{{ old('FECHA_ORDEN', date('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label>Observaciones</label>
                    <textarea name="OBSERVACIONES" class="form-control" rows="2">{{ old('OBSERVACIONES') }}</textarea>
                </div>
                <input type="hidden" name="TIPO_GESTION" value="URGENTE">
            </div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-paperclip'></i> Adjuntos</div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label>Archivos <span class="text-danger">*</span></label>
                    <input type="file" name="archivos[]" class="form-control-file" multiple required
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Obligatorio: la urgente queda autorizada al cargarla junto con el adjunto (orden médica, etc.).</small>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-danger btn-lg">
        <i class='fa-solid fa-bell'></i> Guardar urgente
    </button>
</div>
</form>
@endsection

@push('scripts')
<script>
function buscar() {
    const q = $('#buscarAfiliado').val().trim();
    if (q.length < 2) return;
    $.get('{{ route("api.afiliados.buscar") }}', { q }, function(data) {
        if (!data.length) { $('#resultadosBusqueda').html('<small class="text-muted">Sin resultados.</small>'); return; }
        let html = '<div class="list-group">';
        data.forEach(a => {
            html += `<button type="button" class="list-group-item list-group-item-action py-1 small"
                onclick="seleccionar('${a.NRO_DOC}','${a.APELLIDO_NOMBRE ?? ''}')">
                <strong>${a.APELLIDO_NOMBRE ?? ''}</strong> — DNI: ${a.NRO_DOC}
            </button>`;
        });
        html += '</div>';
        $('#resultadosBusqueda').html(html);
    });
}
function seleccionar(dni, nombre) {
    $('#NRO_DOC').val(dni);
    $('#APELLIDO_NOMBRE').val(nombre);
    $('#resultadosBusqueda').empty();
    $('#buscarAfiliado').val('');
}
$('#btnBuscar').on('click', buscar);
$('#buscarAfiliado').on('keypress', e => { if (e.which === 13) { e.preventDefault(); buscar(); } });
</script>
@endpush
