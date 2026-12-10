@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('contenido')
    <h1>Pedidos</h1>

    <p>Consulta y seguimiento de los pedidos registrados.</p>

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

    <form method="GET" action="{{ route('pedidos.index') }}">
        <div class="grid">
            <label>
                Fecha
                <input
                    type="date"
                    name="fecha"
                    value="{{ request('fecha') }}"
                >
            </label>

            <label>
                Estado
                <select name="estado">
                    <option value="">Todos los estados</option>
                    @foreach (\App\Models\Pedido::ESTADOS as $estado)
                        <option
                            value="{{ $estado }}"
                            @selected(request('estado') === $estado)
                        >
                            {{ ucfirst($estado) }}
                        </option>
                    @endforeach
                </select>
            </label>

            @if (auth()->user()->tieneRol('administrador', 'cajero'))
                <label>
                    Mesero
                    <select name="mesero">
                        <option value="">Todos los meseros</option>
                        @foreach ($meseros as $mesero)
                            <option
                                value="{{ $mesero->id }}"
                                @selected((string) request('mesero') === (string) $mesero->id)
                            >
                                {{ $mesero->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
            @endif

            <label>
                Código de mesa
                <input
                    type="search"
                    name="buscar"
                    placeholder="Ej. M01"
                    value="{{ request('buscar') }}"
                >
            </label>
        </div>

        <button type="submit">Filtrar pedidos</button>
        <a href="{{ route('pedidos.index') }}" role="button" class="secondary">
            Limpiar filtros
        </a>
    </form>

    @if (auth()->user()->tieneRol('administrador', 'mesero'))
        <p>
            <a href="{{ route('pedidos.create') }}" role="button">
                + Nuevo pedido
            </a>
        </p>
    @endif

    <figure>
        <table>
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Mesa</th>
                    <th>Mesero</th>
                    <th>Artículos</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pedidos as $pedido)
                    <tr>
                        <td>{{ $pedido->id }}</td>
                        <td>{{ $pedido->mesa->codigo }}</td>
                        <td>{{ $pedido->mesero->name }}</td>
                        <td>{{ $pedido->items_vigentes }}</td>
                        <td>
                            <span class="estado-mesa ped-{{ $pedido->estado }}">
                                {{ ucfirst($pedido->estado) }}
                            </span>
                        </td>
                        <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('pedidos.show', $pedido) }}">
                                Ver detalle
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No se encontraron pedidos.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>

    {{ $pedidos->links() }}
@endsection
