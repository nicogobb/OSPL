<?php

namespace App\Http\Controllers\SaludMental;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;

class HomeController extends Controller
{
    public function index()
    {
        return view('saludmental.home');
    }
}
