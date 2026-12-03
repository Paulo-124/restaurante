<?php

namespace Database\Factories;

use App\Models\Autorizacion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Autorizacion>
 */
class AutorizacionFactory extends Factory
{
    protected $model = Autorizacion::class;

    public function definition(): array
    {
        return [
            'tipo' => fake()->randomElement([
                'anulacion',
                'descuento',
                'modificacion_item',
            ]),
            'solicitado_por' => User::factory(),
            'autorizado_por' => User::factory(),
            'motivo' => fake()->sentence(),
            'comprobante_id' => null,
            'pedido_item_id' => null,
        ];
    }
}