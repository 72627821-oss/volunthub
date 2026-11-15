<?php

namespace App\Http\Controllers;

use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Models\Categoria;
use App\Models\Organizacion;
use App\Notifications\PostulacionEstadoActualizado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OportunidadController extends Controller
{
    public function index(Request $request)
    {
        $query = Oportunidad::with(['categoria', 'organizacion']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->where('titulo', 'LIKE', "%{$search}%")
                    ->orWhere('descripcion', 'LIKE', "%{$search}%")
                    ->orWhere('ubicacion', 'LIKE', "%{$search}%")
                    ->orWhereHas('categoria', function ($query) use ($search) {
                        $query->where('nombre', 'LIKE', "%{$search}%");
                    });
            });
        }

        $oportunidades = $query->latest()->get();

        return view('oportunidades.index', compact('oportunidades'));
    }

    public function show($id)
    {
        $oportunidad = Oportunidad::with(['categoria', 'organizacion'])->findOrFail($id);
        $yaPostulado = false;

        if (auth()->check()) {
            $yaPostulado = Postulacion::where('user_id', auth()->id())
                ->where('oportunidad_id', $id)
                ->exists();
        }

        return view('oportunidades.show', compact('oportunidad', 'yaPostulado'));
    }

    public function create()
    {
        $this->ensureApprovedOrganization();

        return view('organizacion.crear-oportunidad');
    }

    public function store(Request $request)
    {
        $this->ensureApprovedOrganization();

        $request->validate([
            'titulo' => 'required|string|max:150',
            'categoria' => 'required|string|max:100',
            'ubicacion' => 'required|string|max:150',
            'fecha' => 'required|date',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'cupos' => 'required|integer|min:1',
            'descripcion' => 'required|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = auth()->user();
        $organizacion = Organizacion::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nombre' => $user->nombre_organizacion ?: $user->name,
                'descripcion' => $user->descripcion_organizacion,
            ]
        );
        $categoria = Categoria::firstOrCreate(['nombre' => $request->categoria]);

        $imagen = $request->file('imagen')
            ? $request->file('imagen')->store('convocatorias', 'public')
            : null;

        Oportunidad::create([
            'id_organizacion' => $organizacion->getKey(),
            'id_categoria' => $categoria->getKey(),
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'ubicacion' => $request->ubicacion,
            'fecha' => $request->fecha,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'cupos' => $request->cupos,
            'user_id' => $user->id,
            'imagen' => $imagen,
        ]);

        return redirect()->route('dashboard')->with('success', '¡Convocatoria publicada con éxito!');
    }

    public function mePostulo(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $existe = Postulacion::where('user_id', auth()->id())
            ->where('oportunidad_id', $id)
            ->exists();

        if (!$existe) {
            Postulacion::create([
                'user_id' => auth()->id(),
                'oportunidad_id' => $id,
                'estado' => 'pendiente',
                'mensaje' => $request->mensaje ?? 'Interesado en participar.',
            ]);
        }

        return redirect()->back()->with('success', '¡Tu postulación ha sido enviada!');
    }

    public function cambiarEstadoPostulacion(Request $request, $id)
    {
        abort_unless(
            auth()->user()?->role === 'organizacion' && auth()->user()->organizacion_aprobada,
            403
        );

        $validated = $request->validate([
            'estado' => 'required|in:aceptado,rechazado',
        ]);

        $postulacion = Postulacion::findOrFail($id);
        $oportunidad = $postulacion->oportunidad;
        abort_unless($oportunidad, 404);

        $esPropietaria = (int) $oportunidad->user_id === (int) auth()->id()
            || Organizacion::where('id_organizacion', $oportunidad->id_organizacion)
                ->where('user_id', auth()->id())
                ->exists();
        abort_unless($esPropietaria, 403);

        if ($postulacion->estado !== $validated['estado']) {
            $postulacion->update(['estado' => $validated['estado']]);
            $postulacion->voluntario?->notify(new PostulacionEstadoActualizado(
                $validated['estado'],
                $oportunidad->titulo
            ));
        }

        return redirect()->back()->with('success', 'Estado actualizado y notificación enviada al voluntario.');
    }

    public function toggleFavorito($id)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'redirect' => route('login')], 401);
        }

        $user = auth()->user();
        $favoritos = $user->favoritos();

        if ($favoritos->where('oportunidad_id', $id)->exists()) {
            $favoritos->detach($id);
            $attached = false;
        } else {
            $favoritos->attach($id);
            $attached = true;
        }

        return response()->json([
            'success' => true,
            'is_favorite' => $attached,
            'message' => $attached ? 'Añadido a favoritos' : 'Eliminado de favoritos'
        ]);
    }

    private function ensureApprovedOrganization(): void
    {
        abort_unless(
            auth()->user()?->role === 'organizacion' && auth()->user()->organizacion_aprobada,
            403,
            'Solo las organizaciones aprobadas pueden publicar oportunidades.'
        );
    }
}