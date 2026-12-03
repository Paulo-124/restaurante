<?php

namespace Database\Seeders;

use App\Models\Caja;
use App\Models\Comprobante;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $mesero = User::where('email', 'mesero@restaurante.test')->firstOrFail();
        $cajero = User::where('email', 'cajero@restaurante.test')->firstOrFail();

        $productos = Producto::where('activo', true)->get();
        $mesas = Mesa::where('activa', true)->get();

        if ($productos->count() < 3 || $mesas->count() < 3) {
            throw new \RuntimeException('Se necesitan al menos 3 productos activos y 3 mesas activas.');
        }

        // Caja cerrada del día anterior.
        $cajaAnterior = Caja::create([
            'user_id' => $cajero->id,
            'abierta_en' => now()->subDay()->setTime(8, 0),
            'cerrada_en' => now()->subDay()->setTime(22, 0),
            'monto_inicial' => 100,
            'estado' => 'cerrada',
        ]);

        // Seis pedidos pagados del día anterior.
        for ($i = 1; $i <= 6; $i++) {
            $pedido = Pedido::create([
                'mesa_id' => $mesas->random()->id,
                'user_id' => $mesero->id,
                'estado' => 'pagado',
                'confirmado_en' => now()->subDay()->setTime(12, 0)->addMinutes($i * 5),
            ]);

            $this->agregarItems($pedido, $productos, true);

            $subtotal = (float) $pedido->calcularSubtotal();
            $igv = round($subtotal * 0.18, 2);
            $total = round($subtotal + $igv, 2);

            Comprobante::create([
                'pedido_id' => $pedido->id,
                'caja_id' => $cajaAnterior->id,
                'tipo' => 'boleta',
                'serie' => 'B001',
                'correlativo' => $i,
                'cliente_nombre' => 'Consumidor final',
                'subtotal' => $subtotal,
                'descuento' => 0,
                'igv' => $igv,
                'total' => $total,
                'metodo_pago' => ['efectivo', 'tarjeta', 'transferencia', 'billetera_digital'][$i % 4],
                'estado' => 'emitido',
            ]);
        }

        // Actualizar los montos de la caja cerrada.
        $ventasEnEfectivo = (float) Comprobante::where('caja_id', $cajaAnterior->id)
            ->where('metodo_pago', 'efectivo')
            ->sum('total');

        $cajaAnterior->update([
            'monto_esperado' => 100 + $ventasEnEfectivo,
            'monto_contado' => 100 + $ventasEnEfectivo,
        ]);

        // Caja abierta del día actual.
        Caja::create([
            'user_id' => $cajero->id,
            'abierta_en' => now()->setTime(8, 0),
            'monto_inicial' => 100,
            'estado' => 'abierta',
        ]);

        // Tres pedidos abiertos en las primeras tres mesas.
        $estadosMesas = ['ocupada', 'ocupada', 'en_espera_cuenta'];

        foreach ([0, 1, 2] as $indice) {
            $mesa = $mesas->firstWhere('codigo', 'M0' . ($indice + 1));

            if (!$mesa) {
                throw new \RuntimeException('No se encontró una de las mesas M01, M02 o M03.');
            }

            $pedido = Pedido::create([
                'mesa_id' => $mesa->id,
                'user_id' => $mesero->id,
                'estado' => 'abierto',
                'confirmado_en' => now()->subMinutes(($indice + 1) * 10),
            ]);

            $this->agregarItems($pedido, $productos, $indice === 2);

            $mesa->update([
                'estado' => $estadosMesas[$indice],
            ]);
        }
    }

    private function agregarItems(Pedido $pedido, $productos, bool $entregados = false): void
    {
        for ($i = 0; $i < 3; $i++) {
            $producto = $productos->random();

            PedidoItem::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $producto->id,
                'cantidad' => random_int(1, 3),
                'precio_unitario' => $producto->precio,
                'estado' => $entregados
                    ? 'entregado'
                    : ['pendiente', 'en_preparacion', 'listo'][random_int(0, 2)],
            ]);
        }
    }
}