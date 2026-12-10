<div class="acciones-pedido">
    @if ($pedido->puedeEnviarseACocina())
        <form
            method="POST"
            action="{{ route('pedidos.enviar', $pedido) }}"
        >
            @csrf
            @method('PATCH')

            <button type="submit">
                Enviar a cocina
            </button>
        </form>
    @elseif ($pedido->estaEnCocina())
        <p>
            <strong>Pedido enviado a cocina.</strong>
        </p>
    @elseif (! $pedido->esEditable())
        <p>
            Este pedido ya no puede modificarse.
        </p>
    @else
        <p>
            Agrega al menos un producto pendiente para enviar a cocina.
        </p>
    @endif
</div>
