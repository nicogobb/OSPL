<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaludAR — Próximamente</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            color: #1e293b;
            padding: 24px;
        }

        .container {
            text-align: center;
            max-width: 480px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: #274156;
            margin-bottom: 32px;
        }

        .brand {
            font-size: 1.75rem;
            font-weight: 700;
            color: #274156;
            margin-bottom: 8px;
            letter-spacing: -.02em;
        }

        .tagline {
            font-size: 1.05rem;
            color: #64748b;
            font-weight: 400;
            line-height: 1.6;
            margin-bottom: 48px;
        }

        .divider {
            width: 48px;
            height: 3px;
            background: #1c6e8c;
            border-radius: 2px;
            margin: 0 auto 48px;
        }

        .message {
            font-size: .95rem;
            color: #475569;
            line-height: 1.7;
            margin-bottom: 40px;
        }

        .contact {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .875rem;
            color: #1c6e8c;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 20px;
            border: 1.5px solid #1c6e8c;
            border-radius: 8px;
            transition: background .15s, color .15s;
        }
        .contact:hover { background: #1c6e8c; color: #fff; }

        .footer {
            margin-top: 64px;
            font-size: .78rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo">
        <svg viewBox="0 0 32 32" width="64" height="64" aria-hidden="true">
            <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="#4fb0a5" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
            <circle cx="16" cy="24.5" r="2.2" fill="#ffffff"/>
        </svg>
    </div>

    <h1 class="brand">Salud<span style="color:#4fb0a5">AR</span></h1>
    <p class="tagline">Gestión moderna para obras sociales</p>

    <div class="divider"></div>

    <p class="message">
        Estamos trabajando para lanzar nuestra plataforma.<br>
        Muy pronto vas a poder gestionar tu obra social<br>de forma simple, segura y desde cualquier lugar.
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
