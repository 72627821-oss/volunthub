<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Oportunidad extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN GENERAL
    |--------------------------------------------------------------------------
    |
    | Tabla principal:
    | oportunidades
    |
    | Clave primaria:
    | id_oportunidad
    |
    */

    protected $table = 'oportunidades';

    protected $primaryKey = 'id_oportunidad';

    public $incrementing = true;

    protected $keyType = 'int';

    /*
    |--------------------------------------------------------------------------
    | CAMPOS PERMITIDOS
    |--------------------------------------------------------------------------
    |
    | Se reemplaza guarded = [] por una lista
    | explícita de atributos utilizados
    | actualmente por VoluntHub.
    |
    | IMPORTANTE:
    |
    | user_id, id_organizacion e id_categoria
    | deben establecerse exclusivamente desde
    | controladores autorizados.
    |
    | Nunca deben aceptarse directamente
    | desde formularios públicos.
    |
    */

    protected $fillable = [
        'id_organizacion',
        'id_categoria',
        'titulo',
        'descripcion',
        'ubicacion',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'cupos',
        'user_id',
        'imagen',
        'estado',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONVERSIONES AUTOMÁTICAS
    |--------------------------------------------------------------------------
    |
    | Solamente convertimos cupos a entero.
    |
    | Conservamos fecha y horas en su formato
    | actual para mantener compatibilidad
    | con las vistas existentes.
    |
    */

    protected function casts(): array
    {
        return [
            'cupos' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON CATEGORÍA
    |--------------------------------------------------------------------------
    |
    | Una oportunidad pertenece a una categoría.
    |
    | oportunidades.id_categoria
    |          |
    | categorias.id_categoria
    |
    */

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(
            Categoria::class,
            'id_categoria',
            'id_categoria'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON ORGANIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Una oportunidad pertenece a
    | una organización.
    |
    | oportunidades.id_organizacion
    |             |
    | organizaciones.id_organizacion
    |
    */

    public function organizacion(): BelongsTo
    {
        return $this->belongsTo(
            Organizacion::class,
            'id_organizacion',
            'id_organizacion'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON POSTULACIONES
    |--------------------------------------------------------------------------
    |
    | Una oportunidad puede recibir
    | múltiples postulaciones.
    |
    */

    public function postulaciones(): HasMany
    {
        return $this->hasMany(
            Postulacion::class,
            'oportunidad_id',
            'id_oportunidad'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON VOLUNTARIOS
    |--------------------------------------------------------------------------
    |
    | Relación muchos a muchos mediante
    | la tabla postulaciones.
    |
    | Se conservan los campos:
    |
    | - estado
    | - mensaje
    |
    */

    public function voluntarios(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'postulaciones',
            'oportunidad_id',
            'user_id',
            'id_oportunidad',
            'id'
        )->withPivot([
            'estado',
            'mensaje',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON FAVORITOS
    |--------------------------------------------------------------------------
    |
    | Permite consultar los usuarios
    | que agregaron esta oportunidad
    | a su lista de favoritos.
    |
    */

    public function favoritos(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'favoritos',
            'oportunidad_id',
            'user_id',
            'id_oportunidad',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CONSULTAR OPORTUNIDADES DISPONIBLES
    |--------------------------------------------------------------------------
    |
    | Condiciones:
    |
    | 1. Estado disponible.
    | 2. Fecha actual o futura.
    |
    | Se conserva el comportamiento original.
    |
    | Ejemplo:
    |
    | Oportunidad::disponibles()->get();
    |
    */

    public function scopeDisponibles(
        Builder $query
    ): Builder {
        return $query
            ->where('estado', 'disponible')
            ->whereDate(
                'fecha',
                '>=',
                now()->toDateString()
            );
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR DISPONIBILIDAD
    |--------------------------------------------------------------------------
    |
    | Permite consultar si la oportunidad
    | está disponible según su estado
    | y la fecha programada.
    |
    */

    public function estaDisponible(): bool
    {
        if ($this->estado !== 'disponible') {
            return false;
        }

        if (empty($this->fecha)) {
            return false;
        }

        try {
            return \Carbon\Carbon::parse(
                $this->fecha
            )->startOfDay()->greaterThanOrEqualTo(
                now()->startOfDay()
            );
        } catch (\Throwable $e) {
            return false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR PROPIETARIO
    |--------------------------------------------------------------------------
    |
    | Verifica si el usuario indicado
    | pertenece a la organización
    | responsable de esta oportunidad.
    |
    | Este método es auxiliar.
    | Los controladores deben seguir
    | aplicando autorización.
    |
    */

    public function perteneceA(?User $usuario): bool
    {
        if (
            $usuario === null
            || !$usuario->esOrganizacion()
        ) {
            return false;
        }

        return $this->organizacion()
            ->where(
                'user_id',
                $usuario->getKey()
            )
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | CONTAR VOLUNTARIOS ACEPTADOS
    |--------------------------------------------------------------------------
    |
    | Devuelve la cantidad actual
    | de postulaciones aceptadas.
    |
    */

    public function contarAceptados(): int
    {
        return $this->postulaciones()
            ->where(
                'estado',
                'aceptado'
            )
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | CONSULTAR CUPOS RESTANTES
    |--------------------------------------------------------------------------
    |
    | Se calcula a partir del número
    | de cupos y voluntarios aceptados.
    |
    */

    public function cuposRestantes(): int
    {
        return max(
            0,
            (int) $this->cupos
                - $this->contarAceptados()
        );
    }
}
