<?php

namespace App\Policies;

use App\Models\Conta;
use App\Models\Usuario;
use Illuminate\Auth\Access\Response;

class ContaPolicy
{
    public function update(Usuario $usuario, Conta $conta): Response
    {
        return $this->somenteODono($usuario, $conta);
    }

    public function delete(Usuario $usuario, Conta $conta): Response
    {
        return $this->somenteODono($usuario, $conta);
    }

    private function somenteODono(Usuario $usuario, Conta $conta): Response
    {
        // 404 em vez de 403 para não revelar que a conta de outro usuário existe
        return $conta->usuario()->is($usuario)
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
