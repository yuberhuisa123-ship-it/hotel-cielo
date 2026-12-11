<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Reservacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReservaPublicaController extends Controller
{
    public function iniciar(Request $request)
    {
        $datos = $request->validate([
            'habitacion_id' => 'required|integer|exists:habitacions,id',
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'huespedes' => 'required|integer|min:1|max:4',
        ]);

        $habitacion = Habitacion::with('tipoHabitacion')
            ->findOrFail($datos['habitacion_id']);

        if (
            $habitacion->estado !== 'disponible' ||
            !$habitacion->tipoHabitacion->estado ||
            $habitacion->tipoHabitacion->capacidad < $datos['huespedes'] ||
            $habitacion->tipoHabitacion->precio_noche <= 0
        ) {
            return back()->withErrors([
                'habitacion' => 'La habitación seleccionada no está disponible.'
            ]);
        }

        $ocupada = $habitacion->reservaciones()
            ->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])
            ->where('fecha_entrada', '<', $datos['fecha_salida'])
            ->where('fecha_salida', '>', $datos['fecha_entrada'])
            ->exists();

        if ($ocupada) {
            return back()->withErrors([
                'habitacion' => 'La habitación ya fue reservada para esas fechas.'
            ]);
        }

        $noches = Carbon::parse($datos['fecha_entrada'])
            ->diffInDays(Carbon::parse($datos['fecha_salida']));

        $total = $habitacion->tipoHabitacion->precio_noche * $noches;

        return view('hotel.reserva', compact(
            'habitacion',
            'datos',
            'noches',
            'total'
        ));
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'habitacion_id' => 'required|integer|exists:habitacions,id',
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'huespedes' => 'required|integer|min:1|max:4',
            'metodo_pago' => 'required|in:en_linea,en_hotel',

            'dni' => 'required|string|max:20',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($datos) {

            $habitacion = Habitacion::with('tipoHabitacion')
                ->lockForUpdate()
                ->findOrFail($datos['habitacion_id']);

            if (
                $habitacion->estado !== 'disponible' ||
                !$habitacion->tipoHabitacion ||
                !$habitacion->tipoHabitacion->estado ||
                $habitacion->tipoHabitacion->capacidad < $datos['huespedes'] ||
                $habitacion->tipoHabitacion->precio_noche <= 0
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'habitacion' => 'La habitación seleccionada no está disponible.'
                ]);
            }

            $ocupada = $habitacion->reservaciones()
                ->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])
                ->where('fecha_entrada', '<', $datos['fecha_salida'])
                ->where('fecha_salida', '>', $datos['fecha_entrada'])
                ->exists();

            if ($ocupada) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'habitacion' => 'La habitación ya fue reservada para esas fechas.'
                ]);
            }

            $huesped = Huesped::updateOrCreate(
                ['dni' => $datos['dni']],
                [
                    'nombres' => $datos['nombres'],
                    'apellidos' => $datos['apellidos'],
                    'telefono' => $datos['telefono'] ?? null,
                    'email' => $datos['email'] ?? null,
                    'direccion' => $datos['direccion'] ?? null,
                ]
            );

            $noches = Carbon::parse($datos['fecha_entrada'])
                ->diffInDays(Carbon::parse($datos['fecha_salida']));

            $precioNoche = $habitacion->tipoHabitacion->precio_noche;
            $total = $precioNoche * $noches;

            $codigo = 'HC-' . now()->format('ymd') . '-' .
                Str::upper(Str::random(6));

            $reservacion = Reservacion::create([
                'codigo' => $codigo,
                'huesped_id' => $huesped->id,
                'habitacion_id' => $habitacion->id,
                'fecha_entrada' => $datos['fecha_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'cantidad_huespedes' => $datos['huespedes'],
                'precio_noche' => $precioNoche,
                'total' => $total,
                'estado' => 'pendiente',
                'metodo_pago' => $datos['metodo_pago'],
                'estado_pago' => 'pendiente',
                'estado_garantia' => $datos['metodo_pago'] === 'en_hotel'
                    ? 'pendiente'
                    : 'no_requerida',
            ]);

            $reservacion->load([
                'huesped',
                'habitacion.tipoHabitacion'
            ]);

            return redirect()->route(
                'reserva.confirmacion',
                ['codigo' => $reservacion->codigo]
            );
        });
    }
}
