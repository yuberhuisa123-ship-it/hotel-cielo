<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reembolso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Reservacion;

class ReembolsoController extends Controller
{
    private function rutaIndex(): string
    {
        return 'admin.reembolsos.index';
    }

    public function index()
    {
        $reembolsos = Reembolso::with([
            'pago.reservacion.huesped',
            'pago.reservacion.habitacion',
            'administrador'
        ])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('reembolsos.index', compact('reembolsos'));
    }

    public function create()
    {
        $pagos = Pago::with([
            'reservacion.huesped',
            'reservacion.habitacion',
            'reembolsos'
        ])
            ->where('estado', 'completado')
            ->orderByDesc('created_at')
            ->get()
            ->filter(function ($pago) {
                $reservado = $pago->reembolsos()
                    ->whereIn('estado', ['pendiente', 'completado'])
                    ->sum('monto');

                return (float) $reservado < (float) $pago->monto;
            });

        return view('reembolsos.create', compact('pagos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'pago_id' => 'required|integer|exists:pagos,id',
            'monto' => 'required|numeric|min:0.01',
            'motivo' => 'required|string|max:500',
            'metodo_reembolso' => 'required|in:efectivo,transferencia,tarjeta,yape,plin',
            'referencia' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($datos) {
            $pago = Pago::lockForUpdate()->findOrFail($datos['pago_id']);

            if ($pago->estado !== 'completado') {
                throw ValidationException::withMessages([
                    'pago_id' => 'Solo se pueden reembolsar pagos completados.'
                ]);
            }

            $reservado = $pago->reembolsos()
                ->whereIn('estado', ['pendiente', 'completado'])
                ->sum('monto');

            $saldo = round(
                (float) $pago->monto - (float) $reservado,
                2
            );

            if ((float) $datos['monto'] > $saldo) {
                throw ValidationException::withMessages([
                    'monto' => 'El reembolso supera el saldo disponible.'
                ]);
            }

            Reembolso::create([
                'pago_id' => $pago->id,
                'codigo' => 'REF-' . now()->format('ymd') . '-' .
                    Str::upper(Str::random(6)),
                'monto' => $datos['monto'],
                'motivo' => $datos['motivo'],
                'metodo_reembolso' => $datos['metodo_reembolso'],
                'referencia' => $datos['referencia'] ?? null,
                'estado' => 'pendiente',
                'administrador_id' => auth()->id(),
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Solicitud de reembolso registrada. Está pendiente de confirmación.');
    }

    public function completar(Reembolso $reembolso)
    {
        DB::transaction(function () use ($reembolso) {

            $pago = Pago::lockForUpdate()
                ->findOrFail($reembolso->pago_id);

            $reembolso = Reembolso::lockForUpdate()
                ->findOrFail($reembolso->id);

            if ($reembolso->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'reembolso' => 'Este reembolso ya fue procesado.'
                ]);
            }

            $totalCompletado = $pago->reembolsos()
                ->where('estado', 'completado')
                ->sum('monto');

            $nuevoTotal = round(
                (float) $totalCompletado + (float) $reembolso->monto,
                2
            );

            if ($nuevoTotal > (float) $pago->monto) {
                throw ValidationException::withMessages([
                    'reembolso' => 'El importe supera el total recibido.'
                ]);
            }

            $reembolso->update([
                'estado' => 'completado',
                'fecha_reembolso' => now(),
            ]);

            if ($nuevoTotal >= (float) $pago->monto) {
                $pago->update([
                    'estado' => 'reembolsado',
                ]);
            }

            // Actualizar el estado de pago de la reservación.
            $reservacion = Reservacion::lockForUpdate()
                ->findOrFail($pago->reservacion_id);

            // Sumar todos los pagos recibidos.
            $totalRecibido = $reservacion->pagos()
                ->whereIn('estado', ['completado', 'reembolsado'])
                ->sum('monto');

            // Sumar todos los reembolsos completados.
            $totalReembolsado = Reembolso::whereHas('pago', function ($query) use ($reservacion) {
                $query->where('reservacion_id', $reservacion->id);
            })
                ->where('estado', 'completado')
                ->sum('monto');

            $saldoNeto = round(
                (float) $totalRecibido - (float) $totalReembolsado,
                2
            );

            if ($saldoNeto <= 0 && (float) $totalReembolsado > 0) {
                $estadoPago = 'reembolsado';
            } elseif ($saldoNeto >= (float) $reservacion->total) {
                $estadoPago = 'pagado';
            } else {
                $estadoPago = 'pendiente';
            }

            $reservacion->update([
                'estado_pago' => $estadoPago,
            ]);
        });

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Reembolso confirmado correctamente.');
    }

    public function fallido(Reembolso $reembolso)
    {
        DB::transaction(function () use ($reembolso) {

            Pago::lockForUpdate()
                ->findOrFail($reembolso->pago_id);

            $reembolso = Reembolso::lockForUpdate()
                ->findOrFail($reembolso->id);

            if ($reembolso->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'reembolso' => 'Este reembolso ya fue procesado.'
                ]);
            }

            $reembolso->update([
                'estado' => 'fallido',
            ]);
        });

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'El reembolso fue marcado como fallido.');
    }
}

