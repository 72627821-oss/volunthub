<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organizacion;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORMULARIO DE REGISTRO ESTÁNDAR
    |--------------------------------------------------------------------------
    |
    | Ruta: GET /register
    |
    */

    public function create(): View
    {
        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTRAR USUARIO
    |--------------------------------------------------------------------------
    |
    | Ruta: POST /register
    |
    | Si no se indica role, el rol predeterminado
    | es voluntario.
    |
    | Si se indica organizacion, se crea también
    | el registro relacionado en organizaciones.
    |
    */

    public function store(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | 1. NORMALIZAR DATOS
        |--------------------------------------------------------------------------
        */

        $request->merge([
            'name' => trim(
                (string) $request->input('name', '')
            ),

            'email' => mb_strtolower(
                trim((string) $request->input('email', ''))
            ),
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. ROL PREDETERMINADO
        |--------------------------------------------------------------------------
        |
        | Solo se usa voluntario cuando el
        | campo no está presente.
        |
        | Un rol inválido no se reemplaza:
        | será rechazado por la validación.
        |
        */

        if (!$request->exists('role')) {

            $request->merge([
                'role' => User::ROL_VOLUNTARIO,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. VALIDACIÓN
        |--------------------------------------------------------------------------
        */

        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],

            'role' => [
                'required',
                'string',
                Rule::in([
                    User::ROL_VOLUNTARIO,
                    User::ROL_ORGANIZACION,
                ]),
            ],

            'telefono' => [
                'nullable',
                'string',
                'max:20',
            ],

            'nombre_organizacion' => [
                'required_if:role,organizacion',
                'nullable',
                'string',
                'max:150',
            ],

            'descripcion_organizacion' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'direccion' => [
                'nullable',
                'string',
                'max:255',
            ],

            'ruc' => [
                'nullable',
                'digits:11',
            ],
        ], [
            'name.required' =>
                'Debes ingresar tu nombre completo.',

            'email.required' =>
                'Debes ingresar tu correo electrónico.',

            'email.email' =>
                'Ingresa un correo electrónico válido.',

            'email.unique' =>
                'Este correo electrónico ya está registrado.',

            'password.required' =>
                'Debes ingresar una contraseña.',

            'password.confirmed' =>
                'Las contraseñas no coinciden.',

            'role.in' =>
                'El tipo de cuenta seleccionado no está permitido.',

            'nombre_organizacion.required_if' =>
                'El nombre de la organización es obligatorio.',

            'nombre_organizacion.max' =>
                'El nombre de la organización no puede superar 150 caracteres.',

            'ruc.digits' =>
                'El RUC debe contener exactamente 11 dígitos.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4. DETERMINAR TIPO DE USUARIO
        |--------------------------------------------------------------------------
        */

        $esOrganizacion = $datos['role']
            === User::ROL_ORGANIZACION;

        /*
        |--------------------------------------------------------------------------
        | 5. TRANSACCIÓN DE REGISTRO
        |--------------------------------------------------------------------------
        |
        | La creación de usuario y organización
        | se realiza de forma conjunta.
        |
        */

        $user = DB::transaction(
            function () use ($datos, $esOrganizacion) {

                /*
                 * Crear cuenta de usuario.
                 */
                $usuario = User::create([
                    'name' => $datos['name'],

                    'email' => $datos['email'],

                    /*
                     * User tiene password => hashed.
                     */
                    'password' => $datos['password'],

                    'role' => $datos['role'],

                    'telefono' => $datos['telefono'] ?? null,

                    'nombre_organizacion' => $esOrganizacion
                        ? trim($datos['nombre_organizacion'])
                        : null,

                    'descripcion_organizacion' => $esOrganizacion
                        ? ($datos['descripcion_organizacion'] ?? null)
                        : null,

                    'ruc' => $esOrganizacion
                        ? ($datos['ruc'] ?? null)
                        : null,

                    'organizacion_aprobada' => false,

                    'intereses' => null,

                    'habilidades' => null,
                ]);

                /*
                 * Registrar organización relacionada.
                 */
                if ($esOrganizacion) {

                    Organizacion::create([
                        'user_id' => $usuario->getKey(),

                        'nombre' => trim(
                            $datos['nombre_organizacion']
                        ),

                        'descripcion' =>
                            $datos['descripcion_organizacion']
                            ?? null,

                        'direccion' =>
                            $datos['direccion']
                            ?? null,
                    ]);

                }

                return $usuario;
            }
        );

        /*
        |--------------------------------------------------------------------------
        | 6. EVENTO DE REGISTRO
        |--------------------------------------------------------------------------
        */

        event(new Registered($user));

        /*
        |--------------------------------------------------------------------------
        | 7. INICIO DE SESIÓN
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | 8. DASHBOARD SEGÚN ROL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                $esOrganizacion
                    ? 'Tu organización se registró correctamente. '
                        . 'Está pendiente de aprobación administrativa.'
                    : '¡Bienvenido a VoluntHub! '
                        . 'Tu cuenta de voluntario fue creada correctamente.'
            );
    }
}
