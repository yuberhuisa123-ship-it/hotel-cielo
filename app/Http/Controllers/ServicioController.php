<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::orderBy('nombre')->paginate(10);

        return view('servicios.index', compact('servicios'));
    }

    public function create()
    {
        return view('servicios.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:servicios,nombre',
            'descripcion' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0',
            'tipo_cobro' => 'required|in:gratuito,por_uso,por_noche,por_reservacion',
        ]);

        $datos['estado'] = true;

        Servicio::create($datos);

        return redirect()
            ->route('admin.servicios.index')
            ->with('success', 'Servicio registrado correctamente.');
    }

    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', compact('servicio'));
    }

    public function update(Request $request, Servicio $servicio)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:servicios,nombre,' . $servicio->id,
            'descripcion' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0',
            'tipo_cobro' => 'required|in:gratuito,por_uso,por_noche,por_reservacion',
        ]);

        $servicio->update($datos);

        return redirect()
            ->route('admin.servicios.index')
            ->with('success', 'Servicio actualizado correctamente.');
    }

    public function cambiarEstado(Servicio $servicio)
    {
        $servicio->update([
            'estado' => !$servicio->estado,
        ]);

        return redirect()
            ->route('admin.servicios.index')
            ->with('success', 'Estado del servicio actualizado correctamente.');
    }
}