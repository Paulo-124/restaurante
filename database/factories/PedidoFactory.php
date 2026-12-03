<?php

namespace Database\Factories;

use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pedido>
 */
class PedidoFactory extends Factory
{
    protected $model = Pedido::class;

    public function definition(): array
    {
        return [
            'mesa_id' => Mesa::factory(),
            'user_id' => User::factory()->state([
                'rol' => 'mesero',
            ]),
            'estado' => 'abierto',
            'confirmado_en' => now(),
        ];
    }
}