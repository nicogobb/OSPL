<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $tenant?->shortName() ?? 'Sistema') - Sistema de Gestión</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <style>
        :root {
            --color-primary: {{ $tenant?->config('branding.color_primary', '#274156') }};
            --color-secondary: {{ $tenant?->config('branding.color_secondary', '#1c6e8c') }};
        }
        body { background-color: #f7f7ff; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        #sidebar { width: 250px; min-height: 100vh; background-color: var(--color-primary); position: fixed; top: 0; left: 0; z-index: 100; transition: all 0.3s; }
        #sidebar.collapsed { width: 60px; }
        #sidebar .sidebar-brand { padding: 20px 15px; color: #fff; font-size: 1.1rem; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); white-space: nowrap; overflow: hidden; }
        #sidebar .sidebar-brand span { transition: opacity 0.2s; }
        #sidebar.collapsed .sidebar-brand span { opacity: 0; }
        #sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 15px; display: flex; align-items: center; gap: 10px; border-radius: 6px; margin: 2px 8px; white-space: nowrap; overflow: hidden; }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { background-color: var(--color-secondary); color: #fff; text-decoration: none; }
        #sidebar .nav-link i { font-size: 1.3rem; min-width: 24px; }
        #sidebar .nav-text { transition: opacity 0.2s; }
        #sidebar.collapsed .nav-text { opacity: 0; }
        #sidebar .sidebar-section { padding: 8px 15px; color: rgba(255,255,255,0.4); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; white-space: nowrap; overflow: hidden; }
        #sidebar.collapsed .sidebar-section { opacity: 0; }

        /* Main content */
        #main-content { margin-left: 250px; transition: margin-left 0.3s; min-height: 100vh; display: flex; flex-direction: column; }
        #main-content.expanded { margin-left: 60px; }

        /* Topbar */
        .topbar { background: #fff; padding: 12px 20px; border-bottom: 1px solid #dee2e6; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 99; }
        .topbar .btn-toggle { border: none; background: none; font-size: 1.4rem; color: var(--color-primary); cursor: pointer; }
        .topbar .user-info { color: var(--color-primary); font-weight: 500; }

        /* Content */
        .content-wrapper { padding: 25px; flex: 1; }
        .page-title { color: var(--color-primary); border-bottom: 2px solid var(--color-secondary); padding-bottom: 10px; margin-bottom: 20px; }

        /* Cards */
        .stat-card { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); }
        .stat-card .card-body { padding: 20px; }
        .stat-card .stat-number { font-size: 2rem; font-weight: 700; color: var(--color-primary); }
        .stat-card .stat-label { color: #6c757d; font-size: 0.85rem; }
        .stat-card .stat-icon { font-size: 2.5rem; color: var(--color-secondary); opacity: 0.7; }

        /* Buttons */
        .btn-primary { background-color: var(--color-secondary); border-color: var(--color-secondary); }
        .btn-primary:hover { background-color: var(--color-primary); border-color: var(--color-primary); }
        .btn-ospl { background-color: var(--color-primary); border-color: var(--color-primary); color: #fff; }
        .btn-ospl:hover { background-color: var(--color-secondary); border-color: var(--color-secondary); color: #fff; }

        /* Tables */
        .table thead th { background-color: var(--color-primary); color: #fff; border: none; }
        .dataTables_wrapper .dataTables_filter input { border-radius: 20px; border: 1px solid #dee2e6; padding: 4px 12px; }

        /* Badges */
        .badge-pendiente { background-color: #ffc107; color: #212529; }
        .badge-autorizada { background-color: #28a745; color: #fff; }
        .badge-rechazada { background-color: #dc3545; color: #fff; }
        .badge-invalidada { background-color: #6c757d; color: #fff; }
    </style>

    @stack('styles')
</head>
<body>

    @auth
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-brand">
            <i class='bx bx-plus-medical'></i>
            <span>{{ $tenant?->shortName() ?? 'Sistema' }}</span>
        </div>
        @include('partials.menu')
    </nav>
    @endauth

    <!-- Main -->
    <div id="main-content" @guest class="ml-0" @endguest>
        @auth
        <div class="topbar">
            <button class="btn-toggle" id="sidebarToggle"><i class='bx bx-menu'></i></button>
            <div class="user-info d-flex align-items-center gap-2">
                <i class='bx bx-user-circle' style="font-size:1.3rem"></i>
                <span>{{ auth()->user()->APEYNOM }}</span>
                <form method="POST" action="{{ route('logout') }}" class="ml-3">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                        <i class='bx bx-log-out'></i> Salir
                    </button>
                </form>
            </div>
        </div>
        @endauth

        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
        // Sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
            document.getElementById('main-content').classList.toggle('expanded');
        });

        // DataTables: no mostrar alert nativo, loguear en consola
        $.fn.dataTable.ext.errMode = 'none';
        $(document).on('error.dt', function(e, settings, techNote, message) {
            console.warn('DataTables:', message);
        });

        // Config global
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 25
        });

        // Helper: inicializar DataTable solo si el conteo de columnas es consistente
        window.initDT = function(selector, opts) {
            const $t = $(selector);
            if (!$t.length) return null;
            const headCols = $t.find('thead tr:first th, thead tr:first td').length;
            const firstRow = $t.find('tbody tr:first');
            const bodyCols = firstRow.length ? firstRow.find('td').length : headCols;
            if (headCols !== bodyCols) {
                console.warn('DataTable ignorado (' + selector + '): thead=' + headCols + ' tbody=' + bodyCols);
                return null;
            }
            try {
                return $t.DataTable(Object.assign({ order: [[0, 'desc']] }, opts || {}));
            } catch(err) {
                console.warn('DataTable error en ' + selector + ':', err);
                return null;
            }
        };
    </script>

    @stack('scripts')
</body>
</html>
