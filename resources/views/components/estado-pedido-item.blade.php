@props(['estado'])

<mark class="it-{{ $estado }}">
    {{ \App\Models\PedidoItem::ETIQUETAS[$estado] ?? $estado }}
</mark>
