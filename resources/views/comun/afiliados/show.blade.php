@extends('layouts.app')
@section('title', 'Mis Datos')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-id-card'></i> Mis Datos</h2>

@if($afiliado)
@if($afiliado->isBaja())
<div class="alert alert-warning">
    <i class='fa-solid fa-circle-exclamation'></i>
    Tu cobertura figura como <strong>dada de baja</strong>. Comunicate con la obra social para regularizar tu situación.
</div>
@endif
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header">Datos personales</div>
            <div class="card-body">
                @foreach([
                    'Nombre' => $afiliado->APELLIDO_NOMBRE,
                    'DNI' => $afiliado->NRO_DOC,
                    'CUIL' => $afiliado->CUIL,
                    'Sexo' => $afiliado->SEXO,
                    'F. Nacimiento' => $afiliado->FECHA_NACIMIENTO,
                    'Estado civil' => $afiliado->ESTADO_CIVIL,
                    'Provincia' => $afiliado->PROVINCIA,
                    'Domicilio' => $afiliado->DOMICILIO,
                    'Teléfono' => $afiliado->TELEFONO,
                    'Celular' => $afiliado->CELULAR,
                    'Email' => $afiliado->EMAIL,
                    'Prestación' => $afiliado->PRESTACION,
                ] as $label => $value)
                <div class="row mb-1">
                    <div class="col-5 text-muted small">{{ $label }}</div>
                    <div class="col-7">{{ $value ?: '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@else
<div class="alert alert-info">No se encontró información de afiliado asociada a tu usuario.</div>
@endif
@endsection
