<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
@include('pdf.partials.estilos')
</head>
<body>

<div class="sheet">
    @include('pdf.partials.header', [
        'eyebrow' => 'Traslado programado',
        'titulo' => 'Orden de traslado',
        'numeroLabel' => 'Número de orden',
        'numero' => $traslado->ID,
    ])

    <div class="body-pad">
        {{-- DATOS DEL PACIENTE --}}
        <div class="section">
            <div class="section-title">Datos del paciente</div>
            <table class="fields">
                <tr>
                    <td class="label">Apellido y nombre</td>
                    <td class="value">{{ $traslado->APEYNOM ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">DNI</td>
                    <td class="value">{{ $traslado->NRO_DOC }}</td>
                </tr>
                <tr>
                    <td class="label">Piso / Habitación / Cama</td>
                    <td class="value">{{ $traslado->PISO ?: '—' }} / {{ $traslado->HABITACION ?: '—' }} / {{ $traslado->CAMA ?: '—' }}</td>
                </tr>
            </table>
        </div>

        {{-- DATOS DEL TRASLADO --}}
        <div class="section">
            <div class="section-title">Datos del traslado</div>
            <table class="fields">
                <tr>
                    <td class="label">Autorizado por</td>
                    <td class="value">Auditoría {{ $tenant?->shortName() ?? 'OS' }}{{ $traslado->INICIALES ? ' - ' . $traslado->INICIALES : '' }}</td>
                </tr>
                <tr>
                    <td class="label">Empresa solicitante</td>
                    <td class="value">{{ $traslado->EMPRESA_SOLICITANTE ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Solicitante</td>
                    <td class="value">{{ $traslado->SOLICITANTE ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Tipo de ambulancia</td>
                    <td class="value">{{ $traslado->TIPO_AMBULANCIA ?: '—' }}{{ $traslado->ESPECIFICAR_AMB ? ' — ' . $traslado->ESPECIFICAR_AMB : '' }}</td>
                </tr>
                <tr>
                    <td class="label">Con camilla / espera / retorno</td>
                    <td class="value">{{ $traslado->CAMILLA ?: 'NO' }} / {{ $traslado->CON_ESPERA ?: 'NO' }} / {{ $traslado->CON_RETORNO ?: 'NO' }}</td>
                </tr>
                <tr>
                    <td class="label">Motivo traslado</td>
                    <td class="value">{{ $traslado->MOTIVO_TRASLADO ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Diagnóstico</td>
                    <td class="value">{{ $traslado->DIAGNOSTICO ?: '—' }}</td>
                </tr>
            </table>
        </div>

        {{-- ORIGEN / DESTINO --}}
        <div class="section">
            <div class="section-title">Origen / Destino</div>
            <table class="fields">
                <tr>
                    <td class="label">Desde</td>
                    <td class="value">{{ $traslado->DESDE ?: '—' }}, {{ $traslado->DESDE_LOCALIDAD ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Hasta</td>
                    <td class="value">{{ $traslado->HASTA ?: '—' }}, {{ $traslado->HASTA_LOCALIDAD ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Médico solicitante</td>
                    <td class="value">{{ $traslado->MEDICO_SOLICITANTE ?: '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Médico receptor</td>
                    <td class="value">{{ $traslado->MEDICO_RECEPTOR ?: '—' }}</td>
                </tr>
            </table>
        </div>

        {{-- OBSERVACIONES --}}
        <div class="section">
            <div class="section-title">Observaciones</div>
            <div class="obs-box">{{ $traslado->OBSERVACIONES ?: '—' }}</div>
        </div>

        {{-- FECHAS --}}
        <div class="section">
            <div class="section-title">Vigencia</div>
            <table class="vigencia">
                <tr>
                    <td>
                        <div class="v-label">Fecha orden</div>
                        <div class="v-value">{{ $traslado->FECHA_ORDEN ?: '—' }}</div>
                    </td>
                    <td>
                        <div class="v-label">Fecha autorizado</div>
                        <div class="v-value">{{ $traslado->FECHA_AUTORIZADO ?: '—' }}</div>
                    </td>
                    <td>
                        <div class="v-label">Fecha / hora traslado</div>
                        <div class="v-value">{{ $traslado->FECHA_TRASLADO ?: '—' }} {{ $traslado->HORA_DESTINO }}</div>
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
    'numero' => $traslado->ID,
])

</body>
</html>
