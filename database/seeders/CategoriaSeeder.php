<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            [
                'nombre' => 'Ventas',
                'tipo' => 'ingreso',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Servicios',
                'tipo' => 'ingreso',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Alquiler',
                'tipo' => 'egreso',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Sueldos',
                'tipo' => 'egreso',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}