@extends('layouts.app')
@section('title', 'Invalidar Autorización')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class="fa-solid fa-circle-xmark"></i> Invalidar autorización</h2>
    <a href="{{ route('comun.afiliados.autorizaciones', $autorizacion->NRO_DOC) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Cancelar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">
                <i class="fa-solid fa-triangle-exclamation"></i> Confirmar invalidación
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <strong>Autorización #{{ $autorizacion->ID_DOCUMENTO }}</strong><br>
                    DNI: {{ $autorizacion->NRO_DOC }}<br>
                    Prestación: {{ $autorizacion->TITULO }}<br>
                    Estado actual: {{ $autorizacion->ESTADO }}
                </div>

                <div class="alert alert-info">
                    <ul class="mb-0">
                        <li>Una vez invalidada, no podrá ser editada.</li>
                        <li>Deberá crear una nueva autorización desde cero.</li>
                        <li>Esta acción quedará registrada.</li>
                    </ul>
                </div>

                <form method="POST" action="{{ route('comun.autorizaciones.invalidar.confirm', $autorizacion->ID_DOCUMENTO) }}">
                @csrf
                <div class="form-group">
                    <label><strong>Motivo de invalidación <span class="text-danger">*</span></strong></label>
                    <textarea name="motivo_invalidacion" class="form-control" rows="4"
                        placeholder="Describí el motivo..." required></textarea>
                </div>
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('comun.afiliados.autorizaciones', $autorizacion->NRO_DOC) }}"
                       class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-danger"
                        onclick="return confirm('¿Confirmar invalidación?')">
                        <i class="fa-solid fa-circle-xmark"></i> Confirmar invalidación
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
