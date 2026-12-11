<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Control total del sistema y del hotel.']
        );

        Role::firstOrCreate(
            ['nombre' => 'Recepcionista'],
            ['descripcion' => 'Gestiona huéspedes y operaciones de recepción.']
        );
    }
}