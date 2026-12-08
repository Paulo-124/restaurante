<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Http\Requests\StoreMesaRequest;
use App\Http\Requests\UpdateMesaRequest;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $estado = $request->input('estado');
        $personas = $request->integer('personas') ?: null;
        $situacion = $request->input('situacion', 'activas');

        $mesas = Mesa::query()
            ->deEstado($estado)
            ->paraComensales($personas)
            ->when($situacion === 'activas', fn($q) => $q->activas())
            ->when($situacion === 'baja', fn($q) => $q->where('activa', false))
            ->when($buscar, fn($q, $buscar) =>
            $q->where('codigo', 'ilike', "%$buscar%"))
            ->withCount('pedidos')
            ->orderBy('codigo')
            ->paginate(10)
            ->withQueryString();

        return view('mesas.index', compact(
            'mesas',
            'buscar',
            'estado',
            'personas',
            'situacion'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mesas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMesaRequest $request)
    {
        $datos = $request->validated();

        // Normalizar el código: quitar espacios y convertir a mayúsculas.
        $datos['codigo'] = strtoupper(trim($datos['codigo']));

        // Toda mesa nueva comienza libre y activa.
        $datos['estado'] = 'libre';
        $datos['activa'] = true;

        Mesa::create($datos);

        return redirect()
            ->route('mesas.index')
            ->with('ok', 'Mesa registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */

    public function show(Mesa $mesa)
    {
        // Obtener el pedido que actualmente está abierto.
        $pedidoActual = $mesa->pedidoActual()
            ->with(['mesero', 'items.producto'])
            ->first();

        // Obtener los últimos cinco pedidos de la mesa.
        $ultimosPedidos = $mesa->pedidos()
            ->with('mesero')
            ->withCount('items')
            ->latest()
            ->take(5)
            ->get();

        return view('mesas.show', compact(
            'mesa',
            'pedidoActual',
            'ultimosPedidos'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mesa $mesa)
    {
        return view('mesas.edit', compact('mesa'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMesaRequest $request, Mesa $mesa)
    {
        $datos = $request->validated();

        // Normalizar el código.
        $datos['codigo'] = strtoupper(trim($datos['codigo']));

        // Actualizar únicamente los datos permitidos.
        $mesa->update($datos);

        return redirect()
            ->route('mesas.show', $mesa)
            ->with('ok', 'Mesa actualizada correctamente.');
    }


    public function cambiarActiva(Mesa $mesa)
    {
        // Verificar que la mesa pueda darse de baja.
        if (
            $mesa->activa &&
            (
                $mesa->estado !== 'libre' ||
                $mesa->pedidoActual()->exists()
            )
        ) {
            return back()->with(
                'error',
                'No se puede dar de baja: la mesa tiene un pedido sin cobrar (RN-04).'
            );
        }

        // Cambiar la situación de la mesa.
        $mesa->update([
            'activa' => ! $mesa->activa,
        ]);

        return back()->with(
            'ok',
            $mesa->activa
                ? 'Mesa reactivada: ya puede recibir pedidos.'
                : 'Mesa dada de baja: ya no aparecerá en el salón.'
        );
    }
}
