<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Comprobante;

class CajaController extends Controller
{
    public function abrir(Request $request)
    {
        abort_unless($request->user()->tieneRol('cajero'), 403);

        $datos = $request->validate([
            'monto_inicial' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ]);

        $caja = DB::transaction(function () use ($request, $datos) {
            $cajero = $request->user();

            $cajaAbierta = Caja::where('user_id', $cajero->id)
                ->where('estado', 'abierta')
                ->lockForUpdate()
                ->exists();

            if ($cajaAbierta) {
                throw ValidationException::withMessages([
                    'monto_inicial' => 'Ya tienes una caja abierta. Debes cerrarla antes de abrir otra.',
                ]);
            }

            return Caja::create([
                'user_id' => $cajero->id,
                'abierta_en' => now(),
                'monto_inicial' => $datos['monto_inicial'],
                'monto_esperado' => null,
                'monto_contado' => null,
                'estado' => 'abierta',
            ]);
        });

        return redirect()
            ->route('caja.index')
            ->with('ok', 'La caja se abrió correctamente.');
    }


public function index(Request $request)
{
    $usuario = $request->user();

    if ($usuario->tieneRol('cajero')) {
        $cajaAbierta = Caja::where('user_id', $usuario->id)
            ->where('estado', 'abierta')
            ->first();

        $cajas = Caja::where('user_id', $usuario->id)
            ->orderByDesc('id')
            ->paginate(10);
    } else {
        abort_unless($usuario->tieneRol('administrador'), 403);

        $cajaAbierta = null;

        $cajas = Caja::with('cajero:id,name')
            ->orderByDesc('id')
            ->paginate(10);
    }

    return view('caja.index', compact('cajaAbierta', 'cajas'));
}


public function cerrar(Request $request)
{
    abort_unless($request->user()->tieneRol('cajero'), 403);

    $datos = $request->validate([
        'monto_contado' => [
            'required',
            'numeric',
            'min:0',
            'max:99999999.99',
        ],
    ]);

    DB::transaction(function () use ($request, $datos) {

        $caja = Caja::where('user_id', $request->user()->id)
            ->where('estado', 'abierta')
            ->lockForUpdate()
            ->first();

        if (!$caja) {
            throw ValidationException::withMessages([
                'monto_contado' => 'No tienes una caja abierta para cerrar.',
            ]);
        }

        $ventasEfectivo = Comprobante::where('caja_id', $caja->id)
            ->where('metodo_pago', 'efectivo')
            ->where('estado', 'emitido')
            ->sum('total');

        $montoEsperado = (float) $caja->monto_inicial
            + (float) $ventasEfectivo;

        $caja->update([
            'monto_esperado' => round($montoEsperado, 2),
            'monto_contado' => $datos['monto_contado'],
            'cerrada_en' => now(),
            'estado' => 'cerrada',
        ]);
    });

    return redirect()
        ->route('caja.index')
        ->with('ok', 'La caja se cerró correctamente.');
}
}
