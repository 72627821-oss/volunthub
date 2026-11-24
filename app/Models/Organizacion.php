<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organizacion extends Model
{
    use HasFactory;

    protected $table = 'organizaciones';

    protected $primaryKey = 'id_organizacion';

    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'direccion',
    ];

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

    public function oportunidades()
    {
        return $this->hasMany(
            Oportunidad::class,
            'id_organizacion',
            'id_organizacion'
        );
    }
}
