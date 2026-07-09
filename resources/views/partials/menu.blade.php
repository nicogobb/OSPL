@php $role = auth()->user()->role ?? ''; @endphp

@if($role === 'admin')
    <div class="sidebar-section">General</div>
    <a href="{{ route('admin.home') }}" class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
        <i class='bx bx-home'></i><span class="nav-text">Inicio</span>
    </a>
    <div class="sidebar-section">Afiliados</div>
    <a href="{{ route('admin.afiliados') }}" class="nav-link {{ request()->routeIs('admin.afiliados') ? 'active' : '' }}">
        <i class='bx bx-group'></i><span class="nav-text">Afiliados</span>
    </a>
    <a href="{{ route('admin.afiliados.sync') }}" class="nav-link {{ request()->routeIs('admin.afiliados.sync*') ? 'active' : '' }}">
        <i class='bx bx-sync'></i><span class="nav-text">Sincronizar nómina</span>
    </a>
    <div class="sidebar-section">Autorizaciones</div>
    <a href="{{ route('admin.autorizaciones') }}" class="nav-link {{ request()->routeIs('admin.autorizaciones*') ? 'active' : '' }}">
        <i class='bx bx-file'></i><span class="nav-text">Autorizaciones</span>
    </a>
    <div class="sidebar-section">Sistema</div>
    <a href="{{ route('admin.usuarios') }}" class="nav-link {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
        <i class='bx bx-user-circle'></i><span class="nav-text">Usuarios</span>
    </a>

@elseif($role === 'autorizaciones')
    <div class="sidebar-section">General</div>
    <a href="{{ route('autorizaciones.home') }}" class="nav-link {{ request()->routeIs('autorizaciones.home') ? 'active' : '' }}">
        <i class='bx bx-home'></i><span class="nav-text">Inicio</span>
    </a>
    <div class="sidebar-section">Afiliados</div>
    <a href="{{ route('autorizaciones.afiliados') }}" class="nav-link {{ request()->routeIs('autorizaciones.afiliados*') ? 'active' : '' }}">
        <i class='bx bx-search'></i><span class="nav-text">Buscar Afiliado</span>
    </a>
    <div class="sidebar-section">Autorizaciones</div>
    <a href="{{ route('autorizaciones.nueva') }}" class="nav-link {{ request()->routeIs('autorizaciones.nueva*') ? 'active' : '' }}">
        <i class='bx bx-plus-circle'></i><span class="nav-text">Nueva Autorización</span>
    </a>
    <a href="{{ route('autorizaciones.traslados') }}" class="nav-link {{ request()->routeIs('autorizaciones.traslados*') ? 'active' : '' }}">
        <i class='bx bx-transfer'></i><span class="nav-text">Traslados</span>
    </a>

@elseif($role === 'auditoria')
    <div class="sidebar-section">General</div>
    <a href="{{ route('auditoria.home') }}" class="nav-link {{ request()->routeIs('auditoria.home') ? 'active' : '' }}">
        <i class='bx bx-home'></i><span class="nav-text">Inicio</span>
    </a>
    <div class="sidebar-section">Urgentes</div>
    <a href="{{ route('auditoria.urgentes') }}" class="nav-link {{ request()->routeIs('auditoria.urgentes*') ? 'active' : '' }}">
        <i class='bx bx-alarm'></i><span class="nav-text">Aut. Urgentes</span>
    </a>
    <a href="{{ route('auditoria.urgentes.nueva') }}" class="nav-link {{ request()->routeIs('auditoria.urgentes.nueva') ? 'active' : '' }}">
        <i class='bx bx-plus-circle'></i><span class="nav-text">Nueva Urgente</span>
    </a>

@elseif($role === 'saludmental')
    <div class="sidebar-section">General</div>
    <a href="{{ route('saludmental.home') }}" class="nav-link {{ request()->routeIs('saludmental.home') ? 'active' : '' }}">
        <i class='bx bx-home'></i><span class="nav-text">Inicio</span>
    </a>
    <div class="sidebar-section">Gestión</div>
    <a href="{{ route('saludmental.autorizaciones') }}" class="nav-link {{ request()->routeIs('saludmental.autorizaciones*') ? 'active' : '' }}">
        <i class='bx bx-file'></i><span class="nav-text">Autorizaciones</span>
    </a>

@elseif($role === 'liquidaciones')
    <div class="sidebar-section">General</div>
    <a href="{{ route('liquidaciones.home') }}" class="nav-link {{ request()->routeIs('liquidaciones.home') ? 'active' : '' }}">
        <i class='bx bx-home'></i><span class="nav-text">Inicio</span>
    </a>
    <div class="sidebar-section">Liquidaciones</div>
    <a href="{{ route('liquidaciones.autorizaciones') }}" class="nav-link {{ request()->routeIs('liquidaciones.autorizaciones*') ? 'active' : '' }}">
        <i class='bx bx-file'></i><span class="nav-text">Autorizaciones</span>
    </a>
    <a href="{{ route('liquidaciones.traslados') }}" class="nav-link {{ request()->routeIs('liquidaciones.traslados*') ? 'active' : '' }}">
        <i class='bx bx-car'></i><span class="nav-text">Traslados</span>
    </a>
    <a href="{{ route('liquidaciones.internaciones') }}" class="nav-link {{ request()->routeIs('liquidaciones.internaciones*') ? 'active' : '' }}">
        <i class='bx bx-bed'></i><span class="nav-text">Internaciones</span>
    </a>
    <a href="{{ route('liquidaciones.medicacion') }}" class="nav-link {{ request()->routeIs('liquidaciones.medicacion*') ? 'active' : '' }}">
        <i class='bx bx-capsule'></i><span class="nav-text">Medicación</span>
    </a>

@elseif($role === 'recupero')
    <div class="sidebar-section">General</div>
    <a href="{{ route('recupero.home') }}" class="nav-link {{ request()->routeIs('recupero.home') ? 'active' : '' }}">
        <i class='bx bx-home'></i><span class="nav-text">Inicio</span>
    </a>
    <div class="sidebar-section">Recupero</div>
    <a href="{{ route('recupero.internaciones') }}" class="nav-link {{ request()->routeIs('recupero.internaciones*') ? 'active' : '' }}">
        <i class='bx bx-bed'></i><span class="nav-text">Internaciones</span>
    </a>
    <a href="{{ route('recupero.afiliados') }}" class="nav-link {{ request()->routeIs('recupero.afiliados*') ? 'active' : '' }}">
        <i class='bx bx-search'></i><span class="nav-text">Buscar Afiliado</span>
    </a>

@elseif($role === 'comun')
    <div class="sidebar-section">Mi cuenta</div>
    <a href="{{ route('comun.home') }}" class="nav-link {{ request()->routeIs('comun.home') ? 'active' : '' }}">
        <i class='bx bx-home'></i><span class="nav-text">Inicio</span>
    </a>
    <a href="{{ route('comun.afiliados.show') }}" class="nav-link {{ request()->routeIs('comun.afiliados*') ? 'active' : '' }}">
        <i class='bx bx-id-card'></i><span class="nav-text">Mis Datos</span>
    </a>
@endif
