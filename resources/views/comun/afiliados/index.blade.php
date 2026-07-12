@extends('layouts.app')
@section('title', 'Buscar Afiliado')
@section('content')
<h2 class="page-title"><i class="fa-solid fa-users"></i> Buscar afiliado</h2>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('comun.afiliados.index') }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $termino }}" class="form-control"
                placeholder="Nombre, apellido o DNI..." autofocus>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar
            </button>
        </form>
    </div>
</div>

@if(strlen($termino) >= 2)
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAfiliados">
            <thead>
                <tr>
                    <th>Apellido y Nombre</th>
                    <th>DNI</th>
                    <th>CUIL Titular</th>
                    <th>Parentesco</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($afiliados as $a)
                <tr class="{{ $a->isBaja() ? 'text-muted' : '' }}">
                    <td>{{ $a->APELLIDO_NOMBRE }}</td>
                    <td>{{ $a->NRO_DOC }}</td>
                    <td>{{ $a->CUIL_TITULAR ?: '—' }}</td>
                    <td>{{ $a->PARENTESCO ?: '—' }}</td>
                    <td>
                        @if($a->isBaja())
                        <span class="badge badge-danger">BAJA</span>
                        @else
                        <span class="badge badge-success">ACTIVO</span>
                        @endif
                    </td>
                    <td>
                        @if($a->CUIL_TITULAR)
                        <a href="{{ route('comun.afiliados.show', $a->CUIL_TITULAR) }}" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-eye"></i> Ver
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">No se encontraron afiliados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@elseif($termino !== '')
<div class="alert alert-warning">Ingresá al menos 2 caracteres para buscar.</div>
@endif
@endsection
@push('scripts')
<script>
if (document.getElementById('tablaAfiliados')) initDT('#tablaAfiliados', {paging: false});
</script>
@endpush
