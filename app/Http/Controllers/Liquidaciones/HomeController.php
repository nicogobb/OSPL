<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('liquidaciones.home');
    }
}
