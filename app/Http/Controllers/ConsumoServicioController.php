<?php

namespace App\Http\Controllers;

use App\Models\ConsumoServicio;
use App\Models\Reservacion;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConsumoServicioController extends Controller
{
    public function index()
    {
        $consumos = ConsumoServicio::with([
            'reservacion.huesped',
            'servicio',
            'usuario',
        ])->latest()->paginate(10);

        return view('consumos.index', compact('consumos'));
    }

    public function create()
    {
        $reservaciones = Reservacion::with('huesped', 'habitacion')
            ->whereIn('estado', ['confirmada', 'en_curso'])
            ->orderByDesc('fecha_entrada')
            ->get();

        $servicios = Servicio::where('estado', true)
            ->where('tipo_cobro', 'por_uso')
            ->orderBy('nombre')
            ->get();

        return view('consumos.create', compact(
            'reservaciones',
            'servicios'
        ));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'reservacion_id' => 'required|exists:reservacions,id',
            'servicio_id' => 'required|exists:servicios,id',
            'cantidad' => 'required|integer|min:1|max:100',
            'observaciones' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($datos) {
            $reservacion = Reservacion::whereKey($datos['reservacion_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($reservacion->estado, ['confirmada', 'en_curso'], true)) {
                throw ValidationException::withMessages([
                    'reservacion_id' => 'La reservación no permite registrar consumos.',
                ]);
            }

            $servicio = Servicio::whereKey($datos['servicio_id'])
                ->where('estado', true)
                ->where('tipo_cobro', 'por_uso')
                ->firstOrFail();

            $cantidad = (int) $datos['cantidad'];
            $precio = (float) $servicio->precio;

            $subtotal = round($precio * $cantidad, 2);

            ConsumoServicio::create([
                'reservacion_id' => $reservacion->id,
                'servicio_id' => $servicio->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'subtotal' => $subtotal,
                'observaciones' => $datos['observaciones'] ?? null,
                'estado' => 'pendiente',
                'registrado_por' => auth()->id(),
            ]);
        });

        $rutaBase = auth()->user()->role?->nombre === 'Administrador'
            ? 'admin'
            : 'recepcion';  

        return redirect()->route($rutaBase . '.consumos.index')
            ->with('success', 'Consumo registrado correctamente.');
    }

    public function cancelar(ConsumoServicio $consumo)
    {
        if ($consumo->estado !== 'pendiente') {
            return back()->withErrors([
                'consumo' => 'Solo se pueden cancelar consumos pendientes.',
            ]);
        }

        $consumo->update([
            'estado' => 'cancelado',
        ]);

        return back()->with('success', 'Consumo cancelado correctamente.');
    }
}
