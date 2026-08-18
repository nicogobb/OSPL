<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Mail\ProspectoContacto;
use App\Models\Prospecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProspectoController extends Controller
{
    public function index(Request $request)
    {
        $query = Prospecto::query();

        // Búsqueda libre server-side — con el listado paginado (~1000 registros en 20 páginas),
        // el buscador nativo de DataTables solo ve las 50 filas de la página actual, no sirve.
        if ($request->filled('q')) {
            $termino = $request->q;
            $query->where(function ($w) use ($termino) {
                $w->where('nombre', 'like', "%{$termino}%")
                    ->orWhere('email', 'like', "%{$termino}%")
                    ->orWhere('telefono', 'like', "%{$termino}%")
                    ->orWhere('web', 'like', "%{$termino}%");
            });
        }

        if ($request->filled('prioridad')) {
            $query->where('prioridad', $request->prioridad);
        }

        if ($request->filled('fuente')) {
            $query->where('fuente', $request->fuente);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        } else {
            // Por defecto no mostrar descartados ni rebotados, para no ensuciar la vista de trabajo diaria.
            $query->whereNotIn('estado', ['descartado', 'rebotado']);
        }

        // Filtro para la búsqueda manual de contacto: entidades sin email cargado (el cron solo
        // manda a las que sí lo tienen). No se exige que falte también la web — si hay web, es más
        // fácil de resolver a mano (sacar el email de ahí) que las que no tienen ni una pista.
        if ($request->boolean('sin_contacto')) {
            $query->where(fn ($w) => $w->whereNull('email')->orWhere('email', ''));
        }

        // Filtro para los que no tienen email pero sí un formulario de contacto detectado
        // (ver detectar_formularios.py en ~/Desktop/prospeccion-obras-sociales) — se guarda como
        // texto en notas, no hay columna propia, así que se busca por el texto fijo de la nota.
        if ($request->boolean('con_formulario')) {
            $query->where('notas', 'like', '%formulario de contacto en%');
        }

        // Oferta de diseño web (nicogobb, ver EnviarLoteOfertaWeb) — campaña aparte de SaludAR,
        // con su propio estado. "Pendientes" es el filtro de trabajo del día a día: candidatos
        // reales (sin web) que todavía no recibieron nada de esta oferta.
        if ($request->boolean('oferta_web_pendiente')) {
            $query->where(fn ($w) => $w->whereNull('web')->orWhere('web', ''))
                ->where('oferta_web_estado', 'sin_contactar')
                ->whereNotIn('estado', ['descartado', 'rebotado']);
        } elseif ($request->filled('oferta_web_estado')) {
            $query->where('oferta_web_estado', $request->oferta_web_estado);
        }

        // Paginado server-side (mismo patrón que liquidaciones/afiliados, etc.) — con ~1000
        // prospectos, traer todo de una y dejar que DataTables lo procese entero en el browser
        // hacía que la página tardara varios segundos en quedar usable.
        $prospectos = $query->orderByRaw("FIELD(prioridad, 'A', 'B', 'C')")
            ->orderBy('nombre')
            ->paginate(50)
            ->withQueryString();

        $conteos = [
            'total'     => Prospecto::count(),
            'sin_contactar' => Prospecto::where('estado', 'sin_contactar')->count(),
            'contactado'    => Prospecto::where('estado', 'contactado')->count(),
            'en_conversacion' => Prospecto::where('estado', 'en_conversacion')->count(),
            'rebotado'      => Prospecto::where('estado', 'rebotado')->count(),
            'descartado'    => Prospecto::where('estado', 'descartado')->count(),
            'convertido'    => Prospecto::where('estado', 'convertido')->count(),
            'sin_contacto'  => Prospecto::where(fn ($w) => $w->whereNull('email')->orWhere('email', ''))
                ->whereNotIn('estado', ['descartado', 'rebotado'])
                ->count(),
            'con_formulario' => Prospecto::where('notas', 'like', '%formulario de contacto en%')
                ->whereNotIn('estado', ['descartado', 'rebotado'])
                ->count(),
            'oferta_web_pendiente' => Prospecto::where(fn ($w) => $w->whereNull('web')->orWhere('web', ''))
                ->where('oferta_web_estado', 'sin_contactar')
                ->whereNotIn('estado', ['descartado', 'rebotado'])
                ->count(),
        ];

        $conteosOfertaWeb = [];
        foreach (Prospecto::ESTADOS as $estado) {
            $conteosOfertaWeb[$estado] = Prospecto::where('oferta_web_estado', $estado)->count();
        }

        return view('superadmin.prospectos.index', compact('prospectos', 'conteos', 'conteosOfertaWeb'));
    }

    public function update(Request $request, Prospecto $prospecto)
    {
        $request->validate([
            'estado'    => 'required|in:'.implode(',', Prospecto::ESTADOS),
            'prioridad' => 'required|in:A,B,C',
            'email'     => 'nullable|email|max:255',
            'web'       => 'nullable|string|max:255',
            'notas'     => 'nullable|string|max:2000',
        ]);

        $prospecto->estado    = $request->estado;
        $prospecto->prioridad = $request->prioridad;
        $prospecto->email     = $request->email;
        $prospecto->web       = $request->web;
        $prospecto->notas     = $request->notas;

        if ($request->estado !== 'sin_contactar' && !$prospecto->contactado_at) {
            $prospecto->contactado_at = now();
        }

        $prospecto->save();

        return back()->with('success', 'Prospecto actualizado.');
    }

    // Manda el mail de contacto y marca "contactado" automáticamente — si el prospecto responde,
    // el seguimiento de ahí en más (en_conversacion, convertido, etc.) sigue siendo manual desde
    // el modal de "Actualizar", esto solo cubre el primer envío.
    public function contactar(Request $request, Prospecto $prospecto)
    {
        $request->validate([
            'asunto'  => 'required|string|max:255',
            'mensaje' => 'required|string|max:5000',
        ]);

        if (!$prospecto->email) {
            return back()->with('error', 'Este prospecto no tiene email cargado.');
        }

        try {
            Mail::to($prospecto->email)->send(new ProspectoContacto($prospecto, $request->asunto, $request->mensaje));
        } catch (\Exception $e) {
            Log::error('Mail a prospecto #' . $prospecto->id . ': ' . $e->getMessage());
            return back()->with('error', 'No se pudo enviar el mail — revisá el log.');
        }

        // No se pisa un estado más avanzado (en_conversacion, convertido) si ya estaba ahí —
        // esto solo cubre el primer contacto, un mail de seguimiento no debería "retroceder" el estado.
        if ($prospecto->estado === 'sin_contactar') {
            $prospecto->estado = 'contactado';
        }
        if (!$prospecto->contactado_at) {
            $prospecto->contactado_at = now();
        }

        $registro = now()->format('d/m/Y H:i') . ' — Mail enviado: "' . $request->asunto . '"';
        $prospecto->notas = trim($prospecto->notas . "\n" . $registro);
        $prospecto->save();

        return back()->with('success', 'Mail enviado a ' . $prospecto->email . '.');
    }
}
