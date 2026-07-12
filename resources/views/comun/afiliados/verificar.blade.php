@extends('layouts.app')
@section('title', 'Verificar Afiliado en Padrón')
@section('content')
<h2 class="page-title"><i class="fa-solid fa-id-card-clip"></i> Verificar afiliado en padrón</h2>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('comun.verificar') }}">
                @csrf
                <div class="form-group">
                    <label><strong>DNI del afiliado</strong></label>
                    <input type="text" name="nro_doc" class="form-control form-control-lg"
                        placeholder="Ej: 12345678" autofocus required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-magnifying-glass"></i> Buscar en padrón
                </button>
                </form>
            </div>
        </div>

        @if($buscado)
            @if($afiliado)
            <div class="card shadow-sm border-success">
                <div class="card-header bg-success text-white">
                    <i class="fa-solid fa-circle-check"></i> Afiliado encontrado en el padrón
                    <span class="float-right small">{{ now()->format('d/m/Y H:i:s') }}</span>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr><th>Apellido y Nombre</th><td>{{ $afiliado->APELLIDO_NOMBRE }}</td></tr>
                            <tr><th>DNI</th><td>{{ $afiliado->NRO_DOC }}</td></tr>
                            @if($afiliado->CUIL_TITULAR)<tr><th>CUIL Titular</th><td>{{ $afiliado->CUIL_TITULAR }}</td></tr>@endif
                            @if($afiliado->PARENTESCO)<tr><th>Parentesco</th><td>{{ $afiliado->PARENTESCO }}</td></tr>@endif
                            @if($afiliado->FECHA_NACIMIENTO)<tr><th>F. Nacimiento</th><td>{{ $afiliado->FECHA_NACIMIENTO }}</td></tr>@endif
                            @if($afiliado->DEPARTAMENTO)<tr><th>Departamento</th><td>{{ $afiliado->DEPARTAMENTO }}</td></tr>@endif
                            @if($afiliado->DOMICILIO)<tr><th>Domicilio</th><td>{{ $afiliado->DOMICILIO }}</td></tr>@endif
                            @if($afiliado->TELEFONO)<tr><th>Teléfono</th><td>{{ $afiliado->TELEFONO }}</td></tr>@endif
                            @if($afiliado->CELULAR)<tr><th>Celular</th><td>{{ $afiliado->CELULAR }}</td></tr>@endif
                            @if($afiliado->EMAIL)<tr><th>Email</th><td>{{ $afiliado->EMAIL }}</td></tr>@endif
                            @if($afiliado->PRESTACION)<tr><th>Prestación</th><td>{{ $afiliado->PRESTACION }}</td></tr>@endif
                            <tr>
                                <th>Estado</th>
                                <td>
                                    @if($afiliado->isBaja())
                                    <span class="badge badge-danger">BAJA</span>
                                    @else
                                    <span class="badge badge-success">ACTIVO</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-xmark"></i>
                El DNI ingresado <strong>no se encuentra</strong> en el padrón de afiliados.
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
