<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>{{ $tenant?->shortName() ?? 'Sistema' }} - Iniciar Sesión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --color-primary: {{ $tenant?->config('branding.color_primary', '#274156') }};
            --color-secondary: {{ $tenant?->config('branding.color_secondary', '#1c6e8c') }};
        }
        * { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(160deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            background-attachment: fixed;
        }

        /* Blobs decorativos sutiles — se ocultan en mobile para no competir con el card */
        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(60px);
            background: rgba(255,255,255,.12);
            z-index: 0;
        }
        body::before { width: 320px; height: 320px; top: -80px; left: -80px; }
        body::after  { width: 260px; height: 260px; bottom: -60px; right: -60px; }

        .login-card {
            position: relative;
            z-index: 1;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 70px -12px rgba(0,0,0,.35);
            padding: 40px 36px;
            width: 100%;
            max-width: 400px;
            animation: rise .45s cubic-bezier(.16,1,.3,1) both;
        }
        @keyframes rise {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-logo { text-align: center; margin-bottom: 28px; }
        .login-logo img {
            max-height: 56px;
            max-width: 180px;
            object-fit: contain;
            margin-bottom: 10px;
        }
        .login-logo .logo-fallback {
            width: 56px; height: 56px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: #fff; font-size: 1.4rem;
        }
        .login-logo h1 {
            color: #0f172a;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -.01em;
            margin: 0 0 2px;
        }
        .login-logo p {
            color: #64748b;
            font-size: .85rem;
            margin: 0;
        }

        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: .78rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }
        .field-input {
            position: relative;
            display: flex;
            align-items: center;
        }
        .field-input i {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: .9rem;
            pointer-events: none;
            transition: color .15s;
        }
        .field-input input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px 12px 40px;
            font-size: .95rem;
            color: #0f172a;
            background: #f8fafc;
            transition: border-color .15s, background .15s, box-shadow .15s;
        }
        .field-input input::placeholder { color: #94a3b8; }
        .field-input input:focus {
            outline: none;
            border-color: var(--color-secondary);
            background: #fff;
            box-shadow: 0 0 0 3.5px color-mix(in srgb, var(--color-secondary) 18%, transparent);
        }
        .field-input input:focus ~ i { color: var(--color-secondary); }

        .remember-row {
            display: flex;
            align-items: center;
            margin-bottom: 22px;
        }
        .remember-row label {
            font-size: .85rem;
            color: #64748b;
            margin: 0;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            border: none;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: #fff;
            padding: 13px;
            border-radius: 10px;
            font-weight: 700;
            font-size: .95rem;
            letter-spacing: .01em;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: transform .15s, box-shadow .15s, opacity .15s;
            box-shadow: 0 8px 20px -6px color-mix(in srgb, var(--color-secondary) 60%, transparent);
        }
        .btn-login:hover { transform: translateY(-1px); opacity: .95; color: #fff; }
        .btn-login:active { transform: translateY(0); }

        .login-alert {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: .85rem;
            margin-bottom: 18px;
        }
        .login-alert i { margin-top: 2px; }

        /* Mobile: card más compacto y sin tanto aire alrededor */
        @media (max-width: 420px) {
            body { padding: 12px; }
            .login-card { padding: 30px 22px; border-radius: 16px; }
            body::before, body::after { display: none; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            @php
                $logoPath = $tenant ? storage_path('app/tenants/' . $tenant->slug . '/logo.png') : null;
            @endphp
            @if($logoPath && file_exists($logoPath))
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}" alt="{{ $tenant?->shortName() }}">
            @else
                <div class="logo-fallback">
                    <svg viewBox="0 0 32 32" width="56" height="56" aria-hidden="true">
                        <path d="M6 20 A10 10 0 0 1 26 20" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M10 20 A6 6 0 0 1 22 20" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" opacity=".85"/>
                        <circle cx="16" cy="24.5" r="2.2" fill="#ffffff"/>
                    </svg>
                </div>
            @endif
            <h1>{{ $tenant?->shortName() ?? 'Sistema' }}</h1>
            <p>{{ $tenant?->name ?? 'Sistema de Gestión' }}</p>
        </div>

        @if($errors->any())
            <div class="login-alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first('username') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="field">
                <label for="username">Usuario</label>
                <div class="field-input">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           placeholder="Nombre de usuario" autocomplete="username" required autofocus>
                </div>
            </div>

            <div class="field">
                <label for="password">Contraseña</label>
                <div class="field-input">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Contraseña" autocomplete="current-password" required>
                </div>
            </div>

            <div class="remember-row">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                    <label class="custom-control-label" for="remember">Recordarme</label>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket"></i> Iniciar sesión
            </button>
        </form>
    </div>
</body>
</html>
