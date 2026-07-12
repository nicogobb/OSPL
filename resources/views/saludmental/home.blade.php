@extends('layouts.app')
@section('title', 'Salud Mental')
@section('content')
<h2 class="page-title"><i class="fa-solid fa-brain"></i> Salud Mental</h2>

<div class="row mt-3">
    <div class="col-md-4 mb-4">
        <div class="stat-card card shadow-sm">
            <div class="card-body">
                <div class="stat-icon" style="background:rgba(39,65,86,.1); color:#274156;">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-value">{{ $pendientes }}</div>
                <div class="stat-label">Autorizaciones pendientes</div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-2">
    <a href="{{ route('saludmental.autorizaciones') }}" class="btn btn-primary">
        <i class="fa-solid fa-file-medical"></i> Ver pendientes
    </a>
</div>
@endsection
