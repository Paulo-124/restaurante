<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PedidoItemController extends Controller
{
    public function store(StoreItemRequest $request, Pedido $pedido)
    {
        Gate::authorize('gestionar', $pedido);

        if (! $pedido->esEditable() || $pedido->estaEnCocina()) {
            return back()->with(
                'error',
                'No se pueden agregar productos a este pedido.'
            );
        }

        $datos = $request->validated();

        $producto = Producto::query()
            ->whereKey($datos['producto_id'])
            ->where('activo', true)
            ->firstOrFail();

        DB::transaction(function () use ($pedido, $producto, $datos) {
            PedidoItem::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $producto->id,
                'cantidad' => $datos['cantidad'],
                'precio_unitario' => $producto->precio,
                'observacion' => $datos['observacion'] ?? null,
                'estado' => 'pendiente',
            ]);

            if ($pedido->mesa->estado === 'en_espera_cuenta') {
                $pedido->mesa->update([
                    'estado' => 'ocupada',
                ]);
            }
        });

        return redirect()
            ->route('pedidos.show', $pedido)
            ->with('exito', 'Producto agregado correctamente al pedido.');
    }

    public function cambiarEstado(Request $request, PedidoItem $item)
    {
        $pedido = $item->pedido;

        Gate::authorize('gestionar', $pedido);

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in(['entregado', 'cancelado']),
            ],
            'motivo' => ['nullable', 'string', 'max:200'],
        ]);

        if (! $pedido->esEditable()) {
            return back()->with(
                'error',
                'No se pueden modificar productos de un pedido cerrado.'
            );
        }

        if (! in_array($datos['estado'], $item->transicionesPermitidas(), true)) {
            return back()->with(
                'error',
                'La transición de estado solicitada no está permitida.'
            );
        }

        if (
            $datos['estado'] === 'cancelado'
            && ! $item->cancelablePorMesero()
        ) {
            if (! $request->user()->tieneRol('administrador')) {
                abort(403);
            }

            if (blank($datos['motivo'] ?? null)) {
                return back()->with(
                    'error',
                    'Debes indicar el motivo de la cancelación.'
                );
            }

            DB::transaction(function () use ($item, $datos, $pedido, $request) {
                $item->update([
                    'estado' => 'cancelado',
                ]);

                \App\Models\Autorizacion::create([
                    'tipo' => 'modificacion_item',
                    'solicitado_por' => $pedido->user_id,
                    'autorizado_por' => $request->user()->id,
                    'motivo' => $datos['motivo'],
                    'pedido_item_id' => $item->id,
                ]);
            });

            return back()->with(
                'exito',
                'Producto cancelado con autorización del administrador.'
            );
        }

        $item->update([
            'estado' => $datos['estado'],
        ]);

        return back()->with(
            'exito',
            $datos['estado'] === 'entregado'
                ? 'Producto marcado como entregado.'
                : 'Producto cancelado correctamente.'
        );
    }
}
