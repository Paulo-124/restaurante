@extends('layouts.app')

@section('titulo', 'Nuevo pedido')

@section('contenido')
    <h1>Nuevo pedido</h1>

    <p>Selecciona una mesa libre para registrar el pedido.</p>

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

    @if ($mesas->isEmpty())
        <div class="alerta">
            No hay mesas libres disponibles en este momento.
        </div>
    @else
        <form method="POST" action="{{ route('pedidos.store') }}">
            @csrf

            <label for="mesa_id">
                Seleccionar mesa
            </label>

            <select name="mesa_id" id="mesa_id" required>
                <option value="">Selecciona una mesa</option>

                @foreach ($mesas as $mesa)
                    <option
                        value="{{ $mesa->id }}"
                        @selected(
                            old('mesa_id', $mesaSeleccionada?->id) == $mesa->id
                        )
                    >
                        {{ $mesa->codigo }} — Capacidad: {{ $mesa->capacidad }} personas
                    </option>
                @endforeach
            </select>

            <button type="submit">
                Crear pedido
            </button>

            <a href="{{ route('pedidos.index') }}" role="button" class="secondary">
                Cancelar
            </a>
        </form>
    @endif
@endsection
