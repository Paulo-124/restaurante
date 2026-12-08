@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')

    <div class="grid">
        <div>
            <h2>Gestión de categorías</h2>
            <p>Administra las categorías de los productos del restaurante.</p>
        </div>

        <div style="text-align: right;">
            <a href="{{ route('categorias.create') }}" role="button">
                + Nueva categoría
            </a>
        </div>
    </div>

    @if ($categorias->isEmpty())
        <article>
            <p>No hay categorías registradas.</p>
        </article>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Productos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->nombre }}</td>

                            <td>
                                {{ $categoria->descripcion ?: 'Sin descripción' }}
                            </td>

                            <td>{{ $categoria->productos_count }}</td>

                            <td>
                                <a href="{{ route('categorias.edit', $categoria) }}">
                                    Editar
                                </a>

                                @if ($categoria->productos_count === 0)
                                    <form
                                        action="{{ route('categorias.destroy', $categoria) }}"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="secondary outline">
                                            Eliminar
                                        </button>
                                    </form>
                                @else
                                    <small>No eliminable</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>
    @endif

@endsection
