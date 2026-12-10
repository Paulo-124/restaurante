<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class CocinaController extends Controller
{
    public function index(Request $request)
    {
        $pedidos = Pedido::query()
            ->where('estado', 'abierto')
            ->whereNotNull('confirmado_en')
            ->whereHas('items', function ($consulta) {
                $consulta->whereIn('estado', [
                    'pendiente',
                    'en_preparacion',
                    'listo',
                ]);
            })
            ->with([
                'mesa',
                'mesero',
                'items' => function ($consulta) {
                    $consulta->whereIn('estado', [
                        'pendiente',
                        'en_preparacion',
                        'listo',
                    ])->with('producto');
                },
            ])
            ->orderBy('confirmado_en')
            ->get();
        
        return view('cocina.index', compact('pedidos'));
    }

        public function cambiarEstado(Request $request, PedidoItem $item)
    {
        $pedido = $item->pedido;

        Gate::authorize('preparar', $pedido);

        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in(['en_preparacion', 'listo']),
            ],
        ]);

        if (
            $pedido->estado !== 'abierto'
            || $pedido->confirmado_en === null
        ) {
            return back()->with(
                'error',
                'Este pedido no está disponible para preparación.'
            );
        }

        if (! in_array($datos['estado'], $item->transicionesPermitidas(), true)) {
            return back()->with(
                'error',
                'La transición de estado solicitada no está permitida.'
            );
        }

        DB::transaction(function () use ($item, $pedido, $datos) {
            $pedidoBloqueado = Pedido::query()
                ->whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            $itemBloqueado = PedidoItem::query()
                ->whereKey($item->id)
                ->where('pedido_id', $pedidoBloqueado->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $pedidoBloqueado->estado !== 'abierto'
                || $pedidoBloqueado->confirmado_en === null
            ) {
                abort(403);
            }

            if (! in_array($datos['estado'], $itemBloqueado->transicionesPermitidas(), true)) {
                abort(403);
            }

            $itemBloqueado->update([
                'estado' => $datos['estado'],
            ]);
        });

        return back()->with(
            'exito',
            $datos['estado'] === 'en_preparacion'
                ? 'La preparación del producto ha comenzado.'
                : 'El producto está listo para servir.'
        );
    }
}
