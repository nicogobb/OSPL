<?php

namespace App\Http\Controllers;

use App\Models\LandingVisit;
use App\Models\Prospecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (!app('tenancy')->initialized()) {
            $this->registrarVisita($request);
            return view('landing');
        }
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role . '.home');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $tenant = app('tenancy')->initialized() ? app('tenancy')->current()->slug : '(sin tenant)';

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            $user->last_login_at = now();
            $user->save();

            Log::info("Login OK: tenant={$tenant} usuario={$user->username} ip={$request->ip()}");

            if ($user->FIRST === 'SI') {
                return redirect()->route('password.change');
            }

            return redirect()->route($user->role . '.home');
        }

        Log::info("Login fallido: tenant={$tenant} usuario={$credentials['username']} ip={$request->ip()}");

        return back()->withErrors([
            'username' => 'Usuario o contraseña incorrectos.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();
        $user->password = bcrypt($request->password);
        $user->FIRST = 'NO';
        $user->save();

        return redirect()->route($user->role . '.home')->with('success', 'Contraseña actualizada correctamente.');
    }

    // El link que mandamos en los mails de prospección apunta a "/?p={id}" — si ese id existe
    // Solo registra la visita cuando viene del link de un mail a prospecto (?p={id}) — no se
    // trackea el tráfico general de la landing, únicamente si un envío generó una visita real.
    private function registrarVisita(Request $request): void
    {
        if (!$request->filled('p')) {
            return;
        }

        try {
            $prospectoId = Prospecto::on('landlord')->where('id', $request->query('p'))->value('id');
            if (!$prospectoId) {
                return;
            }

            // Gmail (y otros clientes) escanean el link por seguridad antes de mostrarlo, lo que genera
            // una visita "fantasma" segundos antes del click real de la persona — se ve como IP/user
            // agent de Google seguido del real. Si ya hay una visita reciente de este prospecto, no
            // sumamos otra: para el objetivo de "¿este envío generó una visita?" cuenta como una sola.
            $yaRegistrada = LandingVisit::where('prospecto_id', $prospectoId)
                ->where('created_at', '>=', now()->subMinutes(5))
                ->exists();
            if ($yaRegistrada) {
                return;
            }

            LandingVisit::create([
                'prospecto_id' => $prospectoId,
                'path'         => '/',
                'ip'           => $request->ip(),
                'referer'      => substr((string) $request->header('referer'), 0, 255),
                'user_agent'   => substr((string) $request->userAgent(), 0, 255),
            ]);
        } catch (\Throwable $e) {
            // Nunca romper la landing pública por un problema de tracking.
        }
    }
}
