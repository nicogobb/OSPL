<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #000; }

table.header-wrap { width: 100%; margin-bottom: 10px; border-collapse: collapse; }
table.header-wrap td { vertical-align: middle; }
.header-logo { width: 25%; text-align: center; }
.header-logo img { max-width: 70px; max-height: 50px; }
.header-org { width: 75%; }

table.header-info { width: 100%; border-collapse: collapse; }
table.header-info td { padding: 4px 8px; text-align: center; font-size: 10px; border: 1px solid #ccc; }
.header-org-name { background-color: #0a534c; color: #fff; font-weight: bold; font-size: 11px; }

table.data { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
table.data td { padding: 5px 6px; border: 1px solid #ccc; font-size: 10px; vertical-align: top; }
table.data td.section-title {
    background-color: #0a534c;
    color: #fff;
    font-weight: bold;
    text-align: center;
    font-size: 10px;
    padding: 4px 6px;
}
table.data td.label { color: #333; width: 35%; }
table.data td.num-orden {
    text-align: center;
    font-size: 13px;
    font-weight: bold;
    border: 1px solid #ccc;
    padding: 5px;
    background-color: #0a534c;
    color: #fff;
}
.conformidad td { height: 22px; }
</style>
</head>
<body>

{{-- ENCABEZADO --}}
<table class="header-wrap">
    <tr>
        <td class="header-logo">
            @php
                $logoPath = storage_path('app/tenants/' . ($tenant?->slug ?? '_') . '/logo.png');
                $logoSrc  = file_exists($logoPath)
                    ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
                    : null;
            @endphp
            @if($logoSrc)
                <img src="{{ $logoSrc }}" alt="{{ $tenant?->shortName() ?? 'OS' }}">
            @endif
        </td>
        <td class="header-org">
            <table class="header-info">
                <tr><td class="header-org-name">{{ $tenant?->name ?? 'Obra Social' }}</td></tr>
                @if($tenant?->config('branding.phone'))
                <tr><td>Teléfono: {{ $tenant->config('branding.phone') }}</td></tr>
                @endif
            </table>
        </td>
    </tr>
</table>

{{-- NÚMERO DE ORDEN --}}
<table class="data">
    <tr><td class="num-orden">Número de orden: {{ $urgente->ID_DOCUMENTO }}</td></tr>
</table>

{{-- DATOS DEL AFILIADO --}}
<table class="data">
    <tr><td colspan="2" class="section-title">Datos del afiliado</td></tr>
    <tr>
        <td class="label" style="width:40%">Apellido y Nombre</td>
        <td>{{ $urgente->APELLIDO_NOMBRE ?: ($afiliado->APELLIDO_NOMBRE ?? '—') }}</td>
    </tr>
    <tr>
        <td class="label">DNI</td>
        <td>{{ $urgente->NRO_DOC }}</td>
    </tr>
</table>

{{-- DATOS DE LA PRESTACIÓN --}}
@php
    $prestadorObj = \App\Models\Prestador::where('NOMBRE', $urgente->PRESTADOR)->first();
@endphp
<table class="data">
    <tr><td colspan="2" class="section-title">Datos de la prestación</td></tr>
    <tr>
        <td class="label" style="width:35%">Autorizado por</td>
        <td>Auditoría {{ $tenant?->shortName() ?? 'OS' }}{{ $urgente->INICIALES ? ' - ' . $urgente->INICIALES : '' }}</td>
    </tr>
    <tr>
        <td class="label">Emisión</td>
        <td>{{ $urgente->ORIGEN ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Tipo prestación</td>
        <td>{{ $urgente->TITULO }}</td>
    </tr>
    <tr>
        <td class="label">Detalle de la prestación</td>
        <td>{{ $urgente->ESPECIFICACION ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Diagnóstico</td>
        <td>{{ $urgente->DIAGNOSTICO ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Prestador</td>
        <td>
            @if($urgente->PRESTADOR === 'OTRO')
                OTRO
            @else
                {{ $urgente->PRESTADOR }}
                @if($prestadorObj)
                    , {{ $prestadorObj->DIRECCION }}, {{ $prestadorObj->TELEFONO }}
                @endif
            @endif
        </td>
    </tr>
    @if($urgente->PRESTADOR === 'OTRO' && $urgente->ESPECIFICACION_PREST)
    <tr>
        <td class="label"><strong>Especificar prestador</strong></td>
        <td><strong>{{ $urgente->ESPECIFICACION_PREST }}</strong></td>
    </tr>
    @endif
    <tr>
        <td class="label">Profesional</td>
        <td>{{ $urgente->PROFESIONAL ?: '—' }}</td>
    </tr>
</table>

{{-- OBSERVACIONES --}}
<table class="data">
    <tr><td class="section-title">Observaciones</td></tr>
    <tr><td style="min-height:16px">{{ $urgente->OBSERVACIONES ?: '—' }}</td></tr>
</table>

{{-- FECHAS --}}
<table class="data">
    <tr>
        <td style="width:33%;text-align:center;font-weight:bold">Fecha prescripción</td>
        <td style="width:33%;text-align:center;font-weight:bold">Fecha autorizado</td>
        <td style="width:33%;text-align:center;font-weight:bold">Fecha vencimiento</td>
    </tr>
    <tr>
        <td style="text-align:center;background:#e0e0e0">{{ $urgente->FECHA_ORDEN ?: '—' }}</td>
        <td style="text-align:center;background:#e0e0e0">{{ $urgente->FECHA_AUTORIZADO ?: '—' }}</td>
        <td style="text-align:center;background:#e0e0e0">{{ $urgente->FECHA_VENCIMIENTO ?: '—' }}</td>
    </tr>
</table>

{{-- CONFORMIDAD DEL PACIENTE --}}
<table class="data conformidad" style="margin-top:8px">
    <tr><td colspan="4" class="section-title">Conformidad del paciente</td></tr>
    <tr>
        <td style="width:25%;text-align:center;font-weight:bold">Apellido y nombre</td>
        <td style="width:25%;text-align:center;font-weight:bold">DNI</td>
        <td style="width:25%;text-align:center;font-weight:bold">Firma</td>
        <td style="width:25%;text-align:center;font-weight:bold">Fecha recibido</td>
    </tr>
    <tr>
        <td style="height:22px">&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
    </tr>
</table>

{{-- ADJUNTOS --}}
<table class="data" style="margin-top:8px">
    <tr><td class="section-title">Adjuntos</td></tr>
    <tr>
        <td>
            @if(count($imagenes) > 0)
                @php
                    $maxH = count($imagenes) <= 3 ? '160px' : (count($imagenes) <= 5 ? '90px' : '55px');
                @endphp
                @foreach($imagenes as $img)
                    <img src="{{ $img }}" style="max-height:{{ $maxH }};max-width:{{ $maxH }};margin:3px;border:1px solid #ddd">
                @endforeach
            @else
                <span style="color:#999">No había adjuntos.</span>
            @endif
        </td>
    </tr>
</table>

</body>
</html>
