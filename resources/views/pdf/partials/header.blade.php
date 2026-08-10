{{--
    Espera: $tenant, $eyebrow (string), $titulo (string), $numeroLabel (string), $numero, $badge
    (array ['bg','fg','label'], calculado en PdfController::estadoBadge()).
--}}
<div class="hdr">
    <table class="hdr-grid">
        <tr>
            <td style="width:60%">
                <div class="hdr-eyebrow">Red SaludAR &middot; {{ $eyebrow }}</div>
                <div class="hdr-title">{{ $titulo }}</div>
                <div class="hdr-os">{{ $tenant?->name ?? 'Obra Social' }}</div>
            </td>
            <td class="hdr-orden" style="width:40%">
                <div class="hdr-orden-box">
                    <div class="hdr-orden-label">{{ $numeroLabel }}</div>
                    <div class="hdr-orden-num">{{ $numero }}</div>
                    <div class="hdr-badge" style="background:{{ $badge['bg'] }};color:{{ $badge['fg'] }}">{{ $badge['label'] }}</div>
                </div>
            </td>
        </tr>
    </table>
</div>
