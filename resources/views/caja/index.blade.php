@extends('layouts.app')

@section('titulo', 'Caja')

@section('contenido')

    <h1>Gestión de Caja</h1>

    @if (auth()->user()->tieneRol('cajero'))

        @if ($cajaAbierta)
            <article>
                <h2>Tu caja está abierta</h2>

                <p><strong>Número:</strong> #{{ $cajaAbierta->id }}</p>

                <p>
                    <strong>Fecha de apertura:</strong>
                    {{ $cajaAbierta->abierta_en->format('d/m/Y H:i') }}
                </p>

                <p>
                    <strong>Monto inicial:</strong>
                    S/ {{ number_format($cajaAbierta->monto_inicial, 2) }}
                </p>

                <form method="POST" action="{{ route('caja.cerrar') }}">
                    @csrf

                    <label for="monto_contado">Dinero contado en caja (S/)</label>

                    <input
                        type="number"
                        id="monto_contado"
                        name="monto_contado"
                        value="{{ old('monto_contado') }}"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        required
                    >

                    @error('monto_contado')
                        <small>{{ $message }}</small>
                    @enderror

                    <button type="submit">Cerrar caja</button>
                </form>
            </article>
        @else
            <article>
                <h2>Apertura de caja</h2>

                <p>Ingresa el monto inicial de efectivo disponible.</p>

                <form method="POST" action="{{ route('caja.abrir') }}">
                    @csrf

                    <label for="monto_inicial">Monto inicial (S/)</label>

                    <input
                        type="number"
                        id="monto_inicial"
                        name="monto_inicial"
                        value="{{ old('monto_inicial', '150.00') }}"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        required
                    >

                    @error('monto_inicial')
                        <small>{{ $message }}</small>
                    @enderror

                    <button type="submit">Abrir caja</button>
                </form>
            </article>
        @endif

    @else
        <p>Consulta de cajas registradas en el sistema.</p>
    @endif

    <h2>Historial de cajas</h2>

    @if ($cajas->isEmpty())
        <p>No hay cajas registradas.</p>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Número</th>

                        @if (auth()->user()->tieneRol('administrador'))
                            <th>Cajero</th>
                        @endif

                        <th>Apertura</th>
                        <th>Cierre</th>
                        <th>Monto inicial</th>
                        <th>Monto esperado</th>
                        <th>Monto contado</th>
                        <th>Diferencia</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($cajas as $caja)
                        <tr>
                            <td>#{{ $caja->id }}</td>

                            @if (auth()->user()->tieneRol('administrador'))
                                <td>{{ $caja->cajero->name }}</td>
                            @endif

                            <td>{{ $caja->abierta_en->format('d/m/Y H:i') }}</td>

                            <td>
                                {{ $caja->cerrada_en
                                    ? $caja->cerrada_en->format('d/m/Y H:i')
                                    : 'Sin cerrar' }}
                            </td>

                            <td>
                                S/ {{ number_format($caja->monto_inicial, 2) }}
                            </td>

                            <td>
                                @if ($caja->monto_esperado !== null)
                                    S/ {{ number_format($caja->monto_esperado, 2) }}
                                @else
                                    Pendiente
                                @endif
                            </td>

                            <td>
                                @if ($caja->monto_contado !== null)
                                    S/ {{ number_format($caja->monto_contado, 2) }}
                                @else
                                    Pendiente
                                @endif
                            </td>

                            <td>
                                @if ($caja->estado === 'cerrada')
                                    @php
                                        $diferencia = round(
                                            (float) $caja->monto_contado -
                                            (float) $caja->monto_esperado,
                                            2
                                        );
                                    @endphp

                                    @if ($diferencia > 0)
                                        S/ {{ number_format($diferencia, 2) }} (Sobrante)
                                    @elseif ($diferencia < 0)
                                        S/ {{ number_format(abs($diferencia), 2) }} (Faltante)
                                    @else
                                        S/ 0.00 (Cuadrada)
                                    @endif
                                @else
                                    Pendiente
                                @endif
                            </td>

                            <td>{{ ucfirst($caja->estado) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>

        {{ $cajas->links() }}
    @endif

@endsection
