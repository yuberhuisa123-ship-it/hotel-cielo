<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use Illuminate\Http\Request;

class HabitacionController extends Controller
{
    /**
     * Mostrar todas las habitaciones.
     */
    public function index()
    {
        $habitaciones = Habitacion::with('tipoHabitacion')
            ->orderBy('numero')
            ->paginate(10);

        return view('habitaciones.index', compact('habitaciones'));
    }
}
