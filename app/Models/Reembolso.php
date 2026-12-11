<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reembolso extends Model
{
    protected $table = 'reembolsos';

    protected $fillable = [
        'pago_id',
        'codigo',
        'monto',
        'motivo',
        'metodo_reembolso',
        'referencia',
        'estado',
        'fecha_reembolso',
        'administrador_id',
        'observaciones',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_reembolso' => 'datetime',
    ];

    public function pago(): BelongsTo
    {
        return $this->belongsTo(Pago::class);
    }

    public function administrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administrador_id');
    }
}
