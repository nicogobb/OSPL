@extends('layouts.app')

@section('title', 'Cambiar Contraseña')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header" style="background-color: #274156; color: #fff;">
                <h5 class="mb-0"><i class='fa-solid fa-lock'></i> Cambio de Contraseña Requerido</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Es tu primer inicio de sesión. Por favor cambiá tu contraseña para continuar.</p>

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.change.post') }}">
                    @csrf
                    <div class="form-group">
                        <label>Nueva contraseña</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label>Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class='fa-solid fa-check'></i> Guardar Contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
