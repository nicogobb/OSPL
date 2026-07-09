<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $tenant?->shortName() ?? 'Sistema') — Sistema de Gestión</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    @vite(['resources/css/app.css'])

    <style>
        :root {
            --color-primary: {{ $tenant?->config('branding.color_primary', '#274156') }};
            --color-secondary: {{ $tenant?->config('branding.color_secondary', '#1c6e8c') }};
        }
        * { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>

    @stack('styles')
</head>
<body class="h-full" style="background:#f1f5f9;">

@auth
{{-- ═══════════════════════════ SIDEBAR ═══════════════════════════ --}}
<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-50 flex flex-col transition-all duration-300"
    style="width:256px; background:var(--color-primary);">

    {{-- Brand --}}
    <div class="flex items-center gap-3 px-5 py-4" style="border-bottom:1px solid rgba(255,255,255,.1)">
        <div class="flex items-center justify-center w-8 h-8 rounded-lg"
            style="background:rgba(255,255,255,.15)">
            <i class="fa-solid fa-shield-halved text-white text-sm"></i>
        </div>
        <span class="nav-text text-white font-bold text-base tracking-tight truncate">
            {{ $tenant?->shortName() ?? 'Sistema' }}
        </span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-3 px-3 space-y-0.5">
        @include('partials.menu')
    </nav>

    {{-- Footer del sidebar --}}
    <div class="px-3 py-3" style="border-top:1px solid rgba(255,255,255,.08)">
        <div class="nav-item text-xs" style="color:rgba(255,255,255,.35); cursor:default; padding:6px 12px;">
            <i class="fa-solid fa-circle-dot" style="font-size:.5rem"></i>
            <span class="nav-text">{{ $tenant?->name ?? 'Zenda' }}</span>
        </div>
    </div>
</aside>
@endauth

{{-- ═══════════════════════════ MAIN ═══════════════════════════════ --}}
<div id="main-content"
    class="flex flex-col min-h-screen transition-all duration-300"
    style="@auth margin-left:256px; @endauth">

    @auth
    {{-- ─── TOPBAR ─── --}}
    <header class="sticky top-0 z-40 flex items-center justify-between px-6"
        style="height:56px; background:#fff; border-bottom:1px solid #e2e8f0;">

        <button id="sidebarToggle"
            class="flex items-center justify-center w-9 h-9 rounded-lg transition-colors hover:bg-slate-100"
            style="color:#64748b; border:none; background:none;">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2" style="color:#334155">
                <div class="flex items-center justify-center w-8 h-8 rounded-full"
                    style="background:var(--color-primary); color:#fff; font-size:.75rem; font-weight:700;">
                    {{ strtoupper(substr(auth()->user()->APEYNOM, 0, 1)) }}
                </div>
                <span class="text-sm font-medium" style="color:#1e293b">
                    {{ auth()->user()->APEYNOM }}
                </span>
            </div>
            <div style="width:1px; height:20px; background:#e2e8f0;"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-lg transition-colors hover:bg-red-50"
                    style="color:#64748b; border:none; background:none; font-weight:500;">
                    <i class="fa-solid fa-right-from-bracket" style="font-size:.8rem"></i>
                    Salir
                </button>
            </form>
        </div>
    </header>
    @endauth

    {{-- ─── CONTENT ─── --}}
    <main class="flex-1 p-6">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-5" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-5" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

{{-- ═══════════════════════════ SCRIPTS ════════════════════════════ --}}
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
// Sidebar toggle
const sidebar      = document.getElementById('sidebar');
const mainContent  = document.getElementById('main-content');
const toggleBtn    = document.getElementById('sidebarToggle');

toggleBtn?.addEventListener('click', () => {
    const collapsed = sidebar.classList.toggle('collapsed');
    sidebar.style.width      = collapsed ? '64px' : '256px';
    mainContent.style.marginLeft = collapsed ? '64px' : '256px';
});

// DataTables config
$.fn.dataTable.ext.errMode = 'none';
$.extend(true, $.fn.dataTable.defaults, {
    language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
    pageLength: 25
});

window.initDT = function(selector, opts) {
    const $t = $(selector);
    if (!$t.length) return null;
    const headCols  = $t.find('thead tr:first th, thead tr:first td').length;
    const firstRow  = $t.find('tbody tr:first');
    const bodyCols  = firstRow.length ? firstRow.find('td').length : headCols;
    if (headCols !== bodyCols) return null;
    try {
        return $t.DataTable(Object.assign({ order: [[0, 'desc']] }, opts || {}));
    } catch(e) { return null; }
};
</script>

@stack('scripts')
</body>
</html>
