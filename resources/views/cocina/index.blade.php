@extends('layouts.app')

@section('titulo', 'Cocina')

@section('contenido')
    <h1>Panel de Cocina</h1>

    <p>Pedidos enviados a cocina y estado de preparación.</p>

    @if ($pedidos->isEmpty())
        <article>
            <h3>No hay pedidos pendientes</h3>
            <p>Cuando un mesero envíe un pedido a cocina, aparecerá aquí.</p>
        </article>
    @else
        <div class="grid">
            @foreach ($pedidos as $pedido)
                <article>
                    <header>
                        <h3>Pedido #{{ $pedido->id }}</h3>

                        <p>
                            <strong>Mesa:</strong>
                            {{ $pedido->mesa->codigo }}
                        </p>

                        <p>
                            <strong>Mesero:</strong>
                            {{ $pedido->mesero->name }}
                        </p>

                        <small>
                            Enviado:
                            {{ $pedido->confirmado_en->format('d/m/Y H:i') }}
                        </small>
                    </header>

                    <h4>Productos</h4>

                    @foreach ($pedido->items as $item)
                        <div>
                            <strong>
                                {{ $item->cantidad }} x
                                {{ $item->producto->nombre }}
                            </strong>

                            @if ($item->observacion)
                                <p>
                                    Observación: {{ $item->observacion }}
                                </p>
                            @endif

                            <x-estado-pedido-item :estado="$item->estado" />
                            @if ($item->estado === 'pendiente')
    <form method="POST" action="{{ route('cocina.items.estado', $item) }}">
        @csrf
        @method('PATCH')

        <input type="hidden" name="estado" value="en_preparacion">

        <button type="submit">
            Iniciar preparación
        </button>
    </form>
@elseif ($item->estado === 'en_preparacion')
    <form method="POST" action="{{ route('cocina.items.estado', $item) }}">
        @csrf
        @method('PATCH')

        <input type="hidden" name="estado" value="listo">

        <button type="submit">
            Marcar como listo
        </button>
    </form>
@endif
                        </div>

                        <hr>
                    @endforeach
                </article>
            @endforeach
        </div>
    @endif
@endsection
