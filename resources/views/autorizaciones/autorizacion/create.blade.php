@extends('layouts.app')
@section('title', 'Nueva Autorización')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-circle-plus'></i> Nueva Autorización</h2>
    <a href="{{ route('autorizaciones.home') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('autorizaciones.nueva.store') }}" enctype="multipart/form-data">
@csrf
<div class="row">
    {{-- Columna izquierda --}}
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
                    <label>DNI del afiliado <span class="text-danger">*</span></label>
                    <input type="text" name="NRO_DOC" id="NRO_DOC" class="form-control"
                           value="{{ old('NRO_DOC', request('dni')) }}" required>
                </div>
                <div id="afiliadoInfo" class="alert alert-info py-2 small" style="display:none"></div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-file-lines'></i> Datos de la autorización</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Título / Práctica <span class="text-danger">*</span></label>
                    <input type="text" name="TITULO" class="form-control" value="{{ old('TITULO') }}" required
                           placeholder="Ej: LAB, FKT, RX, ECO..." list="prestacionesList" autocomplete="off">
                    <datalist id="prestacionesList">
                        @foreach($prestaciones as $p)
                        <option value="{{ $p->DETALLE }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="form-group">
                    <label>Tipo de gestión <span class="text-danger">*</span></label>
                    <select name="TIPO_GESTION" class="form-control" required>
                        <option value="">Seleccionar...</option>
                        @foreach(['NUEVA','RENOVACION','AMPLIACION','URGENTE'] as $t)
                        <option value="{{ $t }}" {{ old('TIPO_GESTION') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Diagnóstico</label>
                    <input type="text" name="DIAGNOSTICO" class="form-control" value="{{ old('DIAGNOSTICO') }}">
                </div>
                <div class="form-group">
                    <label>Descripción / Detalle</label>
                    <textarea name="DESCRIPCION" class="form-control" rows="3">{{ old('DESCRIPCION') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Columna derecha --}}
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-hospital'></i> Prestador y profesional</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Prestador <span class="text-danger">*</span></label>
                    <select name="PRESTADOR" class="form-control" required>
                        <option value="">Seleccionar...</option>
                        @foreach($prestadores as $p)
                        <option value="{{ $p->NOMBRE }}" {{ old('PRESTADOR') == $p->NOMBRE ? 'selected' : '' }}>
                            {{ $p->NOMBRE }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Profesional</label>
                    <select name="PROFESIONAL" class="form-control">
                        <option value="">Seleccionar...</option>
                        @foreach($profesionales as $p)
                        <option value="{{ $p->NOMBRE }}" {{ old('PROFESIONAL') == $p->NOMBRE ? 'selected' : '' }}>
                            {{ $p->NOMBRE }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Destino</label>
                    @php $destinoDefault = $tenant?->defaultDestino() ?? 'DEPARTAMENTO_MEDICO'; @endphp
                    <select name="DESTINO" class="form-control">
                        @foreach(($tenant?->destinos() ?? [$destinoDefault]) as $d)
                        <option value="{{ $d }}" {{ old('DESTINO', $destinoDefault) === $d ? 'selected':'' }}>
                            {{ $d === $destinoDefault ? 'Departamento Médico (interno)' : ucwords(strtolower(str_replace('_',' ',$d))) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Especificación prestación</label>
                    <textarea name="ESPECIFICACION_PREST" class="form-control" rows="2">{{ old('ESPECIFICACION_PREST') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-calendar'></i> Fechas</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Fecha de la orden <span class="text-danger">*</span></label>
                    <input type="date" name="FECHA_ORDEN" class="form-control"
                           value="{{ old('FECHA_ORDEN', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label>Fecha de vencimiento</label>
                    @php $vencimientoDefault = old('FECHA_VENCIMIENTO', date('Y-m-d', strtotime('+1 month'))); @endphp
                    <input type="date" id="FECHA_VENCIMIENTO_display" class="form-control" value="{{ $vencimientoDefault }}" disabled>
                    <input type="hidden" name="FECHA_VENCIMIENTO" id="FECHA_VENCIMIENTO" value="{{ $vencimientoDefault }}">
                    <small class="text-muted">Se calcula automáticamente: +1 mes desde la fecha de la orden (igual que el sistema anterior).</small>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class='fa-solid fa-paperclip'></i> Adjuntos</div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label>Archivos (opcional)</label>
                    <input type="file" name="archivos[]" class="form-control-file" multiple
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">PDF, JPG o PNG. Múltiples archivos permitidos.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="form-group mb-0">
            <label>Observaciones</label>
            <textarea name="OBSERVACIONES" class="form-control" rows="2">{{ old('OBSERVACIONES') }}</textarea>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-primary btn-lg">
        <i class='fa-solid fa-floppy-disk'></i> Guardar autorización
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
    $('#afiliadoInfo').html('<strong>' + nombre + '</strong> — DNI: ' + dni).show();
    $('#resultadosBusqueda').empty();
    $('#buscarAfiliado').val('');
}
$('#btnBuscar').on('click', buscar);
$('#buscarAfiliado').on('keypress', e => { if (e.which === 13) { e.preventDefault(); buscar(); } });

// Fecha vencimiento: siempre +1 mes desde la fecha de la orden (igual que el sistema anterior), no editable a mano
$('[name=FECHA_ORDEN]').on('change', function() {
    const d = new Date(this.value + 'T00:00:00');
    d.setMonth(d.getMonth() + 1);
    const venc = d.toISOString().slice(0,10);
    $('#FECHA_VENCIMIENTO_display').val(venc);
    $('#FECHA_VENCIMIENTO').val(venc);
});
</script>
@endpush
