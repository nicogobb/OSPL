{{--
    Estilos compartidos por los 3 PDFs (autorización, urgente, traslado) — mismo formato para
    los tres. Colores calcados del sistema de diseño real (oklch en landing/panel) convertidos a
    hex, con DejaVu Sans en vez de Space Grotesk/DM Sans: dompdf no soporta oklch() y cargar una
    webfont remota para un documento que tiene que generarse siempre, de forma confiable, no vale
    el riesgo — DejaVu Sans viene embebida con dompdf.

    IMPORTANTE: no usar linear-gradient() en fondos — probado y confirmado que dompdf no lo
    renderiza (quedaba en blanco con el texto claro invisible encima). Color sólido siempre.
--}}
<style>
    {{--
        Margen de página explícito (en vez del default de dompdf) para poder calcular con
        precisión dónde cae el footer fijo: 24px en los cuatro lados para el contenido normal,
        y abajo un poco más (60px) para dejarle lugar al footer sin que el cuerpo lo tape.
    --}}
    @page { margin: 24px 24px 60px 24px; }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 10px; color: #03091d; }

    {{--
        Sin overflow:hidden en .sheet: combinado con border-radius, dompdf lo clipea mal cuando el
        contenido se corta a una página nueva (probado con 6 adjuntos en traslado — la continuación
        perdía el borde por completo). El radio va directo en header/footer en su lugar, así cada
        uno se ve bien sea o no la última pieza de contenido de la hoja.
    --}}
    {{-- min-height para que el recuadro llegue hasta abajo de la hoja (cerca del footer fijo)
         en vez de terminar donde termina el contenido y dejar un corte a la mitad de la página
         en blanco. A4 (1122.5px de alto) menos el margin top+bottom de @page (24+60) = ~1038px
         de área de contenido; se deja un poco menos para no arriesgar una segunda hoja. --}}
    .sheet { border: 1px solid #d0d8e1; border-radius: 14px; min-height: 1078px; }

    /* ── Encabezado ──
       Espaciados ajustados para que hasta el documento más largo (traslado, 7 secciones) entre
       en una sola hoja A4 — probado con el caso real más pesado, no solo estimado. */
    .hdr { background-color: #001538; color: #f9fcff; padding: 13px 22px; border-radius: 13px 13px 0 0; }
    table.hdr-grid { width: 100%; }
    table.hdr-grid td { vertical-align: top; }
    .hdr-eyebrow { font-size: 8px; letter-spacing: 2px; text-transform: uppercase; color: #cfe0ee; }
    .hdr-title { font-family: "DejaVu Sans"; font-weight: bold; font-size: 18px; margin-top: 3px; }
    .hdr-os { font-size: 10px; color: #e3edf5; margin-top: 1px; }
    .hdr-orden { text-align: right; }
    .hdr-orden-box { display: inline-block; background: rgba(255,255,255,0.12); border-radius: 10px; padding: 6px 14px; }
    .hdr-orden-label { font-size: 7.5px; letter-spacing: 1.5px; text-transform: uppercase; color: #cfe0ee; }
    .hdr-orden-num { font-family: "DejaVu Sans"; font-weight: bold; font-size: 22px; line-height: 1.1; margin-top: 1px; }
    .hdr-badge { display: inline-block; margin-top: 4px; padding: 2px 9px; border-radius: 999px; font-size: 8px; font-weight: bold; }

    /* ── Cuerpo ── */
    .body-pad { padding: 12px 22px 14px; }
    .section { margin-bottom: 8px; }
    .section-title {
        background-color: #003c78; color: #f9fcff; font-weight: bold; font-size: 9.5px;
        padding: 4px 12px; border-radius: 7px; letter-spacing: 0.3px;
    }

    table.fields { width: 100%; border-collapse: collapse; margin-top: 3px; }
    table.fields td { padding: 3.5px 4px; border-bottom: 1px solid #e6ecf2; font-size: 9.5px; vertical-align: top; }
    table.fields tr:last-child td { border-bottom: none; }
    table.fields td.label { color: #44576b; width: 34%; font-size: 8px; text-transform: uppercase; letter-spacing: 0.4px; }
    table.fields td.value { font-weight: bold; color: #03091d; }

    table.vigencia { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-top: 3px; }
    table.vigencia td { width: 33.33%; text-align: center; background: #f6f9fc; border: 1px solid #d0d8e1; border-radius: 9px; padding: 5px 4px; }
    table.vigencia .v-label { font-size: 7px; text-transform: uppercase; letter-spacing: 0.4px; color: #44576b; }
    table.vigencia .v-value { font-family: "DejaVu Sans"; font-weight: bold; font-size: 11px; color: #03091d; margin-top: 2px; }

    table.conformidad { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-top: 3px; }
    table.conformidad td { width: 25%; text-align: center; vertical-align: top; }
    table.conformidad .c-line { height: 24px; border: 1px dashed #d0d8e1; border-radius: 7px; background: #f6f9fc; }
    table.conformidad .c-label { font-size: 7px; text-transform: uppercase; letter-spacing: 0.4px; color: #44576b; margin-top: 3px; }

    table.adjuntos-grid { width: 100%; border-collapse: collapse; }
    table.adjuntos-grid td { padding: 3px; vertical-align: top; text-align: left; }
    .adjuntos-img { border: 1px solid #d0d8e1; border-radius: 6px; }

    .obs-box { background: #f6f9fc; border: 1px solid #d0d8e1; border-radius: 8px; padding: 6px 10px; margin-top: 3px; min-height: 14px; font-size: 9.5px; }

    {{--
        ── Pie ──
        position:fixed es lo que dompdf soporta para repetir un elemento en el mismo lugar de
        cada página (funciona como header/footer real de documento) — así siempre queda pegado
        abajo de todo, sea la hoja corta o larga, en vez de flotar donde termine el contenido.
        bottom/left/right en 0 porque ya estamos dentro del área que definió el margin de @page
        arriba (el "bottom: 60px" de @page le deja el hueco; el footer mismo no necesita repetir
        ese offset).
    --}}
    .ftr {
        position: fixed; bottom: 0; left: 0; right: 0;
        border: 1px solid #d0d8e1; border-radius: 10px;
        background: #f6f9fc; padding: 7px 22px; font-size: 8px; color: #44576b;
    }
    table.ftr-grid { width: 100%; }
    table.ftr-grid td.right { text-align: right; font-weight: bold; color: #03091d; }
</style>
