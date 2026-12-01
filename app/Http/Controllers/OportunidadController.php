<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Organizacion;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class OportunidadController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | VOLUNTHUB - GESTIÓN DE OPORTUNIDADES
    |--------------------------------------------------------------------------
    |
    | Funciones:
    | - Listado público
    | - Detalle de oportunidad
    | - Formulario de creación
    | - Publicación por organizaciones
    | - Postulación de voluntarios
    | - Compatibilidad con decisiones anteriores
    | - Agregar y quitar favoritos
    |
    | Se conservan las rutas y vistas originales.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | 1. LISTADO PÚBLICO DE OPORTUNIDADES
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $datos = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $buscar = trim(
            (string) ($datos['search'] ?? '')
        );

        /*
         * Cargar relaciones anticipadamente.
         */
        $consulta = Oportunidad::query()
            ->with([
                'categoria',
                'organizacion',
            ]);

        /*
         * Buscar por título, descripción,
         * ubicación o categoría.
         */
        if ($buscar !== '') {
            $consulta->where(
                function ($query) use ($buscar) {
                    $query->where(
                        'titulo',
                        'like',
                        "%{$buscar}%"
                    )
                    ->orWhere(
                        'descripcion',
                        'like',
                        "%{$buscar}%"
                    )
                    ->orWhere(
                        'ubicacion',
                        'like',
                        "%{$buscar}%"
                    )
                    ->orWhereHas(
                        'categoria',
                        function ($categoria) use ($buscar) {
                            $categoria->where(
                                'nombre',
                                'like',
                                "%{$buscar}%"
                            );
                        }
                    );
                }
            );
        }

        $oportunidades = $consulta
            ->latest()
            ->paginate(9)
            ->withQueryString();

        /*
         * IDs de favoritos del voluntario.
         *
         * Se utiliza la relación definida
         * en el modelo User.
         */
        $favoritosIds = [];

        $usuario = auth()->user();

        if (
            $usuario !== null
            && $usuario->esVoluntario()
        ) {
            $favoritosIds = $usuario
                ->favoritos()
                ->pluck('oportunidades.id_oportunidad')
                ->all();
        }

        return view(
            'oportunidades.index',
            compact(
                'oportunidades',
                'buscar',
                'favoritosIds'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. DETALLE DE OPORTUNIDAD
    |--------------------------------------------------------------------------
    */

    public function show($id): View
    {
        $oportunidad = Oportunidad::query()
            ->with([
                'categoria',
                'organizacion',
            ])
            ->findOrFail($id);

        $yaPostulado = false;

        $usuario = auth()->user();

        /*
         * Verificar si el voluntario
         * ya presentó una postulación.
         */
        if (
            $usuario !== null
            && $usuario->esVoluntario()
        ) {
            $yaPostulado = Postulacion::query()
                ->where(
                    'user_id',
                    $usuario->getKey()
                )
                ->where(
                    'oportunidad_id',
                    $oportunidad->getKey()
                )
                ->exists();
        }

        return view(
            'oportunidades.show',
            compact(
                'oportunidad',
                'yaPostulado'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. FORMULARIO DE CREACIÓN
    |--------------------------------------------------------------------------
    |
    | Solo organizaciones aprobadas.
    |
    */

    public function create(): View
    {
        $this->ensureApprovedOrganization();

        return view(
            'organizacion.crear-oportunidad'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. PUBLICAR OPORTUNIDAD
    |--------------------------------------------------------------------------
    |
    | Protecciones:
    |
    | - Organización autenticada y aprobada.
    | - Datos validados.
    | - Imagen opcional y controlada.
    | - Categoría válida.
    | - Organización asociada al usuario.
    | - Transacción de base de datos.
    | - Limpieza de archivo si falla la creación.
    |
    */

    public function store(
        Request $request
    ): RedirectResponse {
        $this->ensureApprovedOrganization();

        /*
        |--------------------------------------------------------------------------
        | A. VALIDACIÓN
        |--------------------------------------------------------------------------
        */

        $datos = $request->validate([
            'titulo' => [
                'required',
                'string',
                'max:150',
            ],

            'categoria' => [
                'required',
                'string',
                'max:100',
            ],

            'ubicacion' => [
                'required',
                'string',
                'max:150',
            ],

            'fecha' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],

            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
            ],

            'cupos' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'descripcion' => [
                'required',
                'string',
                'max:10000',
            ],

            'imagen' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ], [
            'titulo.required' =>
                'Debes ingresar un título.',

            'categoria.required' =>
                'Debes seleccionar o ingresar una categoría.',

            'ubicacion.required' =>
                'Debes indicar la ubicación.',

            'fecha.required' =>
                'Debes seleccionar una fecha.',

            'fecha.after_or_equal' =>
                'La actividad no puede programarse en una fecha pasada.',

            'hora_inicio.required' =>
                'Debes indicar la hora de inicio.',

            'hora_fin.required' =>
                'Debes indicar la hora de finalización.',

            'hora_fin.after' =>
                'La hora final debe ser posterior a la inicial.',

            'cupos.required' =>
                'Debes establecer la cantidad de cupos.',

            'cupos.min' =>
                'La oportunidad debe tener al menos un cupo.',

            'descripcion.required' =>
                'Debes agregar una descripción.',

            'imagen.required' => 'Selecciona una fotografia.',
            'imagen.uploaded' => 'No se pudo subir la fotografia. Intenta nuevamente.',
            'imagen.image' =>
                'El archivo debe ser una imagen válida.',

            'imagen.mimes' =>
                'Solo se permiten imágenes JPG, PNG y WEBP.',

            'imagen.max' =>
                'La imagen no debe superar los 10 MB.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | B. NORMALIZAR CAMPOS
        |--------------------------------------------------------------------------
        */

        foreach (
            [
                'titulo',
                'categoria',
                'ubicacion',
                'descripcion',
            ] as $campo
        ) {
            $datos[$campo] = trim(
                $datos[$campo]
            );

            if ($datos[$campo] === '') {
                throw ValidationException::withMessages([
                    $campo =>
                        'Este campo no puede contener solamente espacios.',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | C. USUARIO AUTENTICADO
        |--------------------------------------------------------------------------
        */

        $usuario = $request->user();

        /*
        |--------------------------------------------------------------------------
        | D. GUARDAR IMAGEN OPCIONAL
        |--------------------------------------------------------------------------
        |
        | Se conserva:
        |
        | Disco: public
        | Carpeta: convocatorias
        |
        */

        $imagen = null;

        if ($request->hasFile('imagen')) {
            $imagen = $request
                ->file('imagen')
                ->store(
                    'convocatorias',
                    'public'
                );

            if (!$imagen || !Storage::disk('public')->exists($imagen)) {
                throw ValidationException::withMessages([
                    'imagen' =>
                        'No fue posible guardar la imagen. Intenta nuevamente.',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | E. CREACIÓN TRANSACCIONAL
        |--------------------------------------------------------------------------
        */

        try {
            DB::transaction(
                function () use (
                    $usuario,
                    $datos,
                    $imagen
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | COMPROBAR ORGANIZACIÓN
                    |--------------------------------------------------------------------------
                    |
                    | Se bloquea la cuenta para coordinar
                    | la creación del registro relacionado.
                    |
                    | Nunca se utiliza un user_id
                    | proporcionado por el formulario.
                    |
                    */

                    $cuenta = User::query()
                        ->whereKey(
                            $usuario->getKey()
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                    /*
                     * Comprobar nuevamente la aprobación
                     * dentro de la transacción.
                     */
                    abort_unless(
                        $cuenta->esOrganizacionAprobada(),
                        403,
                        'Tu organización no está aprobada para publicar.'
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | ORGANIZACIÓN RELACIONADA
                    |--------------------------------------------------------------------------
                    |
                    | Si ya existe, conservar sus datos.
                    |
                    | Si una cuenta antigua fue creada
                    | sin registro relacionado, crearlo
                    | usando los datos del propietario.
                    |
                    */

                    $organizacion = $cuenta
                        ->organizacion()
                        ->first();

                    if (!$organizacion) {
                        $nombreOrganizacion = trim(
                            (string) (
                                $cuenta->nombre_organizacion
                                ?: $cuenta->name
                            )
                        );

                        if (
                            $nombreOrganizacion === ''
                            || mb_strlen($nombreOrganizacion) > 150
                        ) {
                            throw ValidationException::withMessages([
                                'organizacion' =>
                                    'La organización debe tener un nombre válido '
                                    . 'de máximo 150 caracteres.',
                            ]);
                        }

                        $organizacion = $cuenta
                            ->organizacion()
                            ->create([
                                'nombre' =>
                                    $nombreOrganizacion,

                                'descripcion' =>
                                    $cuenta->descripcion_organizacion
                                    ?? null,

                                'direccion' => null,
                            ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | CATEGORÍA
                    |--------------------------------------------------------------------------
                    |
                    | Se mantiene el comportamiento
                    | original de crear una categoría
                    | cuando aún no existe.
                    |
                    */

                    $categoria = Categoria::firstOrCreate([
                        'nombre' =>
                            $datos['categoria'],
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | CREAR OPORTUNIDAD
                    |--------------------------------------------------------------------------
                    */

                    Oportunidad::create([
                        'id_organizacion' =>
                            $organizacion->getKey(),

                        'id_categoria' =>
                            $categoria->getKey(),

                        'titulo' =>
                            $datos['titulo'],

                        'descripcion' =>
                            $datos['descripcion'],

                        'ubicacion' =>
                            $datos['ubicacion'],

                        'fecha' =>
                            $datos['fecha'],

                        'hora_inicio' =>
                            $datos['hora_inicio'],

                        'hora_fin' =>
                            $datos['hora_fin'],

                        'cupos' =>
                            $datos['cupos'],

                        'user_id' =>
                            $cuenta->getKey(),

                        'imagen' =>
                            $imagen,

                        'estado' =>
                            'disponible',
                    ]);
                },
                3
            );
        } catch (Throwable $e) {

            /*
             * Si falla la base de datos,
             * eliminar solo la imagen nueva.
             */
            if ($imagen !== null) {
                Storage::disk('public')
                    ->delete($imagen);
            }

            throw $e;
        }

        return redirect()
            ->route('organizacion.panel')
            ->with(
                'success',
                'Oportunidad publicada correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 5. POSTULACIÓN DE VOLUNTARIOS
    |--------------------------------------------------------------------------
    |
    | Protecciones:
    |
    | - Usuario con rol voluntario.
    | - Oportunidad existente.
    | - Convocatoria disponible.
    | - Fecha no vencida.
    | - Evitar duplicados.
    | - Comprobar cupos disponibles.
    | - Transacción y bloqueo de oportunidad.
    |
    */

    public function mePostulo(
        Request $request,
        $id
    ): RedirectResponse {
        $this->ensureVolunteer();

        /*
         * Validar mensaje opcional.
         */
        $datos = $request->validate([
            'mensaje' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $mensaje = trim(
            (string) (
                $datos['mensaje']
                ?? 'Interesado en participar.'
            )
        );

        if ($mensaje === '') {
            $mensaje = 'Interesado en participar.';
        }

        $usuarioId = auth()->id();

        /*
         * El bloqueo de la oportunidad coordina
         * postulaciones y aceptaciones.
         */
        $creada = DB::transaction(
            function () use (
                $id,
                $mensaje,
                $usuarioId
            ) {
                $oportunidad = Oportunidad::query()
                    ->whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                 * Solo convocatorias disponibles.
                 */
                if (
                    $oportunidad->estado
                    !== 'disponible'
                ) {
                    throw ValidationException::withMessages([
                        'postulacion' =>
                            'Esta convocatoria se encuentra cerrada.',
                    ]);
                }

                /*
                 * No permitir fechas vencidas.
                 */
                if (
                    Carbon::parse($oportunidad->fecha)
                        ->startOfDay()
                        ->lt(now()->startOfDay())
                ) {
                    throw ValidationException::withMessages([
                        'postulacion' =>
                            'La fecha de esta actividad ya pasó.',
                    ]);
                }

                /*
                 * Evitar solicitudes duplicadas.
                 *
                 * Se comprueba mientras la fila
                 * de la oportunidad está bloqueada.
                 */
                $existe = Postulacion::query()
                    ->where(
                        'user_id',
                        $usuarioId
                    )
                    ->where(
                        'oportunidad_id',
                        $oportunidad->getKey()
                    )
                    ->exists();

                if ($existe) {
                    return false;
                }

                /*
                 * Contar aceptaciones actuales.
                 */
                $aceptados = Postulacion::query()
                    ->where(
                        'oportunidad_id',
                        $oportunidad->getKey()
                    )
                    ->where(
                        'estado',
                        'aceptado'
                    )
                    ->count();

                /*
                 * Si todos los cupos están ocupados,
                 * no recibir más postulaciones.
                 */
                if (
                    $aceptados
                    >= (int) $oportunidad->cupos
                ) {
                    throw ValidationException::withMessages([
                        'postulacion' =>
                            'No quedan cupos disponibles para esta oportunidad.',
                    ]);
                }

                /*
                 * Crear solicitud pendiente.
                 */
                Postulacion::create([
                    'user_id' =>
                        $usuarioId,

                    'oportunidad_id' =>
                        $oportunidad->getKey(),

                    'estado' =>
                        'pendiente',

                    'mensaje' =>
                        $mensaje,
                ]);

                return true;
            },
            3
        );

        return back()->with(
            'success',
            $creada
                ? 'Tu postulación fue enviada correctamente.'
                : 'Ya te postulaste a esta oportunidad.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. COMPATIBILIDAD CON DECISIONES ANTERIORES
    |--------------------------------------------------------------------------
    |
    | No se elimina este método.
    |
    | Las decisiones se procesan mediante
    | OrganizacionController.
    |
    */

    public function cambiarEstadoPostulacion(
        Request $request,
        $id
    ): RedirectResponse {
        return app(
            OrganizacionController::class
        )->decidirPostulacion(
            $request,
            (int) $id
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 7. AGREGAR O QUITAR FAVORITOS
    |--------------------------------------------------------------------------
    |
    | Se conserva la respuesta JSON.
    |
    | No se modifica la oportunidad ni
    | ninguna postulación.
    |
    */

    public function toggleFavorito($id): JsonResponse
    {
        /*
         * Mantener compatibilidad con
         * el JavaScript existente.
         */
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'redirect' => route('login'),
            ], 401);
        }

        $this->ensureVolunteer();

        /*
         * Verificar que la oportunidad existe.
         */
        $oportunidad = Oportunidad::query()
            ->findOrFail($id);

        $usuarioId = auth()->id();

        /*
         * Bloquear el usuario para coordinar
         * dos solicitudes simultáneas de favoritos.
         */
        $esFavorito = DB::transaction(
            function () use (
                $usuarioId,
                $oportunidad
            ) {
                $usuario = User::query()
                    ->whereKey($usuarioId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $favoritos = $usuario->favoritos();

                $existe = $favoritos
                    ->wherePivot(
                        'oportunidad_id',
                        $oportunidad->getKey()
                    )
                    ->exists();

                if ($existe) {
                    $favoritos->detach(
                        $oportunidad->getKey()
                    );

                    return false;
                }

                /*
                 * Agregar sin duplicar la relación.
                 */
                $favoritos->syncWithoutDetaching([
                    $oportunidad->getKey(),
                ]);

                return true;
            },
            3
        );

        return response()->json([
            'success' => true,

            'is_favorite' =>
                $esFavorito,

            'message' =>
                $esFavorito
                    ? 'Agregado a favoritos.'
                    : 'Eliminado de favoritos.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 8. AUTORIZAR VOLUNTARIOS
    |--------------------------------------------------------------------------
    */

    private function ensureVolunteer(): void
    {
        $usuario = auth()->user();

        abort_unless(
            $usuario !== null
            && $usuario->esVoluntario(),
            403,
            'Solo los voluntarios pueden realizar esta acción.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 9. AUTORIZAR ORGANIZACIONES APROBADAS
    |--------------------------------------------------------------------------
    */

    private function ensureApprovedOrganization(): void
    {
        $usuario = auth()->user();

        abort_unless(
            $usuario !== null
            && $usuario->esOrganizacionAprobada(),
            403,
            'Solo las organizaciones aprobadas pueden realizar esta acción.'
        );
    }
}
