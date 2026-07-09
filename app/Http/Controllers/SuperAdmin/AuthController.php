<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('superadmin_authenticated')) {
            return redirect()->route('superadmin.home');
        }
        return view('superadmin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $configured = config('tenancy.superadmin_password');

        if (!$configured) {
            return back()->withErrors(['password' => 'SUPERADMIN_PASSWORD no está configurado en .env.']);
        }

        if ($request->password === $configured) {
            session(['superadmin_authenticated' => true]);
            return redirect()->route('superadmin.home');
        }

        return back()->withErrors(['password' => 'Contraseña incorrecta.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('superadmin_authenticated');
        return redirect()->route('superadmin.login');
    }
}
