<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Autorizacion;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'afiliados' => Afiliado::count(),
            'autorizaciones_pendientes' => Autorizacion::where('ESTADO', 'pendiente')->count(),
            'usuarios' => User::count(),
        ];
        return view('admin.home', compact('stats'));
    }
}
