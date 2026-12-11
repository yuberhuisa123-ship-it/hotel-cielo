<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reservacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Reembolso;

class PagoController extends Controller
{
    private function rutaIndex()
    {
        return auth()->user()->role?->nombre === 'Administrador'
            ? 'admin.pagos.index'
            : 'recepcion.pagos.index';
    }

    public function index()
    {
        $pagos = Pago::with([
            'reservacion.huesped',
            'reservacion.habitacion'
        ])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pagos.index', compact('pagos'));
    }

    public function create()
    {
        $reservaciones = Reservacion::with([
            'huesped',
            'habitacion'
        ])
            ->whereIn('estado', [
                'pendiente',
                'confirmada',
                'en_curso',
                'finalizada'
            ])
            ->where('estado_pago', '!=', 'pagado')
            ->orderByDesc('created_at')
            ->get();

        return view('pagos.create', compact('reservaciones'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'reservacion_id' => 'required|integer|exists:reservacions,id',
            'monto' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia,yape,plin',
            'referencia' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($datos) {

            $reservacion = Reservacion::lockForUpdate()
                ->findOrFail($datos['reservacion_id']);

            if (
                $reservacion->estado === 'cancelada' ||
                $reservacion->estado_pago === 'pagado'
            ) {
                throw ValidationException::withMessages([
                    'reservacion_id' => 'Esta reservación no admite nuevos pagos.'
                ]);
            }

            // Sumar los pagos recibidos, incluidos los que fueron reembolsados.
            $totalRecibido = $reservacion->pagos()
                ->whereIn('estado', ['completado', 'reembolsado'])
                ->sum('monto');

            // Descontar los reembolsos que realmente se completaron.
            $totalReembolsado = Reembolso::whereHas('pago', function ($query) use ($reservacion) {
                $query->where('reservacion_id', $reservacion->id);
            })
                ->where('estado', 'completado')
                ->sum('monto');

            // Calcular cuánto dinero conserva realmente el hotel.
            $totalPagado = round(
                (float) $totalRecibido - (float) $totalReembolsado,
                2
            );

            $saldoPendiente = round(
                (float) $reservacion->total - $totalPagado,
                2
            );

            if ((float) $datos['monto'] > $saldoPendiente) {
                throw ValidationException::withMessages([
                    'monto' => 'El monto supera el saldo pendiente de la reservación.'
                ]);
            }

            $pago = Pago::create([
                'reservacion_id' => $reservacion->id,
                'codigo' => 'PAG-' . now()->format('ymd') . '-' .
                    Str::upper(Str::random(6)),
                'monto' => $datos['monto'],
                'metodo_pago' => $datos['metodo_pago'],
                'estado' => 'completado',
                'referencia' => $datos['referencia'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
                'fecha_pago' => now(),
            ]);

            $nuevoTotalPagado = $totalPagado + (float) $pago->monto;

            $reservacion->update([
                'estado_pago' => $nuevoTotalPagado >= (float) $reservacion->total
                    ? 'pagado'
                    : 'pendiente',
            ]);
        });

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Pago registrado correctamente.');
    }
}