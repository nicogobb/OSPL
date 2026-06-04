<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
    .header { background: #274156; color: white; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
    .header h1 { font-size: 16px; margin: 0; }
    .header .num { font-size: 22px; font-weight: bold; }
    .content { padding: 16px 20px; }
    .section { margin-bottom: 14px; }
    .section-title { background: #1c6e8c; color: white; padding: 4px 10px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
    table.fields { width: 100%; border-collapse: collapse; }
    table.fields td { padding: 4px 8px; border-bottom: 1px solid #eee; vertical-align: top; }
    table.fields td.label { color: #666; width: 35%; font-size: 10px; }
    table.fields td.value { font-weight: bold; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; }
    .badge-pendiente { background: #ffc107; color: #212529; }
    .badge-finalizado { background: #28a745; color: white; }
    .badge-rechazada  { background: #dc3545; color: white; }
    .text-box { background: #f8f8f8; border: 1px solid #ddd; padding: 8px; border-radius: 3px; font-size: 10px; margin-top: 4px; }
    .footer { position: fixed; bottom: 0; left: 0; right: 0; padding: 8px 20px; border-top: 1px solid #ddd; font-size: 9px; color: #999; display: flex; justify-content: space-between; }
    .two-col { display: flex; gap: 16px; }
    .two-col > div { flex: 1; }
</style>
</head>
<body>

<div class="header">
    <div>
        <h1>OSPL — Autorización Médica</h1>
        <div style="font-size:11px; opacity:.8; margin-top:2px">{{ now()->format('d/m/Y H:i') }}</div>
    </div>
    <div class="num">#{{ $autorizacion->ID_DOCUMENTO }}</div>
</div>

<div class="content">

    @if($afiliado)
    <div class="section">
        <div class="section-title">Afiliado</div>
        <table class="fields">
            <tr><td class="label">Nombre y apellido</td><td class="value">{{ $afiliado->APELLIDO_NOMBRE }}</td><td class="label">DNI</td><td class="value">{{ $afiliado->NRO_DOC }}</td></tr>
            <tr><td class="label">CUIL</td><td class="value">{{ $afiliado->CUIL }}</td><td class="label">Prestación</td><td class="value">{{ $afiliado->PRESTACION }}</td></tr>
            <tr><td class="label">Provincia</td><td class="value">{{ $afiliado->PROVINCIA }}</td><td class="label">Celular</td><td class="value">{{ $afiliado->CELULAR ?: $afiliado->TELEFONO }}</td></tr>
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Datos de la Autorización</div>
        <table class="fields">
            <tr>
                <td class="label">Estado</td>
                <td class="value">
                    <span class="badge badge-{{ strtolower($autorizacion->ESTADO) === 'finalizado' ? 'finalizado' : (strtolower($autorizacion->ESTADO) === 'pendiente' ? 'pendiente' : 'rechazada') }}">
                        {{ strtoupper($autorizacion->ESTADO) }}
                    </span>
                </td>
                <td class="label">Tipo gestión</td>
                <td class="value">{{ $autorizacion->TIPO_GESTION }}</td>
            </tr>
            <tr><td class="label">Práctica / Título</td><td class="value" colspan="3">{{ $autorizacion->TITULO }}</td></tr>
            <tr><td class="label">Diagnóstico</td><td class="value" colspan="3">{{ $autorizacion->DIAGNOSTICO ?: '—' }}</td></tr>
            <tr><td class="label">Prestador</td><td class="value">{{ $autorizacion->PRESTADOR }}</td><td class="label">Profesional</td><td class="value">{{ $autorizacion->PROFESIONAL ?: '—' }}</td></tr>
            <tr><td class="label">Fecha orden</td><td class="value">{{ $autorizacion->FECHA_ORDEN }}</td><td class="label">Vencimiento</td><td class="value">{{ $autorizacion->FECHA_VENCIMIENTO }}</td></tr>
            <tr><td class="label">Fecha carga</td><td class="value">{{ $autorizacion->FECHA_CARGA }}</td><td class="label">Operador</td><td class="value">{{ $autorizacion->USERNAME }} ({{ $autorizacion->INICIALES }})</td></tr>
            <tr><td class="label">Destino</td><td class="value">{{ $autorizacion->DESTINO }}</td><td class="label">Urgente</td><td class="value">{{ $autorizacion->URGENTE }}</td></tr>
        </table>
    </div>

    @if($autorizacion->DESCRIPCION || $autorizacion->ESPECIFICACION || $autorizacion->OBSERVACIONES)
    <div class="section">
        <div class="section-title">Detalle</div>
        @if($autorizacion->DESCRIPCION)
        <div style="margin-bottom:8px"><div style="font-size:10px;color:#666;margin-bottom:2px">Descripción</div><div class="text-box">{{ $autorizacion->DESCRIPCION }}</div></div>
        @endif
        @if($autorizacion->OBSERVACIONES)
        <div><div style="font-size:10px;color:#666;margin-bottom:2px">Observaciones</div><div class="text-box">{{ $autorizacion->OBSERVACIONES }}</div></div>
        @endif
    </div>
    @endif

    @if($autorizacion->MOTIVO_RECHAZO)
    <div class="section">
        <div class="section-title" style="background:#c0392b">Motivo de rechazo</div>
        <div class="text-box" style="border-color:#c0392b">{{ $autorizacion->MOTIVO_RECHAZO }} — {{ $autorizacion->USER_RECHAZO }}</div>
    </div>
    @endif

</div>

<div class="footer">
    <span>OSPL — Sistema de Gestión</span>
    <span>Autorización #{{ $autorizacion->ID_DOCUMENTO }} — Impreso {{ now()->format('d/m/Y H:i') }}</span>
</div>

</body>
</html>
