<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\User;
use App\Models\Oportunidad;
use App\Models\Postulacion;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role === 'admin',
            403
        );
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $buscarUsuarios = trim(
            (string) $request->input('buscar_usuarios', '')
        );

        $buscarOrganizaciones = trim(
            (string) $request->input('buscar_organizaciones', '')
        );

        $buscarOportunidades = trim(
            (string) $request->input('buscar_oportunidades', '')
        );

        $estadoOrganizacion = $request->input(
            'estado_organizacion',
            ''
        );

        $usuarios = User::query()
            ->where('role', 'voluntario')
            ->when($buscarUsuarios !== '', function ($query) use ($buscarUsuarios) {
                $query->where(function ($q) use ($buscarUsuarios) {
                    $q->where('name', 'like', "%{$buscarUsuarios}%")
                        ->orWhere('email', 'like', "%{$buscarUsuarios}%")
                        ->orWhere('telefono', 'like', "%{$buscarUsuarios}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'pagina_usuarios')
            ->withQueryString();

        $organizaciones = User::query()
            ->where('role', 'organizacion')
            ->when(
                $buscarOrganizaciones !== '',
                function ($query) use ($buscarOrganizaciones) {
                    $query->where(function ($q) use ($buscarOrganizaciones) {
                        $q->where('name', 'like', "%{$buscarOrganizaciones}%")
                            ->orWhere(
                                'nombre_organizacion',
                                'like',
                                "%{$buscarOrganizaciones}%"
                            )
                            ->orWhere(
                                'email',
                                'like',
                                "%{$buscarOrganizaciones}%"
                            )
                            ->orWhere(
                                'ruc',
                                'like',
                                "%{$buscarOrganizaciones}%"
                            );
                    });
                }
            )
            ->when(
                $estadoOrganizacion === 'aprobada',
                function ($query) {
                    $query->where('organizacion_aprobada', true);
                }
            )
            ->when(
                $estadoOrganizacion === 'pendiente',
                function ($query) {
                    $query->where('organizacion_aprobada', false);
                }
            )
            ->latest()
            ->paginate(10, ['*'], 'pagina_organizaciones')
            ->withQueryString();

        $oportunidades = Oportunidad::query()
            ->when(
                $buscarOportunidades !== '',
                function ($query) use ($buscarOportunidades) {
                    $query->where(function ($q) use ($buscarOportunidades) {
                        $q->where(
                            'titulo',
                            'like',
                            "%{$buscarOportunidades}%"
                        )
                        ->orWhere(
                            'ubicacion',
                            'like',
                            "%{$buscarOportunidades}%"
                        )
                        ->orWhere(
                            'estado',
                            'like',
                            "%{$buscarOportunidades}%"
                        );
                    });
                }
            )
            ->latest()
            ->paginate(10, ['*'], 'pagina_oportunidades')
            ->withQueryString();

        $categorias = Categoria::query()
            ->orderBy('nombre')
            ->paginate(10, ['*'], 'pagina_categorias')
            ->withQueryString();

        $estadisticas = [
            'voluntarios' => User::where(
                'role',
                'voluntario'
            )->count(),

            'organizaciones' => User::where(
                'role',
                'organizacion'
            )->count(),

            'organizaciones_aprobadas' => User::where(
                'role',
                'organizacion'
            )
                ->where('organizacion_aprobada', true)
                ->count(),

            'organizaciones_pendientes' => User::where(
                'role',
                'organizacion'
            )
                ->where('organizacion_aprobada', false)
                ->count(),

            'oportunidades' => Oportunidad::count(),

            'postulaciones_pendientes' => Postulacion::where(
                'estado',
                'pendiente'
            )->count(),

            'categorias' => Categoria::count(),
        ];

        return view('admin.index', compact(
            'usuarios',
            'organizaciones',
            'oportunidades',
            'categorias',
            'estadisticas',
            'buscarUsuarios',
            'buscarOrganizaciones',
            'buscarOportunidades',
            'estadoOrganizacion'
        ));
    }

    public function showUser(User $user): View
    {
        $this->authorizeAdmin();

        return view('admin.usuario-detalle', compact('user'));
    }

    public function updateUser(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->authorizeAdmin();

        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255'
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->getKey(), $user->getKeyName())
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:30'
            ],
        ]);

        $user->name = $datos['name'];
        $user->email = $datos['email'];
        $user->telefono = $datos['telefono'] ?? null;
        $user->save();

        return back()->with(
            'success',
            'Los datos del usuario fueron actualizados.'
        );
    }

    public function approveOrganization(User $user): RedirectResponse
    {
        $this->authorizeAdmin();

        abort_unless($user->role === 'organizacion', 404);

        $user->organizacion_aprobada = true;
        $user->save();

        return back()->with(
            'success',
            'Organización aprobada correctamente.'
        );
    }

    public function destroyOrganization(User $user): RedirectResponse
    {
        $this->authorizeAdmin();

        abort_unless($user->role === 'organizacion', 404);

        if (
            $user->organizacion()->exists()
        ) {
            return back()->with(
                'error',
                'Esta organización tiene información relacionada. No puede eliminarse directamente.'
            );
        }

        $user->delete();

        return back()->with(
            'success',
            'Cuenta de organización eliminada.'
        );
    }

    public function destroyUser(User $user): RedirectResponse
    {
        $this->authorizeAdmin();

        abort_unless($user->role === 'voluntario', 404);

        if (
            Postulacion::where('user_id', $user->getKey())->exists()
        ) {
            return back()->with(
                'error',
                'Este voluntario tiene postulaciones registradas. No puede eliminarse directamente.'
            );
        }

        $user->delete();

        return back()->with(
            'success',
            'Voluntario eliminado correctamente.'
        );
    }

    public function storeCategoria(
        Request $request
    ): RedirectResponse {
        $this->authorizeAdmin();

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                'unique:categorias,nombre'
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        $categoria = new Categoria();
        $categoria->nombre = $datos['nombre'];
        $categoria->descripcion = $datos['descripcion'] ?? null;
        $categoria->save();

        return back()->with(
            'success',
            'Categoría creada correctamente.'
        );
    }

    public function updateCategoria(
        Request $request,
        Categoria $categoria
    ): RedirectResponse {
        $this->authorizeAdmin();

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')
                    ->ignore(
                        $categoria->getKey(),
                        $categoria->getKeyName()
                    )
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        $categoria->nombre = $datos['nombre'];
        $categoria->descripcion = $datos['descripcion'] ?? null;
        $categoria->save();

        return back()->with(
            'success',
            'Categoría actualizada correctamente.'
        );
    }

    public function destroyCategoria(
        Categoria $categoria
    ): RedirectResponse {
        $this->authorizeAdmin();

        $tieneOportunidades = Oportunidad::where(
            'id_categoria',
            $categoria->getKey()
        )->exists();

        if ($tieneOportunidades) {
            return back()->with(
                'error',
                'No puedes eliminar una categoría utilizada por oportunidades.'
            );
        }

        $categoria->delete();

        return back()->with(
            'success',
            'Categoría eliminada correctamente.'
        );
    }

    public function cambiarEstadoOportunidad(
        Request $request,
        Oportunidad $oportunidad
    ): RedirectResponse {
        $this->authorizeAdmin();

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in(['disponible', 'cerrada'])
            ],
        ]);

        $oportunidad->estado = $datos['estado'];
        $oportunidad->save();

        return back()->with(
            'success',
            'Estado de la oportunidad actualizado.'
        );
    }
}
