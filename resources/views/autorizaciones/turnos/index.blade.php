@extends('layouts.app')
@section('title', 'Turnos pendientes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-calendar-check'></i> Turnos pendientes</h2>
    <a href="{{ route('autorizaciones.turnos.nuevo') }}" class="btn btn-primary">
        <i class='fa-solid fa-circle-plus'></i> Nuevo turno
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaTurnos">
            <thead>
                <tr><th>#</th><th>DNI</th><th>Práctica</th><th>Profesional</th><th>Día</th><th>Hora</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($turnos as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->nro_doc }}</td>
                    <td>{{ $t->practica }}</td>
                    <td>{{ $t->profesional }}</td>
                    <td>{{ $t->dia }}</td>
                    <td>{{ $t->hora }}</td>
                    <td>
                        <form method="POST" action="{{ route('autorizaciones.turnos.finalizar', $t->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class='fa-solid fa-check'></i> Finalizar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Sin turnos pendientes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaTurnos', {paging: false, info: false});</script>
@endpush
