<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePedidoRequest;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use DomainException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'estado' => ['nullable', Rule::in(Pedido::ESTADOS)],
            'mesero' => ['nullable', 'integer'],
            'buscar' => ['nullable', 'string', 'max:20'],
        ]);

        $pedidos = Pedido::query()
            ->visiblesPara($request->user())
            ->with(['mesa', 'mesero'])
            ->withCount([
                'items as items_vigentes' => fn($consulta) => $consulta->vigentes(),
            ])
            ->when(
                $filtros['fecha'] ?? null,
                fn($consulta, $fecha) => $consulta->whereDate('created_at', $fecha)
            )
            ->when(
                $filtros['estado'] ?? null,
                fn($consulta, $estado) => $consulta->where('estado', $estado)
            )
            ->when(
                $filtros['mesero'] ?? null,
                fn($consulta, $mesero) => $consulta->where('user_id', $mesero)
            )
            ->when(
                $filtros['buscar'] ?? null,
                fn($consulta, $buscar) => $consulta->whereHas(
                    'mesa',
                    fn($mesa) => $mesa->where('codigo', 'ilike', "%{$buscar}%")
                )
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $meseros = User::query()
            ->where('rol', 'mesero')
            ->where('activo', true)
            ->orderBy('name')
            ->get();

        return view('pedidos.index', compact('pedidos', 'meseros'));
    }

    public function create(Request $request)
    {
        $mesas = Mesa::activas()
            ->deEstado('libre')
            ->orderBy('codigo')
            ->get();

        $mesaSeleccionada = $mesas->firstWhere(
            'id',
            $request->integer('mesa')
        );

        return view(
            'pedidos.create',
            compact('mesas', 'mesaSeleccionada')
        );
    }

    public function store(StorePedidoRequest $request)
    {
        try {
            $pedido = DB::transaction(function () use ($request) {

                $mesa = Mesa::query()
                    ->whereKey($request->validated('mesa_id'))
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $mesa->activa || $mesa->estado !== 'libre') {
                    throw new DomainException(
                        'La mesa seleccionada ya no está disponible.'
                    );
                }

                $mesa->update([
                    'estado' => 'ocupada',
                ]);

                return Pedido::create([
                    'mesa_id' => $mesa->id,
                    'user_id' => $request->user()->id,
                    'estado' => 'abierto',
                ]);
            });
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (UniqueConstraintViolationException $e) {
            return back()
                ->withInput()
                ->with('error', 'La mesa ya tiene un pedido abierto.');
        }

        return redirect()
            ->route('pedidos.show', $pedido)
            ->with('exito', 'Pedido creado correctamente.');
    }

    public function show(Request $request, Pedido $pedido)
    {
        Gate::authorize('view', $pedido);

        $pedido->load([
            'mesa',
            'mesero',
            'items.producto',
        ]);

        $productos = Producto::query()
            ->with('categoria')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('pedidos.show', compact('pedido', 'productos'));
    }

    public function enviarACocina(Pedido $pedido)
    {
        Gate::authorize('gestionar', $pedido);

        if (! $pedido->puedeEnviarseACocina()) {
            return back()->with(
                'error',
                'El pedido no puede enviarse a cocina. Verifica que esté abierto y tenga productos pendientes.'
            );
        }

        $pedido->update([
            'confirmado_en' => now(),
        ]);

        return back()->with(
            'exito',
            'El pedido fue enviado a cocina correctamente.'
        );
    }


    public function esperaCuenta(Pedido $pedido)
    {
        Gate::authorize('gestionar', $pedido);

        if (
            ! $pedido->esEditable()
            || $pedido->mesa->estado !== 'ocupada'
        ) {
            return back()->with(
                'error',
                'La mesa no está ocupada: no se puede pedir la cuenta.'
            );
        }

        if ($pedido->items()->vigentes()->doesntExist()) {
            return back()->with(
                'error',
                'El pedido no tiene productos: cancélalo en lugar de pedir la cuenta.'
            );
        }

        $pedido->mesa->update([
            'estado' => 'en_espera_cuenta',
        ]);

        return back()->with(
            'exito',
            'Mesa en espera de cuenta: el cajero ya puede generarla.'
        );
    }


    public function anular(Pedido $pedido)
    {
        Gate::authorize('gestionar', $pedido);

        if (
            ! $pedido->esEditable()
            || $pedido->items()->vigentes()->exists()
        ) {
            return back()->with(
                'error',
                'Solo se puede cancelar un pedido sin productos vigentes.'
            );
        }

        DB::transaction(function () use ($pedido) {
            $pedido->update([
                'estado' => 'anulado',
            ]);

            $pedido->mesa->update([
                'estado' => 'libre',
            ]);
        });

        return redirect()
            ->route('pedidos.index')
            ->with('exito', 'Pedido cancelado: la mesa quedó libre.');
    }
}
