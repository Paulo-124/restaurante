<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Comprobante;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate([
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => [
                'nullable',
                'date',
                'after_or_equal:fecha_inicio',
            ],
        ]);

        $fechaInicio = $datos['fecha_inicio']
            ?? now()->startOfMonth()->toDateString();

        $fechaFin = $datos['fecha_fin']
            ?? now()->toDateString();

        $desde = Carbon::parse($fechaInicio)->startOfDay();
        $hasta = Carbon::parse($fechaFin)->endOfDay();

        // Comprobantes emitidos dentro del periodo.
        $comprobantes = Comprobante::query()
            ->where('estado', 'emitido')
            ->whereBetween('created_at', [$desde, $hasta]);

        // Resumen general de ventas.
        $resumenVentas = (clone $comprobantes)
            ->selectRaw('
                COUNT(*) AS cantidad_comprobantes,
                COALESCE(SUM(total), 0) AS total_ventas,
                COALESCE(SUM(subtotal), 0) AS subtotal,
                COALESCE(SUM(descuento), 0) AS descuentos,
                COALESCE(SUM(igv), 0) AS igv
            ')
            ->first();

        // Ventas agrupadas por método de pago.
        $ventasPorMetodo = (clone $comprobantes)
            ->selectRaw('
                metodo_pago,
                COUNT(*) AS cantidad,
                SUM(total) AS total
            ')
            ->groupBy('metodo_pago')
            ->orderByDesc('total')
            ->get();

        // Ventas agrupadas por día.
        $ventasPorDia = (clone $comprobantes)
            ->selectRaw("
                DATE(created_at) AS fecha,
                COUNT(*) AS cantidad,
                SUM(total) AS total
            ")
            ->groupByRaw('DATE(created_at)')
            ->orderBy('fecha')
            ->get();

        // Productos vendidos en comprobantes emitidos.
        $productosMasVendidos = DB::table('pedido_items')
            ->join('productos', 'productos.id', '=', 'pedido_items.producto_id')
            ->join('pedidos', 'pedidos.id', '=', 'pedido_items.pedido_id')
            ->join('comprobantes', 'comprobantes.pedido_id', '=', 'pedidos.id')
            ->where('comprobantes.estado', 'emitido')
            ->where('pedidos.estado', 'pagado')
            ->where('pedido_items.estado', '!=', 'cancelado')
            ->whereBetween('comprobantes.created_at', [$desde, $hasta])
            ->select(
                'productos.id',
                'productos.nombre'
            )
            ->selectRaw('
                SUM(pedido_items.cantidad) AS unidades_vendidas,
                SUM(pedido_items.cantidad * pedido_items.precio_unitario) AS importe
            ')
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('unidades_vendidas')
            ->limit(10)
            ->get();

        // Cajas cerradas durante el periodo.
        $cajasCerradas = Caja::query()
            ->with('cajero:id,name')
            ->where('estado', 'cerrada')
            ->whereBetween('cerrada_en', [$desde, $hasta])
            ->orderByDesc('cerrada_en')
            ->get();

        $resumenCajas = [
            'cantidad' => $cajasCerradas->count(),
            'monto_inicial' => $cajasCerradas->sum('monto_inicial'),
            'monto_esperado' => $cajasCerradas->sum('monto_esperado'),
            'monto_contado' => $cajasCerradas->sum('monto_contado'),
        ];

        return view('reportes.index', compact(
            'fechaInicio',
            'fechaFin',
            'resumenVentas',
            'ventasPorMetodo',
            'ventasPorDia',
            'productosMasVendidos',
            'cajasCerradas',
            'resumenCajas'
        ));
    }
}
