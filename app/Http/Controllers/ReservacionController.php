<?php

namespace App\Http\Controllers;

use App\Models\Reservacion;
use App\Models\Huesped;
use App\Models\Habitacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ReservacionController extends Controller
{
    private function rutaIndex()
    {
        return auth()->user()->role?->nombre === 'Administrador'
            ? 'admin.reservaciones.index'
            : 'recepcion.reservaciones.index';
    }

    public function index()
    {
        $reservaciones = Reservacion::with([
            'huesped',
            'habitacion.tipoHabitacion'
        ])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('reservaciones.index', compact('reservaciones'));
    }

    public function create()
    {
        $huespedes = Huesped::orderBy('apellidos')->get();

        $habitaciones = Habitacion::with('tipoHabitacion')
            ->where('estado', 'disponible')
            ->orderBy('numero')
            ->get();

        return view('reservaciones.create', compact(
            'huespedes',
            'habitaciones'
        ));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'huesped_id' => 'required|integer|exists:huespedes,id',
            'habitacion_id' => 'required|integer|exists:habitacions,id',
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'cantidad_huespedes' => 'required|integer|min:1|max:4',
            'metodo_pago' => 'required|in:en_linea,en_hotel',
            'observaciones' => 'nullable|string|max:2000',
        ]);

        $reservacion = DB::transaction(function () use ($datos) {

            $habitacion = Habitacion::with('tipoHabitacion')
                ->lockForUpdate()
                ->findOrFail($datos['habitacion_id']);

            $tipo = $habitacion->tipoHabitacion;

            if (
                $habitacion->estado !== 'disponible' ||
                !$tipo ||
                !$tipo->estado ||
                $tipo->capacidad < $datos['cantidad_huespedes'] ||
                $tipo->precio_noche <= 0
            ) {
                throw ValidationException::withMessages([
                    'habitacion_id' => 'La habitación seleccionada no está disponible o no tiene capacidad suficiente.'
                ]);
            }

            $ocupada = $habitacion->reservaciones()
                ->whereIn('estado', [
                    'pendiente',
                    'confirmada',
                    'en_curso'
                ])
                ->where('fecha_entrada', '<', $datos['fecha_salida'])
                ->where('fecha_salida', '>', $datos['fecha_entrada'])
                ->exists();

            if ($ocupada) {
                throw ValidationException::withMessages([
                    'habitacion_id' => 'La habitación ya tiene una reservación para esas fechas.'
                ]);
            }

            $noches = Carbon::parse($datos['fecha_entrada'])
                ->diffInDays(Carbon::parse($datos['fecha_salida']));

            $precioNoche = $tipo->precio_noche;
            $total = $precioNoche * $noches;

            $codigo = 'HC-' . now()->format('ymd') . '-' .
                Str::upper(Str::random(6));

            return Reservacion::create([
                'codigo' => $codigo,
                'huesped_id' => $datos['huesped_id'],
                'habitacion_id' => $habitacion->id,
                'fecha_entrada' => $datos['fecha_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'cantidad_huespedes' => $datos['cantidad_huespedes'],
                'precio_noche' => $precioNoche,
                'total' => $total,
                'estado' => 'pendiente',
                'metodo_pago' => $datos['metodo_pago'],
                'estado_pago' => 'pendiente',
                'estado_garantia' => $datos['metodo_pago'] === 'en_hotel'
                    ? 'pendiente'
                    : 'no_requerida',
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Reservación registrada correctamente. Código: ' . $reservacion->codigo);
    }

    public function edit(Reservacion $reservacion)
    {
        $reservacion->load([
            'huesped',
            'habitacion.tipoHabitacion'
        ]);

        $huespedes = Huesped::orderBy('apellidos')->get();

        $habitaciones = Habitacion::with('tipoHabitacion')
            ->orderBy('numero')
            ->get();

        return view('reservaciones.edit', compact(
            'reservacion',
            'huespedes',
            'habitaciones'
        ));
    }

    
    public function update(Request $request, Reservacion $reservacion)
    {
        if (!in_array($reservacion->estado, ['pendiente', 'confirmada'])) {
            return redirect()
                ->route($this->rutaIndex())
                ->with('error', 'Esta reservación no se puede editar porque ya no está en un estado editable.');
        }

        $datos = $request->validate([
            'huesped_id' => 'required|integer|exists:huespedes,id',
            'habitacion_id' => 'required|integer|exists:habitacions,id',
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'cantidad_huespedes' => 'required|integer|min:1|max:4',
            'metodo_pago' => 'required|in:en_linea,en_hotel',
            'observaciones' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($datos, $reservacion) {

            $reservacionActual = Reservacion::lockForUpdate()
                ->findOrFail($reservacion->id);

            if (!in_array($reservacionActual->estado, ['pendiente', 'confirmada'])) {
                throw ValidationException::withMessages([
                    'reservacion' => 'La reservación ya no se puede modificar.'
                ]);
            }

            $habitacion = Habitacion::with('tipoHabitacion')
                ->lockForUpdate()
                ->findOrFail($datos['habitacion_id']);

            $tipo = $habitacion->tipoHabitacion;

            if (
                $habitacion->estado !== 'disponible' ||
                !$tipo ||
                !$tipo->estado ||
                $tipo->capacidad < $datos['cantidad_huespedes']
            ) {
                throw ValidationException::withMessages([
                    'habitacion_id' => 'La habitación no está disponible o no tiene capacidad suficiente.'
                ]);
            }

            $ocupada = $habitacion->reservaciones()
                ->where('id', '!=', $reservacionActual->id)
                ->whereIn('estado', [
                    'pendiente',
                    'confirmada',
                    'en_curso'
                ])
                ->where('fecha_entrada', '<', $datos['fecha_salida'])
                ->where('fecha_salida', '>', $datos['fecha_entrada'])
                ->exists();

            if ($ocupada) {
                throw ValidationException::withMessages([
                    'habitacion_id' => 'La habitación ya tiene otra reservación para esas fechas.'
                ]);
            }

            if ($datos['metodo_pago'] !== $reservacionActual->metodo_pago) {
                if (
                    $reservacionActual->estado_pago !== 'pendiente' ||
                    $reservacionActual->estado_garantia !== 'no_requerida'
                ) {
                    throw ValidationException::withMessages([
                        'metodo_pago' => 'No se puede cambiar el método de pago porque ya existe un registro de pago o garantía.'
                    ]);
                }

                $reservacionActual->estado_garantia =
                    $datos['metodo_pago'] === 'en_hotel'
                        ? 'pendiente'
                        : 'no_requerida';
            }

            $noches = Carbon::parse($datos['fecha_entrada'])
                ->diffInDays(Carbon::parse($datos['fecha_salida']));

            // Conservamos el precio original de la reservación.
            $precioNoche = $reservacionActual->precio_noche;

            $total = $precioNoche * $noches;

            $reservacionActual->update([
                'huesped_id' => $datos['huesped_id'],
                'habitacion_id' => $habitacion->id,
                'fecha_entrada' => $datos['fecha_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'cantidad_huespedes' => $datos['cantidad_huespedes'],
                'total' => $total,
                'metodo_pago' => $datos['metodo_pago'],
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Reservación actualizada correctamente.');
    }

    public function destroy(Request $request, Reservacion $reservacion)
    {
        if (!in_array($reservacion->estado, ['pendiente', 'confirmada'])) {
            return redirect()
                ->route($this->rutaIndex())
                ->with('error', 'Esta reservación no se puede cancelar porque ya no está en un estado cancelable.');
        }

        $datos = $request->validate([
            'motivo_cancelacion' => 'required|string|max:500',
        ]);

        $reservacion->update([
            'estado' => 'cancelada',
            'motivo_cancelacion' => $datos['motivo_cancelacion'],
            'cancelada_en' => now(),
        ]);

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Reservación cancelada correctamente. El registro se conservó en el historial.');
    }
}
