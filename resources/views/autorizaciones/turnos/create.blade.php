@extends('layouts.app')
@section('title', 'Nuevo Turno')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-calendar-check'></i> Nuevo Turno</h2>
    <a href="{{ route('autorizaciones.turnos') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('autorizaciones.turnos.store') }}" enctype="multipart/form-data">
@csrf
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-user'></i> Paciente</div>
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
                    <input type="text" name="nro_doc" id="nro_doc" class="form-control" required value="{{ old('nro_doc') }}">
                </div>
                <div class="form-group">
                    <label>Email de contacto</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-file-lines'></i> Datos del turno</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Práctica <span class="text-danger">*</span></label>
                    <input type="text" name="practica" class="form-control" required value="{{ old('practica') }}">
                </div>
                <div class="form-group">
                    <label>Profesional</label>
                    <input type="text" name="profesional" class="form-control" value="{{ old('profesional') }}">
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>Día</label><input type="date" name="dia" class="form-control" value="{{ old('dia') }}"></div></div>
                    <div class="col-md-6"><div class="form-group"><label>Hora</label><input type="time" name="hora" class="form-control" value="{{ old('hora') }}"></div></div>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion') }}</textarea>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-paperclip'></i> Adjuntos</div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label>Archivos <span class="text-danger">*</span></label>
                    <input type="file" name="archivos[]" class="form-control-file" multiple required
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Obligatorio: adjuntá la orden médica.</small>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-primary btn-lg"><i class='fa-solid fa-floppy-disk'></i> Guardar turno</button>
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
                onclick="seleccionarAfiliado('${a.NRO_DOC}')">
                <strong>${a.APELLIDO_NOMBRE}</strong> — DNI: ${a.NRO_DOC}
            </button>`;
        });
        html += '</div>';
        $('#resultadosBusqueda').html(html);
    });
}
function seleccionarAfiliado(dni) {
    $('#nro_doc').val(dni);
    $('#resultadosBusqueda').empty();
    $('#buscarAfiliado').val('');
}
$('#btnBuscar').on('click', buscar);
$('#buscarAfiliado').on('keypress', e => { if (e.which === 13) { e.preventDefault(); buscar(); } });
</script>
@endpush
