@extends('layouts.app')
@section('title', $titular->APELLIDO_NOMBRE)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class="fa-solid fa-id-card"></i> {{ $titular->APELLIDO_NOMBRE }}</h2>
    <a href="{{ route('comun.afiliados.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

@if($titular->isBaja())
<div class="alert alert-warning mb-3">
    <i class="fa-solid fa-circle-exclamation"></i>
    Este afiliado está <strong>dado de baja</strong>.
</div>
@endif

{{-- Titular --}}
<div class="card shadow-sm mb-3">
    <div class="card-header"><i class="fa-solid fa-user"></i> Titular — DNI {{ $titular->NRO_DOC }}</div>
    <div class="card-body row">
        @foreach([
            'Nombre'        => $titular->APELLIDO_NOMBRE,
            'DNI'           => $titular->NRO_DOC,
            'CUIL Titular'  => $titular->CUIL_TITULAR,
            'F. Nacimiento' => $titular->FECHA_NACIMIENTO,
            'Domicilio'     => $titular->DOMICILIO,
            'Departamento'  => $titular->DEPARTAMENTO,
            'Teléfono'      => $titular->TELEFONO,
            'Celular'       => $titular->CELULAR,
            'Email'         => $titular->EMAIL,
            'Prestación'    => $titular->PRESTACION,
        ] as $label => $value)
        <div class="col-md-4 mb-2">
            <span class="text-muted small">{{ $label }}:</span><br>{{ $value ?: '—' }}
        </div>
        @endforeach
    </div>
    <div class="card-footer d-flex gap-2">
        <a href="{{ route('comun.afiliados.autorizaciones', $titular->NRO_DOC) }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-file-medical"></i> Autorizaciones
        </a>
        <a href="{{ route('comun.afiliados.hc', $titular->NRO_DOC) }}" class="btn btn-sm btn-secondary">
            <i class="fa-solid fa-folder-open"></i> Historia clínica
        </a>
    </div>
</div>

{{-- Adherentes --}}
@if($adherentes->count())
<div class="card shadow-sm">
    <div class="card-header"><i class="fa-solid fa-users"></i> Adherentes</div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Apellido y Nombre</th>
                    <th>DNI</th>
                    <th>Parentesco</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($adherentes as $a)
                <tr>
                    <td>{{ $a->APELLIDO_NOMBRE }}</td>
                    <td>{{ $a->NRO_DOC }}</td>
                    <td>{{ $a->PARENTESCO ?: '—' }}</td>
                    <td>
                        @if($a->isBaja())
                        <span class="badge badge-danger">BAJA</span>
                        @else
                        <span class="badge badge-success">ACTIVO</span>
                        @endif
                    </td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('comun.afiliados.autorizaciones', $a->NRO_DOC) }}" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-file-medical"></i>
                        </a>
                        <a href="{{ route('comun.afiliados.hc', $a->NRO_DOC) }}" class="btn btn-sm btn-secondary">
                            <i class="fa-solid fa-folder-open"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
