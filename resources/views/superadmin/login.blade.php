<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaludAR Admin — Acceso</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #0f172a; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-box { background: #1e293b; border-radius: 12px; padding: 2.5rem; width: 100%; max-width: 380px; }
        .login-brand { font-size: 1.6rem; font-weight: 700; color: #fff; margin-bottom: 1.5rem; text-align: center; }
        .login-brand span { color: #6366f1; }
        .form-control { background: #0f172a; border-color: #334155; color: #e2e8f0; }
        .form-control:focus { background: #0f172a; border-color: #6366f1; color: #e2e8f0; box-shadow: 0 0 0 2px rgba(99,102,241,.25); }
        .btn-za { background: #6366f1; border-color: #6366f1; color: #fff; width: 100%; }
        .btn-za:hover { background: #4f46e5; border-color: #4f46e5; color: #fff; }
        label { color: #94a3b8; font-size: .875rem; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-brand">SaludAR <span>Admin</span></div>

    @if($errors->any())
        <div class="alert alert-danger py-2 text-sm">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('superadmin.login.post') }}">
        @csrf
        <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="password" class="form-control" autofocus required>
        </div>
        <button type="submit" class="btn btn-za mt-2">Ingresar</button>
    </form>
</div>
</body>
</html>
