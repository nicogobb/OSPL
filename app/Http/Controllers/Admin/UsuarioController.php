<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    const ROLES = ['admin','autorizaciones','auditoria','saludmental','liquidaciones','recupero','comun'];

    // Roles asignables: 'admin' siempre, el resto solo si el módulo está habilitado para el tenant.
    // $rolActual se incluye igual aunque su módulo esté deshabilitado, para no dejar el <select>
    // de edit() sin la opción del rol que el usuario ya tiene asignado.
    private function rolesDisponibles(?string $rolActual = null): array
    {
        $tenant = app('tenancy')->current();

        return array_values(array_filter(self::ROLES, function ($rol) use ($tenant, $rolActual) {
            if ($rol === 'admin' || $rol === $rolActual) {
                return true;
            }
            return $tenant?->config("modules.{$rol}", true) ?? true;
        }));
    }

    public function index()
    {
        $usuarios = User::orderBy('role')->orderBy('APEYNOM')->get();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('admin.usuarios.create', ['roles' => $this->rolesDisponibles()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => ['required','string','max:100', Rule::unique('users','username')],
            'APEYNOM'  => ['required','string','max:100'],
            'role'     => ['required', Rule::in($this->rolesDisponibles())],
            'email'    => ['nullable','email','max:100'],
            'INICIALES'=> ['nullable','string','max:5'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        User::create([
            'username'                     => $request->username,
            'password'                     => Hash::make($request->password),
            'role'                         => $request->role,
            'APEYNOM'                      => $request->APEYNOM,
            'INICIALES'                    => $request->INICIALES ?? '',
            'email'                        => $request->email ?? '',
            'FIRST'                        => 'SI',
            'PUEDE_EDITAR_AUTORIZACIONES'  => $request->boolean('PUEDE_EDITAR_AUTORIZACIONES'),
        ]);

        return redirect()->route('admin.usuarios')
                         ->with('success', 'Usuario "' . $request->username . '" creado.');
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('admin.usuarios.edit', ['usuario' => $usuario, 'roles' => $this->rolesDisponibles($usuario->role)]);
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'username'  => ['required','string','max:100', Rule::unique('users','username')->ignore($id)],
            'APEYNOM'   => ['required','string','max:100'],
            'role'      => ['required', Rule::in($this->rolesDisponibles($usuario->role))],
            'email'     => ['nullable','email','max:100'],
            'INICIALES' => ['nullable','string','max:5'],
        ]);

        $usuario->update([
            'username'                     => $request->username,
            'role'                         => $request->role,
            'APEYNOM'                      => $request->APEYNOM,
            'INICIALES'                    => $request->INICIALES ?? '',
            'email'                        => $request->email ?? '',
            'PUEDE_EDITAR_AUTORIZACIONES'  => $request->boolean('PUEDE_EDITAR_AUTORIZACIONES'),
        ]);

        return redirect()->route('admin.usuarios')
                         ->with('success', 'Usuario actualizado.');
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $usuario = User::findOrFail($id);
        $usuario->password = Hash::make($request->password);
        $usuario->FIRST    = 'SI'; // fuerza cambio en el próximo login
        $usuario->save();

        return redirect()->route('admin.usuarios')
                         ->with('success', 'Contraseña de "' . $usuario->username . '" reseteada. El usuario deberá cambiarla al ingresar.');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No podés eliminar tu propio usuario.');
        }

        $usuario->delete();
        return redirect()->route('admin.usuarios')
                         ->with('success', 'Usuario eliminado.');
    }
}
