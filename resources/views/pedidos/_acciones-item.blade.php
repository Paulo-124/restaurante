@php
    $puedeGestionar = auth()->user()->tieneRol('administrador', 'mesero');
@endphp

@if ($pedido->esEditable() && $puedeGestionar)
    @if ($item->estado === 'listo')
        <form method="POST" action="{{ route('items.estado', $item) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="estado" value="entregado">
            <button type="submit">Marcar entregado</button>
        </form>

    @elseif ($item->estado === 'pendiente')
        <form
            method="POST"
            action="{{ route('items.estado', $item) }}"
            onsubmit="return confirm('¿Cancelar este producto?')"
        >
            @csrf
            @method('PATCH')
            <input type="hidden" name="estado" value="cancelado">
            <button type="submit">Cancelar producto</button>
        </form>

    @elseif (
        $item->estado === 'en_preparacion'
        && auth()->user()->tieneRol('administrador')
    )
        <form method="POST" action="{{ route('items.estado', $item) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="estado" value="cancelado">

            <label for="motivo-{{ $item->id }}">
                Motivo de cancelación
            </label>
            <input
                id="motivo-{{ $item->id }}"
                type="text"
                name="motivo"
                maxlength="200"
                required
            >

            <button
                type="submit"
                onclick="return confirm('¿Cancelar con autorización administrativa?')"
            >
                Cancelar con autorización
            </button>
        </form>
    @endif
@endif
