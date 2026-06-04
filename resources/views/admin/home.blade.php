@extends('layouts.app')

@section('title', 'Administración')

@section('content')
<h2 class="page-title"><i class='bx bx-shield'></i> Panel de Administración</h2>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['afiliados'] }}</div>
                    <div class="stat-label">Afiliados</div>
                </div>
                <i class='bx bx-group stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['autorizaciones_pendientes'] }}</div>
                    <div class="stat-label">Pendientes</div>
                </div>
                <i class='bx bx-time stat-icon'></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['usuarios'] }}</div>
                    <div class="stat-label">Usuarios del sistema</div>
                </div>
                <i class='bx bx-user stat-icon'></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class='bx bx-link'></i> Accesos rápidos</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.afiliados') }}" class="list-group-item list-group-item-action">
                    <i class='bx bx-group text-primary'></i> Gestión de Afiliados
                </a>
                <a href="{{ route('admin.autorizaciones') }}" class="list-group-item list-group-item-action">
                    <i class='bx bx-file text-primary'></i> Ver Autorizaciones
                </a>
                <a href="{{ route('admin.usuarios') }}" class="list-group-item list-group-item-action">
                    <i class='bx bx-user-circle text-primary'></i> Gestión de Usuarios
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
