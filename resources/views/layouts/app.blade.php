<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        .alerta {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
        }

        .alerta-exito {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .alerta-error {
            background-color: #f8d7da;
            color: #842029;
        }

        /* Estados de las mesas */
        .estado-mesa {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .estado-libre {
            background-color: #d1fae5;
            color: #065f46;
        }

        .estado-ocupada {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .estado-espera {
            background-color: #fef3c7;
            color: #92400e;
        }

        /* Estados de los artículos del pedido */
        .it-pendiente {
            background: #fbf4e6;
            color: #8a5a00;
        }

        .it-en_preparacion {
            background: #e8f0f8;
            color: #2d5b8a;
        }

        .it-listo {
            background: #e6f2ea;
            color: #1f6b45;
        }

        .it-entregado {
            background: #ececec;
            color: #444;
        }

        .it-cancelado {
            background: #f6e3e3;
            color: #b3261e;
        }

        /* Estados generales de los pedidos */
        .ped-abierto {
            background: #e6f2ea;
            color: #1f6b45;
        }

        .ped-pagado {
            background: #e8f0f8;
            color: #2d5b8a;
        }

        .ped-anulado {
            background: #f6e3e3;
            color: #b3261e;
        }

                /* Tablero del salón */
        .salon {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(min(100%, 230px), 1fr)
            );
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .salon-mesa {
            border: 1px solid var(--pico-muted-border-color);
            border-radius: 12px;
            padding: 1rem;
            margin: 0;
            background: var(--pico-card-background-color);
        }

        .salon-mesa header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .salon-mesa h2 {
            margin: 0;
        }

        .salon-mesa p {
            margin-bottom: 0.7rem;
        }

        .salon-mesa a[role="button"] {
            width: 100%;
            margin-top: 0.5rem;
        }
    </style>
    @yield('cabecera')
</head>

<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>{{ config('app.name') }}</strong></li>
            </ul>

            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>

                @auth
                @if (auth()->user()->tieneRol('administrador'))
                <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
                @endif

                <li><a href="{{ route('productos.index') }}">Productos</a></li>

                @if (auth()->user()->tieneRol('administrador', 'mesero', 'cajero'))
                <li><a href="{{ route('mesas.index') }}">Mesas</a></li>
                @endif

                @if (auth()->user()->tieneRol('administrador'))
                <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                @endif
                @if (auth()->user()->tieneRol('administrador', 'mesero', 'cajero'))
                <li><a href="{{ route('pedidos.index') }}">Pedidos</a></li>
                @endif
                @if (auth()->user()->tieneRol('administrador', 'mesero', 'cajero'))
                <li><a href="{{ route('salon.index') }}">Salón</a></li>
                @endif
                @if (auth()->user()->tieneRol('administrador', 'cocinero'))
                <li><a href="{{ route('cocina.index') }}">Cocina</a></li>
                @endif
                @if (auth()->user()->tieneRol('administrador', 'cajero'))
                <li><a href="{{ route('caja.index') }}">Caja</a></li>
                @endif
                @if (auth()->user()->tieneRol('administrador'))
                <li><a href="{{ route('reportes.index') }}">Reportes</a></li>
                @endif
                <li>
                    <strong>{{ auth()->user()->name }}</strong>
                </li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Cerrar sesión</button>
                    </form>
                </li>
                @endauth
            </ul>
        </nav>
    </header>

    <main class="container">

        @if (session('ok'))
        <div class="alerta alerta-exito" role="alert">
            {{ session('ok') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alerta alerta-error" role="alert">
            {{ session('error') }}
        </div>
        @endif

        @yield('contenido')

    </main>

    <footer class="container">
        <small>DSI406 · Tecnología Backend · IES Túpac Amaru</small>
    </footer>
</body>

</html>