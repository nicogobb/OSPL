@php
    $role = auth()->user()->role ?? '';
    // El módulo 'admin' no es togglable por tenant (es el panel propio del tenant).
    $moduleEnabled = $role === 'admin' || ($tenant?->config("modules.$role", true) ?? true);
@endphp

@if($moduleEnabled)

@if($role === 'admin')
    <div class="nav-section">General</div>
    <a href="{{ route('admin.home') }}" class="nav-item {{ request()->routeIs('admin.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span class="nav-text">Inicio</span>
    </a>
    <div class="nav-section">Afiliados</div>
    <a href="{{ route('admin.afiliados') }}" class="nav-item {{ request()->routeIs('admin.afiliados') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i><span class="nav-text">Afiliados</span>
    </a>
    <a href="{{ route('admin.afiliados.sync') }}" class="nav-item {{ request()->routeIs('admin.afiliados.sync*') ? 'active' : '' }}">
        <i class="fa-solid fa-arrows-rotate"></i><span class="nav-text">Sincronizar nómina</span>
    </a>
    <div class="nav-section">Autorizaciones</div>
    <a href="{{ route('admin.autorizaciones') }}" class="nav-item {{ request()->routeIs('admin.autorizaciones*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-medical"></i><span class="nav-text">Autorizaciones</span>
    </a>
    <div class="nav-section">Sistema</div>
    <a href="{{ route('admin.usuarios') }}" class="nav-item {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
        <i class="fa-solid fa-user-gear"></i><span class="nav-text">Usuarios</span>
    </a>

@elseif($role === 'autorizaciones')
    <div class="nav-section">General</div>
    <a href="{{ route('autorizaciones.home') }}" class="nav-item {{ request()->routeIs('autorizaciones.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span class="nav-text">Inicio</span>
    </a>
    <div class="nav-section">Afiliados</div>
    <a href="{{ route('autorizaciones.afiliados') }}" class="nav-item {{ request()->routeIs('autorizaciones.afiliados*') ? 'active' : '' }}">
        <i class="fa-solid fa-magnifying-glass"></i><span class="nav-text">Buscar afiliado</span>
    </a>
    <div class="nav-section">Autorizaciones</div>
    <a href="{{ route('autorizaciones.nueva') }}" class="nav-item {{ request()->routeIs('autorizaciones.nueva*') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-plus"></i><span class="nav-text">Nueva autorización</span>
    </a>
    <a href="{{ route('autorizaciones.traslados') }}" class="nav-item {{ request()->routeIs('autorizaciones.traslados*') ? 'active' : '' }}">
        <i class="fa-solid fa-truck-medical"></i><span class="nav-text">Traslados</span>
    </a>
    <a href="{{ route('autorizaciones.internaciones') }}" class="nav-item {{ request()->routeIs('autorizaciones.internaciones*') ? 'active' : '' }}">
        <i class="fa-solid fa-bed"></i><span class="nav-text">Internaciones</span>
    </a>
    <a href="{{ route('autorizaciones.medicacion') }}" class="nav-item {{ request()->routeIs('autorizaciones.medicacion*') ? 'active' : '' }}">
        <i class="fa-solid fa-pills"></i><span class="nav-text">Medicación</span>
    </a>
    <a href="{{ route('autorizaciones.turnos') }}" class="nav-item {{ request()->routeIs('autorizaciones.turnos*') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-check"></i><span class="nav-text">Turnos</span>
    </a>
    <a href="{{ route('autorizaciones.patologias') }}" class="nav-item {{ request()->routeIs('autorizaciones.patologias*') ? 'active' : '' }}">
        <i class="fa-solid fa-notes-medical"></i><span class="nav-text">Patologías</span>
    </a>

@elseif($role === 'auditoria')
    <div class="nav-section">General</div>
    <a href="{{ route('auditoria.home') }}" class="nav-item {{ request()->routeIs('auditoria.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span class="nav-text">Inicio</span>
    </a>
    <div class="nav-section">Afiliados</div>
    <a href="{{ route('auditoria.afiliados') }}" class="nav-item {{ request()->routeIs('auditoria.afiliados*') ? 'active' : '' }}">
        <i class="fa-solid fa-magnifying-glass"></i><span class="nav-text">Buscar afiliado</span>
    </a>
    <div class="nav-section">Urgentes</div>
    <a href="{{ route('auditoria.urgentes') }}" class="nav-item {{ request()->routeIs('auditoria.urgentes*') ? 'active' : '' }}">
        <i class="fa-solid fa-triangle-exclamation"></i><span class="nav-text">Aut. urgentes</span>
    </a>
    <a href="{{ route('auditoria.urgentes.nueva') }}" class="nav-item {{ request()->routeIs('auditoria.urgentes.nueva') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-plus"></i><span class="nav-text">Nueva urgente</span>
    </a>

@elseif($role === 'saludmental')
    <div class="nav-section">General</div>
    <a href="{{ route('saludmental.home') }}" class="nav-item {{ request()->routeIs('saludmental.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span class="nav-text">Inicio</span>
    </a>
    <div class="nav-section">Afiliados</div>
    <a href="{{ route('saludmental.afiliados') }}" class="nav-item {{ request()->routeIs('saludmental.afiliados*') ? 'active' : '' }}">
        <i class="fa-solid fa-magnifying-glass"></i><span class="nav-text">Buscar afiliado</span>
    </a>
    <div class="nav-section">Gestión</div>
    <a href="{{ route('saludmental.autorizaciones') }}" class="nav-item {{ request()->routeIs('saludmental.autorizaciones*') ? 'active' : '' }}">
        <i class="fa-solid fa-brain"></i><span class="nav-text">Autorizaciones</span>
    </a>

@elseif($role === 'liquidaciones')
    <div class="nav-section">General</div>
    <a href="{{ route('liquidaciones.home') }}" class="nav-item {{ request()->routeIs('liquidaciones.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span class="nav-text">Inicio</span>
    </a>
    <div class="nav-section">Afiliados</div>
    <a href="{{ route('liquidaciones.afiliados') }}" class="nav-item {{ request()->routeIs('liquidaciones.afiliados*') ? 'active' : '' }}">
        <i class="fa-solid fa-magnifying-glass"></i><span class="nav-text">Buscar afiliado</span>
    </a>
    <div class="nav-section">Liquidaciones</div>
    <a href="{{ route('liquidaciones.autorizaciones') }}" class="nav-item {{ request()->routeIs('liquidaciones.autorizaciones*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-medical"></i><span class="nav-text">Autorizaciones</span>
    </a>
    <a href="{{ route('liquidaciones.traslados') }}" class="nav-item {{ request()->routeIs('liquidaciones.traslados*') ? 'active' : '' }}">
        <i class="fa-solid fa-truck-medical"></i><span class="nav-text">Traslados</span>
    </a>
    <a href="{{ route('liquidaciones.internaciones') }}" class="nav-item {{ request()->routeIs('liquidaciones.internaciones*') ? 'active' : '' }}">
        <i class="fa-solid fa-bed"></i><span class="nav-text">Internaciones</span>
    </a>
    <a href="{{ route('liquidaciones.medicacion') }}" class="nav-item {{ request()->routeIs('liquidaciones.medicacion*') ? 'active' : '' }}">
        <i class="fa-solid fa-pills"></i><span class="nav-text">Medicación</span>
    </a>
    <a href="{{ route('liquidaciones.padron') }}" class="nav-item {{ request()->routeIs('liquidaciones.padron*') ? 'active' : '' }}">
        <i class="fa-solid fa-id-card-clip"></i><span class="nav-text">Buscar en padrones</span>
    </a>

@elseif($role === 'recupero')
    <div class="nav-section">General</div>
    <a href="{{ route('recupero.home') }}" class="nav-item {{ request()->routeIs('recupero.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span class="nav-text">Inicio</span>
    </a>
    <div class="nav-section">Recupero</div>
    <a href="{{ route('recupero.internaciones') }}" class="nav-item {{ request()->routeIs('recupero.internaciones*') ? 'active' : '' }}">
        <i class="fa-solid fa-bed"></i><span class="nav-text">Internaciones</span>
    </a>
    <a href="{{ route('recupero.afiliados') }}" class="nav-item {{ request()->routeIs('recupero.afiliados*') ? 'active' : '' }}">
        <i class="fa-solid fa-magnifying-glass"></i><span class="nav-text">Buscar afiliado</span>
    </a>

@elseif($role === 'comun')
    <div class="nav-section">General</div>
    <a href="{{ route('comun.home') }}" class="nav-item {{ request()->routeIs('comun.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span class="nav-text">Inicio</span>
    </a>
    <div class="nav-section">Afiliados</div>
    <a href="{{ route('comun.afiliados.index') }}" class="nav-item {{ request()->routeIs('comun.afiliados*') ? 'active' : '' }}">
        <i class="fa-solid fa-magnifying-glass"></i><span class="nav-text">Buscar afiliado</span>
    </a>
    <a href="{{ route('comun.verificar') }}" class="nav-item {{ request()->routeIs('comun.verificar') ? 'active' : '' }}">
        <i class="fa-solid fa-id-card-clip"></i><span class="nav-text">Verificar padrón</span>
    </a>
@endif
@endif
