<?php

namespace App\Http\Controllers;

use App\Models\Conta;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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

    public function salvar(Request $request)
    {
        Auth::user()->contas()->create($this->validar($request));

        return redirect()->route('contas')->with('status', 'Conta adicionada.');
    }

    public function editar(Conta $conta)
    {
        $this->confereDono($conta);

        return view('contas.form', ['conta' => $conta]);
    }

    public function atualizar(Request $request, Conta $conta)
    {
        $this->confereDono($conta);

        $conta->update($this->validar($request));

        return redirect()->route('contas')->with('status', 'Conta atualizada.');
    }

    public function excluir(Conta $conta)
    {
        $this->confereDono($conta);

        $conta->delete();

        return redirect()->route('contas')->with('status', 'Conta excluída.');
    }

    public function pagar(Conta $conta)
    {
        $this->confereDono($conta);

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

    private function confereDono(Conta $conta)
    {
        if ($conta->usuario_id != Auth::id()) {
            abort(404);
        }
    }

    private function validar(Request $request)
    {
        $dados = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01|max:99999999',
            'vencimento' => 'required|date_format:d/m/Y|after_or_equal:01/01/2000|before_or_equal:31/12/2100',
        ], [
            'descricao.required' => 'Informe a conta.',
            'descricao.max' => 'A descrição pode ter no máximo 255 caracteres.',
            'valor.required' => 'Informe o valor.',
            'valor.numeric' => 'Informe um valor válido.',
            'valor.min' => 'O valor precisa ser maior que zero.',
            'valor.max' => 'O valor é alto demais.',
            'vencimento.required' => 'Informe o vencimento.',
            'vencimento.date_format' => 'Informe uma data válida no formato dd/mm/aaaa.',
            'vencimento.after_or_equal' => 'O vencimento precisa ser de 2000 em diante.',
            'vencimento.before_or_equal' => 'O vencimento precisa ser até 2100.',
        ]);

        // o campo vem como dd/mm/aaaa e o banco guarda aaaa-mm-dd
        $dados['vencimento'] = Carbon::createFromFormat('d/m/Y', $dados['vencimento'])->format('Y-m-d');

        return $dados;
    }
}
