
<div>
    <label for="codigo">Código de la mesa:</label>
    <input
        type="text"
        id="codigo"
        name="codigo"
        value="{{ old('codigo', $mesa->codigo ?? '') }}"
        placeholder="Ejemplo: M10"
        maxlength="10"
        required
    >
    @error('codigo')
        <small style="color: red;">{{ $message }}</small>
    @enderror
</div>

<div>
    <label for="capacidad">Capacidad (personas):</label>
    <input
        type="number"
        id="capacidad"
        name="capacidad"
        value="{{ old('capacidad', $mesa->capacidad ?? '') }}"
        min="1"
        max="20"
        required
    >
    @error('capacidad')
        <small style="color: red;">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="btn">
    {{ $textoBoton ?? 'Guardar mesa' }}
</button>

<a href="{{ route('mesas.index') }}">
    Cancelar
</a>
