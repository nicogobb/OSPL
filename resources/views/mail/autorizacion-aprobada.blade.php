<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; color: #333; margin: 0; padding: 20px; background: #f5f5f5; }
    .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; }
    .header { background: #1c6e8c; color: #fff; padding: 24px 30px; }
    .header h1 { margin: 0; font-size: 20px; }
    .body { padding: 24px 30px; }
    .field { margin-bottom: 12px; }
    .label { font-size: 11px; color: #888; text-transform: uppercase; }
    .value { font-size: 15px; font-weight: 600; }
    .footer { background: #f9f9f9; padding: 16px 30px; border-top: 1px solid #eee; font-size: 12px; color: #999; }
</style>
</head>
<body>
<div class="container">
    <div class="header"><h1>Autorización aprobada</h1></div>
    <div class="body">
        <p>La siguiente autorización fue revisada y aprobada por auditoría médica:</p>
        <div class="field"><div class="label">Número</div><div class="value">#{{ $autorizacion->ID_DOCUMENTO }}</div></div>
        <div class="field"><div class="label">Afiliado (DNI)</div><div class="value">{{ $autorizacion->NRO_DOC }}</div></div>
        <div class="field"><div class="label">Práctica</div><div class="value">{{ $autorizacion->TITULO }}</div></div>
        <div class="field"><div class="label">Auditor</div><div class="value">{{ $autorizacion->AUDITOR }}</div></div>
    </div>
    <div class="footer">{{ $tenant?->shortName() ?? 'Sistema' }} · {{ now()->format('d/m/Y H:i') }}</div>
</div>
</body>
</html>
