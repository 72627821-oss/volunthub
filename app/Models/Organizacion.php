<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organizacion extends Model
{
    protected $table = 'organizaciones';

    protected $primaryKey = 'id_organizacion';

    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'direccion',
    ];
}
