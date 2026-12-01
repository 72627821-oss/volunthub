<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Postulacion extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN GENERAL
    |--------------------------------------------------------------------------
    |
    | Tabla: postulaciones
    |
    | Conservamos la clave primaria predeterminada
    | de Laravel, hasta verificar la migración.
    |
    */

    protected $table = 'postulaciones';

    /*
    |--------------------------------------------------------------------------
    | CAMPOS DE ASIGNACIÓN MASIVA
    |--------------------------------------------------------------------------
    |
    | Solamente estos campos pueden asignarse
    | mediante create() o fill().
    |
    | Los campos de asistencia y certificado
    | NO se incluyen deliberadamente.
    |
    | Su modificación debe realizarse desde
    | controladores autorizados.
    |
    */

    protected $fillable = [
        'user_id',
        'oportunidad_id',
        'estado',
        'mensaje',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONVERSIONES AUTOMÁTICAS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'asistio' => 'boolean',

            'horas_validadas' => 'decimal:2',

            'certificado_emitido_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON EL VOLUNTARIO
    |--------------------------------------------------------------------------
    |
    | Cada postulación pertenece a un usuario.
    |
    | postulaciones.user_id -> users.id
    |
    */

    public function voluntario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIÓN CON LA OPORTUNIDAD
    |--------------------------------------------------------------------------
    |
    | Cada postulación corresponde a una
    | oportunidad de voluntariado.
    |
    | La clave primaria se obtiene desde
    | el modelo Oportunidad.
    |
    | Esto evita asumir una clave incorrecta.
    |
    */

    public function oportunidad(): BelongsTo
    {
        $claveOportunidad = (new Oportunidad())
            ->getKeyName();

        return $this->belongsTo(
            Oportunidad::class,
            'oportunidad_id',
            $claveOportunidad
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR ASISTENCIA VALIDADA
    |--------------------------------------------------------------------------
    |
    | Una participación se considera validada
    | cuando cumple las tres condiciones:
    |
    | 1. Postulación aceptada.
    | 2. Asistencia confirmada.
    | 3. Horas validadas mayores que cero.
    |
    */

    public function tieneAsistenciaValidada(): bool
    {
        return $this->estado === 'aceptado'
            && (bool) $this->asistio
            && (float) $this->horas_validadas > 0;
    }

    /*
    |--------------------------------------------------------------------------
    | COMPROBAR CERTIFICADO EMITIDO
    |--------------------------------------------------------------------------
    |
    | Un certificado está disponible solamente
    | cuando:
    |
    | - Existe asistencia validada.
    | - Existe un código de certificado.
    | - Existe fecha de emisión.
    |
    | Este método es utilizado por:
    |
    | AsistenciaController::certificado()
    | AsistenciaController::verificar()
    |
    */

    public function tieneCertificado(): bool
    {
        return $this->tieneAsistenciaValidada()
            && !empty($this->certificado_codigo)
            && $this->certificado_emitido_at !== null;
    }
}
