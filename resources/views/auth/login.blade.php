<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>{{ $tenant?->shortName() ?? 'Sistema' }} - Iniciar Sesión</title>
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
        .login-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo i {
            font-size: 3.5rem;
            color: var(--color-primary);
        }
        .login-logo h1 {
            color: var(--color-primary);
            font-size: 1.8rem;
            font-weight: 700;
            margin: 8px 0 4px;
        }
        .login-logo p {
            color: #6c757d;
            font-size: 0.85rem;
        }
        .form-control:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 0.2rem rgba(28, 110, 140, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            border: none;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: opacity 0.2s;
        }
        .btn-login:hover { opacity: 0.9; color: #fff; }
        .input-group-text { background: #f8f9fa; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus ~ .input-group-append .input-group-text { border-color: var(--color-secondary); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <i class='fa-solid fa-plus'></i>
            <h1>{{ $tenant?->shortName() ?? 'Sistema' }}</h1>
            <p>{{ $tenant?->name ?? 'Sistema de Gestión' }}</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger alert-sm py-2">
                <i class='fa-solid fa-circle-exclamation'></i>
                {{ $errors->first('username') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label for="username" class="text-muted small font-weight-bold">Usuario</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class='fa-solid fa-user'></i></span>
                    </div>
                    <input type="text" class="form-control" id="username" name="username"
                           value="{{ old('username') }}" placeholder="Nombre de usuario" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="text-muted small font-weight-bold">Contraseña</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class='fa-solid fa-lock'></i></span>
                    </div>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Contraseña" required>
                </div>
            </div>

            <div class="form-group d-flex justify-content-between align-items-center">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                    <label class="custom-control-label text-muted small" for="remember">Recordarme</label>
                </div>
            </div>

            <button type="submit" class="btn btn-login btn-block">
                <i class='fa-solid fa-right-to-bracket'></i> Iniciar Sesión
            </button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
