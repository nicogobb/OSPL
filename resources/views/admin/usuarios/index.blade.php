@extends('layouts.app')
@section('title', 'Usuarios')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0"><i class='fa-solid fa-user'></i> Usuarios del sistema</h2>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">
        <i class='fa-solid fa-plus'></i> Nuevo usuario
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaUsuarios">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Nombre</th>
                    <th>Rol</th>
                    <th>Iniciales</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th>Último login</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $u)
                <tr>
                    <td><strong>{{ $u->username }}</strong></td>
                    <td>{{ $u->APEYNOM }}</td>
                    <td>
                        <span class="badge" style="background-color: {{ [
                            'admin'          => '#274156',
                            'autorizaciones' => '#1c6e8c',
                            'auditoria'      => '#8e44ad',
                            'saludmental'    => '#27ae60',
                            'liquidaciones'  => '#e67e22',
                            'recupero'       => '#c0392b',
                            'comun'          => '#7f8c8d',
                        ][$u->role] ?? '#555' }}; color:#fff">
                            {{ $u->role }}
                        </span>
                    </td>
                    <td>{{ $u->INICIALES ?: '—' }}</td>
                    <td>{{ $u->email ?: '—' }}</td>
                    <td>
                        @if($u->FIRST === 'SI')
                            <span class="badge badge-warning text-dark">Primer login pendiente</span>
                        @else
                            <span class="badge badge-success">Activo</span>
                        @endif
                    </td>
                    <td>
                        @if($u->last_login_at)
                            {{ $u->last_login_at->format('d/m/Y H:i') }}
                        @else
                            <span class="text-muted">Nunca</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.usuarios.edit', $u->id) }}"
                           class="btn btn-sm btn-warning" title="Editar">
                            <i class='fa-solid fa-pen'></i>
                        </a>
                        <button class="btn btn-sm btn-info text-white" title="Resetear contraseña"
                                onclick="abrirReset({{ $u->id }}, '{{ $u->username }}')">
                            <i class='fa-solid fa-lock-open'></i>
                        </button>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.usuarios.destroy', $u->id) }}"
                              class="d-inline"
                              onsubmit="return confirm('¿Eliminar usuario {{ $u->username }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                <i class='fa-solid fa-trash'></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal reset contraseña --}}
<div class="modal fade" id="modalReset" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#1c6e8c;color:#fff">
                <h5 class="modal-title"><i class='fa-solid fa-lock-open'></i> Resetear contraseña</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formReset" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted">Usuario: <strong id="resetUsername"></strong></p>
                    <div class="form-group">
                        <label>Nueva contraseña <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="form-group mb-0">
                        <label>Confirmar contraseña <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i class='fa-solid fa-circle-info'></i>
                        El usuario deberá cambiar la contraseña en su próximo login.
                    </small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class='fa-solid fa-check'></i> Guardar nueva contraseña
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
initDT('#tablaUsuarios', { order: [[2,'asc'],[0,'asc']] });

function abrirReset(id, username) {
    $('#resetUsername').text(username);
    $('#formReset').attr('action', '/admin/usuarios/' + id + '/reset-password');
    $('#formReset input[type=password]').val('');
    $('#modalReset').modal('show');
}
</script>
@endpush
