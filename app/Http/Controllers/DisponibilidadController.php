<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DisponibilidadController extends Controller
{
    public function buscar(Request $request)
    {
        $request->validate([
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_entrada',
            'huespedes' => 'required|integer|min:1|max:4',
        ]);

        $fechaEntrada = $request->fecha_entrada;
        $fechaSalida = $request->fecha_salida;
        $cantidadHuespedes = $request->huespedes;

        // Calcular la cantidad de noches.
        $noches = Carbon::parse($fechaEntrada)
            ->diffInDays(Carbon::parse($fechaSalida));

        $habitaciones = Habitacion::with('tipoHabitacion')
            ->where('estado', 'disponible')
            ->whereHas('tipoHabitacion', function ($query) use ($cantidadHuespedes) {
                $query->where('capacidad', '>=', $cantidadHuespedes)
                    ->where('estado', true)
                    ->where('precio_noche', '>', 0);
            })
            ->whereDoesntHave('reservaciones', function ($query) use ($fechaEntrada, $fechaSalida) {
                $query->whereIn('estado', [
                    'pendiente',
                    'confirmada',
                    'en_curso'
                ])
                ->where('fecha_entrada', '<', $fechaSalida)
                ->where('fecha_salida', '>', $fechaEntrada);
            })
            ->get();

        return view('hotel.disponibilidad', compact(
            'habitaciones',
            'fechaEntrada',
            'fechaSalida',
            'cantidadHuespedes',
            'noches'
        ));
    }
}
