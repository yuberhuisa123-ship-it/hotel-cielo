<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoHabitacion extends Model
{
    protected $table = 'tipo_habitacions';

    protected $fillable = [
        'nombre',
        'descripcion',
        'capacidad',
        'cantidad_habitaciones',
        'precio_noche',
        'estado',
    ];

    protected $casts = [
        'capacidad' => 'integer',
        'cantidad_habitaciones' => 'integer',
        'precio_noche' => 'decimal:2',
        'estado' => 'boolean',
    ];

    // Un tipo de habitación puede tener muchas habitaciones.
    public function habitaciones(): HasMany
    {
        return $this->hasMany(Habitacion::class);
    }
}