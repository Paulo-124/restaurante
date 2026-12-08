@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')

    <h2>Registrar nuevo producto</h2>

    <p>Completa los datos para registrar un producto en el catálogo.</p>

    <form action="{{ route('productos.store') }}" method="POST">
        @csrf

        <div class="grid">

            <label for="categoria_id">
                Categoría
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecciona una categoría</option>

                    @foreach ($categorias as $categoria)
                        <option
                            value="{{ $categoria->id }}"
                            @selected(old('categoria_id') == $categoria->id)
                        >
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
                    value="{{ old('nombre') }}"
                    maxlength="100"
                    required
                    placeholder="Ejemplo: Limonada"
                >

                @error('nombre')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </label>

        </div>

        <label for="descripcion">
            Descripción
            <textarea
                id="descripcion"
                name="descripcion"
                maxlength="200"
                placeholder="Descripción del producto"
            >{{ old('descripcion') }}</textarea>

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
                value="{{ old('precio') }}"
                min="0.50"
                max="9999.99"
                step="0.01"
                required
                placeholder="Ejemplo: 12.50"
            >

            @error('precio')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </label>

        <button type="submit">Registrar producto</button>

        <a href="{{ route('productos.index') }}" role="button" class="secondary">
            Cancelar
        </a>

    </form>

@endsection
