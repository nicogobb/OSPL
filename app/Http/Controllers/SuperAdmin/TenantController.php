<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    // Nombres de DB que un tenant nunca puede tomar (colisionarian con DBs de sistema)
    private const DATABASES_RESERVADAS = [
        'zenda', 'padron_raw', 'mysql', 'information_schema', 'performance_schema', 'sys',
    ];

    public function index()
    {
        $tenants = Tenant::on('landlord')->orderBy('name')->get();
        return view('superadmin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('superadmin.tenants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|alpha_dash|max:63|unique:landlord.tenants,slug',
        ], [
            'slug.unique'    => 'Ya existe un tenant con ese slug.',
            'slug.alpha_dash'=> 'El slug solo puede contener letras, números, guiones y guiones bajos.',
        ]);

        $slug = strtolower($request->slug);

        // La DB se deriva del slug, no se pide a mano — evita typos que pisen otra DB
        // (otro tenant, o el landlord mismo) por coincidencia de nombre.
        $database = $this->databaseParaSlug($slug);

        $tenant = Tenant::on('landlord')->create([
            'name'      => $request->name,
            'slug'      => $slug,
            'database'  => $database,
            'config'    => $this->defaultConfig($request),
            'is_active' => true,
        ]);

        return redirect()->route('superadmin.tenants.show', $tenant->id)
            ->with('success', "Tenant \"{$tenant->name}\" creado (DB: {$database}). Ejecutá: php artisan tenant:provision {$tenant->slug}");
    }

    // Deriva un nombre de DB MySQL válido y no-reservado a partir del slug, agregando un
    // sufijo numérico si ya existe (colisión real, no debería pasar con slugs únicos pero
    // por las dudas ante slugs que solo difieren en guion/guion bajo).
    private function databaseParaSlug(string $slug): string
    {
        $base = strtoupper(str_replace('-', '_', $slug));

        if (in_array(strtolower($base), self::DATABASES_RESERVADAS, true)) {
            $base .= '_TENANT';
        }

        $database = $base;
        $intento  = 1;
        while (
            in_array(strtolower($database), self::DATABASES_RESERVADAS, true)
            || Tenant::on('landlord')->where('database', $database)->exists()
        ) {
            $intento++;
            $database = "{$base}_{$intento}";
        }

        return $database;
    }

    public function show(Tenant $tenant)
    {
        return view('superadmin.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        return view('superadmin.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // "database" NO se acepta desde este form a proposito: cambiarla en un tenant con
        // datos reales lo desconecta de su DB real en el siguiente login. Si hace falta
        // corregirla de verdad, es una operacion manual directa en la DB del landlord.

        $config = $tenant->config ?? [];

        // Actualizar config desde formulario
        data_set($config, 'mail.from_address', $request->mail_from_address);
        data_set($config, 'mail.from_name',    $request->mail_from_name);
        data_set($config, 'mail.password',     $request->mail_password ?: data_get($config, 'mail.password'));
        data_set($config, 'mail.fallback',     $request->mail_fallback);
        data_set($config, 'mail.default_destino', strtoupper($request->mail_default_destino ?: 'DEPARTAMENTO_MEDICO'));
        data_set($config, 'mail.routing',      $this->parseMailRouting($request->mail_routing ?? ''));
        data_set($config, 'branding.color_primary',   $request->color_primary   ?: '#274156');
        data_set($config, 'branding.color_secondary', $request->color_secondary ?: '#1c6e8c');
        data_set($config, 'branding.short_name',      strtoupper($request->short_name ?: $tenant->slug));
        data_set($config, 'branding.phone',           $request->phone);

        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            $dir = storage_path('app/tenants/' . $tenant->slug);
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            $request->file('logo')->move($dir, 'logo.png');
        }

        // Ojo: los checkboxes de módulo, si están desmarcados, NI SIQUIERA viajan en el POST
        // (así funcionan los checkboxes HTML) — usar boolean(..., true) acá haría que "ausente"
        // se interprete como "habilitado", y nunca se podría deshabilitar un módulo desde este form.
        $modules = [];
        foreach (['autorizaciones','auditoria','saludmental','liquidaciones','recupero','comun'] as $mod) {
            $modules[$mod] = $request->boolean("module_{$mod}");
        }
        data_set($config, 'modules', $modules);

        $tenant->update([
            'name'      => $request->name,
            'is_active' => $request->boolean('is_active', true),
            'config'    => $config,
        ]);

        return redirect()->route('superadmin.tenants.show', $tenant->id)
            ->with('success', 'Tenant actualizado.');
    }

    public function destroy(Tenant $tenant)
    {
        $name = $tenant->name;
        $tenant->delete();
        return redirect()->route('superadmin.tenants')
            ->with('success', "Tenant \"{$name}\" eliminado del registro. La base de datos no fue borrada.");
    }

    private function parseMailRouting(string $raw): array
    {
        $routing = [];
        foreach (explode("\n", $raw) as $line) {
            $line = trim($line);
            if ($line === '' || !str_contains($line, '=')) continue;
            [$key, $value] = explode('=', $line, 2);
            $key = strtoupper(trim($key));
            $value = trim($value);
            if ($key && $value) {
                $routing[$key] = $value;
            }
        }
        return $routing;
    }

    private function defaultConfig(Request $request): array
    {
        return [
            'mail' => [
                'from_address'    => $request->mail_from_address ?? '',
                'from_name'       => $request->name,
                'password'        => '',
                'fallback'        => '',
                'default_destino' => 'DEPARTAMENTO_MEDICO',
                'routing'         => [],
            ],
            'branding' => [
                'color_primary'   => '#274156',
                'color_secondary' => '#1c6e8c',
                'short_name'      => strtoupper($request->slug),
                'phone'           => '',
            ],
            'modules' => [
                'autorizaciones' => true,
                'auditoria'      => true,
                'saludmental'    => true,
                'liquidaciones'  => true,
                'recupero'       => true,
                'comun'          => true,
            ],
        ];
    }
}
