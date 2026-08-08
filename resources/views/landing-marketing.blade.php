<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>SaludAR — Sistema de gestión para obras sociales</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #274156;
            --secondary: #1c6e8c;
            --tertiary: #4fb0a5;
            --accent: #22a7c8;
            --light: #f0f6fa;
            --surface: #f8fafc;
            --text: #14232e;
            --muted: #64748b;
            --border: #e6edf3;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #fff;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }
        img, svg { display: block; max-width: 100%; }

        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s cubic-bezier(.2,.7,.3,1), transform .7s cubic-bezier(.2,.7,.3,1); }
        .reveal.is-visible { opacity: 1; transform: none; }
        .reveal-delay-1 { transition-delay: .08s; }
        .reveal-delay-2 { transition-delay: .16s; }
        .reveal-delay-3 { transition-delay: .24s; }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
        }

        /* ─── NAV ─── */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.78);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
        }
        .nav-inner {
            max-width: 1180px;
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
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
            text-decoration: none;
        }
        .nav-logo-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .nav-links { display: flex; gap: 30px; align-items: center; list-style: none; }
        .nav-links a { color: var(--muted); text-decoration: none; font-size: .9rem; font-weight: 500; transition: color .2s; position: relative; }
        .nav-links a:hover { color: var(--primary); }
        .nav-links a:not(.btn-demo).active { color: var(--primary); }
        .nav-links a:not(.btn-demo).active::after {
            content: '';
            position: absolute;
            left: 0; right: 0; bottom: -8px;
            height: 2px;
            background: var(--accent);
            border-radius: 2px;
        }
        .btn-demo {
            background: var(--primary);
            color: #fff !important;
            padding: 9px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: .87rem;
            text-decoration: none;
            transition: background .2s, transform .15s;
        }
        .btn-demo:hover { background: var(--secondary) !important; transform: translateY(-1px); }

        /* ─── HERO ─── */
        .hero {
            position: relative;
            background: radial-gradient(120% 100% at 15% 0%, #1e3a4f 0%, var(--primary) 45%, #14232e 100%);
            padding: 48px 24px 56px;
            min-height: calc(100vh - 65px);
            min-height: calc(100dvh - 65px);
            display: flex;
            align-items: center;
            text-align: center;
            overflow: hidden;
        }
        .hero-inner { width: 100%; }
        .hero-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 48px 48px;
            -webkit-mask-image: radial-gradient(ellipse 80% 60% at 50% 20%, #000 40%, transparent 100%);
            mask-image: radial-gradient(ellipse 80% 60% at 50% 20%, #000 40%, transparent 100%);
        }
        .hero-glow {
            position: absolute;
            width: 640px; height: 640px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(34,167,200,.35) 0%, transparent 70%);
            top: -220px; right: -120px;
            filter: blur(20px);
            pointer-events: none;
        }
        .hero-glow-2 {
            position: absolute;
            width: 460px; height: 460px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(79,176,165,.28) 0%, transparent 70%);
            bottom: -200px; left: -100px;
            filter: blur(20px);
            pointer-events: none;
        }
        .hero-inner { max-width: 800px; margin: auto; position: relative; z-index: 1; }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.16);
            color: rgba(255,255,255,.9);
            padding: 7px 16px;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 500;
            margin-bottom: 28px;
            letter-spacing: .3px;
        }
        .hero-badge i { font-size: .7rem; color: var(--tertiary); }
        .hero h1 {
            font-size: clamp(2.4rem, 5.5vw, 4rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.08;
            letter-spacing: -1.5px;
            margin-bottom: 22px;
        }
        .hero h1 .accent {
            background: linear-gradient(100deg, var(--tertiary) 10%, var(--accent) 60%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero p {
            font-size: 1.15rem;
            color: rgba(255,255,255,.72);
            max-width: 580px;
            margin: 0 auto 40px;
        }
        .hero-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: 64px; }
        .btn-primary-white {
            background: #fff;
            color: var(--primary);
            font-weight: 700;
            padding: 14px 30px;
            border-radius: 11px;
            text-decoration: none;
            font-size: .95rem;
            transition: transform .18s, box-shadow .18s;
            box-shadow: 0 8px 24px rgba(0,0,0,.2);
        }
        .btn-primary-white:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,.28); color: var(--primary); text-decoration: none; }
        .btn-outline-white {
            background: rgba(255,255,255,.06);
            color: #fff;
            border: 1.5px solid rgba(255,255,255,.25);
            font-weight: 600;
            padding: 13px 28px;
            border-radius: 11px;
            text-decoration: none;
            font-size: .95rem;
            transition: background .2s, border-color .2s;
        }
        .btn-outline-white:hover { background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.4); color: #fff; text-decoration: none; }

        /* stats strip dentro del hero */
        .hero-stats {
            max-width: 780px;
            margin: auto;
            display: flex;
            justify-content: center;
            gap: 48px;
            flex-wrap: wrap;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,.12);
            position: relative;
            z-index: 1;
        }
        .stat { text-align: center; }
        .stat-num { font-size: 1.6rem; font-weight: 800; color: #fff; line-height: 1; }
        .stat-label { font-size: .78rem; color: rgba(255,255,255,.55); margin-top: 6px; font-weight: 500; }

        /* ─── SECTION WRAPPER ─── */
        .section { padding: 120px 24px; }
        .section-vh {
            min-height: calc(100vh - 65px);
            min-height: calc(100dvh - 65px);
            display: flex;
            align-items: center;
            padding: 90px 24px;
            /* el nav es sticky y tapa los primeros ~65px: sin esto, el link del
               header salta al tope de la sección (detrás del nav) y sobra ese
               mismo alto abajo, mostrando un pedazo de la sección siguiente */
            scroll-margin-top: 65px;
        }
        .section-vh .section-inner { width: 100%; }
        .section-inner { max-width: 1180px; margin: auto; }
        .section-alt { background: var(--surface); }
        .section-eyebrow {
            display: inline-block;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 14px;
        }
        .section-header { max-width: 620px; margin-bottom: 64px; }
        .section-header.center { margin-left: auto; margin-right: auto; text-align: center; }
        .section-header h2 {
            font-size: clamp(1.8rem, 3.4vw, 2.6rem);
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.8px;
            line-height: 1.15;
            margin-bottom: 14px;
        }
        .section-header p { color: var(--muted); font-size: 1.05rem; }

        /* ─── BENTO: MÓDULOS ─── */
        .bento {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: minmax(172px, auto);
            align-items: stretch;
            gap: 18px;
        }
        .bento-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            position: relative;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .bento-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 40px rgba(20,35,46,.1);
            border-color: var(--accent);
        }
        .bento-card.featured {
            grid-column: span 2;
            grid-row: span 2;
            background: linear-gradient(155deg, var(--primary) 0%, #1a4a68 55%, var(--secondary) 100%);
            color: #fff;
            justify-content: space-between;
            /* el contenido puede tener 3+ renglones según el idioma/ancho; con overflow:hidden
               acá, CSS Grid deja de considerar la altura real del contenido al calcular el
               alto de la fila "auto" y termina recortando el texto. Por eso el fondo decorativo
               se aísla en .bento-bg (que sí clipea) y esta tarjeta queda con overflow visible. */
            overflow: visible;
        }
        .bento-bg {
            position: absolute; inset: 0;
            border-radius: inherit;
            overflow: hidden;
            z-index: 0;
        }
        .bento-bg::before {
            content: '';
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
            background-size: 32px 32px;
            -webkit-mask-image: radial-gradient(ellipse 100% 80% at 100% 0%, #000 0%, transparent 70%);
            mask-image: radial-gradient(ellipse 100% 80% at 100% 0%, #000 0%, transparent 70%);
        }
        .bento-watermark {
            position: absolute;
            font-size: 11rem;
            right: -14px;
            bottom: -26px;
            color: rgba(255,255,255,.06);
            line-height: 1;
            pointer-events: none;
        }
        .bento-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            background: var(--light);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            position: relative; z-index: 1;
        }
        .bento-card.featured .bento-icon { background: rgba(255,255,255,.14); backdrop-filter: blur(6px); }
        .bento-icon i { color: var(--secondary); font-size: 1.15rem; }
        .bento-card.featured .bento-icon i { color: #fff; font-size: 1.5rem; }
        .bento-card h5 { font-size: 1rem; font-weight: 700; color: var(--primary); margin: 16px 0 6px; position: relative; z-index: 1; }
        .bento-card.featured h5 { color: #fff; font-size: 1.35rem; margin-top: 0; letter-spacing: -.3px; }
        .bento-card p { font-size: .85rem; color: var(--muted); line-height: 1.55; position: relative; z-index: 1; }
        .bento-card.featured p { color: rgba(255,255,255,.78); font-size: .95rem; max-width: 320px; position: relative; z-index: 1; }
        .bento-card.featured .bento-top { display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 1; }
        .bento-tag {
            font-size: .7rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase;
            background: rgba(255,255,255,.14); color: #fff; padding: 5px 12px; border-radius: 20px;
            position: relative; z-index: 1;
        }

        @media (max-width: 980px) {
            .bento { grid-template-columns: repeat(2, 1fr); grid-auto-rows: minmax(160px, auto); }
            .bento-card.featured { grid-column: span 2; grid-row: span 1; min-height: 220px; }
        }
        @media (max-width: 560px) {
            .bento { grid-template-columns: 1fr; grid-auto-rows: auto; }
            .bento-card, .bento-card.featured { grid-column: span 1 !important; grid-row: auto !important; min-height: 0; }
        }

        /* ─── HOW IT WORKS ─── */
        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
        }
        .step {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px 22px;
            position: relative;
        }
        .step-num {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.05rem;
            font-weight: 800;
            margin-bottom: 18px;
        }
        .step h6 { font-size: .98rem; font-weight: 700; color: var(--primary); margin-bottom: 8px; }
        .step p { font-size: .85rem; color: var(--muted); line-height: 1.55; }

        @media (max-width: 900px) {
            .steps { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .steps { grid-template-columns: 1fr; }
        }

        /* ─── VENTAJAS ─── */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .feature-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }
        .feature-card:hover { transform: translateY(-3px); box-shadow: 0 14px 32px rgba(20,35,46,.08); border-color: var(--accent); }
        .feature-icon {
            width: 42px; height: 42px;
            background: var(--light);
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }
        .feature-icon i { color: var(--secondary); font-size: 1.05rem; }
        .feature-card h6 { font-size: .98rem; font-weight: 700; color: var(--primary); margin-bottom: 8px; }
        .feature-card p { font-size: .87rem; color: var(--muted); line-height: 1.6; }

        @media (max-width: 900px) { .features-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .features-grid { grid-template-columns: 1fr; } }

        /* ─── DEMO PÚBLICA ─── */
        .demo-wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; }
        @media (max-width: 860px) { .demo-wrap { grid-template-columns: 1fr; gap: 40px; } }
        .demo-copy h2 { font-size: clamp(1.8rem, 3.4vw, 2.6rem); font-weight: 800; color: #fff; letter-spacing: -.8px; line-height: 1.15; margin-bottom: 16px; }
        .demo-copy p { color: rgba(255,255,255,.7); font-size: 1.05rem; margin-bottom: 28px; }
        .demo-copy-list { display: flex; flex-direction: column; gap: 12px; }
        .demo-copy-list div { display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,.85); font-size: .92rem; }
        .demo-copy-list i { color: var(--tertiary); }
        .demo-card {
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 24px 60px rgba(0,0,0,.35);
        }
        .demo-card table { width: 100%; border-collapse: collapse; font-size: .87rem; }
        .demo-card th, .demo-card td { text-align: left; padding: 9px 4px; border-bottom: 1px solid var(--border); }
        .demo-card th { color: var(--muted); font-weight: 600; font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; }
        .demo-card td code, .demo-password code { background: var(--light); padding: 3px 8px; border-radius: 6px; font-size: .84rem; color: var(--primary); }
        .demo-password {
            margin-top: 18px; padding: 13px 15px; background: var(--light); border-radius: 11px;
            display: flex; align-items: center; justify-content: space-between; font-size: .87rem; color: var(--text);
        }
        .demo-note { font-size: .78rem; color: var(--muted); margin-top: 16px; text-align: center; }

        /* ─── CTA FINAL ─── */
        .cta-section {
            background: radial-gradient(120% 140% at 50% 0%, #1e3a4f 0%, var(--primary) 45%, #14232e 100%);
            padding: 110px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-section h2 {
            font-size: clamp(1.7rem, 3.4vw, 2.4rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 16px;
            letter-spacing: -0.7px;
        }
        .cta-section p { color: rgba(255,255,255,.7); font-size: 1.05rem; margin-bottom: 36px; }

        /* ─── FOOTER ─── */
        footer {
            background: #0f1e28;
            color: rgba(255,255,255,.45);
            padding: 40px 24px;
            font-size: .83rem;
        }
        .footer-inner { max-width: 1180px; margin: auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
        footer strong { color: rgba(255,255,255,.85); }

        @media (max-width: 600px) {
            .nav-links li:not(:last-child) { display: none; }
            .hero { padding: 96px 20px 72px; }
            .hero-stats { gap: 28px; }
            .section { padding: 80px 20px; }
            .footer-inner { flex-direction: column; text-align: center; }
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
    <div class="hero-grid"></div>
    <div class="hero-glow"></div>
    <div class="hero-glow-2"></div>
    <div class="hero-inner">
        <div class="hero-badge">
            <i class="fa-solid fa-circle-check"></i>
            Plataforma SaaS · Multi-tenant · En la nube
        </div>
        <h1>Gestión integral para<br><span class="accent">obras sociales</span></h1>
        <p>
            Digitalizá autorizaciones, traslados, auditoría, liquidaciones y afiliados en un solo sistema
            accesible desde cualquier lugar, sin instalaciones.
        </p>
        <div class="hero-actions">
            <a href="#demo" class="btn-primary-white">
                Probar demo <i class="fa-solid fa-arrow-right" style="margin-left:6px"></i>
            </a>
            <a href="#modulos" class="btn-outline-white">Ver módulos</a>
        </div>
        <div class="hero-stats">
            <div class="stat"><div class="stat-num">7</div><div class="stat-label">Módulos integrados</div></div>
            <div class="stat"><div class="stat-num">100%</div><div class="stat-label">En la nube</div></div>
            <div class="stat"><div class="stat-num">1</div><div class="stat-label">DB aislada por cliente</div></div>
            <div class="stat"><div class="stat-num">24/7</div><div class="stat-label">Disponibilidad</div></div>
        </div>
    </div>
</section>

{{-- MÓDULOS (bento) --}}
<section class="section section-vh" id="modulos">
    <div class="section-inner">
        <div class="section-header center reveal">
            <div class="section-eyebrow">Módulos</div>
            <h2>Todo lo que tu obra social necesita</h2>
            <p>Módulos especializados, integrados entre sí, con control de acceso por rol.</p>
        </div>
        <div class="bento">
            <div class="bento-card featured reveal">
                <div class="bento-bg"><i class="fa-solid fa-file-medical bento-watermark"></i></div>
                <div class="bento-top">
                    <div class="bento-icon"><i class="fa-solid fa-file-medical"></i></div>
                    <span class="bento-tag">Módulo principal</span>
                </div>
                <div>
                    <h5>Autorizaciones médicas</h5>
                    <p>Carga, seguimiento y resolución de órdenes con notificación automática por email al aprobar o rechazar.</p>
                </div>
            </div>
            <div class="bento-card reveal">
                <div class="bento-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                <h5>Auditoría</h5>
                <p>Autorizaciones urgentes con historial, adjuntos y PDF oficial.</p>
            </div>
            <div class="bento-card reveal reveal-delay-1">
                <div class="bento-icon"><i class="fa-solid fa-brain"></i></div>
                <h5>Salud Mental</h5>
                <p>Evoluciones clínicas y seguimiento longitudinal por afiliado.</p>
            </div>
            <div class="bento-card reveal reveal-delay-1">
                <div class="bento-icon"><i class="fa-solid fa-truck-medical"></i></div>
                <h5>Traslados</h5>
                <p>Origen, destino, tipo de ambulancia y estado en tiempo real.</p>
            </div>
            <div class="bento-card reveal reveal-delay-2">
                <div class="bento-icon"><i class="fa-solid fa-calculator"></i></div>
                <h5>Liquidaciones</h5>
                <p>Consultas contables con filtros avanzados por prestador y fecha.</p>
            </div>
            <div class="bento-card reveal reveal-delay-2">
                <div class="bento-icon"><i class="fa-solid fa-rotate-left"></i></div>
                <h5>Recupero</h5>
                <p>Internaciones y recupero de gastos, historial por afiliado.</p>
            </div>
            <div class="bento-card reveal reveal-delay-3">
                <div class="bento-icon"><i class="fa-solid fa-users"></i></div>
                <h5>Gestión de afiliados</h5>
                <p>Padrón desde Excel mensual, estados ACTIVO/BAJA automáticos.</p>
            </div>
            <div class="bento-card reveal reveal-delay-3">
                <div class="bento-icon"><i class="fa-solid fa-book-medical"></i></div>
                <h5>Padrón histórico</h5>
                <p>Verificá si un afiliado estuvo activo en cualquier período pasado.</p>
            </div>
            <div class="bento-card reveal reveal-delay-3">
                <div class="bento-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <h5>Reportes y PDFs</h5>
                <p>Documentos oficiales con membrete y branding propio, listos para imprimir.</p>
            </div>
        </div>
    </div>
</section>

{{-- CÓMO FUNCIONA --}}
<section class="section section-alt section-vh" id="como-funciona">
    <div class="section-inner">
        <div class="section-header center reveal">
            <div class="section-eyebrow">Implementación</div>
            <h2>En marcha en días, no en meses</h2>
            <p>Sin instalaciones complejas ni migraciones riesgosas. El proceso es simple.</p>
        </div>
        <div class="steps">
            <div class="step reveal">
                <div class="step-num">1</div>
                <h6>Contacto inicial</h6>
                <p>Analizamos las necesidades de tu obra social y configuramos los módulos que vas a usar.</p>
            </div>
            <div class="step reveal reveal-delay-1">
                <div class="step-num">2</div>
                <h6>Configuración y branding</h6>
                <p>Personalizamos colores, nombre y accesos. Importamos el padrón desde tu planilla actual.</p>
            </div>
            <div class="step reveal reveal-delay-2">
                <div class="step-num">3</div>
                <h6>Capacitación</h6>
                <p>Entrenamos a tu equipo. Cada rol tiene acceso solo a lo que necesita.</p>
            </div>
            <div class="step reveal reveal-delay-3">
                <div class="step-num">4</div>
                <h6>Producción</h6>
                <p>Tu subdominio propio, datos aislados, soporte continuo y actualizaciones incluidas.</p>
            </div>
        </div>
    </div>
</section>

{{-- VENTAJAS --}}
<section class="section section-vh" id="ventajas">
    <div class="section-inner">
        <div class="section-header center reveal">
            <div class="section-eyebrow">Ventajas</div>
            <h2>¿Por qué SaludAR?</h2>
            <p>Diseñado para el contexto de las obras sociales argentinas, con la flexibilidad de adaptarse a cada organización.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon"><i class="fa-solid fa-cloud"></i></div>
                <h6>Sin instalaciones ni servidores propios</h6>
                <p>Todo corre en AWS. Accedés desde el browser, sin depender de IT interno.</p>
            </div>
            <div class="feature-card reveal reveal-delay-1">
                <div class="feature-icon"><i class="fa-solid fa-lock"></i></div>
                <h6>Base de datos exclusiva por cliente</h6>
                <p>Cada obra social tiene su propia DB aislada. Tus datos nunca se mezclan.</p>
            </div>
            <div class="feature-card reveal reveal-delay-2">
                <div class="feature-icon"><i class="fa-solid fa-palette"></i></div>
                <h6>Branding propio</h6>
                <p>Colores, nombre y subdominio exclusivo. Tus usuarios ven tu identidad.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon"><i class="fa-solid fa-user-shield"></i></div>
                <h6>Control de acceso por rol</h6>
                <p>Cada operador ve solo lo que le corresponde: admin, auditoría, liquidaciones y más.</p>
            </div>
            <div class="feature-card reveal reveal-delay-1">
                <div class="feature-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                <h6>Notificaciones automáticas</h6>
                <p>Emails al aprobar o rechazar, con routing configurable por destino.</p>
            </div>
            <div class="feature-card reveal reveal-delay-2">
                <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                <h6>Convenios entre obras sociales</h6>
                <p>Si tenés convenio con otra obra social en SaludAR, derivá autorizaciones con un clic.</p>
            </div>
        </div>
    </div>
</section>

{{-- DEMO PÚBLICA --}}
<section class="cta-section section-vh" id="demo">
    <div class="hero-grid"></div>
    <div class="section-inner" style="position:relative">
        <div class="demo-wrap">
            <div class="demo-copy reveal">
                <div class="section-eyebrow">Demo pública</div>
                <h2>Probá la demo,<br>sin pedir permiso</h2>
                <p>Un tenant público con datos 100% ficticios para que explores el sistema por tu cuenta, con cualquiera de los roles.</p>
                <div class="demo-copy-list">
                    <div><i class="fa-solid fa-check"></i> Acceso inmediato, sin registro</div>
                    <div><i class="fa-solid fa-check"></i> Datos ficticios, se reinicia todos los días</div>
                    <div><i class="fa-solid fa-check"></i> Probá los 4 roles principales</div>
                </div>
            </div>
            <div class="demo-card reveal reveal-delay-1">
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
                <a href="https://test.saludar.com.ar/" target="_blank" rel="noopener" class="btn-demo" style="display:block;text-align:center;margin-top:20px;padding:13px;font-size:.95rem;">
                    Entrar a la demo <i class="fa-solid fa-arrow-right" style="margin-left:6px"></i>
                </a>
                <p class="demo-note">Sin información real de ninguna obra social.</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA FINAL --}}
<section class="cta-section section-vh">
    <div style="max-width:680px;margin:auto;position:relative">
        <h2 class="reveal">¿Tu obra social todavía gestiona en papel o en planillas?</h2>
        <p class="reveal reveal-delay-1">Modernizate con SaludAR. Probá la demo libre cuando quieras, o escribinos y te mostramos cómo funciona con los datos reales de tu obra social.</p>
        <a href="mailto:contacto@saludar.com.ar" class="btn-primary-white reveal reveal-delay-2" style="display:inline-block;font-size:1rem;padding:15px 38px;">
            <i class="fa-solid fa-paper-plane" style="margin-right:8px"></i>Escribinos
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="footer-inner">
        <p><strong>Salud<span style="color:var(--tertiary)">AR</span></strong> — Plataforma SaaS para obras sociales</p>
        <p>contacto@saludar.com.ar</p>
    </div>
</footer>

<script>
    (function () {
        var els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window) || !els.length) {
            els.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { io.observe(el); });
    })();

    (function () {
        var links = document.querySelectorAll('.nav-links a[href^="#"]');
        if (!links.length || !('IntersectionObserver' in window)) return;
        var linkByHash = {};
        var sections = [];
        links.forEach(function (a) {
            var hash = a.getAttribute('href');
            linkByHash[hash] = a;
            var section = document.querySelector(hash);
            if (section) sections.push(section);
        });
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var hash = '#' + entry.target.id;
                links.forEach(function (a) { a.classList.remove('active'); });
                if (linkByHash[hash]) linkByHash[hash].classList.add('active');
            });
        }, { rootMargin: '-45% 0px -45% 0px', threshold: 0 });
        sections.forEach(function (s) { spy.observe(s); });
    })();
</script>

</body>
</html>
