@extends('layouts.app')
@section('title', 'Liquidaciones')
@section('content')
<h2 class="page-title"><i class='fa-solid fa-receipt'></i> Panel de Liquidaciones</h2>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['autorizaciones_autorizadas'] }}</div>
                    <div class="stat-label">Autorizaciones autorizadas</div>
                </div>
                <i class='fa-solid fa-circle-check stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['traslados_autorizados'] }}</div>
                    <div class="stat-label">Traslados autorizados</div>
                </div>
                <i class='fa-solid fa-car stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['internaciones'] }}</div>
                    <div class="stat-label">Internaciones</div>
                </div>
                <i class='fa-solid fa-bed stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['medicaciones_autorizadas'] }}</div>
                    <div class="stat-label">Medicaciones autorizadas</div>
                </div>
                <i class='fa-solid fa-capsules stat-icon'></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-link'></i> Accesos rápidos</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('liquidaciones.autorizaciones') }}" class="list-group-item list-group-item-action">
                    <i class='fa-solid fa-file text-primary'></i> Autorizaciones para liquidar
                </a>
                <a href="{{ route('liquidaciones.traslados') }}" class="list-group-item list-group-item-action">
                    <i class='fa-solid fa-car text-primary'></i> Traslados
                </a>
                <a href="{{ route('liquidaciones.internaciones') }}" class="list-group-item list-group-item-action">
                    <i class='fa-solid fa-bed text-primary'></i> Internaciones
                </a>
                <a href="{{ route('liquidaciones.medicacion') }}" class="list-group-item list-group-item-action">
                    <i class='fa-solid fa-capsules text-primary'></i> Medicación
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
