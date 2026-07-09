@extends('layouts.app')
@section('title', 'Recupero')
@section('content')
<h2 class="page-title"><i class='bx bx-revision'></i> Panel de Recupero</h2>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['internaciones'] }}</div>
                    <div class="stat-label">Internaciones</div>
                </div>
                <i class='bx bx-bed stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['autorizaciones'] }}</div>
                    <div class="stat-label">Autorizaciones totales</div>
                </div>
                <i class='bx bx-file stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['autorizadas'] }}</div>
                    <div class="stat-label">Autorizadas</div>
                </div>
                <i class='bx bx-check-circle stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['finalizadas'] }}</div>
                    <div class="stat-label">Finalizadas</div>
                </div>
                <i class='bx bx-task stat-icon'></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='bx bx-link'></i> Accesos rápidos</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('recupero.internaciones') }}" class="list-group-item list-group-item-action">
                    <i class='bx bx-bed text-primary'></i> Internaciones
                </a>
                <a href="{{ route('recupero.afiliados') }}" class="list-group-item list-group-item-action">
                    <i class='bx bx-search text-primary'></i> Buscar Afiliado
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
