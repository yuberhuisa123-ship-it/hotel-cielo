<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            [
                'nombre' => 'Alojamiento',
                'descripcion' => 'Servicio de hospedaje en las habitaciones del hotel.',
                'precio' => 0,
                'tipo_cobro' => 'por_noche',
                'estado' => true,
            ],
            [
                'nombre' => 'Reservaciones',
                'descripcion' => 'Gestión de reservas de habitaciones.',
                'precio' => 0,
                'tipo_cobro' => 'gratuito',
                'estado' => true,
            ],
            [
                'nombre' => 'Estacionamiento',
                'descripcion' => 'Espacio de estacionamiento para huéspedes.',
                'precio' => 0,
                'tipo_cobro' => 'por_uso',
                'estado' => true,
            ],
            [
                'nombre' => 'Servicio a la habitación',
                'descripcion' => 'Atención y servicios solicitados directamente a la habitación.',
                'precio' => 0,
                'tipo_cobro' => 'por_uso',
                'estado' => true,
            ],
        ];

        foreach ($servicios as $servicio) {
            Servicio::updateOrCreate(
                ['nombre' => $servicio['nombre']],
                $servicio
            );
        }
    }
}