<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#274156">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="canonical" href="https://saludar.com.ar/">
    <title>SaludAR — Gestión digital para obras sociales y mutuales</title>
    <meta name="description" content="SaludAR digitaliza afiliados, autorizaciones, auditoría y liquidaciones de tu obra social o mutual en un solo sistema, sin instalar nada. Probá la demo gratis.">

    {{-- Open Graph / Twitter Card — mismo texto que el <title>/description de arriba, para que el
    preview del link en WhatsApp/LinkedIn (el que se manda en el mail a prospectos) y el resultado
    de Google digan lo mismo. og:image reusa el hero (1200x800, ya publicado en /img). --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://saludar.com.ar/">
    <meta property="og:site_name" content="SaludAR">
    <meta property="og:locale" content="es_AR">
    <meta property="og:title" content="SaludAR — Gestión digital para obras sociales y mutuales">
    <meta property="og:description" content="Digitalizá afiliados, autorizaciones, auditoría y liquidaciones de tu obra social o mutual en una sola plataforma, sin instalar nada.">
    <meta property="og:image" content="https://saludar.com.ar/img/hero-connectivity.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="800">
    <meta property="og:image:alt" content="SaludAR — plataforma de gestión para obras sociales y mutuales">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SaludAR — Gestión digital para obras sociales y mutuales">
    <meta name="twitter:description" content="Digitalizá afiliados, autorizaciones, auditoría y liquidaciones de tu obra social o mutual en una sola plataforma, sin instalar nada.">
    <meta name="twitter:image" content="https://saludar.com.ar/img/hero-connectivity.jpg">

    {{-- JSON-LD: solo datos verificables/visibles en la página (nombre, descripción, logo) — sin
    rating ni pricing inventados, todavía no hay reviews reales ni precios publicados (ver
    CLAUDE.md, sección "Pricing"). Agregar esos campos con datos falsos arriesga una acción manual
    de Google contra rich results, no vale la pena. --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "SaludAR",
        "url": "https://saludar.com.ar/",
        "logo": "https://saludar.com.ar/images/logo-mail.png",
        "description": "Plataforma de gestión digital para obras sociales y mutuales en Argentina: afiliados, autorizaciones, auditoría, salud mental, liquidaciones y recupero.",
        "areaServed": "AR",
        "email": "contacto@saludar.com.ar"
    }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --radius: 0.9rem;
            --background: oklch(0.985 0.005 245);
            --foreground: oklch(0.145 0.045 265);
            --card: oklch(1 0 0);
            --primary: oklch(0.35 0.13 245);
            --primary-foreground: oklch(0.99 0.005 245);
            --secondary: oklch(0.96 0.01 245);
            --muted: oklch(0.94 0.01 245);
            --muted-foreground: oklch(0.45 0.04 250);
            --accent: oklch(0.55 0.12 195);
            --accent-foreground: oklch(0.99 0.005 245);
            --border: oklch(0.88 0.015 250);
            --navy: oklch(0.16 0.06 255);
            --navy-foreground: oklch(0.99 0.005 245);
            --surface: oklch(0.98 0.005 245);
            --danger: oklch(0.577 0.245 27.325);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            color: var(--foreground);
            background: var(--background);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6 { font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif; }
        a { color: inherit; }
        img, svg { display: block; max-width: 100%; }

        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .reveal { opacity: 0; transform: translateY(20px); transition: opacity .6s cubic-bezier(.2,.7,.3,1), transform .6s cubic-bezier(.2,.7,.3,1); }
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
            background: color-mix(in oklab, var(--background) 80%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }
        .nav-inner {
            max-width: 1200px;
            margin: auto;
            padding: 0 24px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-logo-icon {
            width: 32px; height: 32px;
            border-radius: 9px;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .nav-logo-icon svg { width: 30px; height: 30px; }
        .nav-logo span { font-size: 1.3rem; font-weight: 700; color: var(--foreground); letter-spacing: -.4px; }
        .nav-links { display: flex; gap: 28px; align-items: center; list-style: none; }
        .nav-links a { color: var(--muted-foreground); text-decoration: none; font-size: .9rem; font-weight: 500; transition: color .2s; position: relative; }
        .nav-links a:hover { color: var(--foreground); }
        .nav-links a:not(.btn-pill-solid).active { color: var(--foreground); }
        .nav-links a:not(.btn-pill-solid).active::after {
            content: '';
            position: absolute;
            left: 0; right: 0; bottom: -24px;
            height: 2px;
            background: var(--accent);
            border-radius: 2px;
        }

        /* ─── BOTONES ─── */
        .btn-pill-solid, .btn-pill-outline, .btn-pill-ghost {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            border-radius: 999px;
            font-weight: 500;
            text-decoration: none;
            font-size: .9rem;
            padding: 11px 22px;
            transition: all .2s;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .btn-pill-solid { background: var(--primary); color: var(--primary-foreground) !important; }
        .btn-pill-solid:hover { background: color-mix(in oklab, var(--primary) 90%, black); color: var(--primary-foreground); text-decoration: none; }
        .btn-pill-outline { background: var(--card); color: var(--foreground) !important; border-color: var(--border); }
        .btn-pill-outline:hover { background: var(--secondary); color: var(--foreground); text-decoration: none; }
        .btn-pill-ghost { background: transparent; color: var(--foreground) !important; border-color: var(--border); }
        .btn-lg { padding: 14px 28px; font-size: .97rem; }

        /* ─── HERO ─── */
        .hero { position: relative; overflow: hidden; background: var(--surface); padding: 64px 24px 80px; }
        .hero-blob-1, .hero-blob-2 { position: absolute; border-radius: 50%; filter: blur(50px); pointer-events: none; z-index: 0; }
        .hero-blob-1 { width: 480px; height: 480px; top: -160px; right: -140px; background: color-mix(in oklab, var(--primary) 10%, transparent); }
        .hero-blob-2 { width: 380px; height: 380px; bottom: -160px; left: -100px; background: color-mix(in oklab, var(--accent) 10%, transparent); }
        .hero-inner { max-width: 1200px; margin: auto; position: relative; z-index: 1; }
        .hero-grid { display: grid; gap: 56px; align-items: center; grid-template-columns: 1fr; }
        @media (min-width: 1024px) { .hero-grid { grid-template-columns: 1fr 1fr; gap: 64px; } }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            border: 1px solid var(--border); background: var(--card);
            border-radius: 999px; padding: 7px 14px;
            font-size: .78rem; font-weight: 500; color: var(--muted-foreground);
            box-shadow: 0 1px 3px color-mix(in oklab, var(--foreground) 5%, transparent);
        }
        .hero-badge .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--accent); flex-shrink: 0; }
        .hero-copy h1 {
            margin-top: 22px;
            font-size: clamp(2.2rem, 4.6vw, 3.6rem);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -1.2px;
            color: var(--foreground);
        }
        .hero-copy p.lede {
            margin-top: 22px;
            font-size: 1.15rem;
            line-height: 1.6;
            color: var(--muted-foreground);
            max-width: 540px;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 30px; }
        .hero-trust { margin-top: 22px; font-size: .85rem; color: var(--muted-foreground); }
        .hero-visual { position: relative; }
        .hero-visual-frame {
            border-radius: 1.75rem;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 30px 60px -20px color-mix(in oklab, var(--primary) 25%, transparent);
        }
        .hero-visual-frame img { width: 100%; height: auto; display: block; }
        .hero-floating-card {
            position: absolute;
            bottom: -22px; left: -22px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 1.1rem;
            padding: 14px 18px;
            box-shadow: 0 12px 30px color-mix(in oklab, var(--foreground) 12%, transparent);
            display: none;
        }
        @media (min-width: 1024px) { .hero-floating-card { display: flex; align-items: center; gap: 12px; } }
        .hero-floating-card .icon-badge { width: 38px; height: 38px; border-radius: 999px; background: color-mix(in oklab, var(--accent) 12%, transparent); color: var(--accent); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .hero-floating-card strong { display: block; font-family: 'Space Grotesk', sans-serif; font-size: .88rem; font-weight: 600; color: var(--foreground); }
        .hero-floating-card span { font-size: .76rem; color: var(--muted-foreground); }

        /* ─── STATS STRIP ─── */
        .stats-strip { border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); background: var(--card); padding: 44px 24px; }
        .stats-grid { max-width: 1200px; margin: auto; display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px; text-align: center; }
        @media (min-width: 768px) { .stats-grid { grid-template-columns: repeat(4, 1fr); } }
        .stats-grid .num { font-size: clamp(1.6rem, 3vw, 2.1rem); font-weight: 700; color: var(--foreground); }
        .stats-grid .lbl { margin-top: 4px; font-size: .84rem; color: var(--muted-foreground); }

        /* ─── SECTIONS ─── */
        .section { padding: 96px 24px; }
        .section-inner { max-width: 1200px; margin: auto; }
        .section-alt { background: var(--surface); }
        .section-eyebrow { display: inline-block; font-size: .74rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--accent); margin-bottom: 12px; }
        .section-header { max-width: 640px; margin: 0 auto 56px; text-align: center; }
        .section-header h2 { font-size: clamp(1.8rem, 3.2vw, 2.5rem); font-weight: 700; letter-spacing: -0.7px; line-height: 1.15; color: var(--foreground); }
        .section-header p { margin-top: 14px; font-size: 1.05rem; color: var(--muted-foreground); }

        /* ─── CARD GRID (módulos + ventajas comparten estilo) ─── */
        .card-grid { display: grid; gap: 18px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .card-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1024px) { .card-grid { grid-template-columns: repeat(3, 1fr); } }
        .soft-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 1.2rem;
            padding: 26px;
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }
        .soft-card:hover { transform: translateY(-4px); box-shadow: 0 16px 34px -12px color-mix(in oklab, var(--primary) 18%, transparent); border-color: color-mix(in oklab, var(--accent) 40%, var(--border)); }
        .soft-card .icon-tile {
            width: 46px; height: 46px;
            border-radius: 0.85rem;
            background: color-mix(in oklab, var(--primary) 10%, transparent);
            color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            transition: background .2s, color .2s;
        }
        .soft-card:hover .icon-tile { background: var(--primary); color: var(--primary-foreground); }
        .soft-card .icon-tile i { font-size: 1.1rem; }
        .soft-card h3 { margin-top: 18px; font-size: 1.02rem; font-weight: 600; color: var(--foreground); }
        .soft-card p { margin-top: 8px; font-size: .87rem; line-height: 1.6; color: var(--muted-foreground); }

        /* ─── FLUJO DE TRABAJO ─── */
        section[id] { scroll-margin-top: 90px; } /* nav sticky de 68px + aire, para que el h2 no quede tapado al navegar por ancla */

        .flow-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 1.4rem;
            padding: 28px 24px;
            box-shadow: 0 16px 40px -20px color-mix(in oklab, var(--primary) 20%, transparent);
        }
        @media (min-width: 640px) { .flow-card { padding: 36px 32px 28px; } }

        /* Tronco: Afiliado -> Autorización -> Auditoría. En el original (flujo.tsx) las tarjetas
           tienen ancho fijo (w-64 = 256px) y la fila queda centrada, no estirada al 100% —
           por eso acá NO se usa flex:1 en el tronco (sí en las ramas, que ahí sí es flex-1). */
        .flow-trunk { display: flex; flex-direction: column; align-items: stretch; gap: 4px; }
        @media (min-width: 900px) { .flow-trunk { flex-direction: row; align-items: stretch; justify-content: center; gap: 12px; } }

        .flow-node {
            display: flex; gap: 12px; align-items: flex-start;
            background: var(--card); border: 1px solid var(--border); border-radius: 1rem;
            padding: 16px; box-shadow: 0 1px 2px color-mix(in oklab, var(--foreground) 4%, transparent);
            transition: transform .2s, box-shadow .2s;
        }
        .flow-node:hover { transform: translateY(-2px); box-shadow: 0 10px 24px -14px color-mix(in oklab, var(--primary) 25%, transparent); }
        .flow-node-trunk { width: 100%; }
        @media (min-width: 900px) { .flow-node-trunk { width: 16rem; flex: none; } }
        .flow-node-icon {
            width: 36px; height: 36px; border-radius: .75rem; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: color-mix(in oklab, var(--primary) 10%, transparent); color: var(--primary);
        }
        .flow-node-icon i { font-size: .95rem; }
        .flow-node.tone-dark { background: var(--navy); border-color: var(--navy); }
        .flow-node.tone-dark .flow-node-icon { background: color-mix(in oklab, white 15%, transparent); color: var(--navy-foreground); }
        .flow-node.tone-dark strong, .flow-node.tone-dark span { color: var(--navy-foreground); }
        .flow-node.tone-primary { background: var(--primary); border-color: var(--primary); }
        .flow-node.tone-primary .flow-node-icon { background: color-mix(in oklab, white 18%, transparent); color: var(--primary-foreground); }
        .flow-node.tone-primary strong, .flow-node.tone-primary span { color: var(--primary-foreground); }
        .flow-node.tone-success { background: color-mix(in oklab, var(--accent) 8%, var(--card)); border-color: color-mix(in oklab, var(--accent) 30%, transparent); }
        .flow-node.tone-success .flow-node-icon { background: color-mix(in oklab, var(--accent) 15%, transparent); color: var(--accent); }
        .flow-node.tone-danger { background: color-mix(in oklab, var(--danger) 6%, var(--card)); border-color: color-mix(in oklab, var(--danger) 30%, transparent); }
        .flow-node.tone-danger .flow-node-icon { background: color-mix(in oklab, var(--danger) 12%, transparent); color: var(--danger); }
        .flow-node-badge {
            display: inline-block; font-size: .625rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase;
            padding: 2px 8px; border-radius: 999px; background: oklch(0.92 0.03 210); color: oklch(0.25 0.08 245);
            margin-bottom: 6px;
        }
        .flow-node strong { display: block; font-family: 'Space Grotesk', sans-serif; font-size: .875rem; font-weight: 600; color: var(--foreground); line-height: 1.25; }
        .flow-node span { display: block; margin-top: 4px; font-size: .75rem; line-height: 1.5; color: inherit; opacity: .8; }

        .flow-connector { display: flex; align-items: center; justify-content: center; padding: 8px 0; }
        @media (min-width: 900px) { .flow-trunk > .flow-connector { padding: 0 4px; } }
        .flow-connector-pill {
            display: inline-flex; align-items: center; gap: 6px;
            border: 1px solid var(--border); background: var(--muted); color: var(--muted-foreground);
            border-radius: 999px; padding: 4px 10px; font-size: .6875rem; font-weight: 500; white-space: nowrap;
        }
        .flow-connector-pill i { font-size: .625rem; }
        .flow-connector.tone-success .flow-connector-pill { border-color: color-mix(in oklab, var(--accent) 30%, transparent); background: color-mix(in oklab, var(--accent) 10%, transparent); color: var(--accent); }
        .flow-connector.tone-danger .flow-connector-pill { border-color: color-mix(in oklab, var(--danger) 30%, transparent); background: color-mix(in oklab, var(--danger) 10%, transparent); color: var(--danger); }

        /* Bifurcación: fila propia con los conectores "autorizada"/"rechazada", afuera y arriba
           de las tarjetas de rama — no embebida dentro de ellas. */
        .flow-fork { display: none; }
        @media (min-width: 900px) {
            .flow-fork { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; max-width: 64rem; margin: 24px auto 0; }
        }

        .flow-branches { display: grid; grid-template-columns: 1fr; gap: 24px; margin-top: 8px; }
        @media (min-width: 900px) { .flow-branches { grid-template-columns: 1fr 1fr; } }
        .flow-branch { border-radius: 1.5rem; padding: 12px; border: 1px solid; }
        @media (min-width: 900px) { .flow-branch { padding: 20px; } }
        .flow-branch.tone-success { background: color-mix(in oklab, var(--accent) 5%, transparent); border-color: color-mix(in oklab, var(--accent) 30%, transparent); }
        .flow-branch.tone-danger { background: color-mix(in oklab, var(--danger) 5%, transparent); border-color: color-mix(in oklab, var(--danger) 30%, transparent); }
        .flow-branch-title { font-family: 'Space Grotesk', sans-serif; font-weight: 600; font-size: .875rem; margin-bottom: 12px; }
        .flow-branch.tone-success .flow-branch-title { color: var(--accent); }
        .flow-branch.tone-danger .flow-branch-title { color: var(--danger); }
        .flow-branch .flow-connector { display: flex; }
        .flow-branch > .flow-connector:first-child { padding-top: 0; }
        @media (min-width: 900px) { .flow-branch > .flow-connector:first-child { display: none; } } /* en desktop ese conector vive en .flow-fork */
        .flow-branch-stack { display: flex; flex-direction: column; gap: 4px; }
        .flow-branch-row { display: flex; flex-direction: column; gap: 8px; }
        @media (min-width: 480px) { .flow-branch-row { flex-direction: row; align-items: stretch; } }
        .flow-branch-row .flow-node { flex: 1; }

        .flow-caption {
            margin-top: 24px; padding-top: 18px; border-top: 1px dashed var(--border);
            font-size: .87rem; line-height: 1.6; color: var(--muted-foreground);
        }
        .flow-caption b { color: var(--foreground); }
        .flow-legend { display: flex; flex-wrap: wrap; gap: 10px 24px; margin-top: 16px; font-size: .82rem; color: var(--muted-foreground); }
        .flow-legend span { display: inline-flex; align-items: center; gap: 7px; }
        .flow-legend i { width: 11px; height: 11px; border-radius: 3px; flex-shrink: 0; }
        .flow-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 40px; justify-content: center; }
        .flow-chip {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 16px; border-radius: 999px;
            border: 1px solid var(--border); background: var(--surface);
            font-size: .85rem; font-weight: 500; color: var(--foreground);
        }
        .flow-chip i { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); flex-shrink: 0; }

        /* ─── CÓMO FUNCIONA ─── */
        .steps-grid { display: grid; gap: 24px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .steps-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1024px) { .steps-grid { grid-template-columns: repeat(4, 1fr); } }
        .step-num {
            width: 40px; height: 40px; border-radius: 0.85rem;
            background: var(--primary); color: var(--primary-foreground);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 1.05rem;
            margin-bottom: 16px;
        }

        /* ─── SEGURIDAD (dark) ─── */
        .security-section { background: var(--navy); color: var(--navy-foreground); padding: 96px 24px; }
        .security-grid { max-width: 1200px; margin: auto; display: grid; gap: 48px; grid-template-columns: 1fr; align-items: center; }
        @media (min-width: 1024px) { .security-grid { grid-template-columns: 1fr 1fr; } }
        .security-copy h2 { font-size: clamp(1.8rem, 3.2vw, 2.5rem); font-weight: 700; letter-spacing: -.7px; }
        .security-copy > p { margin-top: 16px; font-size: 1.05rem; opacity: .82; line-height: 1.6; }
        .security-list { margin-top: 30px; display: flex; flex-direction: column; gap: 16px; }
        .security-list li { display: flex; align-items: flex-start; gap: 12px; list-style: none; font-size: .92rem; opacity: .92; }
        .security-list i { color: var(--accent); flex-shrink: 0; margin-top: 3px; }
        .security-tiles { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; background: color-mix(in oklab, white 6%, transparent); border-radius: 1.6rem; padding: 28px; }
        .security-tile { background: color-mix(in oklab, white 6%, transparent); border-radius: 1rem; padding: 20px; text-align: center; }
        .security-tile .val { font-family: 'Space Grotesk', sans-serif; font-size: 1.3rem; font-weight: 700; color: var(--accent); }
        .security-tile .lbl { margin-top: 6px; font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; opacity: .75; }

        /* ─── DEMO ─── */
        .demo-section { background: var(--navy); color: var(--navy-foreground); padding: 96px 24px; }
        .demo-grid { max-width: 1200px; margin: auto; display: grid; gap: 48px; grid-template-columns: 1fr; align-items: center; }
        @media (min-width: 1024px) { .demo-grid { grid-template-columns: 1fr 1fr; } }
        .demo-copy h2 { font-size: clamp(1.8rem, 3.2vw, 2.5rem); font-weight: 700; letter-spacing: -.7px; line-height: 1.15; }
        .demo-copy > p { margin-top: 16px; font-size: 1.05rem; opacity: .82; }
        .demo-list { margin-top: 26px; display: flex; flex-direction: column; gap: 12px; }
        .demo-list div { display: flex; align-items: center; gap: 10px; font-size: .9rem; opacity: .92; }
        .demo-list i { color: var(--accent); }
        .demo-card { background: var(--card); color: var(--foreground); border-radius: 1.4rem; padding: 30px; box-shadow: 0 30px 60px -15px rgba(0,0,0,.45); }
        .demo-card table { width: 100%; border-collapse: collapse; font-size: .87rem; }
        .demo-card th, .demo-card td { text-align: left; padding: 9px 4px; border-bottom: 1px solid var(--border); }
        .demo-card th { color: var(--muted-foreground); font-weight: 600; font-size: .68rem; text-transform: uppercase; letter-spacing: .05em; }
        .demo-card td code, .demo-password code { background: var(--secondary); padding: 3px 8px; border-radius: 6px; font-size: .82rem; color: var(--primary); }
        .demo-password { margin-top: 18px; padding: 13px 16px; background: var(--secondary); border-radius: .9rem; display: flex; align-items: center; justify-content: space-between; font-size: .87rem; }
        .demo-note { font-size: .77rem; color: var(--muted-foreground); margin-top: 16px; text-align: center; }

        /* ─── CTA FINAL ─── */
        .cta-band { padding: 96px 24px; }
        .cta-band-inner {
            max-width: 880px; margin: auto; text-align: center;
            border-radius: 2rem; padding: 64px 32px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: var(--primary-foreground);
        }
        .cta-band-inner h2 { font-size: clamp(1.7rem, 3vw, 2.3rem); font-weight: 700; letter-spacing: -.6px; }
        .cta-band-inner p { margin: 16px auto 0; max-width: 520px; font-size: 1.05rem; opacity: .92; }
        .cta-band-actions { margin-top: 30px; display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; }
        .cta-band .btn-pill-solid { background: var(--card); color: var(--primary) !important; }
        .cta-band .btn-pill-solid:hover { background: color-mix(in oklab, var(--card) 90%, black); }
        .cta-band .btn-pill-ghost { border-color: color-mix(in oklab, white 35%, transparent); color: var(--primary-foreground) !important; }
        .cta-band .btn-pill-ghost:hover { background: color-mix(in oklab, white 12%, transparent); }

        /* ─── FOOTER ─── */
        footer { border-top: 1px solid var(--border); background: var(--background); padding: 48px 24px 32px; }
        .footer-inner { max-width: 1200px; margin: auto; }
        .footer-top { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 24px; }
        .footer-brand { display: flex; align-items: center; gap: 10px; }
        .footer-brand span { font-family: 'Space Grotesk', sans-serif; font-size: 1.15rem; font-weight: 700; color: var(--foreground); }
        .footer-tagline { margin-top: 10px; font-size: .86rem; color: var(--muted-foreground); max-width: 320px; }
        .footer-bottom { margin-top: 36px; padding-top: 24px; border-top: 1px solid var(--border); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 12px; font-size: .82rem; color: var(--muted-foreground); }

        @media (max-width: 600px) {
            .nav-links li:not(:has(.btn-pill-solid)) { display: none; }
            .hero { padding: 40px 20px 56px; }
            .section { padding: 64px 20px; }
            .security-section, .demo-section { padding: 64px 20px; }
            .cta-band { padding: 64px 20px; }
            .cta-band-inner { padding: 44px 24px; }
        }
    </style>
</head>
<body>

{{-- NAV --}}
<nav>
    <div class="nav-inner">
        <a href="#" class="nav-logo">
            <span class="nav-logo-icon">
                <svg viewBox="0 0 32 32" aria-hidden="true">
                    <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="var(--accent)" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="var(--primary-foreground)" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="16" cy="24.5" r="2.3" fill="var(--primary-foreground)"/>
                </svg>
            </span>
            <span>Salud<span style="color:var(--accent)">AR</span></span>
        </a>
        <ul class="nav-links" style="display:flex; list-style:none;">
            <li><a href="#modulos">Módulos</a></li>
            <li><a href="#flujo">Flujo</a></li>
            <li><a href="#como-funciona">Cómo funciona</a></li>
            <li><a href="#ventajas">Ventajas</a></li>
            <li><a href="#demo" class="btn-pill-solid">Probar demo</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="hero-blob-1"></div>
    <div class="hero-blob-2"></div>
    <div class="hero-inner">
        <div class="hero-grid">
            <div class="hero-copy">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Plataforma SaaS para obras sociales argentinas
                </div>
                <h1>Gestión integral para tu <span class="text-gradient">obra social</span></h1>
                <p class="lede">
                    SaludAR digitaliza autorizaciones médicas, auditoría, salud mental, liquidaciones,
                    recupero y afiliados en un solo sistema, accesible desde cualquier lugar y sin
                    instalaciones.
                </p>
                <div class="hero-actions">
                    <a href="#demo" class="btn-pill-solid btn-lg">
                        Probar demo <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#modulos" class="btn-pill-outline btn-lg">Ver módulos</a>
                </div>
                <p class="hero-trust">Diseñado junto a obras sociales argentinas para operar como sistema principal.</p>
            </div>
            <div class="hero-visual">
                <div class="hero-visual-frame">
                    <img src="/img/hero-connectivity.jpg" alt="Red de salud digital de Argentina" width="1200" height="800">
                </div>
                <div class="hero-floating-card">
                    <span class="icon-badge"><i class="fa-solid fa-database"></i></span>
                    <span>
                        <strong>Datos aislados por cliente</strong>
                        <span>Una base de datos exclusiva por obra social</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="stats-strip">
    <div class="stats-grid">
        <div><div class="num">7</div><div class="lbl">Módulos integrados</div></div>
        <div><div class="num">100%</div><div class="lbl">En la nube</div></div>
        <div><div class="num">1</div><div class="lbl">DB aislada por cliente</div></div>
        <div><div class="num">24/7</div><div class="lbl">Disponibilidad</div></div>
    </div>
</section>

{{-- MÓDULOS --}}
<section class="section" id="modulos">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-eyebrow">Módulos</div>
            <h2>Todo lo que tu obra social necesita</h2>
            <p>Módulos especializados, integrados entre sí, con control de acceso por rol.</p>
        </div>
        <div class="card-grid">
            <div class="soft-card reveal">
                <div class="icon-tile"><i class="fa-solid fa-file-medical"></i></div>
                <h3>Autorizaciones médicas</h3>
                <p>Carga, seguimiento y resolución de órdenes con notificación automática por email al aprobar o rechazar.</p>
            </div>
            <div class="soft-card reveal">
                <div class="icon-tile"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                <h3>Auditoría</h3>
                <p>Revisión médica de autorizaciones comunes y urgentes, con aprobación o rechazo con motivo.</p>
            </div>
            <div class="soft-card reveal reveal-delay-1">
                <div class="icon-tile"><i class="fa-solid fa-brain"></i></div>
                <h3>Salud Mental</h3>
                <p>Evoluciones clínicas y seguimiento longitudinal por afiliado.</p>
            </div>
            <div class="soft-card reveal reveal-delay-1">
                <div class="icon-tile"><i class="fa-solid fa-truck-medical"></i></div>
                <h3>Traslados</h3>
                <p>Origen, destino, tipo de ambulancia y seguimiento del estado de cada traslado.</p>
            </div>
            <div class="soft-card reveal reveal-delay-2">
                <div class="icon-tile"><i class="fa-solid fa-file-invoice"></i></div>
                <h3>Liquidaciones</h3>
                <p>Seguimiento centralizado de lo autorizado a cada prestador, con filtros avanzados por fecha.</p>
            </div>
            <div class="soft-card reveal reveal-delay-2">
                <div class="icon-tile"><i class="fa-solid fa-rotate-left"></i></div>
                <h3>Recupero</h3>
                <p>Listado centralizado de internaciones por afiliado, con filtros y búsqueda, como base de trabajo para el recupero frente a terceros.</p>
            </div>
            <div class="soft-card reveal reveal-delay-3">
                <div class="icon-tile"><i class="fa-solid fa-users"></i></div>
                <h3>Gestión de afiliados</h3>
                <p>Padrón desde Excel mensual, estados ACTIVO/BAJA automáticos.</p>
            </div>
            <div class="soft-card reveal reveal-delay-3">
                <div class="icon-tile"><i class="fa-solid fa-book-medical"></i></div>
                <h3>Padrón histórico</h3>
                <p>Verificá si un afiliado estuvo activo en cualquier período pasado.</p>
            </div>
            <div class="soft-card reveal reveal-delay-3">
                <div class="icon-tile"><i class="fa-solid fa-file-pdf"></i></div>
                <h3>Reportes y PDFs</h3>
                <p>Documentos oficiales con membrete y branding propio, listos para imprimir.</p>
            </div>
        </div>
    </div>
</section>

{{-- FLUJO DE TRABAJO --}}
<section class="section" id="flujo">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-eyebrow">Flujo de trabajo</div>
            <h2>Una autorización, de punta a punta</h2>
            <p>Desde que se carga la solicitud hasta que queda resuelta, todo el recorrido vive en un solo lugar.</p>
        </div>

        <div class="flow-card reveal">
            {{-- Tronco: quién la carga -> queda pendiente -> la revisa (ancho fijo, centrado) --}}
            <div class="flow-trunk">
                <div class="flow-node flow-node-trunk tone-dark">
                    <div class="flow-node-icon"><i class="fa-solid fa-upload"></i></div>
                    <div>
                        <strong>Afiliado / prestador</strong>
                        <span>Carga la solicitud.</span>
                    </div>
                </div>
                <div class="flow-connector"><span class="flow-connector-pill">solicitud <i class="fa-solid fa-arrow-right"></i></span></div>
                <div class="flow-node flow-node-trunk">
                    <div class="flow-node-icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <span class="flow-node-badge">Pendiente</span>
                        <strong>Autorización</strong>
                        <span>Con adjuntos y trazabilidad.</span>
                    </div>
                </div>
                <div class="flow-connector"><span class="flow-connector-pill">revisión <i class="fa-solid fa-arrow-right"></i></span></div>
                <div class="flow-node flow-node-trunk tone-primary">
                    <div class="flow-node-icon"><i class="fa-solid fa-stethoscope"></i></div>
                    <div>
                        <strong>Auditoría médica</strong>
                        <span>Decide y deja motivo.</span>
                    </div>
                </div>
            </div>

            {{-- Bifurcación: fila propia arriba de las ramas (solo desktop; en mobile el mismo
                 conector se repite adentro de cada .flow-branch) --}}
            <div class="flow-fork">
                <div class="flow-connector tone-success"><span class="flow-connector-pill">autorizada <i class="fa-solid fa-arrow-down"></i></span></div>
                <div class="flow-connector tone-danger"><span class="flow-connector-pill">rechazada / invalidada <i class="fa-solid fa-arrow-down"></i></span></div>
            </div>

            {{-- Ramas --}}
            <div class="flow-branches">
                <div class="flow-branch tone-success">
                    <div class="flow-connector tone-success"><span class="flow-connector-pill">autorizada <i class="fa-solid fa-arrow-down"></i></span></div>
                    <div class="flow-branch-title">Camino autorizado</div>
                    <div class="flow-branch-row">
                        <div class="flow-node">
                            <div class="flow-node-icon"><i class="fa-solid fa-receipt"></i></div>
                            <div>
                                <strong>Liquidaciones</strong>
                                <span>Seguimiento del pago al prestador.</span>
                            </div>
                        </div>
                        <div class="flow-connector"><span class="flow-connector-pill">si aplica <i class="fa-solid fa-arrow-right"></i></span></div>
                        <div class="flow-node">
                            <div class="flow-node-icon"><i class="fa-solid fa-rotate-left"></i></div>
                            <div>
                                <strong>Recupero</strong>
                                <span>Cobro a terceros responsables.</span>
                            </div>
                        </div>
                    </div>
                    <div class="flow-connector tone-success"><span class="flow-connector-pill">cierre <i class="fa-solid fa-arrow-down"></i></span></div>
                    <div class="flow-node tone-success">
                        <div class="flow-node-icon"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong>Finalizada</strong>
                            <span>Historial completo y PDF descargable.</span>
                        </div>
                    </div>
                </div>

                <div class="flow-branch tone-danger">
                    <div class="flow-connector tone-danger"><span class="flow-connector-pill">rechazada / invalidada <i class="fa-solid fa-arrow-down"></i></span></div>
                    <div class="flow-branch-title">Camino rechazado o invalidado</div>
                    <div class="flow-branch-stack">
                        <div class="flow-node tone-danger">
                            <div class="flow-node-icon"><i class="fa-solid fa-envelope"></i></div>
                            <div>
                                <strong>Mail automático</strong>
                                <span>Al destino correcto según el caso, con el motivo del rechazo.</span>
                            </div>
                        </div>
                        <div class="flow-connector tone-danger"><span class="flow-connector-pill">se informa el motivo <i class="fa-solid fa-arrow-down"></i></span></div>
                        <div class="flow-node tone-dark">
                            <div class="flow-node-icon"><i class="fa-solid fa-upload"></i></div>
                            <div>
                                <strong>Afiliado / prestador</strong>
                                <span>Corrige y vuelve a presentar la solicitud.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <figcaption class="flow-caption">
                <b>Lo que muestra este diagrama:</b> el recorrido real de una autorización dentro de SaludAR — quién la carga,
                quién la revisa, y las dos ramas posibles (autorizada o rechazada/invalidada), cada una con su acción automática.
            </figcaption>
            <div class="flow-legend">
                <span><i style="background:var(--accent)"></i>Camino cuando se autoriza</span>
                <span><i style="background:var(--danger)"></i>Camino cuando se rechaza o invalida</span>
                <span><i style="background:var(--primary)"></i>Punto de decisión</span>
            </div>
        </div>

        <div class="flow-chips reveal reveal-delay-1">
            <span class="flow-chip"><i></i>Consultas y prácticas</span>
            <span class="flow-chip"><i></i>Traslados</span>
            <span class="flow-chip"><i></i>Internaciones</span>
            <span class="flow-chip"><i></i>Medicación</span>
            <span class="flow-chip"><i></i>Salud mental</span>
            <span class="flow-chip"><i></i>Urgencias (vía rápida)</span>
        </div>
    </div>
</section>

{{-- CÓMO FUNCIONA --}}
<section class="section section-alt" id="como-funciona">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-eyebrow">Implementación</div>
            <h2>En marcha en días, no en meses</h2>
            <p>Sin instalaciones complejas ni migraciones riesgosas. El proceso es simple.</p>
        </div>
        <div class="steps-grid">
            <div class="soft-card reveal">
                <div class="step-num">1</div>
                <h3>Contacto inicial</h3>
                <p>Analizamos las necesidades de tu obra social y configuramos los módulos que vas a usar.</p>
            </div>
            <div class="soft-card reveal reveal-delay-1">
                <div class="step-num">2</div>
                <h3>Configuración y branding</h3>
                <p>Personalizamos colores, nombre y accesos. Importamos el padrón desde tu planilla actual.</p>
            </div>
            <div class="soft-card reveal reveal-delay-2">
                <div class="step-num">3</div>
                <h3>Capacitación</h3>
                <p>Entrenamos a tu equipo. Cada rol tiene acceso solo a lo que necesita.</p>
            </div>
            <div class="soft-card reveal reveal-delay-3">
                <div class="step-num">4</div>
                <h3>Producción</h3>
                <p>Tu subdominio propio, datos aislados, soporte continuo y actualizaciones incluidas.</p>
            </div>
        </div>
    </div>
</section>

{{-- VENTAJAS --}}
<section class="section" id="ventajas">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-eyebrow">Ventajas</div>
            <h2>¿Por qué SaludAR?</h2>
            <p>Diseñado para el contexto de las obras sociales argentinas, con la flexibilidad de adaptarse a cada organización.</p>
        </div>
        <div class="card-grid">
            <div class="soft-card reveal">
                <div class="icon-tile"><i class="fa-solid fa-cloud"></i></div>
                <h3>Sin instalaciones ni servidores propios</h3>
                <p>Todo corre en la nube. Accedés desde el navegador, sin depender de IT interno.</p>
            </div>
            <div class="soft-card reveal reveal-delay-1">
                <div class="icon-tile"><i class="fa-solid fa-lock"></i></div>
                <h3>Base de datos exclusiva por cliente</h3>
                <p>Cada obra social tiene su propia base de datos aislada. Tus datos nunca se mezclan.</p>
            </div>
            <div class="soft-card reveal reveal-delay-2">
                <div class="icon-tile"><i class="fa-solid fa-palette"></i></div>
                <h3>Branding propio</h3>
                <p>Colores, nombre y subdominio exclusivo. Tus usuarios ven tu identidad.</p>
            </div>
            <div class="soft-card reveal">
                <div class="icon-tile"><i class="fa-solid fa-user-shield"></i></div>
                <h3>Control de acceso por rol</h3>
                <p>Cada operador ve solo lo que le corresponde: admin, auditoría, liquidaciones y más.</p>
            </div>
            <div class="soft-card reveal reveal-delay-1">
                <div class="icon-tile"><i class="fa-solid fa-envelope-open-text"></i></div>
                <h3>Notificaciones automáticas</h3>
                <p>Emails al aprobar o rechazar, con routing configurable por destino.</p>
            </div>
            <div class="soft-card reveal reveal-delay-2">
                <div class="icon-tile"><i class="fa-solid fa-network-wired"></i></div>
                <h3>Convenios entre obras sociales</h3>
                <p>Si tenés convenio con otra obra social en SaludAR, derivá autorizaciones con un clic.</p>
            </div>
        </div>
    </div>
</section>

{{-- SEGURIDAD --}}
<section class="security-section" id="seguridad">
    <div class="security-grid">
        <div class="security-copy reveal">
            <div class="section-eyebrow">Seguridad</div>
            <h2>Cuidamos los datos de tus afiliados</h2>
            <p>La información de salud merece protección real, no solo declarada. Así trabajamos:</p>
            <ul class="security-list">
                <li><i class="fa-solid fa-shield-halved"></i> Base de datos aislada por obra social — sin acceso cruzado entre clientes.</li>
                <li><i class="fa-solid fa-shield-halved"></i> Conexión cifrada (HTTPS) en todo el sistema.</li>
                <li><i class="fa-solid fa-shield-halved"></i> Control de acceso por rol, por usuario.</li>
                <li><i class="fa-solid fa-shield-halved"></i> Backups automáticos diarios, con retención externa.</li>
            </ul>
        </div>
        <div class="security-tiles reveal reveal-delay-1">
            <div class="security-tile">
                <div class="val">HTTPS</div>
                <div class="lbl">Conexión cifrada</div>
            </div>
            <div class="security-tile">
                <div class="val">Diarios</div>
                <div class="lbl">Backups automáticos</div>
            </div>
            <div class="security-tile">
                <div class="val">Por rol</div>
                <div class="lbl">Control de acceso</div>
            </div>
            <div class="security-tile">
                <div class="val">Aislada</div>
                <div class="lbl">DB por cliente</div>
            </div>
        </div>
    </div>
</section>

{{-- DEMO PÚBLICA --}}
<section class="demo-section" id="demo">
    <div class="demo-grid">
        <div class="demo-copy reveal">
            <div class="section-eyebrow">Demo pública</div>
            <h2>Probá la demo, sin pedir permiso</h2>
            <p>Un tenant público con datos 100% ficticios para que explores el sistema por tu cuenta, con cualquiera de los roles.</p>
            <div class="demo-list">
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
            <a href="https://test.saludar.com.ar/" target="_blank" rel="noopener" class="btn-pill-solid" style="width:100%; margin-top:20px; padding:13px;">
                Entrar a la demo <i class="fa-solid fa-arrow-right"></i>
            </a>
            <p class="demo-note">Sin información real de ninguna obra social.</p>
        </div>
    </div>
</section>

{{-- CTA FINAL --}}
<section class="cta-band" id="contacto">
    <div class="cta-band-inner">
        <h2 class="reveal">¿Tu obra social todavía gestiona en papel o en planillas?</h2>
        <p class="reveal reveal-delay-1">Modernizate con SaludAR. Probá la demo libre cuando quieras, o escribinos y te mostramos cómo funciona con los datos reales de tu obra social.</p>
        <div class="cta-band-actions reveal reveal-delay-2">
            <a href="mailto:contacto@saludar.com.ar" class="btn-pill-solid btn-lg">
                Escribinos <i class="fa-solid fa-paper-plane"></i>
            </a>
            <a href="#demo" class="btn-pill-ghost btn-lg">Probar demo</a>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="footer-inner">
        <div class="footer-top">
            <div>
                <div class="footer-brand">
                    <span class="nav-logo-icon">
                <svg viewBox="0 0 32 32" aria-hidden="true">
                    <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="var(--accent)" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="var(--primary-foreground)" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="16" cy="24.5" r="2.3" fill="var(--primary-foreground)"/>
                </svg>
            </span>
                    <span>Salud<span style="color:var(--accent)">AR</span></span>
                </div>
                <p class="footer-tagline">Plataforma SaaS de gestión para obras sociales argentinas.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} SaludAR. Todos los derechos reservados.</p>
            <p>contacto@saludar.com.ar</p>
        </div>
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
        if (!links.length) return;
        var linkByHash = {};
        var sections = [];
        links.forEach(function (a) {
            var hash = a.getAttribute('href');
            linkByHash[hash] = a;
            var section = document.querySelector(hash);
            if (section) sections.push(section);
        });
        var nav = document.querySelector('nav');
        var ticking = false;
        var pinned = false;
        var settleTimer = null;

        function setActive(link) {
            links.forEach(function (a) { a.classList.remove('active'); });
            if (link) link.classList.add('active');
        }

        function updateActive() {
            ticking = false;
            if (pinned) return;
            var probeY = nav.getBoundingClientRect().bottom + 1;
            var current = null;
            sections.forEach(function (s) {
                var r = s.getBoundingClientRect();
                if (r.top <= probeY && r.bottom > probeY) current = s;
            });
            setActive(current ? linkByHash['#' + current.id] : null);
        }

        function armSettleWatch() {
            clearTimeout(settleTimer);
            settleTimer = setTimeout(function () {
                pinned = false;
                updateActive();
            }, 150);
        }

        links.forEach(function (a) {
            a.addEventListener('click', function () {
                pinned = true;
                setActive(a);
                armSettleWatch();
                setTimeout(function () { pinned = false; updateActive(); }, 2500);
            });
        });

        window.addEventListener('scroll', function () {
            if (pinned) { armSettleWatch(); return; }
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(updateActive);
        }, { passive: true });

        updateActive();
    })();
</script>

</body>
</html>
