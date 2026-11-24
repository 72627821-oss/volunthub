<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    use HasFactory;

    protected $table = 'postulaciones';

    protected $fillable = [
        'user_id',
        'oportunidad_id',
        'estado',
        'mensaje',
    ];

    protected function casts(): array
    {
        return [
            'asistio' => 'boolean',
            'horas_validadas' => 'decimal:2',
            'certificado_emitido_at' => 'datetime',
        ];
    }

    public function voluntario()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

    public function oportunidad()
    {
        $modeloOportunidad = new Oportunidad();

        return $this->belongsTo(
            Oportunidad::class,
            'oportunidad_id',
            $modeloOportunidad->getKeyName()
        );
    }

    public function tieneAsistenciaValidada(): bool
    {
        return $this->estado === 'aceptado'
            && (bool) $this->asistio
            && (float) $this->horas_validadas > 0;
    }

    public function tieneCertificado(): bool
    {
        return $this->tieneAsistenciaValidada()
            && !empty($this->certificado_codigo)
            && $this->certificado_emitido_at !== null;
    }
}
