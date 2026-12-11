<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservacion extends Model
{
    protected $table = 'reservacions';

    protected $fillable = [
        'codigo',
        'huesped_id',
        'habitacion_id',
        'fecha_entrada',
        'fecha_salida',
        'cantidad_huespedes',
        'precio_noche',
        'total',
        'estado',
        'metodo_pago',
        'estado_pago',
        'estado_garantia',
        'referencia_garantia',
        'observaciones',
        'motivo_cancelacion',
        'cancelada_en',
    ];

    protected $casts = [
        'fecha_entrada' => 'date',
        'fecha_salida' => 'date',
        'cantidad_huespedes' => 'integer',
        'precio_noche' => 'decimal:2',
        'total' => 'decimal:2',
        'cancelada_en' => 'datetime',
    ];

    public function huesped(): BelongsTo
    {
        return $this->belongsTo(Huesped::class);
    }

    public function habitacion(): BelongsTo
    {
        return $this->belongsTo(Habitacion::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }
    public function consumosServicios(): HasMany
    {
        return $this->hasMany(ConsumoServicio::class);
    }
}