<?php

namespace App\Http\Controllers;

use App\Models\Huesped;
use Illuminate\Http\Request;

class HuespedController extends Controller
{
    private function rutaIndex()
    {
        return auth()->user()->role?->nombre === 'Administrador'
            ? 'admin.huespedes.index'
            : 'recepcion.huespedes.index';
    }

    public function index()
    {
        $huespedes = Huesped::orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10);

        return view('huespedes.index', compact('huespedes'));
    }

    public function create()
    {
        return view('huespedes.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'dni' => 'required|string|max:20|unique:huespedes,dni',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
        ]);

        Huesped::create($datos);

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Huésped registrado correctamente.');
    }

    public function edit(Huesped $huesped)
    {
        return view('huespedes.edit', compact('huesped'));
    }

    public function update(Request $request, Huesped $huesped)
    {
        $datos = $request->validate([
            'dni' => 'required|string|max:20|unique:huespedes,dni,' . $huesped->id,
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
        ]);

        $huesped->update($datos);

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Datos del huésped actualizados correctamente.');
    }

    public function destroy(Huesped $huesped)
    {
        if ($huesped->reservaciones()->exists()) {
            return redirect()
                ->route($this->rutaIndex())
                ->with('error', 'No se puede eliminar este huésped porque tiene reservaciones registradas.');
        }

        $huesped->delete();

        return redirect()
            ->route($this->rutaIndex())
            ->with('success', 'Huésped eliminado correctamente.');
    }
}
