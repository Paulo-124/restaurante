@extends('layouts.app')

@section('titulo', 'Salón')

@section('cabecera')
    <meta http-equiv="refresh" content="15">
@endsection

@section('contenido')
    <h1>Tablero del salón</h1>

    <p>
        Estado de las mesas y pedidos activos.
        <small>Actualización automática cada 15 segundos.</small>
    </p>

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

    @if ($mesas->isEmpty())
        <div class="alerta">
            No hay mesas activas registradas.
        </div>
    @else
        <div class="salon">
            @foreach ($mesas as $mesa)
                <article class="salon-mesa">
                    <header>
                        <h2>{{ $mesa->codigo }}</h2>

                        <x-estado-mesa :estado="$mesa->estado" />
                    </header>

                    <p>
                        Capacidad: {{ $mesa->capacidad }} personas
                    </p>

                    @if ($mesa->pedidoActual)
                        <p>
                            Mesero:
                            {{ $mesa->pedidoActual->mesero->name }}
                        </p>

                        <p>
                            Productos listos:
                            {{ $mesa->pedidoActual->listos }}
                        </p>

                        @can('view', $mesa->pedidoActual)
                            <a
                                href="{{ route('pedidos.show', $mesa->pedidoActual) }}"
                                role="button"
                            >
                                Ver pedido
                            </a>
                        @endcan
                    @else
                        <p>Sin pedido abierto.</p>

                        @if (
                            $mesa->estado === 'libre'
                            && auth()->user()->tieneRol('administrador', 'mesero')
                        )
                            <a
                                href="{{ route('pedidos.create', ['mesa' => $mesa->id]) }}"
                                role="button"
                            >
                                Abrir pedido
                            </a>
                        @endif
                    @endif
                </article>
            @endforeach
        </div>
    @endif
@endsection
