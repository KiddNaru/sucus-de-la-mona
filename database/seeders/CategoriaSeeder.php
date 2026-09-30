<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::firstOrCreate([
            'nombre' => 'Suculentas',
        ]);

        Categoria::firstOrCreate([
            'nombre' => 'Maceteros',
        ]);

        Categoria::firstOrCreate([
            'nombre' => 'Insumos',
        ]);

        Categoria::firstOrCreate([
            'nombre' => 'Accesorios de Jardineria',
        ]);
    }
}
