<?php

namespace Database\Factories;

use App\Models\Caja;
use App\Models\Comprobante;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comprobante>
 */
class ComprobanteFactory extends Factory
{
    protected $model = Comprobante::class;

    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 20, 150);
        $descuento = 0;
        $igv = round($subtotal * 0.18, 2);

        return [
            'pedido_id' => Pedido::factory()->state([
                'estado' => 'pagado',
            ]),
            'caja_id' => Caja::factory(),
            'tipo' => 'boleta',
            'serie' => 'B001',
            'correlativo' => fake()->unique()->numberBetween(1, 999999),
            'cliente_documento' => null,
            'cliente_nombre' => fake()->name(),
            'subtotal' => $subtotal,
            'descuento' => $descuento,
            'igv' => $igv,
            'total' => round($subtotal + $igv - $descuento, 2),
            'metodo_pago' => fake()->randomElement([
                'efectivo',
                'tarjeta',
                'transferencia',
                'billetera_digital',
            ]),
            'estado' => 'emitido',
        ];
    }
}