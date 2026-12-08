@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')

    <h1>Editar usuario</h1>

    <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre completo</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $usuario->name) }}"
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
            value="{{ old('email', $usuario->email) }}"
            required
        >
        @error('email')
            <small>{{ $message }}</small>
        @enderror

        <label for="password">Nueva contraseña (opcional)</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="new-password"
        >
        @error('password')
            <small>{{ $message }}</small>
        @enderror

        <label for="password_confirmation">Confirmar nueva contraseña</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            autocomplete="new-password"
        >

        <label for="rol">Rol del usuario</label>
        <select id="rol" name="rol" required>
            @foreach ($roles as $clave => $nombre)
                <option
                    value="{{ $clave }}"
                    @selected(old('rol', $usuario->rol) === $clave)
                >
                    {{ $nombre }}
                </option>
            @endforeach
        </select>
        @error('rol')
            <small>{{ $message }}</small>
        @enderror

        <label for="activo">Estado</label>
        <select id="activo" name="activo" required>
            <option
                value="1"
                @selected((string) old('activo', (int) $usuario->activo) === '1')
            >
                Activo
            </option>
            <option
                value="0"
                @selected((string) old('activo', (int) $usuario->activo) === '0')
            >
                Inactivo
            </option>
        </select>
        @error('activo')
            <small>{{ $message }}</small>
        @enderror

        <button type="submit">Guardar cambios</button>

        <a href="{{ route('usuarios.index') }}" role="button" class="secondary">
            Cancelar
        </a>
    </form>

@endsection
