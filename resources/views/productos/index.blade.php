@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')

<div class="grid">
    <div>
        <h2>Gestión de productos</h2>
        <p>Consulta, busca y filtra los productos del restaurante.</p>
    </div>

    @if (auth()->user()->tieneRol('administrador'))
    <div style="text-align: right;">
        <a href="{{ route('productos.create') }}" role="button">
            + Nuevo producto
        </a>
    </div>
    @endif
</div>

<form action="{{ route('productos.index') }}" method="GET">
    <div class="grid">

        <label for="buscar">
            Buscar producto
            <input
                type="search"
                id="buscar"
                name="buscar"
                value="{{ request('buscar') }}"
                placeholder="Escribe el nombre del producto">
        </label>

        <label for="categoria_id">
            Categoría
            <select id="categoria_id" name="categoria_id">
                <option value="">Todas las categorías</option>

                @foreach ($categorias as $categoria)
                <option
                    value="{{ $categoria->id }}"
                    @selected(request('categoria_id')==$categoria->id)
                    >
                    {{ $categoria->nombre }}
                </option>
                @endforeach
            </select>
        </label>

        <label for="estado">
            Estado
            <select id="estado" name="estado">
                <option value="">Todos</option>
                <option value="activos" @selected(request('estado')==='activos' )>
                    Activos
                </option>
                <option value="agotados" @selected(request('estado')==='agotados' )>
                    Inactivos
                </option>
            </select>
        </label>

    </div>

    <button type="submit">Buscar y filtrar</button>

    <a href="{{ route('productos.index') }}" role="button" class="secondary">
        Limpiar filtros
    </a>
</form>

<hr>

<h3>Listado de productos</h3>

<p>
    Total de resultados: {{ $productos->total() }}
</p>

@if ($productos->isEmpty())

<article>
    <p>No se encontraron productos.</p>
</article>

@else

<figure>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($productos as $producto)
            <tr>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->categoria->nombre }}</td>
                <td>S/ {{ number_format($producto->precio, 2) }}</td>
                <td>
                    @if ($producto->activo)
                    <span>Activo</span>
                    @else
                    <span>Inactivo</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('productos.show', $producto) }}">
                        Ver detalle
                    </a>

                    @if (auth()->user()->tieneRol('administrador'))

                    <form action="{{ route('productos.estado', $producto) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @method('PATCH')

                        @if ($producto->activo)
                        <button type="submit" class="secondary">
                            Desactivar
                        </button>
                        @else
                        <button type="submit">
                            Activar
                        </button>
                        @endif
                    </form>

                    <form action="{{ route('productos.destroy', $producto) }}"
                        method="POST"
                        style="display: inline;"
                        onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="contrast">
                            Eliminar
                        </button>
                    </form>

                    @endif
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</figure>

{{ $productos->links() }}

@endif

@endsection