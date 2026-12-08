@extends('layouts.app')

@section('titulo', 'Detalle del producto')

@section('contenido')
    <h2>Detalle del producto</h2>

    <article>
        <header>
            <strong>{{ $producto->nombre }}</strong>
        </header>

        <p>
            <strong>Categoría:</strong>
            {{ $producto->categoria->nombre }}
        </p>

        <p>
            <strong>Descripción:</strong>
            {{ $producto->descripcion ?: 'Sin descripción' }}
        </p>

        <p>
            <strong>Precio:</strong>
            S/ {{ $producto->precio }}
        </p>

        <p>
            <strong>Estado:</strong>
            @if ($producto->activo)
                <span>Activo</span>
            @else
                <span>Inactivo</span>
            @endif
        </p>

        <p>
            <strong>Fecha de registro:</strong>
            {{ $producto->created_at->format('d/m/Y H:i') }}
        </p>

        <footer>
            @if (auth()->user()->tieneRol('administrador'))
                <a href="{{ route('productos.edit', $producto) }}" role="button">
                    Editar producto
                </a>
            @endif

            <a href="{{ route('productos.index') }}" role="button" class="secondary">
                Volver al listado
            </a>
        </footer>
    </article>
@endsection
