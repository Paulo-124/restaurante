<?php

namespace Database\Seeders;

use App\Models\Mesa;
use Illuminate\Database\Seeder;

class MesaSeeder extends Seeder
{
    public function run(): void
    {
        $mesas = [
            ['M01', 2, true],
            ['M02', 2, true],
            ['M03', 4, true],
            ['M04', 4, true],
            ['M05', 4, true],
            ['M06', 6, true],
            ['M07', 6, true],
            ['M08', 8, true],
            ['M09', 4, false],
        ];

        foreach ($mesas as [$codigo, $capacidad, $activa]) {
            Mesa::create([
                'codigo' => $codigo,
                'capacidad' => $capacidad,
                'estado' => 'libre',
                'activa' => $activa,
            ]);
        }
    }
}