@extends('layouts.app')
@section('title', 'Nuevo Traslado')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-arrows-rotate'></i> Nuevo Traslado</h2>
    <a href="{{ route('autorizaciones.traslados') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('autorizaciones.traslados.store') }}" enctype="multipart/form-data">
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
                    <input type="text" name="NRO_DOC" id="NRO_DOC" class="form-control" required value="{{ old('NRO_DOC') }}">
                </div>
                <div class="form-group">
                    <label>Apellido y Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="APEYNOM" id="APEYNOM" class="form-control" required value="{{ old('APEYNOM') }}">
                </div>
                <div class="form-group">
                    <label>Obra Social</label>
                    <input type="text" name="OBRA_SOCIAL" class="form-control" value="{{ old('OBRA_SOCIAL', $tenant?->shortName() ?? 'OS') }}">
                </div>
                <div class="row">
                    <div class="col"><div class="form-group"><label>Piso</label><input type="text" name="PISO" class="form-control" value="{{ old('PISO') }}"></div></div>
                    <div class="col"><div class="form-group"><label>Habitación</label><input type="text" name="HABITACION" class="form-control" value="{{ old('HABITACION') }}"></div></div>
                    <div class="col"><div class="form-group"><label>Cama</label><input type="text" name="CAMA" class="form-control" value="{{ old('CAMA') }}"></div></div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-map-location-dot'></i> Origen / Destino</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group"><label>Desde</label><input type="text" name="DESDE" class="form-control" value="{{ old('DESDE') }}"></div>
                        <div class="form-group"><label>Localidad origen</label><input type="text" name="DESDE_LOCALIDAD" class="form-control" value="{{ old('DESDE_LOCALIDAD') }}"></div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group"><label>Hasta</label><input type="text" name="HASTA" class="form-control" value="{{ old('HASTA') }}"></div>
                        <div class="form-group"><label>Localidad destino</label><input type="text" name="HASTA_LOCALIDAD" class="form-control" value="{{ old('HASTA_LOCALIDAD') }}"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label>Fecha traslado</label><input type="date" name="FECHA_TRASLADO" class="form-control" value="{{ old('FECHA_TRASLADO') }}"></div></div>
                    <div class="col-md-6"><div class="form-group"><label>Hora destino</label><input type="time" name="HORA_DESTINO" class="form-control" value="{{ old('HORA_DESTINO') }}"></div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-truck-medical'></i> Ambulancia</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Tipo de ambulancia</label>
                    <select name="TIPO_AMBULANCIA" class="form-control">
                        @foreach(['BASICA','MEDICALIZADA','UTI MOVIL'] as $t)
                        <option value="{{ $t }}" {{ old('TIPO_AMBULANCIA') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Especificar ambulancia</label>
                    <input type="text" name="ESPECIFICAR_AMB" class="form-control" value="{{ old('ESPECIFICAR_AMB') }}">
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>¿Con camilla?</label>
                            <select name="CAMILLA" class="form-control">
                                <option value="NO">NO</option><option value="SI">SI</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>¿Con espera?</label>
                            <select name="CON_ESPERA" class="form-control">
                                <option value="NO">NO</option><option value="SI">SI</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>¿Con retorno?</label>
                    <select name="CON_RETORNO" class="form-control">
                        <option value="NO">NO</option><option value="SI">SI</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-file-lines'></i> Médicos y diagnóstico</div>
            <div class="card-body">
                <div class="form-group"><label>Motivo traslado</label><input type="text" name="MOTIVO_TRASLADO" class="form-control" value="{{ old('MOTIVO_TRASLADO') }}"></div>
                <div class="form-group"><label>Diagnóstico</label><textarea name="DIAGNOSTICO" class="form-control" rows="2">{{ old('DIAGNOSTICO') }}</textarea></div>
                <div class="form-group"><label>Médico solicitante</label><input type="text" name="MEDICO_SOLICITANTE" class="form-control" value="{{ old('MEDICO_SOLICITANTE') }}"></div>
                <div class="form-group"><label>Médico receptor</label><input type="text" name="MEDICO_RECEPTOR" class="form-control" value="{{ old('MEDICO_RECEPTOR') }}"></div>
                <div class="form-group"><label>Observaciones</label><textarea name="OBSERVACIONES" class="form-control" rows="2">{{ old('OBSERVACIONES') }}</textarea></div>
            </div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-paperclip'></i> Adjuntos</div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label>Archivos <span class="text-danger">*</span></label>
                    <input type="file" name="archivos[]" class="form-control-file" multiple required
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Obligatorio: el traslado queda autorizado al cargarlo junto con el adjunto (orden médica, etc.).</small>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-primary btn-lg"><i class='fa-solid fa-floppy-disk'></i> Guardar traslado</button>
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
                onclick="seleccionarAfiliado('${a.NRO_DOC}','${a.APELLIDO_NOMBRE}')">
                <strong>${a.APELLIDO_NOMBRE}</strong> — DNI: ${a.NRO_DOC}
            </button>`;
        });
        html += '</div>';
        $('#resultadosBusqueda').html(html);
    });
}
function seleccionarAfiliado(dni, nombre) {
    $('#NRO_DOC').val(dni);
    $('#APEYNOM').val(nombre);
    $('#resultadosBusqueda').empty();
    $('#buscarAfiliado').val('');
}
$('#btnBuscar').on('click', buscar);
$('#buscarAfiliado').on('keypress', e => { if (e.which === 13) { e.preventDefault(); buscar(); } });
</script>
@endpush
