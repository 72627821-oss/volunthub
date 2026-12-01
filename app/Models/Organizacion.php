<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organizacion extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN GENERAL
    |--------------------------------------------------------------------------
    |
    | Tabla utilizada:
    |
    | organizaciones
    |
    | Clave primaria:
    |
    | id_organizacion
    |
    */

    protected $table = 'organizaciones';

    protected $primaryKey = 'id_organizacion';

    public $incrementing = true;

    protected $keyType = 'int';

    /*
    |--------------------------------------------------------------------------
    | CAMPOS PERMITIDOS
    |--------------------------------------------------------------------------
    |
    | Se conservan todos los atributos originales.
    |
    | IMPORTANTE:
    |
    | user_id debe asignarse desde el backend
    | utilizando el usuario autorizado.
    |
    | Nunca debe confiarse directamente en
    | un user_id enviado desde un formulario.
    |
    */

    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'direccion',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONVERSIONES
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON USUARIO
    |--------------------------------------------------------------------------
    |
    | Cada registro de organización pertenece
    | a un usuario de VoluntHub.
    |
    | organizaciones.user_id
    |          |
    |          v
    |       users.id
    |
    */

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON OPORTUNIDADES
    |--------------------------------------------------------------------------
    |
    | Una organización puede publicar
    | múltiples oportunidades.
    |
    | organizaciones.id_organizacion
    |                  |
    |                  v
    | oportunidades.id_organizacion
    |
    */

    public function oportunidades(): HasMany
    {
        return $this->hasMany(
            Oportunidad::class,
            'id_organizacion',
            'id_organizacion'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFICAR PROPIETARIO
    |--------------------------------------------------------------------------
    |
    | Comprueba que un usuario sea propietario
    | del registro de organización.
    |
    | Ejemplo:
    |
    | $organizacion->perteneceA($usuario);
    |
    */

    public function perteneceA(?User $usuario): bool
    {
        if ($usuario === null) {
            return false;
        }

        return (int) $this->user_id
            === (int) $usuario->getKey();
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFICAR APROBACIÓN
    |--------------------------------------------------------------------------
    |
    | El estado de aprobación se encuentra
    | en la tabla users.
    |
    | Una organización está aprobada cuando:
    |
    | 1. Tiene un usuario relacionado.
    | 2. El usuario posee el rol organizacion.
    | 3. organizacion_aprobada es verdadero.
    |
    */

    public function estaAprobada(): bool
    {
        $usuario = $this->usuario;

        if (!$usuario) {
            return false;
        }

        return $usuario->esOrganizacionAprobada();
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFICAR SI PUEDE PUBLICAR
    |--------------------------------------------------------------------------
    |
    | Esta función permite comprobar que el
    | usuario indicado sea el propietario
    | y que la organización esté aprobada.
    |
    | No sustituye la autorización que debe
    | realizarse en rutas y controladores.
    |
    */

    public function puedePublicar(?User $usuario): bool
    {
        return $this->perteneceA($usuario)
            && $this->estaAprobada();
    }
}
