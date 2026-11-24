<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Organizacion;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Notifications\PostulacionEstadoActualizado;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class OportunidadController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $buscar = trim($datos['search'] ?? '');

        $consulta = Oportunidad::query()
            ->with([
                'categoria',
                'organizacion'
            ]);

        if ($buscar !== '') {
            $consulta->where(function ($query) use ($buscar) {
                $query->where('titulo', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%")
                    ->orWhere('ubicacion', 'like', "%{$buscar}%")
                    ->orWhereHas('categoria', function ($categoria) use ($buscar) {
                        $categoria->where(
                            'nombre',
                            'like',
                            "%{$buscar}%"
                        );
                    });
            });
        }

        $oportunidades = $consulta
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $favoritosIds = [];

        if (
            auth()->check()
            && auth()->user()->role === 'voluntario'
        ) {
            $favoritosIds = auth()->user()
                ->favoritos()
                ->pluck('oportunidades.id_oportunidad')
                ->all();
        }

        return view('oportunidades.index', compact(
            'oportunidades',
            'buscar',
            'favoritosIds'
        ));
    }

    public function show($id)
    {
        $oportunidad = Oportunidad::with([
            'categoria',
            'organizacion'
        ])->findOrFail($id);

        $yaPostulado = false;

        if (
            auth()->check()
            && auth()->user()->role === 'voluntario'
        ) {
            $yaPostulado = Postulacion::where(
                'user_id',
                auth()->id()
            )
                ->where(
                    'oportunidad_id',
                    $oportunidad->getKey()
                )
                ->exists();
        }

        return view('oportunidades.show', compact(
            'oportunidad',
            'yaPostulado'
        ));
    }

    public function create()
    {
        $this->ensureApprovedOrganization();

        return view('organizacion.crear-oportunidad');
    }

    public function store(
        Request $request
    ): RedirectResponse {
        $this->ensureApprovedOrganization();

        $datos = $request->validate([
            'titulo' => [
                'required',
                'string',
                'max:150'
            ],
            'categoria' => [
                'required',
                'string',
                'max:100'
            ],
            'ubicacion' => [
                'required',
                'string',
                'max:150'
            ],
            'fecha' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'hora_inicio' => [
                'required',
                'date_format:H:i'
            ],
            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio'
            ],
            'cupos' => [
                'required',
                'integer',
                'min:1',
                'max:10000'
            ],
            'descripcion' => [
                'required',
                'string',
                'max:10000'
            ],
            'imagen' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $usuario = auth()->user();

        $organizacion = Organizacion::updateOrCreate(
            [
                'user_id' => $usuario->id
            ],
            [
                'nombre' => $usuario->nombre_organizacion
                    ?: $usuario->name,
                'descripcion' => $usuario->descripcion_organizacion,
            ]
        );

        $categoria = Categoria::firstOrCreate([
            'nombre' => $datos['categoria'],
        ]);

        $imagen = null;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen')->store(
                'convocatorias',
                'public'
            );
        }

        Oportunidad::create([
            'id_organizacion' => $organizacion->getKey(),
            'id_categoria' => $categoria->getKey(),
            'titulo' => $datos['titulo'],
            'descripcion' => $datos['descripcion'],
            'ubicacion' => $datos['ubicacion'],
            'fecha' => $datos['fecha'],
            'hora_inicio' => $datos['hora_inicio'],
            'hora_fin' => $datos['hora_fin'],
            'cupos' => $datos['cupos'],
            'user_id' => $usuario->id,
            'imagen' => $imagen,
            'estado' => 'disponible',
        ]);

        return redirect()
            ->route('organizacion.panel')
            ->with(
                'success',
                'Oportunidad publicada correctamente.'
            );
    }

    public function mePostulo(
        Request $request,
        $id
    ): RedirectResponse {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'voluntario',
            403,
            'Solo los voluntarios pueden postularse.'
        );

        $datos = $request->validate([
            'mensaje' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        $mensaje = $datos['mensaje']
            ?? 'Interesado en participar.';

        $creada = DB::transaction(function () use (
            $id,
            $mensaje
        ) {
            $oportunidad = Oportunidad::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($oportunidad->estado !== 'disponible') {
                throw ValidationException::withMessages([
                    'postulacion' =>
                        'La convocatoria está cerrada.',
                ]);
            }

            if ($oportunidad->fecha < now()->toDateString()) {
                throw ValidationException::withMessages([
                    'postulacion' =>
                        'La fecha de la actividad ya pasó.',
                ]);
            }

            $existe = Postulacion::where(
                'user_id',
                auth()->id()
            )
                ->where(
                    'oportunidad_id',
                    $oportunidad->getKey()
                )
                ->exists();

            if ($existe) {
                return false;
            }

            $aceptados = Postulacion::where(
                'oportunidad_id',
                $oportunidad->getKey()
            )
                ->where('estado', 'aceptado')
                ->count();

            if ($aceptados >= $oportunidad->cupos) {
                throw ValidationException::withMessages([
                    'postulacion' =>
                        'No quedan cupos disponibles.',
                ]);
            }

            Postulacion::create([
                'user_id' => auth()->id(),
                'oportunidad_id' => $oportunidad->getKey(),
                'estado' => 'pendiente',
                'mensaje' => $mensaje,
            ]);

            return true;
        });

        return back()->with(
            'success',
            $creada
                ? 'Tu postulación fue enviada correctamente.'
                : 'Ya te postulaste a esta oportunidad.'
        );
    }

    public function cambiarEstadoPostulacion(
        Request $request,
        $id
    ): RedirectResponse {
        return app(
            DecisionPostulacionController::class
        )->actualizar($request, (int) $id);
    }

    public function toggleFavorito($id)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'redirect' => route('login'),
            ], 401);
        }

        abort_unless(
            auth()->user()->role === 'voluntario',
            403
        );

        $oportunidad = Oportunidad::findOrFail($id);

        $usuario = auth()->user();

        $favoritos = $usuario->favoritos();

        $existe = $favoritos
            ->wherePivot(
                'oportunidad_id',
                $oportunidad->getKey()
            )
            ->exists();

        if ($existe) {
            $favoritos->detach($oportunidad->getKey());
        } else {
            $favoritos->syncWithoutDetaching([
                $oportunidad->getKey()
            ]);
        }

        return response()->json([
            'success' => true,
            'is_favorite' => !$existe,
            'message' => $existe
                ? 'Eliminado de favoritos.'
                : 'Agregado a favoritos.',
        ]);
    }

    private function ensureApprovedOrganization(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'organizacion'
            && auth()->user()->organizacion_aprobada,
            403,
            'Solo las organizaciones aprobadas pueden realizar esta acción.'
        );
    }
}
