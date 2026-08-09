<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $tenant?->shortName() ?? 'Sistema') — Sistema de Gestión</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    @vite(['resources/css/app.css'])

    <style>
        :root {
            /* Marca del tenant — sigue siendo configurable por obra social, sin cambios acá */
            --color-primary: {{ $tenant?->config('branding.color_primary', '#274156') }};
            --color-secondary: {{ $tenant?->config('branding.color_secondary', '#1c6e8c') }};
            --color-tertiary: #4fb0a5; /* verde-agua fijo de la marca SaludAR, no configurable por tenant */

            /* Paleta neutra del rediseño (mismos tokens que la landing) — estos sí son fijos */
            --bg-page: oklch(0.985 0.005 245);
            --bg-card: oklch(1 0 0);
            --bg-sidebar: oklch(0.985 0.005 245);
            --bg-muted: oklch(0.955 0.01 245);
            --text-main: oklch(0.145 0.045 265);
            --text-muted: oklch(0.45 0.04 250);
            --border-soft: oklch(0.9 0.012 250);
        }
        * { font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif; }
        h1, h2, h3, h4, h5, h6, .page-title, .font-heading { font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif; }
        body { background: var(--bg-page); color: var(--text-main); }

        /* Sidebar como overlay en mobile — pisa los estilos inline de #sidebar/#main-content.
           El !important en transition es necesario: el <aside> ya trae inline
           "transition:width .3s ease" (para el collapse de desktop) y sin !important esa
           declaración inline le gana en especificidad, así que el slide-in no animaba. */
        @media (max-width: 767.98px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform .32s cubic-bezier(.4,0,.2,1) !important;
                width: 256px !important;
            }
            #sidebar.mobile-open { transform: translateX(0); }
            #main-content { margin-left: 0 !important; }
            #sidebarBackdrop {
                position: fixed; inset: 0; z-index: 45;
                background: rgba(0,0,0,.45);
                opacity: 0;
                visibility: hidden;
                transition: opacity .3s ease, visibility .3s ease;
            }
            #sidebarBackdrop.show { opacity: 1; visibility: visible; }
            main { padding: 16px; }

            /* Footer de paginación de DataTables: .pagination de Bootstrap4 es flex sin wrap,
               así que en mobile los botones de página se salían del ancho en vez de acomodarse
               (quedaba "roto"/gigante) — ver nota de min-width:0 en <main> arriba, mismo tipo
               de causa (nada contenía el desborde), acá el fix es dejar que envuelva. */
            .dataTables_wrapper .dataTables_paginate .pagination {
                flex-wrap: wrap;
                justify-content: center;
                row-gap: 4px;
            }
            .dataTables_wrapper .dataTables_paginate .page-link {
                padding: .375rem .6rem;
                font-size: .8rem;
            }
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info {
                text-align: center;
                font-size: .8rem;
            }
            .dataTables_wrapper .dataTables_filter input {
                width: 100%;
                margin-left: 0 !important;
                margin-top: 4px;
            }
        }
        @media (max-width: 480px) {
            .topbar-username { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>

@auth
{{-- ═══════════════════════════ SIDEBAR ═══════════════════════════ --}}
<aside id="sidebar" style="position:fixed; top:0; left:0; bottom:0; width:256px; display:flex; flex-direction:column; z-index:50; transition:width .3s ease; background:var(--bg-sidebar); border-right:1px solid var(--border-soft); overflow:hidden;">

    {{-- Brand --}}
    <div class="d-flex align-items-center" style="gap:12px; padding:16px 20px; border-bottom:1px solid var(--border-soft); flex-shrink:0;">
        <span style="display:flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:10px; background:var(--color-primary); flex-shrink:0;">
            <svg viewBox="0 0 32 32" width="20" height="20" aria-hidden="true">
                <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="var(--color-tertiary)" stroke-width="2.6" stroke-linecap="round"/>
                <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round"/>
                <circle cx="16" cy="24.5" r="2.3" fill="#ffffff"/>
            </svg>
        </span>
        <span class="nav-text" style="color:var(--text-main); font-weight:700; font-size:.98rem; letter-spacing:-.01em; white-space:nowrap; overflow:hidden; font-family:'Space Grotesk',sans-serif;">
            {{ $tenant?->shortName() ?? 'Sistema' }}
        </span>
    </div>

    {{-- Navigation --}}
    <nav style="flex:1; overflow-y:auto; padding:12px; display:flex; flex-direction:column; gap:2px;">
        @include('partials.menu')
    </nav>

    {{-- Footer del sidebar --}}
    <div style="padding:12px; border-top:1px solid var(--border-soft); flex-shrink:0;">
        <div class="nav-item" style="color:var(--text-muted); cursor:default; font-size:.75rem;">
            <i class="fa-solid fa-circle-dot" style="font-size:.5rem; color:var(--color-tertiary);"></i>
            <span class="nav-text">{{ 'SaludAR' }}</span>
        </div>
    </div>
</aside>
<div id="sidebarBackdrop"></div>
@endauth

{{-- ═══════════════════════════ MAIN ═══════════════════════════════ --}}
<div id="main-content" style="display:flex; flex-direction:column; min-height:100vh; transition:margin-left .3s ease; @auth margin-left:256px; @endauth">

    @auth
    {{-- ─── TOPBAR ─── --}}
    <header style="position:sticky; top:0; z-index:40; display:flex; align-items:center; justify-content:space-between; padding:0 20px; height:60px; background:color-mix(in oklab, var(--bg-card) 85%, transparent); backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px); border-bottom:1px solid var(--border-soft); flex-shrink:0;">

        <button id="sidebarToggle" class="topbar-btn">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="d-flex align-items-center" style="gap:12px;">
            <div class="d-flex align-items-center" style="gap:8px; color:var(--text-main);">
                <div class="d-flex align-items-center justify-content-center" style="width:32px; height:32px; border-radius:50%; background:var(--color-primary); color:#fff; font-size:.75rem; font-weight:700; flex-shrink:0;">
                    {{ strtoupper(substr(auth()->user()->APEYNOM, 0, 1)) }}
                </div>
                <span class="topbar-username" style="font-size:.875rem; font-weight:500; color:var(--text-main);">
                    {{ auth()->user()->APEYNOM }}
                </span>
            </div>
            <div style="width:1px; height:20px; background:var(--border-soft);"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="topbar-logout-btn">
                    <i class="fa-solid fa-right-from-bracket" style="font-size:.8rem;"></i>
                    Salir
                </button>
            </form>
        </div>
    </header>
    @endauth

    {{-- ─── CONTENT ─── --}}
    <main style="flex:1; min-width:0; padding:24px;">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ session('error') }}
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
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<script>
const sidebar     = document.getElementById('sidebar');
const mainContent = document.getElementById('main-content');
const toggleBtn   = document.getElementById('sidebarToggle');
const backdrop    = document.getElementById('sidebarBackdrop');
const isMobile    = () => window.matchMedia('(max-width: 767.98px)').matches;

toggleBtn?.addEventListener('click', () => {
    if (isMobile()) {
        sidebar.classList.toggle('mobile-open');
        backdrop?.classList.toggle('show');
        return;
    }
    const collapsed = sidebar.classList.toggle('collapsed');
    sidebar.style.width             = collapsed ? '64px' : '256px';
    mainContent.style.marginLeft    = collapsed ? '64px' : '256px';
});

backdrop?.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    backdrop.classList.remove('show');
});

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
