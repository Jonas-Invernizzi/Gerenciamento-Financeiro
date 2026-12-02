<?php

namespace App\Http\Controllers;

use App\Models\Meta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanejamentoController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        $metas = $usuario->metas()->orderBy('id')->get();

        // o ritmo atual é o que sobrou neste mês, repetido até dezembro
        $hoje = now();
        $doMes = $usuario->movimentacoes()->whereYear('data', $hoje->year)->whereMonth('data', $hoje->month)->get();
        $balanco = $doMes->where('tipo', 'entrada')->sum('valor') - $doMes->where('tipo', 'saida')->sum('valor');
        $projecao = $balanco * (13 - $hoje->month);

        return view('planejamento.index', [
            'metas' => $metas,
            'emAndamento' => $metas->filter(fn ($meta) => $meta->falta() > 0)->count(),
            'projecao' => $projecao,
        ]);
    }

    public function criar()
    {
        return view('planejamento.form', ['meta' => new Meta()]);
    }

    public function salvar(Request $request)
    {
        Auth::user()->metas()->create($this->validar($request));

        return redirect()->route('planejamento')->with('status', 'Meta criada.');
    }

    public function editar(Meta $meta)
    {
        if ($meta->usuario_id != Auth::id()) {
            abort(404);
        }

        return view('planejamento.form', ['meta' => $meta]);
    }

    public function atualizar(Request $request, Meta $meta)
    {
        if ($meta->usuario_id != Auth::id()) {
            abort(404);
        }

        $meta->update($this->validar($request));

        return redirect()->route('planejamento')->with('status', 'Meta atualizada.');
    }

    public function excluir(Meta $meta)
    {
        if ($meta->usuario_id != Auth::id()) {
            abort(404);
        }

        $meta->delete();

        return redirect()->route('planejamento')->with('status', 'Meta excluída.');
    }

    private function validar(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'valor_alvo' => 'required|numeric|min:1|max:99999999',
            'valor_guardado' => 'nullable|numeric|min:0|max:99999999',
        ], [
            'nome.required' => 'Dê um nome para a meta.',
            'nome.max' => 'O nome pode ter no máximo 255 caracteres.',
            'descricao.max' => 'A descrição pode ter no máximo 255 caracteres.',
            'valor_alvo.required' => 'Informe quanto você quer juntar.',
            'valor_alvo.numeric' => 'Informe um valor válido.',
            'valor_alvo.min' => 'O valor da meta precisa ser de pelo menos R$ 1.',
            'valor_alvo.max' => 'O valor é alto demais.',
            'valor_guardado.numeric' => 'Informe um valor válido.',
            'valor_guardado.min' => 'O valor guardado não pode ser negativo.',
            'valor_guardado.max' => 'O valor é alto demais.',
        ]);

        $dados['valor_guardado'] = $dados['valor_guardado'] ?? 0;

        return $dados;
    }
}
