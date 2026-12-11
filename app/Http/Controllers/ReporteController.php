<?php

namespace App\Http\Controllers;

use App\Models\Reservacion;
use App\Models\Pago;
use App\Models\Reembolso;
use App\Models\Habitacion;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $datos['fecha_inicio'] ?? now()->startOfMonth()->toDateString();
        $fechaFin = $datos['fecha_fin'] ?? now()->toDateString();

        // REPORTE DE RESERVACIONES
        $reservaciones = Reservacion::whereBetween('fecha_entrada', [
            $fechaInicio,
            $fechaFin
        ]);

        $totalReservaciones = (clone $reservaciones)->count();

        $reservacionesPendientes = (clone $reservaciones)
            ->where('estado', 'pendiente')->count();

        $reservacionesConfirmadas = (clone $reservaciones)
            ->where('estado', 'confirmada')->count();

        $reservacionesEnCurso = (clone $reservaciones)
            ->where('estado', 'en_curso')->count();

        $reservacionesFinalizadas = (clone $reservaciones)
            ->where('estado', 'finalizada')->count();

        $reservacionesCanceladas = (clone $reservaciones)
            ->where('estado', 'cancelada')->count();

        $reservacionesNoShow = (clone $reservaciones)
            ->where('estado', 'no_show')->count();

        // REPORTE DE INGRESOS
        $pagos = Pago::where('estado', 'completado')
            ->whereBetween('fecha_pago', [
                $fechaInicio . ' 00:00:00',
                $fechaFin . ' 23:59:59'
            ]);

        $totalIngresos = (clone $pagos)->sum('monto');

        $cantidadPagos = (clone $pagos)->count();

        $ingresosPorMetodo = (clone $pagos)
            ->selectRaw('metodo_pago, SUM(monto) as total')
            ->groupBy('metodo_pago')
            ->get();

        // REPORTE DE REEMBOLSOS
        $reembolsos = Reembolso::where('estado', 'completado')
            ->whereBetween('fecha_reembolso', [
                $fechaInicio . ' 00:00:00',
                $fechaFin . ' 23:59:59'
            ]);

        $totalReembolsos = (clone $reembolsos)->sum('monto');

        $cantidadReembolsos = (clone $reembolsos)->count();

        // INGRESO NETO
        $ingresoNeto = $totalIngresos - $totalReembolsos;

        // REPORTE DE HABITACIONES
        $totalHabitaciones = Habitacion::count();

        $habitacionesDisponibles = Habitacion::where('estado', 'disponible')->count();

        $habitacionesOcupadas = Habitacion::where('estado', 'ocupada')->count();

        $habitacionesLimpieza = Habitacion::where('estado', 'limpieza')->count();

        $habitacionesMantenimiento = Habitacion::where('estado', 'mantenimiento')->count();

        return view('reportes.index', compact(
            'fechaInicio',
            'fechaFin',
            'totalReservaciones',
            'reservacionesPendientes',
            'reservacionesConfirmadas',
            'reservacionesEnCurso',
            'reservacionesFinalizadas',
            'reservacionesCanceladas',
            'reservacionesNoShow',
            'totalIngresos',
            'cantidadPagos',
            'ingresosPorMetodo',
            'totalReembolsos',
            'cantidadReembolsos',
            'ingresoNeto',
            'totalHabitaciones',
            'habitacionesDisponibles',
            'habitacionesOcupadas',
            'habitacionesLimpieza',
            'habitacionesMantenimiento'
        ));
    }
}
