@extends('layouts.app')

@section('titulo', 'Gestión de usuarios')

@section('contenido')

    <h1>Gestión de usuarios</h1>

    @if (session('ok'))
        <p>{{ session('ok') }}</p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <p>
        <a href="{{ route('usuarios.create') }}" role="button">
            Registrar usuario
        </a>
    </p>

    @if ($usuarios->isEmpty())
        <p>No hay usuarios registrados.</p>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Pedidos</th>
                        <th>Cajas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ $usuario->nombreRol() }}</td>
                            <td>
                                {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
                            </td>
                            <td>{{ $usuario->pedidos_count }}</td>
                            <td>{{ $usuario->cajas_count }}</td>
                            <td>
                                <a href="{{ route('usuarios.edit', $usuario) }}">
                                    Editar
                                </a>

                                <form
                                    action="{{ route('usuarios.estado', $usuario) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">
                                        {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>

        {{ $usuarios->links() }}
    @endif

@endsection
