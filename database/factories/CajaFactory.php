<?php

namespace Database\Factories;

use App\Models\Caja;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Caja>
 */
class CajaFactory extends Factory
{
    protected $model = Caja::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'rol' => 'cajero',
            ]),
            'abierta_en' => now(),
            'cerrada_en' => null,
            'monto_inicial' => 100,
            'monto_esperado' => null,
            'monto_contado' => null,
            'estado' => 'abierta',
        ];
    }
}