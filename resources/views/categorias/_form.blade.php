<div class="grid">
    <label for="nombre">
        Nombre de la categoría
        <input
            type="text"
            id="nombre"
            name="nombre"
            value="{{ old('nombre', $categoria->nombre ?? '') }}"
            maxlength="60"
            required
            placeholder="Ejemplo: Bebidas"
        >

        @error('nombre')
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </label>

    <label for="descripcion">
        Descripción
        <input
            type="text"
            id="descripcion"
            name="descripcion"
            value="{{ old('descripcion', $categoria->descripcion ?? '') }}"
            maxlength="150"
            placeholder="Descripción de la categoría"
        >

        @error('descripcion')
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </label>
</div>

<button type="submit">
    {{ $boton }}
</button>

<a href="{{ route('categorias.index') }}" role="button" class="secondary">
    Cancelar
</a>
