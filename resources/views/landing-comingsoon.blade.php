<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="canonical" href="https://saludar.com.ar/">
    <title>SaludAR — Próximamente</title>
    <meta name="description" content="SaludAR conectará obras sociales y mutuales de Argentina para agilizar autorizaciones, validar afiliados y gestionar prestadores.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://saludar.com.ar/">
    <meta property="og:site_name" content="SaludAR">
    <meta property="og:locale" content="es_AR">
    <meta property="og:title" content="SaludAR — Próximamente">
    <meta property="og:description" content="La plataforma de gestión para obras sociales y mutuales de Argentina está en construcción.">
    <meta property="og:image" content="https://saludar.com.ar/img/hero-connectivity.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SaludAR — Próximamente">
    <meta name="twitter:description" content="La plataforma de gestión para obras sociales y mutuales de Argentina está en construcción.">
    <meta name="twitter:image" content="https://saludar.com.ar/img/hero-connectivity.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --background: oklch(0.985 0.005 245);
            --foreground: oklch(0.145 0.045 265);
            --card: oklch(1 0 0);
            --primary: oklch(0.35 0.13 245);
            --primary-foreground: oklch(0.99 0.005 245);
            --muted-foreground: oklch(0.45 0.04 250);
            --accent: oklch(0.55 0.12 195);
            --border: oklch(0.88 0.015 250);
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
            background: var(--background);
            color: var(--foreground);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        img, svg { display: block; }
        a { color: inherit; }

        /* ─── Orbes decorativos ─── */
        .orb { position: fixed; z-index: -1; border-radius: 50%; filter: blur(60px); pointer-events: none; }
        .orb-1 { width: 420px; height: 420px; top: -140px; left: -140px; background: color-mix(in oklab, var(--primary) 10%, transparent); }
        .orb-2 { width: 360px; height: 360px; top: 28%; right: -100px; background: color-mix(in oklab, var(--accent) 10%, transparent); }
        .orb-3 { width: 400px; height: 400px; bottom: -160px; left: 20%; background: color-mix(in oklab, var(--accent) 10%, transparent); }

        /* ─── Header ─── */
        header { padding: 20px 24px; }
        .header-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-mark {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .brand-mark svg { width: 32px; height: 32px; }
        .brand span { font-family: 'Space Grotesk', sans-serif; font-size: 1.25rem; font-weight: 700; letter-spacing: -.3px; }
        .pill {
            display: inline-flex; align-items: center; gap: 8px;
            border: 1px solid var(--border); background: var(--card);
            border-radius: 999px; padding: 6px 14px;
            font-size: .78rem; font-weight: 500; color: var(--muted-foreground);
        }

        /* ─── Hero ─── */
        main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 24px; }
        .hero { max-width: 720px; text-align: center; }

        .badge {
            display: inline-flex; align-items: center; gap: 8px;
            border: 1px solid var(--border); background: var(--card);
            border-radius: 999px; padding: 7px 16px;
            font-size: .85rem; font-weight: 500; color: var(--muted-foreground);
            box-shadow: 0 1px 3px color-mix(in oklab, var(--foreground) 5%, transparent);
        }
        .badge .pulse { position: relative; width: 8px; height: 8px; flex-shrink: 0; }
        .badge .pulse::before, .badge .pulse::after {
            content: ''; position: absolute; inset: 0; border-radius: 50%; background: var(--accent);
        }
        .badge .pulse::before { animation: ping 1.6s cubic-bezier(0,0,.2,1) infinite; }
        @keyframes ping { 75%, 100% { transform: scale(2.4); opacity: 0; } }

        h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2.1rem, 5vw, 3.4rem);
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -1px;
            margin: 24px 0 18px;
        }
        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .lede {
            font-size: 1.1rem;
            line-height: 1.7;
            color: var(--muted-foreground);
            max-width: 560px;
            margin: 0 auto;
        }

        .contact-cta {
            display: inline-flex; align-items: center; gap: 10px;
            margin-top: 36px;
            border-radius: 999px;
            font-size: .95rem; font-weight: 500;
            padding: 13px 26px;
            text-decoration: none;
            background: var(--primary);
            color: var(--primary-foreground);
            box-shadow: 0 1px 3px color-mix(in oklab, var(--foreground) 8%, transparent);
            transition: background .2s, box-shadow .2s;
        }
        .contact-cta:hover { background: color-mix(in oklab, var(--primary) 90%, black); box-shadow: 0 8px 20px -6px color-mix(in oklab, var(--primary) 40%, transparent); }

        /* ─── Feature mini-grid ─── */
        .features { margin-top: 56px; display: grid; gap: 18px; grid-template-columns: 1fr; text-align: left; }
        @media (min-width: 700px) { .features { grid-template-columns: repeat(3, 1fr); } }
        .feature-card {
            border: 1px solid var(--border);
            background: var(--card);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 3px color-mix(in oklab, var(--foreground) 4%, transparent);
            transition: transform .15s, box-shadow .15s;
        }
        .feature-card:hover { transform: translateY(-3px); box-shadow: 0 12px 26px -10px color-mix(in oklab, var(--primary) 15%, transparent); }
        .feature-icon {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            background: color-mix(in oklab, var(--primary) 10%, transparent);
            color: var(--primary);
            font-size: .95rem;
        }
        .feature-card h3 { font-family: 'Space Grotesk', sans-serif; font-size: .92rem; font-weight: 600; margin-top: 14px; }
        .feature-card p { font-size: .85rem; line-height: 1.55; color: var(--muted-foreground); margin-top: 6px; }

        /* ─── Footer ─── */
        footer { border-top: 1px solid var(--border); padding: 24px; }
        .footer-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; flex-direction: column; gap: 12px; align-items: center; justify-content: space-between;
            font-size: .85rem; color: var(--muted-foreground);
        }
        @media (min-width: 600px) { .footer-inner { flex-direction: row; } }
        .footer-contact { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: var(--muted-foreground); font-weight: 500; transition: color .15s; }
        .footer-contact:hover { color: var(--foreground); }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<header>
    <div class="header-inner">
        <div class="brand">
            <span class="brand-mark">
                <svg viewBox="0 0 32 32" width="20" height="20" aria-hidden="true">
                    <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="var(--accent)" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="var(--primary-foreground)" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="16" cy="24.5" r="2.3" fill="var(--primary-foreground)"/>
                </svg>
            </span>
            <span>Salud<span style="color:var(--accent)">AR</span></span>
        </div>
        <span class="pill">Próximamente</span>
    </div>
</header>

<main>
    <div class="hero">
        <span class="badge">
            <span class="pulse"></span>
            Estamos construyendo la red de salud
        </span>

        <h1>SaludAR está <span class="text-gradient">llegando</span></h1>

        <p class="lede">
            La plataforma que conectará obras sociales, prestadores y afiliados de Argentina
            para agilizar autorizaciones, validaciones y gestiones en un solo lugar.
        </p>

        <a href="mailto:contacto@saludar.com.ar" class="contact-cta">
            <i class="fa-solid fa-envelope"></i>
            contacto@saludar.com.ar
        </a>

        <div class="features">
            <div class="feature-card">
                <span class="feature-icon"><i class="fa-solid fa-network-wired"></i></span>
                <h3>Conectividad nacional</h3>
                <p>Una red unificada que vincula obras sociales y prestadores de todo el país.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon"><i class="fa-solid fa-bolt"></i></span>
                <h3>Autorizaciones en tiempo real</h3>
                <p>Validaciones instantáneas que reducen tiempos y errores administrativos.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3>Seguridad de nivel bancario</h3>
                <p>Encriptación, autenticación y auditoría completa de operaciones.</p>
            </div>
        </div>
    </div>
</main>

<footer>
    <div class="footer-inner">
        <p>© {{ date('Y') }} SaludAR. Todos los derechos reservados.</p>
        <a href="mailto:contacto@saludar.com.ar" class="footer-contact">
            <i class="fa-solid fa-envelope"></i>
            contacto@saludar.com.ar
        </a>
    </div>
</footer>

</body>
</html>
