@extends('layouts.app')
@section('title', 'Inicio')
@section('content')
<h2 class="page-title"><i class="fa-solid fa-house"></i> Panel de gestión</h2>

<div class="row mt-3">
    <div class="col-md-4 mb-3">
        <a href="{{ route('comun.afiliados.index') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <i class="fa-solid fa-users fa-3x mb-3" style="color:var(--color-primary);"></i>
                    <h5 class="card-title">Buscar afiliado</h5>
                    <p class="text-muted small mb-0">Buscar por nombre o DNI</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-3">
        <a href="{{ route('comun.verificar') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <i class="fa-solid fa-id-card-clip fa-3x mb-3" style="color:var(--color-primary);"></i>
                    <h5 class="card-title">Verificar padrón</h5>
                    <p class="text-muted small mb-0">Consultar si un DNI está en el padrón</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
