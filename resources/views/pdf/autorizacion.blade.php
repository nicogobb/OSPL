<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
@include('pdf.partials.estilos')
</head>
<body>

<div class="sheet">
    @include('pdf.partials.header', [
        'eyebrow' => 'Autorización de prestación',
        'titulo' => 'Orden médica',
        'numeroLabel' => 'Número de orden',
        'numero' => $autorizacion->ID_DOCUMENTO,
    ])

    <div class="body-pad">
        {{-- DATOS DEL AFILIADO --}}
        <div class="section">
            <div class="section-title">Datos del afiliado</div>
            <table class="fields">
                <tr>
                    <td class="label">Apellido y nombre</td>
                    <td class="value">{{ $afiliado->APELLIDO_NOMBRE ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">DNI</td>
                    <td class="value">{{ $autorizacion->NRO_DOC }}</td>
                </tr>
            </table>
        </div>

        {{-- DATOS DE LA PRESTACIÓN --}}
        <div class="section">
            <div class="section-title">Datos de la prestación</div>
            <table class="fields">
                <tr>
                    <td class="label">Autorizado por</td>
                    <td class="value">Auditoría {{ $tenant?->shortName() ?? 'OS' }}</td>
                </tr>
                <tr>
                    <td class="label">Emisión</td>
                    <td class="value">{{ $autorizacion->ORIGEN ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Tipo de prestación</td>
                    <td class="value">{{ $autorizacion->TITULO }}</td>
                </tr>
                <tr>
                    <td class="label">Detalle de la prestación</td>
                    <td class="value">{{ $autorizacion->ESPECIFICACION ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Diagnóstico</td>
                    <td class="value">{{ $autorizacion->DIAGNOSTICO ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Prestador</td>
                    <td class="value">
                        @if($autorizacion->PRESTADOR === 'OTRO')
                            OTRO
                        @else
                            {{ $autorizacion->PRESTADOR }}
                            @if($prestador)
                                &middot; {{ $prestador->DIRECCION }} &middot; {{ $prestador->TELEFONO }}
                            @endif
                        @endif
                    </td>
                </tr>
                @if($autorizacion->PRESTADOR === 'OTRO' && $autorizacion->ESPECIFICACION_PREST)
                <tr>
                    <td class="label">Especificar prestador</td>
                    <td class="value">{{ $autorizacion->ESPECIFICACION_PREST }}</td>
                </tr>
                @endif
                <tr>
                    <td class="label">Profesional</td>
                    <td class="value">{{ $autorizacion->PROFESIONAL ?: '—' }}</td>
                </tr>
            </table>
        </div>

        {{-- VIGENCIA --}}
        <div class="section">
            <div class="section-title">Vigencia</div>
            <table class="vigencia">
                <tr>
                    <td>
                        <div class="v-label">Fecha prescripción</div>
                        <div class="v-value">{{ $autorizacion->FECHA_ORDEN ?: '—' }}</div>
                    </td>
                    <td>
                        <div class="v-label">Fecha autorizado</div>
                        <div class="v-value">{{ $autorizacion->FECHA_AUTORIZADO ?: '—' }}</div>
                    </td>
                    <td>
                        <div class="v-label">Fecha vencimiento</div>
                        <div class="v-value">{{ $autorizacion->FECHA_VENCIMIENTO ?: '—' }}</div>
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
    'numero' => $autorizacion->ID_DOCUMENTO,
])

</body>
</html>
