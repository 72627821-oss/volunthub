<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN GENERAL
    |--------------------------------------------------------------------------
    */

    protected $table = 'users';

    protected $primaryKey = 'id';

    /*
    |--------------------------------------------------------------------------
    | CAMPOS QUE UTILIZA VOLUNTHUB
    |--------------------------------------------------------------------------
    |
    | Se conservan los campos originales para
    | mantener la compatibilidad con el registro,
    | la administración y los perfiles.
    |
    | IMPORTANTE:
    | Los controladores deben validar qué campos
    | puede modificar cada usuario.
    |
    */

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telefono',
        'nombre_organizacion',
        'ruc',
        'descripcion_organizacion',
        'organizacion_aprobada',
        'intereses',
        'habilidades',
    ];

    /*
    |--------------------------------------------------------------------------
    | CAMPOS OCULTOS
    |--------------------------------------------------------------------------
    |
    | Estos campos no deben aparecer en
    | las respuestas JSON o al serializar
    | el modelo de usuario.
    |
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONVERSIONES AUTOMÁTICAS
    |--------------------------------------------------------------------------
    |
    | Laravel convierte automáticamente:
    |
    | - La fecha de verificación a datetime.
    | - Las contraseñas a valores hasheados.
    | - La aprobación de organizaciones a boolean.
    |
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',

            'password' => 'hashed',

            'organizacion_aprobada' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ROLES DEL SISTEMA
    |--------------------------------------------------------------------------
    |
    | Roles permitidos actualmente:
    |
    | admin
    | organizacion
    | voluntario
    |
    */

    public const ROL_ADMIN = 'admin';

    public const ROL_ORGANIZACION = 'organizacion';

    public const ROL_VOLUNTARIO = 'voluntario';

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR ROL VOLUNTARIO
    |--------------------------------------------------------------------------
    */

    public function esVoluntario(): bool
    {
        return $this->role === self::ROL_VOLUNTARIO;
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR ROL ORGANIZACIÓN
    |--------------------------------------------------------------------------
    */

    public function esOrganizacion(): bool
    {
        return $this->role === self::ROL_ORGANIZACION;
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR ROL ADMINISTRADOR
    |--------------------------------------------------------------------------
    */

    public function esAdmin(): bool
    {
        return $this->role === self::ROL_ADMIN;
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFICAR ORGANIZACIÓN APROBADA
    |--------------------------------------------------------------------------
    |
    | Una organización aprobada puede acceder
    | a las funciones de gestión autorizadas
    | por las rutas y controladores.
    |
    */

    public function esOrganizacionAprobada(): bool
    {
        return $this->esOrganizacion()
            && (bool) $this->organizacion_aprobada;
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR UNO O VARIOS ROLES
    |--------------------------------------------------------------------------
    |
    | Este método permite centralizar
    | comprobaciones sencillas de roles.
    |
    | Ejemplo:
    |
    | $usuario->tieneRol('admin');
    |
    */

    public function tieneRol(string ...$roles): bool
    {
        return in_array(
            $this->role,
            $roles,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON ORGANIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Un usuario con rol organización puede
    | tener un registro en organizaciones.
    |
    */

    public function organizacion(): HasOne
    {
        return $this->hasOne(
            Organizacion::class,
            'user_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON POSTULACIONES
    |--------------------------------------------------------------------------
    |
    | Un voluntario puede tener múltiples
    | postulaciones.
    |
    */

    public function postulaciones(): HasMany
    {
        return $this->hasMany(
            Postulacion::class,
            'user_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON FAVORITOS
    |--------------------------------------------------------------------------
    |
    | Relación muchos a muchos entre
    | usuarios y oportunidades.
    |
    | Tabla intermedia: favoritos
    |
    | Columnas:
    | user_id
    | oportunidad_id
    |
    | Clave primaria de oportunidades:
    | id_oportunidad
    |
    | Ya no se consulta el esquema de la
    | base de datos en cada llamada.
    |
    */

    public function favoritos(): BelongsToMany
    {
        return $this->belongsToMany(
            Oportunidad::class,
            'favoritos',
            'user_id',
            'oportunidad_id',
            'id',
            'id_oportunidad'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | OPORTUNIDADES CREADAS POR UNA ORGANIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Permite acceder a las oportunidades
    | relacionadas con la organización
    | del usuario autenticado.
    |
    | users.id
    |     |
    | organizaciones.user_id
    |     |
    | organizaciones.id_organizacion
    |     |
    | oportunidades.id_organizacion
    |
    */

    public function oportunidadesCreadas(): HasManyThrough
    {
        return $this->hasManyThrough(
            Oportunidad::class,
            Organizacion::class,
            'user_id',
            'id_organizacion',
            'id',
            'id_organizacion'
        );
    }
}
