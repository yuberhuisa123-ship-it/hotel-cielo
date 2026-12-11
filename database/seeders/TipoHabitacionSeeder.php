<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoHabitacion;

class TipoHabitacionSeeder extends Seeder
{
    public function run(): void
    {
        $habitaciones = [
            [
                'nombre' => 'Individual',
                'descripcion' => 'Habitación para una persona con una cama individual.',
                'capacidad' => 1,
                'cantidad_habitaciones' => 8,
                'precio_noche' => 0,
                'estado' => true,
            ],
            [
                'nombre' => 'Doble',
                'descripcion' => 'Habitación para dos personas con dos camas individuales.',
                'capacidad' => 2,
                'cantidad_habitaciones' => 10,
                'precio_noche' => 0,
                'estado' => true,
            ],
            [
                'nombre' => 'Matrimonial',
                'descripcion' => 'Habitación para dos personas con una cama matrimonial.',
                'capacidad' => 2,
                'cantidad_habitaciones' => 8,
                'precio_noche' => 0,
                'estado' => true,
            ],
            [
                'nombre' => 'Familiar',
                'descripcion' => 'Habitación familiar con capacidad para cuatro personas.',
                'capacidad' => 4,
                'cantidad_habitaciones' => 4,
                'precio_noche' => 0,
                'estado' => true,
            ],
        ];

        foreach ($habitaciones as $habitacion) {
            TipoHabitacion::updateOrCreate(
                ['nombre' => $habitacion['nombre']],
                $habitacion
            );
        }
    }
}php artisan db:seed --class=TipoHabitacionSeeder