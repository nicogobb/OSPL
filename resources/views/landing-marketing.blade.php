<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>SaludAR — Sistema de gestión para obras sociales</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #274156;
            --secondary: #1c6e8c;
            --tertiary: #4fb0a5;
            --accent: #22a7c8;
            --light: #f0f6fa;
            --text: #1a2e3d;
            --muted: #64748b;
            --nav-h: 65px;
            --section-pad-y: 64px;
        }

        html { scroll-behavior: smooth; scroll-snap-type: y proximity; }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #fff;
            line-height: 1.6;
        }

        /* ─── NAV ─── */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e8eff5;
            padding: 14px 0;
        }
        /* Compensa el nav sticky al hacer scroll-snap a cada seccion */
        .hero, .section, .cta-section { scroll-margin-top: var(--nav-h); }
        .nav-inner {
            max-width: 1120px;
            margin: auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
            text-decoration: none;
        }
        .nav-logo-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .nav-links { display: flex; gap: 32px; align-items: center; list-style: none; }
        .nav-links a { color: var(--muted); text-decoration: none; font-size: .9rem; font-weight: 500; transition: color .2s; }
        .nav-links a:hover { color: var(--primary); }
        .btn-demo {
            background: var(--primary);
            color: #fff !important;
            padding: 9px 22px;
            border-radius: 8px;
            font-weight: 600;
            font-size: .88rem;
            text-decoration: none;
            transition: background .2s, transform .1s;
        }
        .btn-demo:hover { background: var(--secondary) !important; transform: translateY(-1px); }

        /* ─── HERO ─── */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, #1a4a68 50%, var(--secondary) 100%);
            padding: 48px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: calc(100vh - var(--nav-h));
            min-height: calc(100dvh - var(--nav-h));
            display: flex;
            align-items: center;
            justify-content: center;
            scroll-snap-align: start;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -20%;
            width: 60%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(255,255,255,.05) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-inner { max-width: 780px; margin: auto; position: relative; }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            color: rgba(255,255,255,.9);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 500;
            margin-bottom: 24px;
            letter-spacing: .3px;
        }
        .hero-badge i { font-size: .75rem; }
        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }
        .hero h1 span { color: var(--accent); }
        .hero p {
            font-size: 1.1rem;
            color: rgba(255,255,255,.8);
            max-width: 600px;
            margin: 0 auto 36px;
        }
        .hero-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn-primary-white {
            background: #fff;
            color: var(--primary);
            font-weight: 700;
            padding: 13px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-size: .95rem;
            transition: transform .15s, box-shadow .15s;
            box-shadow: 0 4px 16px rgba(0,0,0,.15);
        }
        .btn-primary-white:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.2); color: var(--primary); text-decoration: none; }
        .btn-outline-white {
            background: transparent;
            color: #fff;
            border: 1.5px solid rgba(255,255,255,.45);
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-size: .95rem;
            transition: background .2s, border-color .2s;
        }
        .btn-outline-white:hover { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.7); color: #fff; text-decoration: none; }

        /* stats strip */
        .stats-strip {
            background: #fff;
            border-bottom: 1px solid #e8eff5;
            padding: 28px 24px;
        }
        .stats-inner {
            max-width: 1120px;
            margin: auto;
            display: flex;
            justify-content: center;
            gap: 64px;
            flex-wrap: wrap;
        }
        .stat { text-align: center; }
        .stat-num { font-size: 1.8rem; font-weight: 800; color: var(--primary); line-height: 1; }
        .stat-label { font-size: .8rem; color: var(--muted); margin-top: 4px; font-weight: 500; }

        /* ─── SECTION WRAPPER ─── */
        /* Cada seccion ocupa como minimo una pantalla completa y centra su contenido
           verticalmente — si el contenido interno no entra en el alto disponible, son los
           grids internos (modulos/ventajas) los que scrollean horizontal, no la seccion. */
        .section {
            min-height: calc(100vh - var(--nav-h));
            min-height: calc(100dvh - var(--nav-h));
            padding: var(--section-pad-y) 24px;
            display: flex;
            align-items: center;
            scroll-snap-align: start;
        }
        .section-inner {
            max-width: 1120px;
            margin: auto;
            width: 100%;
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - var(--nav-h) - (var(--section-pad-y) * 2));
            max-height: calc(100dvh - var(--nav-h) - (var(--section-pad-y) * 2));
        }
        .section-alt { background: var(--light); }
        .section-header { text-align: center; margin-bottom: 28px; flex-shrink: 0; }
        .section-header h2 {
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
            margin-bottom: 12px;
        }
        .section-header p { color: var(--muted); font-size: 1rem; max-width: 520px; margin: auto; }

        /* ─── MÓDULOS GRID ─── */
        /* 3 filas fijas, tantas columnas como hagan falta — si no entran en el ancho
           disponible, la fila scrollea horizontal en vez de estirar la seccion. */
        .modules-grid {
            flex: 1;
            min-height: 0;
            display: grid;
            grid-auto-flow: column;
            grid-template-rows: repeat(3, minmax(165px, 1fr));
            grid-auto-columns: minmax(260px, 320px);
            gap: 20px;
            overflow-x: auto;
            overflow-y: hidden;
            padding-bottom: 12px;
            scrollbar-width: thin;
            scrollbar-color: var(--accent) transparent;
        }
        .modules-grid::-webkit-scrollbar { height: 8px; }
        .modules-grid::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 8px; }
        .modules-grid::-webkit-scrollbar-track { background: transparent; }
        .module-card {
            background: #fff;
            border: 1px solid #e2ecf3;
            border-radius: 14px;
            padding: clamp(16px, 3vh, 28px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }
        .module-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(27,65,86,.1);
            border-color: var(--accent);
        }
        .module-icon {
            width: 42px; height: 42px;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: clamp(8px, 2vh, 16px);
        }
        .module-icon i { color: #fff; font-size: 1.1rem; }
        .module-card h5 { font-size: 1rem; font-weight: 700; color: var(--primary); margin-bottom: 8px; flex-shrink: 0; }
        .module-card p {
            font-size: .875rem; color: var(--muted); line-height: 1.5;
            flex-shrink: 0;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        /* ─── VENTAJAS ─── */
        /* Misma idea que modulos-grid: filas fijas (2 columnas de base = 4 filas), scroll
           horizontal si el contenido no entra en el alto disponible. */
        .features-grid {
            flex: 1;
            min-height: 0;
            display: grid;
            grid-auto-flow: column;
            grid-template-rows: repeat(4, minmax(110px, 1fr));
            grid-auto-columns: minmax(300px, 360px);
            gap: 16px;
            overflow-x: auto;
            overflow-y: hidden;
            padding-bottom: 12px;
            scrollbar-width: thin;
            scrollbar-color: var(--accent) transparent;
        }
        .features-grid::-webkit-scrollbar { height: 8px; }
        .features-grid::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 8px; }
        .features-grid::-webkit-scrollbar-track { background: transparent; }
        .feature-card {
            background: #fff;
            border: 1px solid #e2ecf3;
            border-radius: 14px;
            padding: clamp(14px, 2.5vh, 28px);
            display: flex;
            gap: 16px;
            align-items: flex-start;
            overflow: hidden;
            transition: box-shadow .2s;
        }
        .feature-card:hover { box-shadow: 0 8px 24px rgba(27,65,86,.08); }
        .feature-icon {
            width: 42px; height: 42px; min-width: 42px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .feature-icon i { color: #fff; font-size: 1.1rem; }
        .feature-card > div { min-width: 0; }
        .feature-card h6 { font-size: .95rem; font-weight: 700; color: var(--primary); margin-bottom: 6px; }
        .feature-card p {
            font-size: .85rem; color: var(--muted); line-height: 1.5;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        /* ─── HOW IT WORKS ─── */
        .steps {
            flex: 1;
            min-height: 0;
            display: flex;
            align-items: center;
            gap: 0;
            position: relative;
            overflow-x: auto;
            overflow-y: hidden;
        }
        .steps::before {
            content: '';
            position: absolute;
            top: 28px;
            left: calc(16.66% + 28px);
            right: calc(16.66% + 28px);
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            z-index: 0;
        }
        .step { flex: 1 0 200px; text-align: center; padding: 0 16px; position: relative; z-index: 1; }
        .step-num {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            font-weight: 800;
            margin: 0 auto 20px;
            box-shadow: 0 4px 16px rgba(27,65,86,.3);
        }
        .step h6 { font-size: .95rem; font-weight: 700; color: var(--primary); margin-bottom: 8px; }
        .step p { font-size: .83rem; color: var(--muted); }

        @media (max-width: 768px) {
            .steps { flex-direction: column; gap: 32px; overflow: visible; }
            .steps::before { display: none; }
            .step-num { margin-bottom: 12px; }

            /* En mobile no forzamos pantalla completa ni scroll horizontal — el contenido
               fluye normal, que es lo que se espera al scrollear con el dedo. */
            html { scroll-snap-type: none; }
            .hero, .section, .cta-section { min-height: auto; scroll-margin-top: 0; }
            .section { padding: 56px 20px; }
            .section-inner { max-height: none; }
            .modules-grid, .features-grid {
                flex: none;
                display: grid;
                grid-auto-flow: row;
                grid-template-rows: none;
                grid-template-columns: 1fr;
                grid-auto-columns: unset;
                overflow-x: visible;
            }
            .module-card p, .feature-card p { -webkit-line-clamp: unset; }
        }

        /* Ventana ancha pero muy baja (ej. navegador anclado a media pantalla en un monitor
           panoramico) — el piso minimo de cada fila (minmax) no da abasto y en vez de recortar
           contenido, mismo fallback que mobile: scroll vertical normal. */
        @media (max-height: 700px) and (min-width: 769px) {
            html { scroll-snap-type: none; }
            .hero, .section, .cta-section { min-height: auto; scroll-margin-top: 0; }
            .section-inner { max-height: none; }
            .modules-grid, .features-grid {
                flex: none;
                overflow-x: visible;
            }
        }

        /* ─── CTA FINAL ─── */
        .cta-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 80px 24px;
            text-align: center;
            min-height: calc(100vh - var(--nav-h));
            min-height: calc(100dvh - var(--nav-h));
            display: flex;
            align-items: center;
            justify-content: center;
            scroll-snap-align: start;
        }
        .cta-section h2 {
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 14px;
            letter-spacing: -0.5px;
        }
        .cta-section p { color: rgba(255,255,255,.8); font-size: 1rem; margin-bottom: 32px; }

        /* ─── DEMO PÚBLICA ─── */
        .demo-card {
            background: #fff;
            border: 1px solid #e2ecf3;
            border-radius: 16px;
            padding: 32px;
            max-width: 460px;
            margin: 0 auto;
            box-shadow: 0 12px 32px rgba(27,65,86,.08);
        }
        .demo-card table { width: 100%; border-collapse: collapse; font-size: .88rem; }
        .demo-card th, .demo-card td { text-align: left; padding: 7px 4px; border-bottom: 1px solid #eef2f5; }
        .demo-card th { color: var(--muted); font-weight: 600; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; }
        .demo-card td code, .demo-password code { background: var(--light); padding: 2px 7px; border-radius: 5px; font-size: .85rem; color: var(--primary); }
        .demo-password {
            margin-top: 16px; padding: 12px 14px; background: var(--light); border-radius: 10px;
            display: flex; align-items: center; justify-content: space-between; font-size: .88rem; color: var(--text);
        }
        .demo-note { font-size: .78rem; color: var(--muted); margin-top: 14px; text-align: center; }

        /* ─── FOOTER ─── */
        footer {
            background: #0f1e28;
            color: rgba(255,255,255,.5);
            padding: 36px 24px;
            text-align: center;
            font-size: .83rem;
        }
        footer strong { color: rgba(255,255,255,.85); }

        @media (max-width: 600px) {
            .nav-links { display: none; }
            .stats-inner { gap: 32px; }
        }
    </style>
</head>
<body>

{{-- NAV --}}
<nav>
    <div class="nav-inner">
        <a href="#" class="nav-logo">
            <span class="nav-logo-icon">
                <svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true">
                    <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="var(--tertiary)" stroke-width="2.4" stroke-linecap="round"/>
                    <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="16" cy="24.5" r="2.2" fill="#ffffff"/>
                </svg>
            </span>
            <span>Salud<span style="color:var(--tertiary)">AR</span></span>
        </a>
        <ul class="nav-links">
            <li><a href="#modulos">Módulos</a></li>
            <li><a href="#como-funciona">Cómo funciona</a></li>
            <li><a href="#ventajas">Ventajas</a></li>
            <li><a href="#demo" class="btn-demo">Probar demo</a></li>
        </ul>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="hero-inner">
        <div class="hero-badge">
            <i class="fa-solid fa-circle-check"></i>
            Plataforma SaaS · Multi-tenant · En la nube
        </div>
        <h1>Gestión integral para<br><span>obras sociales</span></h1>
        <p>
            Digitalizá autorizaciones, traslados, auditoría, liquidaciones y afiliados en un solo sistema
            accesible desde cualquier lugar, sin instalaciones.
        </p>
    </div>
</section>

{{-- MÓDULOS --}}
<section class="section" id="modulos">
    <div class="section-inner">
        <div class="section-header">
            <h2>Todo lo que tu obra social necesita</h2>
            <p>Módulos especializados, integrados entre sí, con control de acceso por rol.</p>
        </div>
        <div class="modules-grid">
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-file-medical"></i></div>
                <h5>Autorizaciones médicas</h5>
                <p>Carga, seguimiento y resolución de órdenes con notificación automática por email al aprobar o rechazar.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                <h5>Auditoría</h5>
                <p>Gestión de autorizaciones urgentes con historial completo, archivos adjuntos y generación de PDF oficial.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-brain"></i></div>
                <h5>Salud Mental</h5>
                <p>Módulo especializado con evoluciones clínicas, historial por afiliado y seguimiento longitudinal.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-truck-medical"></i></div>
                <h5>Traslados</h5>
                <p>Solicitud y seguimiento de traslados con detalle de origen, destino, tipo de ambulancia y estado.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-calculator"></i></div>
                <h5>Liquidaciones</h5>
                <p>Consultas contables de autorizaciones, traslados, internaciones y medicación con filtros avanzados.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-rotate-left"></i></div>
                <h5>Recupero</h5>
                <p>Seguimiento de internaciones y recupero de gastos con historial completo por afiliado.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-users"></i></div>
                <h5>Gestión de afiliados</h5>
                <p>Padrón actualizable desde Excel mensual, estados ACTIVO/BAJA y búsqueda instantánea por nombre o DNI.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <h5>Padrón histórico</h5>
                <p>Verificá si un afiliado estuvo activo en cualquier período pasado, con historial completo desde el inicio del sistema.</p>
            </div>
            <div class="module-card">
                <div class="module-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <h5>Reportes y PDFs</h5>
                <p>Documentos oficiales con membrete y branding propio de cada obra social, listos para imprimir.</p>
            </div>
        </div>
    </div>
</section>

{{-- CÓMO FUNCIONA --}}
<section class="section section-alt" id="como-funciona">
    <div class="section-inner">
        <div class="section-header">
            <h2>En marcha en días, no en meses</h2>
            <p>Sin instalaciones complejas ni migraciones riesgosas. El proceso es simple.</p>
        </div>
        <div class="steps">
            <div class="step">
                <div class="step-num">1</div>
                <h6>Contacto inicial</h6>
                <p>Analizamos las necesidades de tu obra social y configuramos los módulos que vas a usar.</p>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <h6>Configuración y branding</h6>
                <p>Personalizamos colores, nombre y accesos. Importamos el padrón desde tu planilla actual.</p>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <h6>Capacitación</h6>
                <p>Entrenamos a tu equipo. Cada rol tiene acceso solo a lo que necesita.</p>
            </div>
            <div class="step">
                <div class="step-num">4</div>
                <h6>Producción</h6>
                <p>Tu subdominio propio, datos aislados, soporte continuo y actualizaciones incluidas.</p>
            </div>
        </div>
    </div>
</section>

{{-- VENTAJAS --}}
<section class="section" id="ventajas">
    <div class="section-inner">
        <div class="section-header">
            <h2>¿Por qué SaludAR?</h2>
            <p>Diseñado para el contexto de las obras sociales argentinas, con la flexibilidad de adaptarse a cada organización.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-cloud"></i></div>
                <div>
                    <h6>Sin instalaciones ni servidores propios</h6>
                    <p>Todo corre en AWS. Accedés desde el browser, sin depender de IT interno para actualizaciones o backups.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-lock"></i></div>
                <div>
                    <h6>Base de datos exclusiva por cliente</h6>
                    <p>Cada obra social tiene su propia DB aislada. Tus datos nunca se mezclan con los de otros clientes.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-palette"></i></div>
                <div>
                    <h6>Branding propio</h6>
                    <p>Colores corporativos, nombre de la obra social y subdominio exclusivo. Tus usuarios ven tu identidad.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-user-shield"></i></div>
                <div>
                    <h6>Control de acceso por rol</h6>
                    <p>Cada operador ve solo lo que le corresponde. Admin, auditoría, autorizaciones, liquidaciones y más.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                <div>
                    <h6>Notificaciones automáticas</h6>
                    <p>Emails al aprobar o rechazar autorizaciones, con routing configurable por destino o delegación.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-file-excel"></i></div>
                <div>
                    <h6>Sincronización mensual de padrón</h6>
                    <p>Subís el Excel del mes y el sistema detecta altas, modificaciones y candidatos a baja automáticamente.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-puzzle-piece"></i></div>
                <div>
                    <h6>100% a medida</h6>
                    <p>¿Te falta un módulo o un reporte puntual? Se desarrolla — el sistema se adapta a cómo trabaja tu obra social.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                <div>
                    <h6>Convenios entre obras sociales</h6>
                    <p>Si tenés convenio con otra obra social que también use SaludAR, derivá autorizaciones entre ustedes con un clic.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- DEMO PÚBLICA --}}
<section class="section section-alt" id="demo">
    <div class="section-inner">
        <div class="section-header">
            <h2>Probá la demo, sin pedir permiso</h2>
            <p>Un tenant público con datos 100% ficticios para que explores el sistema por tu cuenta, con cualquiera de los roles.</p>
        </div>
        <div class="demo-card">
            <table>
                <thead><tr><th>Rol</th><th>Usuario</th></tr></thead>
                <tbody>
                    <tr><td>Admin</td><td><code>admin</code></td></tr>
                    <tr><td>Autorizaciones</td><td><code>autorizaciones</code></td></tr>
                    <tr><td>Auditoría</td><td><code>auditoria</code></td></tr>
                    <tr><td>Liquidaciones</td><td><code>liquidaciones</code></td></tr>
                </tbody>
            </table>
            <div class="demo-password">
                <span>Contraseña para todos</span>
                <code>Demo2026!</code>
            </div>
            <a href="https://test.saludar.com.ar/" target="_blank" rel="noopener" class="btn-demo" style="display:block;text-align:center;margin-top:20px;padding:12px;">
                Entrar a la demo <i class="fa-solid fa-arrow-right" style="margin-left:6px"></i>
            </a>
            <p class="demo-note">Datos ficticios, sin información real de ninguna obra social. Se reinicia todos los días.</p>
        </div>
    </div>
</section>

{{-- CTA FINAL --}}
<section class="cta-section">
    <div style="max-width:680px;margin:auto;">
        <h2>¿Tu obra social todavía gestiona en papel o en planillas?</h2>
        <p>Modernizate con SaludAR. Probá la demo libre cuando quieras, o escribinos y te mostramos cómo funciona con los datos reales de tu obra social.</p>
        <a href="mailto:contacto@saludar.com.ar" class="btn-primary-white" style="display:inline-block;font-size:1rem;padding:14px 36px;">
            <i class="fa-solid fa-paper-plane" style="margin-right:8px"></i>Escribinos
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <p><strong>Salud<span style="color:var(--tertiary)">AR</span></strong> — Plataforma SaaS para obras sociales</p>
    <p style="margin-top:6px">contacto@saludar.com.ar</p>
</footer>

</body>
</html>
