@extends('layouts.app')
@section('title', 'Patologías')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-notes-medical'></i> Patologías</h2>
    <a href="{{ route('autorizaciones.patologias.nueva') }}" class="btn btn-primary">
        <i class='fa-solid fa-circle-plus'></i> Nueva patología
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaPatologias">
            <thead>
                <tr><th>#</th><th>Patología</th><th>Sexo</th><th>Edad</th><th>Localidad</th><th>Provincia</th><th>Medicamentos</th></tr>
            </thead>
            <tbody>
                @forelse($patologias as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->patologia }}</td>
                    <td>{{ $p->sexo }}</td>
                    <td>{{ $p->edad }}</td>
                    <td>{{ $p->localidad }}</td>
                    <td>{{ $p->provincia }}</td>
                    <td>{{ $p->medicamentos }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Sin registros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>initDT('#tablaPatologias');</script>
@endpush
