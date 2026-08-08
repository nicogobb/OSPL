@extends('layouts.app')
@section('title', 'Vista previa — Sincronización')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-arrows-rotate'></i> Vista previa de cambios</h2>
    <a href="{{ route('admin.afiliados.sync') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver / Subir otro archivo
    </a>
</div>

{{-- Resumen --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-success shadow-sm text-center py-3">
            <div style="font-size:2rem;font-weight:700;color:#28a745">{{ count($nuevos) }}</div>
            <div class="text-muted small">Afiliados nuevos</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-primary shadow-sm text-center py-3">
            <div style="font-size:2rem;font-weight:700;color:#007bff">{{ count($actualizados) }}</div>
            <div class="text-muted small">Datos actualizados</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger shadow-sm text-center py-3">
            <div style="font-size:2rem;font-weight:700;color:#dc3545">{{ count($paraBaja) }}</div>
            <div class="text-muted small">Candidatos a dar de baja</div>
        </div>
    </div>
</div>

{{-- Columnas detectadas --}}
<div class="alert alert-info py-2 mb-4">
    <strong>Columnas detectadas en el Excel:</strong>
    @foreach($detectedHeaders as $dbField => $excelHeader)
        <span class="badge badge-light border mr-1"><code>{{ $dbField }}</code> ← "{{ $excelHeader }}"</span>
    @endforeach
</div>

<form method="POST" action="{{ route('admin.afiliados.sync.apply') }}">
    @csrf
    <input type="hidden" name="path" value="{{ $path }}">

    <div class="form-group mb-4" style="max-width: 260px;">
        <label for="periodo" class="mb-1">
            <i class="fa-solid fa-calendar"></i> Período del padrón (AAAAMM)
        </label>
        <input type="text" id="periodo" name="periodo" class="form-control" pattern="\d{6}"
               maxlength="6" value="{{ $periodoDefault }}">
        <small class="text-muted">Este mismo Excel también queda guardado como snapshot histórico de este período — se usa para verificar si un afiliado estaba dado de alta en una fecha pasada.</small>
    </div>

    {{-- ===== NUEVOS ===== --}}
    @if(count($nuevos))
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <i class='fa-solid fa-user-plus'></i> Nuevos afiliados ({{ count($nuevos) }}) — se agregarán automáticamente
        </div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0" id="tablaNuevos">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Apellido y Nombre</th>
                        <th>CUIL</th>
                        <th>Prestación</th>
                        <th>Domicilio</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($nuevos as $r)
                    <tr>
                        <td>{{ $r['NRO_DOC'] ?? '—' }}</td>
                        <td>{{ $r['APELLIDO_NOMBRE'] ?? '—' }}</td>
                        <td>{{ $r['CUIL'] ?? '—' }}</td>
                        <td>{{ $r['PRESTACION'] ?? '—' }}</td>
                        <td>{{ $r['DOMICILIO'] ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ===== ACTUALIZADOS ===== --}}
    @if(count($actualizados))
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <i class='fa-solid fa-pen'></i> Datos actualizados ({{ count($actualizados) }}) — se sobreescriben con los del Excel
        </div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0" id="tablaActualizados">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Campo</th>
                        <th>Valor actual (BD)</th>
                        <th>Valor nuevo (Excel)</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $campos = ['APELLIDO_NOMBRE','DOMICILIO','PRESTACION','CUIL','TELEFONO','CELULAR','EMAIL','PROVINCIA'];
                    @endphp
                    @foreach($actualizados as $cambio)
                        @php
                            $doc     = $cambio['db']->NRO_DOC;
                            $db      = $cambio['db'];
                            $excel   = $cambio['excel'];
                            $first   = true;
                        @endphp
                        @foreach($campos as $campo)
                            @if(isset($excel[$campo]) && trim((string)$excel[$campo]) !== trim((string)($db->$campo ?? '')))
                            <tr>
                                @if($first)
                                <td rowspan="{{ collect($campos)->filter(fn($c) => isset($excel[$c]) && trim((string)$excel[$c]) !== trim((string)($db->$c ?? '')))->count() }}"
                                    class="font-weight-bold align-middle">{{ $doc }}</td>
                                @php $first = false; @endphp
                                @endif
                                <td><small>{{ $campo }}</small></td>
                                <td class="text-muted small">{{ $db->$campo ?? '—' }}</td>
                                <td class="text-primary small font-weight-bold">{{ $excel[$campo] }}</td>
                            </tr>
                            @endif
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ===== PARA BAJA ===== --}}
    @if(count($paraBaja))
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <span><i class='fa-solid fa-user-minus'></i> Candidatos a dar de baja ({{ count($paraBaja) }}) — marcá los que querés dar de baja</span>
            <div>
                <button type="button" class="btn btn-sm btn-light mr-1" id="btnSelAll">Seleccionar todos</button>
                <button type="button" class="btn btn-sm btn-outline-light" id="btnDeselAll">Deseleccionar todos</button>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0" id="tablaParaBaja">
                <thead>
                    <tr>
                        <th style="width:40px">
                            <input type="checkbox" id="chkAll" title="Todos">
                        </th>
                        <th>DNI</th>
                        <th>Apellido y Nombre</th>
                        <th>CUIL</th>
                        <th>Prestación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paraBaja as $a)
                    <tr>
                        <td>
                            <input type="checkbox" name="bajas[]" value="{{ $a->NRO_DOC }}" class="chk-baja">
                        </td>
                        <td>{{ $a->NRO_DOC }}</td>
                        <td>{{ $a->APELLIDO_NOMBRE }}</td>
                        <td>{{ $a->CUIL }}</td>
                        <td>{{ $a->PRESTACION }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(!count($nuevos) && !count($actualizados) && !count($paraBaja))
    <div class="alert alert-success">
        <i class='fa-solid fa-circle-check'></i> No hay diferencias entre el Excel y la base de datos. Todo está sincronizado.
    </div>
    @endif

    <div class="d-flex justify-content-end mt-3 mb-5">
        <a href="{{ route('admin.afiliados.sync') }}" class="btn btn-secondary mr-3">
            <i class='fa-solid fa-xmark'></i> Cancelar
        </a>
        <button type="submit" class="btn btn-primary btn-lg"
                onclick="return confirm('¿Confirmás aplicar los cambios? Esta acción no se puede deshacer.')">
            <i class='fa-solid fa-check'></i> Confirmar y aplicar
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
@if(count($nuevos) > 10)
initDT('#tablaNuevos', { order: [[1,'asc']] });
@endif
@if(count($paraBaja) > 10)
// Sin paginación a propósito: es una pantalla de confirmación con checkboxes que se envían
// en el <form>. Con DataTables paginado, las filas de otras páginas quedan desconectadas del
// DOM y el navegador NO las incluye al enviar el formulario, aunque el checkbox esté "checked"
// por JS — por eso "Seleccionar todos" sólo daba de baja a los de la página visible.
initDT('#tablaParaBaja', { order: [[2,'asc']], columnDefs: [{orderable: false, targets: 0}], paging: false, lengthChange: false, info: false });
@endif

document.getElementById('btnSelAll')?.addEventListener('click', () => {
    document.querySelectorAll('.chk-baja').forEach(c => c.checked = true);
    const chkAll = document.getElementById('chkAll');
    if (chkAll) chkAll.checked = true;
});
document.getElementById('btnDeselAll')?.addEventListener('click', () => {
    document.querySelectorAll('.chk-baja').forEach(c => c.checked = false);
    const chkAll = document.getElementById('chkAll');
    if (chkAll) chkAll.checked = false;
});
const chkAll = document.getElementById('chkAll');
if (chkAll) {
    chkAll.addEventListener('change', function () {
        document.querySelectorAll('.chk-baja').forEach(c => c.checked = this.checked);
    });
}
</script>
@endpush
