<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaludAR Admin — @yield('title', 'Panel')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <style>
        :root { --za-dark: #0f172a; --za-mid: #1e293b; --za-accent: #6366f1; --za-accent-hover: #4f46e5; }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }

        .za-sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; width: 220px;
            background: var(--za-dark); display: flex; flex-direction: column; z-index: 100;
        }
        .za-brand {
            padding: 1.25rem 1.5rem; border-bottom: 1px solid #1e293b;
            font-size: 1.2rem; font-weight: 700; color: #fff; letter-spacing: .5px;
        }
        .za-brand span { color: var(--za-accent); }
        .za-nav { flex: 1; padding: .5rem 0; }
        .za-nav a {
            display: flex; align-items: center; gap: .6rem;
            padding: .6rem 1.5rem; color: #94a3b8; text-decoration: none;
            font-size: .9rem; transition: all .15s;
        }
        .za-nav a:hover, .za-nav a.active { color: #fff; background: var(--za-mid); }
        .za-nav a i { font-size: 1.1rem; }
        .za-footer {
            padding: 1rem 1.5rem; border-top: 1px solid #1e293b;
            font-size: .75rem; color: #475569;
        }
        .za-main { margin-left: 220px; padding: 2rem; min-height: 100vh; }
        .za-topbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.5rem; padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .za-topbar h1 { font-size: 1.3rem; font-weight: 600; color: #0f172a; margin: 0; }
        .badge-tenant { background: var(--za-accent); color: #fff; border-radius: 4px; padding: 2px 8px; font-size: .75rem; }
        .stat-card { border-radius: 10px; border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .btn-za { background: var(--za-accent); border-color: var(--za-accent); color: #fff; }
        .btn-za:hover { background: var(--za-accent-hover); border-color: var(--za-accent-hover); color: #fff; }
    </style>
    @stack('styles')
</head>
<body>

<aside class="za-sidebar">
    <div class="za-brand">SaludAR <span>Admin</span></div>
    <nav class="za-nav">
        <a href="{{ route('superadmin.home') }}" class="{{ request()->routeIs('superadmin.home') ? 'active' : '' }}">
            <i class='fa-solid fa-house'></i> Dashboard
        </a>
        <a href="{{ route('superadmin.tenants') }}" class="{{ request()->routeIs('superadmin.tenants*') ? 'active' : '' }}">
            <i class='fa-solid fa-building'></i> Tenants
        </a>
        <a href="{{ route('superadmin.convenios') }}" class="{{ request()->routeIs('superadmin.convenios*') ? 'active' : '' }}">
            <i class='fa-solid fa-handshake'></i> Convenios
        </a>
        <a href="{{ route('superadmin.subscriptions') }}" class="{{ request()->routeIs('superadmin.subscriptions*') ? 'active' : '' }}">
            <i class='fa-solid fa-credit-card'></i> Suscripciones
        </a>
        <a href="{{ route('superadmin.prospectos') }}" class="{{ request()->routeIs('superadmin.prospectos*') ? 'active' : '' }}">
            <i class='fa-solid fa-magnifying-glass-dollar'></i> Prospectos
        </a>
        <a href="{{ route('superadmin.visitas') }}" class="{{ request()->routeIs('superadmin.visitas*') ? 'active' : '' }}">
            <i class='fa-solid fa-chart-line'></i> Visitas
        </a>
    </nav>
    <div class="za-footer">
        <form method="POST" action="{{ route('superadmin.logout') }}">@csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary btn-block"
                    style="color:#94a3b8;border-color:#334155">
                <i class='fa-solid fa-right-from-bracket'></i> Salir
            </button>
        </form>
    </div>
</aside>

<main class="za-main">
    <div class="za-topbar">
        <h1>@yield('title', 'Dashboard')</h1>
        @yield('topbar-actions')
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<script>
$.fn.dataTable.ext.errMode = 'none';
$.extend(true, $.fn.dataTable.defaults, {
    language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
    pageLength: 25
});

window.initDT = function(selector, opts) {
    const $t = $(selector);
    if (!$t.length) return null;
    const headCols = $t.find('thead tr:first th, thead tr:first td').length;
    const firstRow = $t.find('tbody tr:first');
    const bodyCols = firstRow.length ? firstRow.find('td').length : headCols;
    if (headCols !== bodyCols) return null;
    try {
        return $t.DataTable(Object.assign({ order: [[0, 'desc']], responsive: true }, opts || {}));
    } catch(e) { return null; }
};
</script>

@stack('scripts')
</body>
</html>
