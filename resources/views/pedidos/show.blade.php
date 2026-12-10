@extends('layouts.app')

@section('titulo', 'Detalle del pedido')

@section('contenido')
    @php
        $conProductos = $pedido->items->contains(
            fn ($item) => $item->estado !== 'cancelado'
        );
    @endphp

    <h1>Pedido #{{ $pedido->id }}</h1>

    @if (session('exito'))
        <div class="alerta alerta-exito">
            {{ session('exito') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alerta alerta-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alerta alerta-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section>
        <h2>Información del pedido</h2>

        <p><strong>Mesa:</strong> {{ $pedido->mesa->codigo }}</p>
        <p><strong>Mesero:</strong> {{ $pedido->mesero->name }}</p>
        <p>
            <strong>Estado:</strong>
            <mark class="ped-{{ $pedido->estado }}">
                {{ ucfirst($pedido->estado) }}
            </mark>
        </p>
        <p>
            <strong>Fecha:</strong>
            {{ $pedido->created_at->format('d/m/Y H:i') }}
        </p>

        @if ($pedido->confirmado_en)
            <p>
                <strong>Enviado a cocina:</strong>
                {{ $pedido->confirmado_en->format('d/m/Y H:i') }}
            </p>
        @endif
    </section>

    <hr>

    <section>
        <h2>Productos del pedido</h2>

        @if ($pedido->items->isEmpty())
            <p>Este pedido todavía no tiene productos.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Importe</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($pedido->items as $item)
                        <tr>
                            <td>
                                {{ $item->producto->nombre }}

                                @if ($item->observacion)
                                    <br>
                                    <small>{{ $item->observacion }}</small>
                                @endif
                            </td>

                            <td>{{ $item->cantidad }}</td>

                            <td>
                                S/ {{ number_format((float) $item->precio_unitario, 2) }}
                            </td>

                            <td>
                                S/ {{ number_format($item->importe(), 2) }}
                            </td>

                            <td>
                                <x-estado-pedido-item :estado="$item->estado" />
                            </td>

                            <td>
                                @include('pedidos._acciones-item', [
                                    'pedido' => $pedido,
                                    'item' => $item,
                                ])
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h3>
            Subtotal: S/ {{ number_format($pedido->calcularSubtotal(), 2) }}
        </h3>
    </section>

    <hr>

    @if ($pedido->esEditable() && ! $pedido->estaEnCocina())
        <section>
            <h2>Agregar producto</h2>

            @if ($productos->isEmpty())
                <p>No hay productos activos disponibles.</p>
            @else
                <form
                    method="POST"
                    action="{{ route('pedidos.items.store', $pedido) }}"
                >
                    @csrf

                    <label for="producto_id">Producto</label>

                    <select name="producto_id" id="producto_id" required>
                        <option value="">Selecciona un producto</option>

                        @foreach ($productos as $producto)
                            <option
                                value="{{ $producto->id }}"
                                @selected(old('producto_id') == $producto->id)
                            >
                                {{ $producto->categoria->nombre }}
                                — {{ $producto->nombre }}
                                — S/ {{ number_format((float) $producto->precio, 2) }}
                            </option>
                        @endforeach
                    </select>

                    <label for="cantidad">Cantidad</label>

                    <input
                        type="number"
                        name="cantidad"
                        id="cantidad"
                        min="1"
                        max="20"
                        value="{{ old('cantidad', 1) }}"
                        required
                    >

                    <label for="observacion">Observación (opcional)</label>

                    <textarea
                        name="observacion"
                        id="observacion"
                        maxlength="200"
                    >{{ old('observacion') }}</textarea>

                    <button type="submit">
                        Agregar producto
                    </button>
                </form>
            @endif
        </section>
    @endif

    <hr>

    @can('gestionar', $pedido)
        @include('pedidos._acciones', ['pedido' => $pedido])

        @if ($pedido->esEditable())
            <div class="acciones-pedido">
                @if ($conProductos && $pedido->mesa->estado === 'ocupada')
                    <form
                        method="POST"
                        action="{{ route('pedidos.espera-cuenta', $pedido) }}"
                        onsubmit="return confirm('¿Enviar esta mesa a espera de cuenta?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit">
                            Pedir cuenta
                        </button>
                    </form>

                @elseif (! $conProductos)
                    <form
                        method="POST"
                        action="{{ route('pedidos.anular', $pedido) }}"
                        onsubmit="return confirm('¿Anular este pedido vacío y liberar la mesa?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit">
                            Anular pedido vacío
                        </button>
                    </form>
                @endif
            </div>
        @endcan
    @endcan

    <p>
        <a href="{{ route('pedidos.index') }}">
            Volver a pedidos
        </a>
    </p>
@endsection
