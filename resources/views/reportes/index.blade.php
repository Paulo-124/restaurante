@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')
    <h2>Reportes del sistema</h2>
    <p>Consulta las ventas, productos más vendidos y movimientos de caja.</p>

    <hr>

    <h3>Filtrar por periodo</h3>

    <form method="GET" action="{{ route('reportes.index') }}">
        <div class="grid">
            <label>
                Fecha de inicio
                <input
                    type="date"
                    name="fecha_inicio"
                    value="{{ $fechaInicio }}"
                    required
                >
            </label>

            <label>
                Fecha de fin
                <input
                    type="date"
                    name="fecha_fin"
                    value="{{ $fechaFin }}"
                    required
                >
            </label>
        </div>

        <button type="submit">Consultar reporte</button>
        <a href="{{ route('reportes.index') }}" role="button" class="secondary">
            Limpiar filtros
        </a>
    </form>

    <hr>

    <h3>1. Resumen de ventas</h3>

    <div class="grid">
        <article>
            <small>Comprobantes emitidos</small>
            <h3>{{ $resumenVentas->cantidad_comprobantes }}</h3>
        </article>

        <article>
            <small>Total de ventas</small>
            <h3>S/ {{ number_format($resumenVentas->total_ventas, 2) }}</h3>
        </article>

        <article>
            <small>Subtotal</small>
            <h3>S/ {{ number_format($resumenVentas->subtotal, 2) }}</h3>
        </article>

        <article>
            <small>Descuentos</small>
            <h3>S/ {{ number_format($resumenVentas->descuentos, 2) }}</h3>
        </article>

        <article>
            <small>IGV</small>
            <h3>S/ {{ number_format($resumenVentas->igv, 2) }}</h3>
        </article>
    </div>

    <hr>

    <h3>2. Ventas por día</h3>

    @if ($ventasPorDia->isEmpty())
        <p>No existen ventas emitidas en este periodo.</p>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Comprobantes</th>
                        <th>Total vendido</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ventasPorDia as $venta)
                        <tr>
                            <td>{{ $venta->fecha }}</td>
                            <td>{{ $venta->cantidad }}</td>
                            <td>S/ {{ number_format($venta->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>
    @endif

    <hr>

    <h3>3. Ventas por método de pago</h3>

    @if ($ventasPorMetodo->isEmpty())
        <p>No existen ventas por método de pago en este periodo.</p>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Método de pago</th>
                        <th>Comprobantes</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ventasPorMetodo as $venta)
                        <tr>
                            <td>{{ ucfirst(str_replace('_', ' ', $venta->metodo_pago)) }}</td>
                            <td>{{ $venta->cantidad }}</td>
                            <td>S/ {{ number_format($venta->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>
    @endif

    <hr>

    <h3>4. Productos más vendidos</h3>

    @if ($productosMasVendidos->isEmpty())
        <p>No existen productos vendidos en este periodo.</p>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Unidades vendidas</th>
                        <th>Importe</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productosMasVendidos as $producto)
                        <tr>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ $producto->unidades_vendidas }}</td>
                            <td>S/ {{ number_format($producto->importe, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>
    @endif

    <hr>

    <h3>5. Resumen de cajas cerradas</h3>

    <div class="grid">
        <article>
            <small>Cajas cerradas</small>
            <h3>{{ $resumenCajas['cantidad'] }}</h3>
        </article>

        <article>
            <small>Montos iniciales</small>
            <h3>S/ {{ number_format($resumenCajas['monto_inicial'], 2) }}</h3>
        </article>

        <article>
            <small>Montos esperados</small>
            <h3>S/ {{ number_format($resumenCajas['monto_esperado'], 2) }}</h3>
        </article>

        <article>
            <small>Montos contados</small>
            <h3>S/ {{ number_format($resumenCajas['monto_contado'], 2) }}</h3>
        </article>
    </div>

    @if ($cajasCerradas->isEmpty())
        <p>No existen cajas cerradas en este periodo.</p>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Cajero</th>
                        <th>Apertura</th>
                        <th>Cierre</th>
                        <th>Monto inicial</th>
                        <th>Monto esperado</th>
                        <th>Monto contado</th>
                        <th>Diferencia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cajasCerradas as $caja)
                        @php
                            $diferencia = (float) $caja->monto_contado
                                - (float) $caja->monto_esperado;
                        @endphp

                        <tr>
                            <td>{{ $caja->cajero?->name ?? 'Sin cajero' }}</td>
                            <td>{{ $caja->abierta_en?->format('d/m/Y H:i') }}</td>
                            <td>{{ $caja->cerrada_en?->format('d/m/Y H:i') }}</td>
                            <td>S/ {{ number_format($caja->monto_inicial, 2) }}</td>
                            <td>S/ {{ number_format($caja->monto_esperado, 2) }}</td>
                            <td>S/ {{ number_format($caja->monto_contado, 2) }}</td>
                            <td>S/ {{ number_format($diferencia, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>
    @endif
@endsection
