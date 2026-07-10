@extends('layouts.app')
@section('title', 'Afiliados')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-users'></i> Afiliados</h2>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaAfiliados">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Nombre y Apellido</th>
                    <th>CUIL</th>
                    <th>Provincia</th>
                    <th>Prestación</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($afiliados as $a)
                <tr class="{{ $a->isBaja() ? 'table-secondary text-muted' : '' }}">
                    <td>{{ $a->NRO_DOC }}</td>
                    <td>{{ $a->APELLIDO_NOMBRE }}</td>
                    <td>{{ $a->CUIL }}</td>
                    <td>{{ $a->PROVINCIA }}</td>
                    <td>{{ $a->PRESTACION }}</td>
                    <td>{{ $a->CELULAR ?: $a->TELEFONO }}</td>
                    <td>
                        <span class="badge badge-{{ $a->isActivo() ? 'success' : 'danger' }}">
                            {{ $a->ESTADO }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.afiliados.show', $a->id) }}" class="btn btn-sm btn-primary" title="Ver">
                            <i class='fa-solid fa-eye'></i>
                        </a>
                        <a href="{{ route('admin.afiliados.edit', $a->id) }}" class="btn btn-sm btn-warning" title="Editar">
                            <i class='fa-solid fa-pen'></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
initDT('#tablaAfiliados', { order: [[0,'asc']] });
</script>
@endpush
