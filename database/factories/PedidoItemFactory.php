<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PedidoItem>
 */
class PedidoItemFactory extends Factory
{
    protected $model = PedidoItem::class;

    public function definition(): array
    {
        return [
            'pedido_id' => Pedido::factory(),
            'producto_id' => Producto::factory(),
            'cantidad' => fake()->numberBetween(1, 4),
            'precio_unitario' => fn (array $attributes) =>
                Producto::find($attributes['producto_id'])->precio,
            'observacion' => fake()->optional(0.3)->randomElement([
                'Sin cebolla',
                'Poco picante',
                'Bien cocido',
                'Sin sal',
            ]),
            'estado' => 'pendiente',
        ];
    }
}