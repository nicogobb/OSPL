<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>{{ $tenant?->shortName() ?? 'Sistema' }} - Módulo no disponible</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <style>
        :root {
            --color-primary: {{ $tenant?->config('branding.color_primary', '#274156') }};
            --color-secondary: {{ $tenant?->config('branding.color_secondary', '#1c6e8c') }};
        }
        body {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .msg-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 460px;
            text-align: center;
        }
        .msg-card i.icon-main {
            font-size: 3.5rem;
            color: var(--color-primary);
        }
        .msg-card h1 {
            color: var(--color-primary);
            font-size: 1.5rem;
            font-weight: 700;
            margin: 16px 0 8px;
        }
        .msg-card p { color: #6c757d; }
        .btn-volver {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            border: none;
            color: #fff;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-volver:hover { opacity: 0.9; color: #fff; }
    </style>
</head>
<body>
    <div class="msg-card">
        <i class='fa-solid fa-lock icon-main'></i>
        <h1>Módulo no disponible</h1>
        <p>
            Este módulo no está habilitado para <strong>{{ $tenant?->name ?? 'tu obra social' }}</strong> en este momento.
            Si creés que esto es un error, contactá al administrador del sistema.
        </p>
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-volver">
                <i class='fa-solid fa-right-from-bracket'></i> Cerrar sesión
            </button>
        </form>
    </div>
</body>
</html>
