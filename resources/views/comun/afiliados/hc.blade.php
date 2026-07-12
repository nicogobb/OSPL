@extends('layouts.app')
@section('title', 'Historia Clínica — ' . $afiliado->APELLIDO_NOMBRE)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">
        <i class="fa-solid fa-folder-open"></i> Historia clínica — {{ $afiliado->APELLIDO_NOMBRE }}
    </h2>
    <a href="{{ route('comun.afiliados.show', $afiliado->CUIL_TITULAR) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

{{-- Formulario cargar HC --}}
<div class="card shadow-sm mb-4">
    <div class="card-header"><i class="fa-solid fa-plus"></i> Cargar historia clínica</div>
    <div class="card-body">
        <form method="POST" action="{{ route('comun.hc.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="NRO_DOC" value="{{ $afiliado->NRO_DOC }}">
        <div class="form-group">
            <label>Adjuntar archivo(s)</label>
            <input type="file" name="archivo[]" class="form-control-file" multiple>
        </div>
        <div class="form-group">
            <label>Observaciones</label>
            <input type="text" name="observaciones" class="form-control" placeholder="Opcional...">
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> Cargar HC
        </button>
        </form>
    </div>
</div>

{{-- Listado HC --}}
<div class="card shadow-sm">
    <div class="card-header">Registros existentes</div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0" id="tablaHC">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Observaciones</th>
                    <th>Fecha carga</th>
                    <th>Cargado por</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historias as $h)
                <tr>
                    <td>{{ $h->ID }}</td>
                    <td>{{ $h->OBSERVACIONES ?: '—' }}</td>
                    <td>{{ $h->FECHA_CARGA }}</td>
                    <td>{{ $h->USER_ID }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Sin registros de historia clínica.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaHC', {order: [[0,'desc']]});</script>
@endpush
