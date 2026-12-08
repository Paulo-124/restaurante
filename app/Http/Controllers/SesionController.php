<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesionController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Validar las credenciales e iniciar sesión.
     */
    public function store(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Permitir el acceso únicamente a usuarios activos.
        $credenciales['activo'] = true;

        if (Auth::attempt(
            $credenciales,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->intended(route('inicio'));
        }

        return back()
            ->withErrors([
                'email' => 'Las credenciales son incorrectas o el usuario está inactivo.',
            ])
            ->onlyInput('email');
    }

    /**
     * Cerrar sesión.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
