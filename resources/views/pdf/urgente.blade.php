<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
    .header { background: #c0392b; color: white; padding: 14px 20px; }
    .header h1 { font-size: 16px; }
    .num { font-size: 22px; font-weight: bold; float: right; margin-top: -30px; }
    .content { padding: 16px 20px; }
    .section-title { background: #c0392b; color: white; padding: 4px 10px; font-size: 10px; text-transform: uppercase; margin-bottom: 8px; }
    table.fields { width: 100%; border-collapse: collapse; }
    table.fields td { padding: 4px 8px; border-bottom: 1px solid #eee; vertical-align: top; }
    table.fields td.label { color: #666; width: 35%; font-size: 10px; }
    table.fields td.value { font-weight: bold; }
    .footer { position: fixed; bottom: 0; width: 100%; padding: 6px 20px; border-top: 1px solid #ddd; font-size: 9px; color: #999; }
</style>
</head>
<body>
<div class="header">
    <h1>OSPL — Autorización URGENTE</h1>
    <div class="num">#{{ $urgente->ID_DOCUMENTO }}</div>
</div>
<div class="content">
    @if($afiliado)
    <div class="section-title">Afiliado</div>
    <table class="fields" style="margin-bottom:14px">
        <tr><td class="label">Nombre</td><td class="value">{{ $afiliado->APELLIDO_NOMBRE }}</td><td class="label">DNI</td><td class="value">{{ $afiliado->NRO_DOC }}</td></tr>
        <tr><td class="label">Prestación</td><td class="value">{{ $afiliado->PRESTACION }}</td><td class="label">Provincia</td><td class="value">{{ $afiliado->PROVINCIA }}</td></tr>
    </table>
    @endif
    <div class="section-title">Autorización Urgente</div>
    <table class="fields">
        <tr><td class="label">Práctica</td><td class="value" colspan="3">{{ $urgente->TITULO }}</td></tr>
        <tr><td class="label">Diagnóstico</td><td class="value" colspan="3">{{ $urgente->DIAGNOSTICO ?: '—' }}</td></tr>
        <tr><td class="label">Prestador</td><td class="value">{{ $urgente->PRESTADOR }}</td><td class="label">Estado</td><td class="value">{{ strtoupper($urgente->ESTADO) }}</td></tr>
        <tr><td class="label">Fecha carga</td><td class="value">{{ $urgente->FECHA_CARGA }}</td><td class="label">Operador</td><td class="value">{{ $urgente->USERNAME }}</td></tr>
        <tr><td class="label">Descripción</td><td class="value" colspan="3">{{ $urgente->DESCRIPCION ?: '—' }}</td></tr>
        <tr><td class="label">Observaciones</td><td class="value" colspan="3">{{ $urgente->OBSERVACIONES ?: '—' }}</td></tr>
    </table>
</div>
<div class="footer">OSPL — Urgente #{{ $urgente->ID_DOCUMENTO }} — {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
