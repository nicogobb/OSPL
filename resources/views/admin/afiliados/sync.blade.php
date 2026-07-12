@extends('layouts.app')
@section('title', 'Sincronizar Afiliados')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-arrows-rotate'></i> Sincronización mensual de afiliados</h2>
    <a href="{{ route('admin.afiliados') }}" class="btn btn-secondary">
        <i class='fa-solid fa-arrow-left'></i> Volver
    </a>
</div>

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header"><i class='fa-solid fa-upload'></i> Subir nómina Excel</div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    Subí el archivo Excel de la nómina mensual. El sistema comparará contra la base de datos
                    y te mostrará una vista previa con los cambios antes de aplicarlos.
                </p>

                <form method="POST" action="{{ route('admin.afiliados.sync.preview') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="font-weight-bold">Archivo Excel <span class="text-danger">*</span></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('archivo') is-invalid @enderror"
                                   id="archivo" name="archivo" accept=".xlsx,.xls">
                            <label class="custom-file-label" for="archivo">Elegir archivo...</label>
                        </div>
                        @error('archivo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Formatos aceptados: .xlsx, .xls — máximo 25 MB.</small>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class='fa-solid fa-magnifying-glass'></i> Previsualizar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header"><i class='fa-solid fa-circle-info'></i> Columnas reconocidas</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr><th>Campo en sistema</th><th>Nombres aceptados en Excel (encabezado)</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><code>NRO_DOC</code> <span class="badge badge-danger">requerido</span></td><td>NRO_DOC, DNI, DOCUMENTO, NRO DOC</td></tr>
                        <tr><td><code>APELLIDO_NOMBRE</code></td><td>APELLIDO_NOMBRE, NOMBRE, APELLIDO Y NOMBRE</td></tr>
                        <tr><td><code>CUIL</code></td><td>CUIL</td></tr>
                        <tr><td><code>CUIL_TITULAR</code></td><td>CUIL_TITULAR, CUIL TITULAR</td></tr>
                        <tr><td><code>PRESTACION</code></td><td>PRESTACION, PLAN, COBERTURA</td></tr>
                        <tr><td><code>DOMICILIO</code></td><td>DOMICILIO</td></tr>
                        <tr><td><code>PROVINCIA</code></td><td>PROVINCIA</td></tr>
                        <tr><td><code>TELEFONO</code></td><td>TELEFONO, TEL</td></tr>
                        <tr><td><code>CELULAR</code></td><td>CELULAR, CEL, MOVIL</td></tr>
                        <tr><td><code>EMAIL</code></td><td>EMAIL, CORREO, MAIL</td></tr>
                        <tr><td><code>FECHA_ALTA</code></td><td>FECHA_ALTA, FECHA ALTA</td></tr>
                        <tr><td><code>FECHA_NACIMIENTO</code></td><td>FECHA_NACIMIENTO, FECHA NAC, F NAC</td></tr>
                        <tr><td><code>SEXO</code></td><td>SEXO</td></tr>
                        <tr><td><code>PARENTESCO</code></td><td>PARENTESCO</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Mostrar nombre del archivo elegido
document.getElementById('archivo').addEventListener('change', function () {
    const label = this.closest('.custom-file').querySelector('.custom-file-label');
    label.textContent = this.files[0] ? this.files[0].name : 'Elegir archivo...';
});
</script>
@endpush
