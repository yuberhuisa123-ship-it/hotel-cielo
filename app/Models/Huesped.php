<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Huesped extends Model
{
    protected $table = 'huespedes';

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'telefono',
        'email',
        'direccion',
    ];

    // Un huésped puede tener muchas reservaciones.
    public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class);
    }
}