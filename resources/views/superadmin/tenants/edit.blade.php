@extends('superadmin.layout')
@section('title', 'Editar — ' . $tenant->name)

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card shadow-sm">
    <div class="card-header font-weight-bold">Editar tenant: {{ $tenant->name }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('superadmin.tenants.update', $tenant->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $tenant->name) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Slug <small class="text-muted">(solo lectura)</small></label>
                        <input type="text" class="form-control" value="{{ $tenant->slug }}" disabled>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ $tenant->is_active ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ !$tenant->is_active ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Base de datos MySQL</label>
                <input type="text" class="form-control" value="{{ $tenant->database }}" disabled>
                <small class="text-muted">No editable desde acá — cambiarla en un tenant con datos reales lo desconectaría de su DB. Si hace falta corregirla de verdad, es una operación manual directa en la base del landlord.</small>
            </div>

            <hr>
            <h6 class="text-muted mb-3">Email</h6>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Dirección remitente</label>
                        <input type="email" name="mail_from_address" class="form-control"
                               value="{{ old('mail_from_address', $tenant->config('mail.from_address')) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nombre remitente</label>
                        <input type="text" name="mail_from_name" class="form-control"
                               value="{{ old('mail_from_name', $tenant->config('mail.from_name')) }}">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Password SMTP <small class="text-muted">(dejar vacío para no cambiar)</small></label>
                <input type="password" name="mail_password" class="form-control" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label>Email de fallback <small class="text-muted">(destino cuando no hay routing específico)</small></label>
                <input type="email" name="mail_fallback" class="form-control"
                       value="{{ old('mail_fallback', $tenant->config('mail.fallback')) }}"
                       placeholder="bandeja@ejemplo.com">
            </div>
            <div class="form-group">
                <label>Clave del destino interno <small class="text-muted">(no dispara mail externo, ej: bandeja propia del tenant)</small></label>
                <input type="text" name="mail_default_destino" class="form-control"
                       value="{{ old('mail_default_destino', $tenant->config('mail.default_destino', 'DEPARTAMENTO_MEDICO')) }}"
                       placeholder="DEPARTAMENTO_MEDICO" style="text-transform:uppercase">
            </div>
            <div class="form-group">
                <label>Routing de emails <small class="text-muted">(una por línea: CLAVE=email — estas claves son las opciones externas del campo "Destino" en autorizaciones)</small></label>
                <textarea name="mail_routing" class="form-control" rows="4"
                          placeholder="AUDITORIA_EXTERNA=destino@ejemplo.com&#10;OTRO_PRESTADOR=otro@ejemplo.com" style="font-family:monospace;font-size:.85rem;">{{ old('mail_routing', collect($tenant->config('mail.routing', []))->map(fn($v,$k) => "$k=$v")->implode("\n")) }}</textarea>
                <small class="text-muted">Estos valores determinan a qué email se envía cada tipo de autorización según el campo DESTINO.</small>
            </div>

            <hr>
            <h6 class="text-muted mb-3">Branding</h6>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Logo <small class="text-muted">(PNG, máx 2MB — aparece en PDFs)</small></label>
                        @php $logoPath = storage_path('app/tenants/' . $tenant->slug . '/logo.png'); @endphp
                        @if(file_exists($logoPath))
                            <div class="mb-2">
                                <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}"
                                     style="max-height:50px; border:1px solid #dee2e6; border-radius:6px; padding:4px;">
                            </div>
                        @endif
                        <input type="file" name="logo" class="form-control-file" accept="image/png,image/jpeg,image/gif">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Teléfono <small class="text-muted">(aparece en PDFs)</small></label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $tenant->config('branding.phone')) }}"
                               placeholder="011-12345678">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nombre corto <small class="text-muted">(ej: OSPL)</small></label>
                        <input type="text" name="short_name" class="form-control"
                               value="{{ old('short_name', $tenant->config('branding.short_name', strtoupper($tenant->slug))) }}"
                               placeholder="{{ strtoupper($tenant->slug) }}" style="text-transform:uppercase">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Color primario</label>
                        <div class="d-flex align-items-center">
                            <input type="color" name="color_primary" class="mr-2"
                                   value="{{ old('color_primary', $tenant->config('branding.color_primary', '#274156')) }}">
                            <input type="text" class="form-control form-control-sm"
                                   value="{{ $tenant->config('branding.color_primary', '#274156') }}" readonly>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Color secundario</label>
                        <div class="d-flex align-items-center">
                            <input type="color" name="color_secondary" class="mr-2"
                                   value="{{ old('color_secondary', $tenant->config('branding.color_secondary', '#1c6e8c')) }}">
                            <input type="text" class="form-control form-control-sm"
                                   value="{{ $tenant->config('branding.color_secondary', '#1c6e8c') }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <h6 class="text-muted mb-3">Módulos habilitados</h6>
            <div class="row">
                @foreach(['autorizaciones','auditoria','saludmental','liquidaciones','recupero','comun'] as $mod)
                <div class="col-md-4 mb-2">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="mod_{{ $mod }}"
                               name="module_{{ $mod }}" value="1"
                               {{ $tenant->config("modules.{$mod}", true) ? 'checked' : '' }}>
                        <label class="custom-control-label text-capitalize" for="mod_{{ $mod }}">{{ $mod }}</label>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('superadmin.tenants.show', $tenant->id) }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-za">
                    <i class='fa-solid fa-floppy-disk'></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
