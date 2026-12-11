<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habitacion extends Model
{
    protected $table = 'habitacions';

    protected $fillable = [
        'tipo_habitacion_id',
        'numero',
        'piso',
        'descripcion',
        'estado',
    ];

    protected $casts = [
        'tipo_habitacion_id' => 'integer',
        'piso' => 'integer',
    ];

    // Una habitación pertenece a un tipo de habitación.
    public function tipoHabitacion(): BelongsTo
    {
        return $this->belongsTo(TipoHabitacion::class);
    }

    // Una habitación puede tener muchas reservaciones en diferentes fechas.
    public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class);
    }
}