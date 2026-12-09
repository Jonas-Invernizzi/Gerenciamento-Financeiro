<?php

namespace App\Services;

use App\Models\Conta;
use Illuminate\Support\Facades\DB;

class ContaService
{
    /**
     * Marca a conta como paga e lança a saída nas movimentações do dono.
     * Devolve false se a conta já estava paga.
     */
    public function pagar(Conta $conta): bool
    {
        return DB::transaction(function () use ($conta) {
            $marcou = Conta::whereKey($conta->id)->emAberto()->update(['paga' => true]);

            if ($marcou === 0) {
                return false;
            }

            $conta->usuario->movimentacoes()->create([
                'descricao' => $conta->descricao,
                'tipo' => 'saida',
                'valor' => $conta->valor,
                'data' => today()->toDateString(),
            ]);

            return true;
        });
    }
}
