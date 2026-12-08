<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UsuarioController extends Controller
{
    /**
     * Mostrar el listado de usuarios.
     */
    public function index()
    {
        $usuarios = User::withCount(['pedidos', 'cajas'])
            ->orderBy('name')
            ->paginate(10);

        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Mostrar el formulario de registro.
     */
    public function create()
    {
        $roles = User::ROLES;

        return view('usuarios.create', compact('roles'));
    }

    /**
     * Registrar un nuevo usuario.
     */
    public function store(StoreUserRequest $request)
    {
        User::create($request->validated());

        return redirect()
            ->route('usuarios.index')
            ->with('ok', 'Usuario registrado correctamente.');
    }

    /**
     * Mostrar el formulario de edición.
     */
    public function edit(User $usuario)
    {
        $roles = User::ROLES;

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar los datos de un usuario.
     */
    public function update(UpdateUserRequest $request, User $usuario)
    {
        $datos = $request->validated();

        // Impedir que el administrador cambie su propio rol
        // o desactive su propia cuenta.
        if ((int) Auth::id() === (int) $usuario->getKey()) {
            if (
                $datos['rol'] !== $usuario->rol ||
                !$datos['activo']
            ) {
                return back()->with(
                    'error',
                    'No puedes cambiar tu propio rol ni desactivar tu cuenta.'
                );
            }
        }

        // Detectar si el usuario está siendo desactivado.
        $desactivar = $usuario->activo && !$datos['activo'];

        // Si no se ingresó una nueva contraseña, conservar la actual.
        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        // Actualizar los datos del usuario.
        $usuario->fill($datos);

        if ($desactivar) {
            // Invalidar el inicio de sesión persistente.
            $usuario->remember_token = Str::random(60);
        }

        $usuario->save();

        if ($desactivar) {
            // Cerrar las sesiones activas del usuario desactivado.
            DB::table('sessions')
                ->where('user_id', $usuario->getKey())
                ->delete();
        }

        return redirect()
            ->route('usuarios.index')
            ->with('ok', 'Usuario actualizado correctamente.');
    }

    /**
     * Activar o desactivar un usuario.
     */
    public function cambiarEstado(User $usuario)
    {
        // Impedir que el administrador se desactive a sí mismo.
        if (
            (int) Auth::id() === (int) $usuario->getKey() &&
            $usuario->activo
        ) {
            return back()->with(
                'error',
                'No puedes desactivar tu propia cuenta.'
            );
        }

        // Cambiar el estado del usuario.
        $usuario->activo = !$usuario->activo;

        if (!$usuario->activo) {
            // Invalidar todas las sesiones del usuario.
            DB::table('sessions')
                ->where('user_id', $usuario->getKey())
                ->delete();

            // Invalidar el inicio de sesión persistente.
            $usuario->remember_token = Str::random(60);
        }

        $usuario->save();

        $mensaje = $usuario->activo
            ? 'Usuario activado correctamente.'
            : 'Usuario desactivado correctamente.';

        return redirect()
            ->route('usuarios.index')
            ->with('ok', $mensaje);
    }
}
