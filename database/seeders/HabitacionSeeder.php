<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Habitacion;

class HabitacionSeeder extends Seeder
{
    public function run(): void
    {
        $distribucion = [
            [
                'tipo_habitacion_id' => 1,
                'prefijo' => '1',
                'cantidad' => 8,
                'piso' => 1,
            ],
            [
                'tipo_habitacion_id' => 2,
                'prefijo' => '2',
                'cantidad' => 10,
                'piso' => 2,
            ],
            [
                'tipo_habitacion_id' => 3,
                'prefijo' => '3',
                'cantidad' => 8,
                'piso' => 3,
            ],
            [
                'tipo_habitacion_id' => 4,
                'prefijo' => '4',
                'cantidad' => 4,
                'piso' => 4,
            ],
        ];

        foreach ($distribucion as $grupo) {
            for ($i = 1; $i <= $grupo['cantidad']; $i++) {

                $numero = $grupo['prefijo'] . str_pad($i, 2, '0', STR_PAD_LEFT);

                Habitacion::updateOrCreate(
                    ['numero' => $numero],
                    [
                        'tipo_habitacion_id' => $grupo['tipo_habitacion_id'],
                        'piso' => $grupo['piso'],
                        'descripcion' => 'Habitación ' . $numero,
                        'estado' => 'disponible',
                    ]
                );
            }
        }
    }
}