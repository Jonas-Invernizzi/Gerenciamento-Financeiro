<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContaRequest;
use App\Models\Conta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class ContaController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();
        $emAberto = fn () => $usuario->contas()->where('paga', false);

        return view('contas.index', [
            'aPagar' => $emAberto()->orderBy('vencimento')->orderBy('id')
                ->paginate(10, ['*'], 'abertas')->withQueryString(),
            'pagas' => $usuario->contas()->where('paga', true)->orderByDesc('vencimento')->orderByDesc('id')
                ->paginate(10, ['*'], 'pagas')->withQueryString(),
            'total' => $emAberto()->sum('valor'),
            'vencidas' => $emAberto()->whereDate('vencimento', '<', today())->count(),
        ]);
    }

    public function criar()
    {
        return view('contas.form', ['conta' => new Conta(['vencimento' => now()])]);
    }

    public function salvar(ContaRequest $request)
    {
        Auth::user()->contas()->create($request->dadosDaConta());

        return redirect()->route('contas')->with('status', 'Conta adicionada.');
    }

    public function editar(Conta $conta)
    {
        return view('contas.form', ['conta' => $conta]);
    }

    public function atualizar(ContaRequest $request, Conta $conta)
    {
        $conta->update($request->dadosDaConta());

        return redirect()->route('contas')->with('status', 'Conta atualizada.');
    }

    public function excluir(Conta $conta)
    {
        $conta->delete();

        return redirect()->route('contas')->with('status', 'Conta excluída.');
    }

    public function pagar(Conta $conta)
    {
        if ($conta->paga) {
            return redirect()->route('contas')->with('status', 'Esta conta já estava paga.');
        }

        try {
            DB::transaction(function () use ($conta) {
                $conta->update(['paga' => true]);

                Auth::user()->movimentacoes()->create([
                    'descricao' => $conta->descricao,
                    'tipo' => 'saida',
                    'valor' => $conta->valor,
                    'data' => now()->format('Y-m-d'),
                ]);
            });
        } catch (Throwable $erro) {
            report($erro);

            return redirect()->route('contas')->with('status', 'Não foi possível pagar a conta. Tente de novo.');
        }

        return redirect()->route('contas')->with('status', 'Conta paga e lançada nas movimentações.');
    }
}
