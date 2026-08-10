{{--
    Espera: $imagenes (array de ['src','w','h'], ver PdfController::imagenesBase64()).

    Grilla en tabla con width/height explícitos por celda (atributos HTML del <img>, no
    max-width/max-height por CSS) — probado y confirmado que dompdf no calcula bien el alto del
    contenedor cuando el tamaño depende de max-width/max-height: las miniaturas terminaban
    pisándose con el título de "Adjuntos" en vez de empujarlo hacia abajo.
--}}
{{-- Sin adjuntos, no se muestra la sección — no tiene sentido ocupar espacio en la hoja
     (y menos ahora que todo tiene que entrar en una sola página) para decir que no hay nada. --}}
@if(count($imagenes) > 0)
<div class="section" style="margin-bottom:0;">
    <div class="section-title">Adjuntos</div>
    <div style="margin-top:6px;">
        @php
            $box = count($imagenes) <= 3 ? 150 : (count($imagenes) <= 5 ? 100 : 70);
            $porFila = 4;
            $filas = array_chunk($imagenes, $porFila);
        @endphp
        <table class="adjuntos-grid">
            @foreach($filas as $fila)
            <tr>
                @foreach($fila as $img)
                    @php
                        $escala = min($box / max($img['w'], 1), $box / max($img['h'], 1), 1);
                        $w = (int) round($img['w'] * $escala);
                        $h = (int) round($img['h'] * $escala);
                    @endphp
                    <td style="width:{{ 100 / $porFila }}%;">
                        <img src="{{ $img['src'] }}" width="{{ $w }}" height="{{ $h }}" class="adjuntos-img">
                    </td>
                @endforeach
                @for($i = count($fila); $i < $porFila; $i++)
                    <td></td>
                @endfor
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endif
