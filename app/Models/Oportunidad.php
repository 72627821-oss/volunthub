<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oportunidad extends Model
{
    use HasFactory;

    protected $table = 'oportunidades';

    protected $primaryKey = 'id_oportunidad';

    protected $guarded = [];

    public function categoria()
    {
        return $this->belongsTo(
            Categoria::class,
            'id_categoria',
            'id_categoria'
        );
    }

    public function organizacion()
    {
        return $this->belongsTo(
            Organizacion::class,
            'id_organizacion',
            'id_organizacion'
        );
    }

    public function postulaciones()
    {
        return $this->hasMany(
            Postulacion::class,
            'oportunidad_id',
            'id_oportunidad'
        );
    }

    public function voluntarios()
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
            'mensaje'
        ]);
    }

    public function favoritos()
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

    public function scopeDisponibles($query)
    {
        return $query
            ->where('estado', 'disponible')
            ->whereDate('fecha', '>=', now()->toDateString());
    }
}
