@extends('layouts.app')

@section('titulo', 'Detalle de mesa')

@section('contenido')
<div class="container">

    <h1>Detalle de mesa {{ $mesa->codigo }}</h1>

    <p>
        <strong>Capacidad:</strong>
        {{ $mesa->capacidad }} personas
    </p>

    <p>
        <strong>Estado:</strong>
        <x-estado-mesa :estado="$mesa->estado" />
    </p>

    <p>
        <strong>Situación:</strong>
        {{ $mesa->activa ? 'Activa' : 'Dada de baja' }}
    </p>

    <hr>

    <h2>Pedido actual</h2>

    @if ($pedidoActual)

        <p>
            <strong>Número de pedido:</strong>
            #{{ $pedidoActual->id }}
        </p>

        <p>
            <strong>Mesero:</strong>
            {{ $pedidoActual->mesero?->name ?? 'Sin asignar' }}
        </p>

        <h3>Productos del pedido</h3>

        @if ($pedidoActual->items->isNotEmpty())

            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($pedidoActual->items as $item)
                        <tr>
                            <td>{{ $item->producto->nombre ?? 'Producto' }}</td>
                            <td>{{ $item->cantidad }}</td>
                            <td>S/ {{ number_format($item->precio_unitario, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else
            <p>El pedido todavía no tiene productos.</p>
        @endif

    @else

        <p>Esta mesa no tiene ningún pedido abierto actualmente.</p>

    @endif

    <hr>

    <h2>Últimos cinco pedidos</h2>

    @if ($ultimosPedidos->isNotEmpty())

        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Estado</th>
                    <th>Mesero</th>
                    <th>Productos</th>
                    <th>Fecha</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($ultimosPedidos as $pedido)
                    <tr>
                        <td>#{{ $pedido->id }}</td>
                        <td>{{ ucfirst($pedido->estado) }}</td>
                        <td>{{ $pedido->mesero?->name ?? 'Sin asignar' }}</td>
                        <td>{{ $pedido->items_count }}</td>
                        <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else

        <p>Esta mesa todavía no tiene pedidos registrados.</p>

    @endif

    <hr>

    <a href="{{ route('mesas.edit', $mesa) }}" class="btn">
        Editar mesa
    </a>

    <a href="{{ route('mesas.index') }}">
        Volver al listado
    </a>

</div>
@endsection
