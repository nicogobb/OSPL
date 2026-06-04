<?php

namespace App\Http\Controllers\Comun;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('comun.home');
    }
}
