@extends('layouts.app')

@section('titulo', 'Registrar usuario')

@section('contenido')

    <h1>Registrar usuario</h1>

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf

        <label for="name">Nombre completo</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >
        @error('name')
            <small>{{ $message }}</small>
        @enderror

        <label for="email">Correo electrónico</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >
        @error('email')
            <small>{{ $message }}</small>
        @enderror

        <label for="password">Contraseña</label>
        <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="new-password"
        >
        @error('password')
            <small>{{ $message }}</small>
        @enderror

        <label for="password_confirmation">Confirmar contraseña</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            autocomplete="new-password"
        >

        <label for="rol">Rol del usuario</label>
        <select id="rol" name="rol" required>
            <option value="">Seleccione un rol</option>

            @foreach ($roles as $clave => $nombre)
                <option value="{{ $clave }}" @selected(old('rol') === $clave)>
                    {{ $nombre }}
                </option>
            @endforeach
        </select>
        @error('rol')
            <small>{{ $message }}</small>
        @enderror

        <label for="activo">Estado</label>
        <select id="activo" name="activo" required>
            <option value="1" @selected(old('activo', '1') == '1')>
                Activo
            </option>
            <option value="0" @selected(old('activo') == '0')>
                Inactivo
            </option>
        </select>
        @error('activo')
            <small>{{ $message }}</small>
        @enderror

        <button type="submit">Registrar usuario</button>

        <a href="{{ route('usuarios.index') }}" role="button" class="secondary">
            Cancelar
        </a>
    </form>

@endsection
