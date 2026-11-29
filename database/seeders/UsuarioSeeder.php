<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdministrador = Rol::where('nombre', 'Administrador')
            ->firstOrFail();

        $correo = strtolower(trim((string) $this->command->ask(
            'Ingresa el correo del administrador'
        )));

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 150) {
            throw new \RuntimeException('El correo ingresado no es válido.');
        }

        $usuarioExistente = Usuario::where('correo', $correo)->first();

        if ($usuarioExistente) {

            if (
                (int) $usuarioExistente->id_rol !== (int) $rolAdministrador->id_rol ||
                !$usuarioExistente->activo
            ) {
                throw new \RuntimeException(
                    'El correo pertenece a una cuenta que no es un administrador activo.'
                );
            }

            $this->command->info(
                'El administrador ya existe. No se modificaron sus credenciales.'
            );

            return;
        }

        $contrasenna = $this->command->secret(
            'Ingresa la contraseña del administrador'
        );

        if (
            !is_string($contrasenna) ||
            mb_strlen($contrasenna) < 12 ||
            strlen($contrasenna) > 72
        ) {
            throw new \RuntimeException(
                'La contraseña debe tener al menos 12 caracteres y un máximo de 72 bytes.'
            );
        }

        Usuario::create([
            'id_rol' => $rolAdministrador->id_rol,
            'nombre' => 'Administrador Principal',
            'correo' => $correo,
            'contrasenna' => Hash::make($contrasenna),
            'activo' => true
        ]);

        $this->command->info('Administrador registrado correctamente.');
    }
}
