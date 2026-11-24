<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'organizacion_aprobada' => 'boolean',
        ];
    }

    public function esVoluntario(): bool
    {
        return $this->role === 'voluntario';
    }

    public function esOrganizacion(): bool
    {
        return $this->role === 'organizacion';
    }

    public function esAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function organizacion()
    {
        return $this->hasOne(
            Organizacion::class,
            'user_id',
            'id'
        );
    }

    public function postulaciones()
    {
        return $this->hasMany(
            Postulacion::class,
            'user_id',
            'id'
        );
    }

    public function favoritos()
    {
        $claveOportunidad = Schema::hasColumn(
            'oportunidades',
            'id_oportunidad'
        ) ? 'id_oportunidad' : 'id';

        return $this->belongsToMany(
            Oportunidad::class,
            'favoritos',
            'user_id',
            'oportunidad_id',
            'id',
            $claveOportunidad
        );
    }

    public function oportunidadesCreadas()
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
