<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;

class DashboardController extends Controller
{
    public function index()
    {
        $tenants = Tenant::on('landlord')->orderBy('name')->get();
        $total   = $tenants->count();
        $activos = $tenants->where('is_active', true)->count();
        $bajas   = $total - $activos;

        return view('superadmin.home', compact('tenants', 'total', 'activos', 'bajas'));
    }
}
