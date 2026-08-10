<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
@include('pdf.partials.estilos')
</head>
<body>

@php
    $prestadorObj = \App\Models\Prestador::where('NOMBRE', $urgente->PRESTADOR)->first();
@endphp

<div class="sheet">
    @include('pdf.partials.header', [
        'eyebrow' => 'Autorización urgente',
        'titulo' => 'Autorización urgente',
        'numeroLabel' => 'Número de orden',
        'numero' => $urgente->ID_DOCUMENTO,
    ])

    <div class="body-pad">
        {{-- DATOS DEL AFILIADO --}}
        <div class="section">
            <div class="section-title">Datos del afiliado</div>
            <table class="fields">
                <tr>
                    <td class="label">Apellido y nombre</td>
                    <td class="value">{{ $urgente->APELLIDO_NOMBRE ?: ($afiliado->APELLIDO_NOMBRE ?? '—') }}</td>
                </tr>
                <tr>
                    <td class="label">DNI</td>
                    <td class="value">{{ $urgente->NRO_DOC }}</td>
                </tr>
            </table>
        </div>

        {{-- DATOS DE LA PRESTACIÓN --}}
        <div class="section">
            <div class="section-title">Datos de la prestación</div>
            <table class="fields">
                <tr>
                    <td class="label">Autorizado por</td>
                    <td class="value">Auditoría {{ $tenant?->shortName() ?? 'OS' }}{{ $urgente->INICIALES ? ' - ' . $urgente->INICIALES : '' }}</td>
                </tr>
                <tr>
                    <td class="label">Emisión</td>
                    <td class="value">{{ $urgente->ORIGEN ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Tipo de prestación</td>
                    <td class="value">{{ $urgente->TITULO }}</td>
                </tr>
                <tr>
                    <td class="label">Detalle de la prestación</td>
                    <td class="value">{{ $urgente->ESPECIFICACION ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Diagnóstico</td>
                    <td class="value">{{ $urgente->DIAGNOSTICO ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Prestador</td>
                    <td class="value">
                        @if($urgente->PRESTADOR === 'OTRO')
                            OTRO
                        @else
                            {{ $urgente->PRESTADOR }}
                            @if($prestadorObj)
                                &middot; {{ $prestadorObj->DIRECCION }} &middot; {{ $prestadorObj->TELEFONO }}
                            @endif
                        @endif
                    </td>
                </tr>
                @if($urgente->PRESTADOR === 'OTRO' && $urgente->ESPECIFICACION_PREST)
                <tr>
                    <td class="label">Especificar prestador</td>
                    <td class="value">{{ $urgente->ESPECIFICACION_PREST }}</td>
                </tr>
                @endif
                <tr>
                    <td class="label">Profesional</td>
                    <td class="value">{{ $urgente->PROFESIONAL ?: '—' }}</td>
                </tr>
            </table>
        </div>

        {{-- OBSERVACIONES --}}
        <div class="section">
            <div class="section-title">Observaciones</div>
            <div class="obs-box">{{ $urgente->OBSERVACIONES ?: '—' }}</div>
        </div>

        {{-- VIGENCIA --}}
        <div class="section">
            <div class="section-title">Vigencia</div>
            <table class="vigencia">
                <tr>
                    <td>
                        <div class="v-label">Fecha prescripción</div>
                        <div class="v-value">{{ $urgente->FECHA_ORDEN ?: '—' }}</div>
                    </td>
                    <td>
                        <div class="v-label">Fecha autorizado</div>
                        <div class="v-value">{{ $urgente->FECHA_AUTORIZADO ?: '—' }}</div>
                    </td>
                    <td>
                        <div class="v-label">Fecha vencimiento</div>
                        <div class="v-value">{{ $urgente->FECHA_VENCIMIENTO ?: '—' }}</div>
                    </td>
                </tr>
            </table>
        </div>

        @include('pdf.partials.conformidad')
        @include('pdf.partials.adjuntos')
    </div>
</div>

@include('pdf.partials.footer', [
    'numeroLabel' => 'Orden N°',
    'numero' => $urgente->ID_DOCUMENTO,
])

</body>
</html>
