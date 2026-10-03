<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolAdministrador = Rol::where('nombre','Administrador')->firstOrFail();

        Usuario::updateOrCreate(
            [
                'correo' => 'admin@sistema.cl'    
            ],
            [
                'id_rol'=> $rolAdministrador->id_rol,
                'nombre'=> 'Administrador Principal',
                'contrasenna'=> Hash::make('admin1234')
            ]
        );
    }
}
