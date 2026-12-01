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

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORMULARIO DE REGISTRO
    |--------------------------------------------------------------------------
    */

    public function showRegistrationForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTRO PERSONALIZADO
    |--------------------------------------------------------------------------
    |
    | Ruta: POST /custom-register
    |
    | Permite registrar:
    | - Voluntarios
    | - Organizaciones pendientes de aprobación
    |
    | Nunca permite registrar administradores.
    |
    */

    public function register(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | 1. NORMALIZACIÓN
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
        | 2. VALIDACIÓN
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
                'Este correo ya está registrado.',

            'password.required' =>
                'Debes ingresar una contraseña.',

            'password.confirmed' =>
                'Las contraseñas no coinciden.',

            'role.required' =>
                'Selecciona el tipo de cuenta.',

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
        | 3. TIPO DE CUENTA
        |--------------------------------------------------------------------------
        */

        $esOrganizacion = $datos['role']
            === User::ROL_ORGANIZACION;

        /*
        |--------------------------------------------------------------------------
        | 4. CREACIÓN ATÓMICA
        |--------------------------------------------------------------------------
        |
        | Si la creación de la organización falla,
        | también se revierte el nuevo usuario.
        |
        | No se modifican usuarios existentes.
        |
        */

        $user = DB::transaction(
            function () use ($datos, $esOrganizacion) {

                /*
                 * Crear usuario.
                 *
                 * El modelo User utiliza el cast
                 * hashed para almacenar la contraseña.
                 */
                $usuario = User::create([
                    'name' => $datos['name'],

                    'email' => $datos['email'],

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

                    /*
                     * Nunca se acepta la aprobación
                     * enviada desde el formulario.
                     */
                    'organizacion_aprobada' => false,

                    'intereses' => null,

                    'habilidades' => null,
                ]);

                /*
                 * Crear registro asociado solamente
                 * cuando el rol es organización.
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
        | 5. EVENTO DE REGISTRO
        |--------------------------------------------------------------------------
        |
        | Se dispara después de confirmar
        | la transacción.
        |
        */

        event(new Registered($user));

        /*
        |--------------------------------------------------------------------------
        | 6. AUTENTICACIÓN
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | 7. REDIRECCIÓN
        |--------------------------------------------------------------------------
        |
        | La ruta dashboard ya distingue roles.
        |
        | Si es organización pendiente, muestra:
        | organizacion.pendiente
        |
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
