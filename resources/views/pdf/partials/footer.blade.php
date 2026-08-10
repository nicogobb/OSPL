{{-- Espera: $tenant, $numeroLabel (string), $numero --}}
<div class="ftr">
    <table class="ftr-grid">
        <tr>
            <td>Documento generado electrónicamente por la red SaludAR. Válido sin firma ológrafa.</td>
            <td class="right">{{ $numeroLabel }} {{ $numero }} &middot; {{ $tenant?->name ?? 'Obra Social' }}</td>
        </tr>
    </table>
</div>
