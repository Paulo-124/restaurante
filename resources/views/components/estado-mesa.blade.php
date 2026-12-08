@props(['estado'])

@php
    $clases = [
        'libre' => 'estado-libre',
        'ocupada' => 'estado-ocupada',
        'en_espera_cuenta' => 'estado-espera',
    ];

    $etiqueta = \App\Models\Mesa::ETIQUETAS[$estado] ?? ucfirst($estado);
@endphp

<span class="estado-mesa {{ $clases[$estado] ?? '' }}">
    {{ $etiqueta }}
</span>