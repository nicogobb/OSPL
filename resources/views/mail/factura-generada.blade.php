<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; color: #333; background: #f5f5f5; margin: 0; padding: 20px; }
    .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
    .header { background: #274156; color: #fff; padding: 24px 30px; }
    .header h1 { margin: 0; font-size: 20px; }
    .header p { margin: 4px 0 0; opacity: .8; font-size: 13px; }
    .body { padding: 24px 30px; }
    .field { margin-bottom: 12px; }
    .label { font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: .5px; }
    .value { font-size: 15px; font-weight: 600; color: #274156; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 20px 0; }
    .btn { display: inline-block; background: #1c6e8c; color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600; font-size: 14px; margin-top: 8px; }
    .footer { background: #f9f9f9; padding: 16px 30px; border-top: 1px solid #eee; font-size: 12px; color: #999; }
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Factura generada</h1>
        <p>Suscripción mensual SaludAR</p>
    </div>
    <div class="body">
        <div class="grid">
            <div class="field">
                <div class="label">Cliente</div>
                <div class="value">{{ $pago->subscription->tenant->name }}</div>
            </div>
            <div class="field">
                <div class="label">Monto</div>
                <div class="value">${{ number_format($pago->monto, 0, ',', '.') }}</div>
            </div>
            <div class="field">
                <div class="label">Comprobante</div>
                <div class="value">{{ $pago->tusfacturas_comprobante_id }}</div>
            </div>
            <div class="field">
                <div class="label">Fecha de pago</div>
                <div class="value">{{ $pago->pagado_at?->format('d/m/Y') }}</div>
            </div>
        </div>

        @if($pago->tusfacturas_pdf_url)
        <a href="{{ $pago->tusfacturas_pdf_url }}" class="btn">Descargar factura (PDF)</a>
        @endif
    </div>
    <div class="footer">
        Enviado automáticamente por SaludAR · {{ now()->format('d/m/Y H:i') }}
    </div>
</div>
</body>
</html>
