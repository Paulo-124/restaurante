@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <h2>Editar producto</h2>

    <p>Modifica los datos del producto seleccionado.</p>

    <form action="{{ route('productos.update', $producto) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid">
            <label for="categoria_id">
                Categoría
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecciona una categoría</option>

                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}"
                            @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>

                @error('categoria_id')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </label>

            <label for="nombre">
                Nombre del producto
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $producto->nombre) }}"
                    maxlength="100"
                    required
                >

                @error('nombre')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <label for="descripcion">
            Descripción
            <textarea id="descripcion" name="descripcion" maxlength="200">{{ old('descripcion', $producto->descripcion) }}</textarea>

            @error('descripcion')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </label>

        <label for="precio">
            Precio (S/)
            <input
                type="number"
                id="precio"
                name="precio"
                value="{{ old('precio', $producto->precio) }}"
                min="0.50"
                max="9999.99"
                step="0.01"
                required
            >

            @error('precio')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </label>

        <button type="submit">Actualizar producto</button>

        <a href="{{ route('productos.show', $producto) }}" role="button" class="secondary">
            Cancelar
        </a>
    </form>
@endsection
