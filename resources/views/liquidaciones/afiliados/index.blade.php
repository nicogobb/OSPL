@extends('layouts.app')
@section('title', 'Buscar Afiliado — Liquidaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-magnifying-glass'></i> Buscar Afiliado</h2>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <div class="form-group mr-2">
                <input type="text" name="q" class="form-control" value="{{ request('q') }}"
                    placeholder="Nombre, DNI o CUIL" autofocus style="width:300px">
            </div>
            <button type="submit" class="btn btn-primary"><i class='fa-solid fa-magnifying-glass'></i> Buscar</button>
        </form>
    </div>
</div>

@if(request('q'))
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAfiliados">
            <thead>
                <tr><th>DNI</th><th>Nombre</th><th>CUIL</th><th>Prestación</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($afiliados as $a)
                <tr class="{{ $a->isBaja() ? 'table-secondary text-muted' : '' }}">
                    <td>{{ $a->NRO_DOC }}</td>
                    <td>{{ $a->APELLIDO_NOMBRE }}</td>
                    <td>{{ $a->CUIL }}</td>
                    <td>{{ $a->PRESTACION }}</td>
                    <td>
                        <span class="badge badge-{{ $a->isActivo() ? 'success' : 'danger' }}">
                            {{ $a->ESTADO }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('liquidaciones.afiliados.show', $a->NRO_DOC) }}" class="btn btn-sm btn-primary">
                            <i class='fa-solid fa-eye'></i> Ver
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Sin resultados para "{{ request('q') }}"</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($afiliados instanceof \Illuminate\Pagination\LengthAwarePaginator)
<div class="mt-3">{{ $afiliados->appends(request()->query())->links() }}</div>
@endif
@endif
@endsection
@push('scripts')
<script>initDT('#tablaAfiliados', {paging: false, info: false});</script>
@endpush
