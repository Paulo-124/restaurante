<?php

namespace App\Http\Controllers;

use App\Models\Mesa;

class SalonController extends Controller
{
    public function index()
    {
        $mesas = Mesa::activas()
            ->with([
                'pedidoActual' => fn ($consulta) => $consulta
                    ->with('mesero')
                    ->withCount([
                        'items as listos' => fn ($items) =>
                            $items->where('estado', 'listo'),
                    ]),
            ])
            ->orderBy('codigo')
            ->get();

        return view('salon.index', compact('mesas'));
    }
}
