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

        return view('contas.index', [
            'aPagar' => $usuario->contas()->emAberto()->orderBy('vencimento')->orderBy('id')
                ->paginate(10, ['*'], 'abertas')->withQueryString(),
            'pagas' => $usuario->contas()->pagas()->orderByDesc('vencimento')->orderByDesc('id')
                ->paginate(10, ['*'], 'pagas')->withQueryString(),
            'total' => $usuario->contas()->emAberto()->sum('valor'),
            'vencidas' => $usuario->contas()->emAberto()->whereDate('vencimento', '<', today())->count(),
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
        try {
            $pagou = DB::transaction(function () use ($conta) {
                $marcou = Conta::whereKey($conta->id)->emAberto()->update(['paga' => true]);

                if ($marcou === 0) {
                    return false;
                }

                Auth::user()->movimentacoes()->create([
                    'descricao' => $conta->descricao,
                    'tipo' => 'saida',
                    'valor' => $conta->valor,
                    'data' => now()->format('Y-m-d'),
                ]);

                return true;
            });
        } catch (Throwable $erro) {
            report($erro);

            return redirect()->route('contas')->with('status', 'Não foi possível pagar a conta. Tente de novo.');
        }

        if (! $pagou) {
            return redirect()->route('contas')->with('status', 'Esta conta já estava paga.');
        }

        return redirect()->route('contas')->with('status', 'Conta paga e lançada nas movimentações.');
    }
}
