<?php

namespace App\Policies;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PedidoPolicy
{
    // Ver: administrador y cajero ven todos; el mesero, solo los suyos.
    public function view(User $user, Pedido $pedido): Response
    {
        if ($user->tieneRol('administrador', 'cajero')) {
            return Response::allow();
        }

        return $this->permitirSiEsSuyo($user, $pedido);
    }

    // Gestionar: administrador o el mesero dueño.
    public function gestionar(User $user, Pedido $pedido): Response
    {
        if ($user->tieneRol('administrador')) {
            return Response::allow();
        }

        return $this->permitirSiEsSuyo($user, $pedido);
    }

    private function permitirSiEsSuyo(User $user, Pedido $pedido): Response
    {
        $esSuyo = $user->tieneRol('mesero')
            && $user->id === $pedido->user_id;

        return $esSuyo
            ? Response::allow()
            : Response::deny('Este pedido no pertenece a tus mesas.');
    }
}
