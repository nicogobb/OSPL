@extends('layouts.app')
@section('title', 'Buscar en Padrones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-id-card-clip'></i> Buscar en Padrones Históricos</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <div class="form-group mr-2">
                <input type="text" name="dni" class="form-control" value="{{ $dni }}"
                    placeholder="DNI" autofocus style="width:200px">
            </div>
            <button type="submit" class="btn btn-primary"><i class='fa-solid fa-magnifying-glass'></i> Buscar</button>
        </form>
    </div>
</div>

@if($dni !== '')
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaPadron">
            <thead>
                <tr><th>Período</th><th>Nombre</th><th>Prestador</th></tr>
            </thead>
            <tbody>
                @forelse($resultados as $r)
                <tr>
                    <td>{{ substr($r->PERIODO, 0, 4) }}/{{ substr($r->PERIODO, 4, 2) }}</td>
                    <td>{{ $r->NOMBRE ?: '—' }}</td>
                    <td>{{ $r->PRESTADOR ?: '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Sin actividad registrada para el DNI "{{ $dni }}".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
@push('scripts')
<script>initDT('#tablaPadron', {paging: false, info: false});</script>
@endpush
