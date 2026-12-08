@extends('layouts.app')

@section('contenido')
<div class="container">

    <h1>Gestión de mesas</h1>

    <p>Administra las mesas del restaurante.</p>

    <a href="{{ route('mesas.create') }}" class="btn">
        Registrar mesa
    </a>

    <hr>

    {{-- Formulario de búsqueda y filtros --}}
    <form action="{{ route('mesas.index') }}" method="GET">

        <div>
            <label for="buscar">Buscar por código:</label>
            <input
                type="text"
                name="buscar"
                id="buscar"
                value="{{ $buscar }}"
                placeholder="Ejemplo: M01">
        </div>

        <div>
            <label for="estado">Estado:</label>
            <select name="estado" id="estado">
                <option value="">Todos los estados</option>

                @foreach (\App\Models\Mesa::ESTADOS as $opcion)
                <option
                    value="{{ $opcion }}"
                    @selected($estado===$opcion)>
                    {{ \App\Models\Mesa::ETIQUETAS[$opcion] }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="personas">Cantidad de comensales:</label>
            <input
                type="number"
                name="personas"
                id="personas"
                min="1"
                max="{{ \App\Models\Mesa::CAPACIDAD_MAXIMA }}"
                value="{{ $personas }}">
        </div>

        <div>
            <label for="situacion">Situación:</label>
            <select name="situacion" id="situacion">
                <option value="activas" @selected($situacion==='activas' )>
                    Mesas activas
                </option>

                <option value="baja" @selected($situacion==='baja' )>
                    Mesas dadas de baja
                </option>

                <option value="todas" @selected($situacion==='todas' )>
                    Todas las mesas
                </option>
            </select>
        </div>

        <button type="submit" class="btn">
            Filtrar
        </button>

        <a href="{{ route('mesas.index') }}">
            Limpiar filtros
        </a>

    </form>

    <hr>

    {{-- Tabla de mesas --}}
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Capacidad</th>
                <th>Estado</th>
                <th>Pedidos registrados</th>
                <th>Situación</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mesas as $mesa)
            <tr>
                <td>{{ $mesa->codigo }}</td>

                <td>{{ $mesa->capacidad }} personas</td>

                <td>
                    <x-estado-mesa :estado="$mesa->estado" />
                </td>

                <td>{{ $mesa->pedidos_count }}</td>

                <td>
                    {{ $mesa->activa ? 'Activa' : 'Dada de baja' }}
                </td>

                <td>
                    <a href="{{ route('mesas.show', $mesa) }}">
                        Ver
                    </a>

                    <a href="{{ route('mesas.edit', $mesa) }}">
                        Editar
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    No se encontraron mesas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Paginación --}}
    <div>
        {{ $mesas->links() }}
    </div>

</div>
@endsection