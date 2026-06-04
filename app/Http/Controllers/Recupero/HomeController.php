<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('recupero.home');
    }
}
