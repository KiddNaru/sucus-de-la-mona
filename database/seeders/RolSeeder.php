<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        Rol::firstOrCreate(
            [
                'nombre' => 'Administrador'
            ],
            [
                'descripcion' => 'Usuario con acceso a las funciones administrativas del sistema'
            ]
        );

        Rol::firstOrCreate(
            [
                'nombre' => 'Trabajador'
            ],
            [
                'descripcion' => 'Usuario encargado de las funciones operativas del sistema'
            ]
        );
    }
}