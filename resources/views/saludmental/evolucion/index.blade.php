@extends('layouts.app')
@section('title', 'Evolución Clínica')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-chart-line'></i> Evolución Clínica — DNI {{ $nro_doc }}</h2>
    <a href="{{ route('saludmental.autorizaciones') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header"><i class='fa-solid fa-plus'></i> Nueva evolución</div>
    <div class="card-body">
        <form method="POST" action="{{ route('saludmental.evolucion.store') }}">
        @csrf
        <input type="hidden" name="NRO_DOC" value="{{ $nro_doc }}">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Título</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>
            </div>
            <div class="col-md-8">
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3" required></textarea>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary"><i class='fa-solid fa-floppy-disk'></i> Cargar evolución</button>
        </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Historial de evoluciones</div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0" id="tablaEvol">
            <thead>
                <tr><th>#</th><th>Título</th><th>Descripción</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                @forelse($evoluciones as $e)
                <tr>
                    <td>{{ $e->id_documento }}</td>
                    <td>{{ $e->titulo }}</td>
                    <td>{{ Str::limit($e->descripcion, 80) }}</td>
                    <td>{{ $e->FECHA_CARGA }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-3">Sin evoluciones registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaEvol');</script>
@endpush
