<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Convenio;
use App\Models\Tenant;
use Illuminate\Http\Request;

class ConvenioController extends Controller
{
    public function index()
    {
        $convenios = Convenio::with(['tenantA', 'tenantB'])->latest()->get();
        $tenants   = Tenant::orderBy('name')->get();

        return view('superadmin.convenios.index', compact('convenios', 'tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_a_id' => 'required|integer|different:tenant_b_id|exists:landlord.tenants,id',
            'tenant_b_id' => 'required|integer|exists:landlord.tenants,id',
            'notas'       => 'nullable|string|max:1000',
        ], [
            'tenant_a_id.different' => 'Elegí dos tenants distintos.',
        ]);

        [$a, $b] = [(int) $request->tenant_a_id, (int) $request->tenant_b_id];
        [$min, $max] = $a < $b ? [$a, $b] : [$b, $a];

        if (Convenio::where('tenant_a_id', $min)->where('tenant_b_id', $max)->exists()) {
            return back()->with('error', 'Ya existe un convenio entre esos dos tenants.');
        }

        Convenio::crear($a, $b, $request->notas);

        return redirect()->route('superadmin.convenios')->with('success', 'Convenio creado.');
    }

    public function toggle(Convenio $convenio)
    {
        $convenio->update(['activo' => !$convenio->activo]);

        return back()->with('success', $convenio->activo ? 'Convenio activado.' : 'Convenio desactivado.');
    }

    public function destroy(Convenio $convenio)
    {
        $convenio->delete();

        return redirect()->route('superadmin.convenios')->with('success', 'Convenio eliminado.');
    }
}
