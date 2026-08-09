<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>SaludAR — Próximamente</title>
    <meta name="description" content="SaludAR, la plataforma de gestión para obras sociales argentinas, está en camino.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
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
            --surface: oklch(0.98 0.005 245);
        }

        body {
            font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: var(--surface);
            color: var(--foreground);
            padding: 24px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        img, svg { display: block; }

        .blob-1, .blob-2 { position: absolute; border-radius: 50%; filter: blur(60px); pointer-events: none; z-index: 0; }
        .blob-1 { width: 480px; height: 480px; top: -180px; right: -160px; background: color-mix(in oklab, var(--primary) 10%, transparent); }
        .blob-2 { width: 420px; height: 420px; bottom: -200px; left: -140px; background: color-mix(in oklab, var(--accent) 10%, transparent); }

        .container { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; text-align: center; max-width: 520px; }

        .badge {
            display: inline-flex; align-items: center; gap: 8px;
            border: 1px solid var(--border); background: var(--card);
            border-radius: 999px; padding: 7px 14px;
            font-size: .78rem; font-weight: 500; color: var(--muted-foreground);
            box-shadow: 0 1px 3px color-mix(in oklab, var(--foreground) 5%, transparent);
            margin-bottom: 28px;
        }
        .badge .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--accent); flex-shrink: 0; }

        .logo-mark {
            display: inline-flex; align-items: center; justify-content: center;
            width: 60px; height: 60px;
            border-radius: 16px;
            background: var(--primary);
            margin-bottom: 24px;
        }

        .brand { font-family: 'Space Grotesk', sans-serif; font-size: 1.6rem; font-weight: 700; letter-spacing: -.4px; margin-bottom: 4px; }
        .brand .accent { color: var(--accent); }

        h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(1.9rem, 4.4vw, 2.6rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -.8px;
            margin: 20px 0 18px;
        }
        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .lede {
            font-size: 1.05rem;
            line-height: 1.7;
            color: var(--muted-foreground);
            margin-bottom: 36px;
        }

        .contact {
            display: inline-flex; align-items: center; gap: 8px;
            border-radius: 999px;
            font-size: .9rem; font-weight: 500;
            padding: 12px 24px;
            text-decoration: none;
            background: var(--primary);
            color: var(--primary-foreground);
            transition: background .2s;
        }
        .contact:hover { background: color-mix(in oklab, var(--primary) 90%, black); }

        .footer { position: absolute; bottom: 28px; left: 0; right: 0; text-align: center; font-size: .78rem; color: var(--muted-foreground); z-index: 1; }
    </style>
</head>
<body>

<div class="blob-1"></div>
<div class="blob-2"></div>

<div class="container">
    <div class="badge">
        <span class="dot"></span>
        Plataforma SaaS para obras sociales argentinas
    </div>

    <div class="logo-mark">
        <svg viewBox="0 0 32 32" width="34" height="34" aria-hidden="true">
            <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="var(--accent)" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="var(--primary-foreground)" stroke-width="2.2" stroke-linecap="round"/>
            <circle cx="16" cy="24.5" r="2.3" fill="var(--primary-foreground)"/>
        </svg>
    </div>
    <p class="brand">Salud<span class="accent">AR</span></p>

    <h1>Estamos construyendo <span class="text-gradient">algo nuevo</span></h1>

    <p class="lede">
        Gestión de autorizaciones, auditoría, salud mental, liquidaciones y afiliados,
        toda en un solo lugar. Muy pronto disponible.
    </p>

    <a href="mailto:contacto@saludar.com.ar" class="contact">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
        </svg>
        contacto@saludar.com.ar
    </a>
</div>

<p class="footer">© {{ date('Y') }} SaludAR. Todos los derechos reservados.</p>

</body>
</html>
