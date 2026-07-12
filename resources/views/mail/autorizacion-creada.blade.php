<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; color: #333; background: #f5f5f5; margin: 0; padding: 20px; }
    .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
    .header { background: {{ $tenant?->config('branding.color_primary', '#274156') }}; color: #fff; padding: 24px 30px; }
    .header h1 { margin: 0; font-size: 20px; }
    .header p { margin: 4px 0 0; opacity: .8; font-size: 13px; }
    .body { padding: 24px 30px; }
    .field { margin-bottom: 12px; }
    .label { font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: .5px; }
    .value { font-size: 15px; font-weight: 600; color: {{ $tenant?->config('branding.color_primary', '#274156') }}; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 20px 0; }
    .badge { display: inline-block; background: {{ $tenant?->config('branding.color_secondary', '#1c6e8c') }}; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 13px; }
    .footer { background: #f9f9f9; padding: 16px 30px; border-top: 1px solid #eee; font-size: 12px; color: #999; }
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Nueva autorización médica</h1>
        <p>{{ $tenant?->shortName() ?? 'Sistema' }} — Sistema de Gestión</p>
    </div>
    <div class="body">
        <p>Se ha cargado una nueva autorización en el sistema.</p>

        <div class="grid">
            <div class="field">
                <div class="label">Número</div>
                <div class="value">#{{ $autorizacion->ID_DOCUMENTO }}</div>
            </div>
            <div class="field">
                <div class="label">Estado</div>
                <div class="value"><span class="badge">{{ strtoupper($autorizacion->ESTADO) }}</span></div>
            </div>
            <div class="field">
                <div class="label">Práctica / Título</div>
                <div class="value">{{ $autorizacion->TITULO }}</div>
            </div>
            <div class="field">
                <div class="label">Tipo de gestión</div>
                <div class="value">{{ $autorizacion->TIPO_GESTION }}</div>
            </div>
            <div class="field">
                <div class="label">DNI afiliado</div>
                <div class="value">{{ $autorizacion->NRO_DOC }}</div>
            </div>
            @if($afiliado)
            <div class="field">
                <div class="label">Afiliado</div>
                <div class="value">{{ $afiliado->APELLIDO_NOMBRE }}</div>
            </div>
            @endif
            <div class="field">
                <div class="label">Prestador</div>
                <div class="value">{{ $autorizacion->PRESTADOR }}</div>
            </div>
            <div class="field">
                <div class="label">Profesional</div>
                <div class="value">{{ $autorizacion->PROFESIONAL ?: '—' }}</div>
            </div>
            <div class="field">
                <div class="label">Diagnóstico</div>
                <div class="value">{{ $autorizacion->DIAGNOSTICO ?: '—' }}</div>
            </div>
            <div class="field">
                <div class="label">Fecha orden</div>
                <div class="value">{{ $autorizacion->FECHA_ORDEN }}</div>
            </div>
            <div class="field">
                <div class="label">Vencimiento</div>
                <div class="value">{{ $autorizacion->FECHA_VENCIMIENTO }}</div>
            </div>
            <div class="field">
                <div class="label">Operador</div>
                <div class="value">{{ $autorizacion->USERNAME }} ({{ $autorizacion->INICIALES }})</div>
            </div>
        </div>

        @if($autorizacion->DESCRIPCION)
        <div class="field">
            <div class="label">Descripción</div>
            <div style="font-size:14px; padding: 10px; background:#f9f9f9; border-radius:4px; margin-top:4px;">
                {{ $autorizacion->DESCRIPCION }}
            </div>
        </div>
        @endif

        @if($autorizacion->OBSERVACIONES)
        <div class="field" style="margin-top:12px">
            <div class="label">Observaciones</div>
            <div style="font-size:14px; padding: 10px; background:#f9f9f9; border-radius:4px; margin-top:4px;">
                {{ $autorizacion->OBSERVACIONES }}
            </div>
        </div>
        @endif
    </div>
    <div class="footer">
        Enviado automáticamente por {{ $tenant?->shortName() ?? 'Sistema' }} · {{ now()->format('d/m/Y H:i') }}
    </div>
</div>
</body>
</html>
