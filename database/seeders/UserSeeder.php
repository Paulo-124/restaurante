<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@restaurante.test',
            'rol' => 'administrador',
        ]);

        User::factory()->create([
            'name' => 'Luis Mamani',
            'email' => 'mesero@restaurante.test',
            'rol' => 'mesero',
        ]);

        User::factory()->create([
            'name' => 'Rosa Quispe',
            'email' => 'cocinero@restaurante.test',
            'rol' => 'cocinero',
        ]);

        User::factory()->create([
            'name' => 'Carmen Huamán',
            'email' => 'cajero@restaurante.test',
            'rol' => 'cajero',
        ]);
    }
}