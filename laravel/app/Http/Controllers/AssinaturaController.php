<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssinaturaRequest;
use App\Models\Assinatura;
use Illuminate\Support\Facades\Auth;

class AssinaturaController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        return view('assinaturas.index', [
            'assinaturas' => $usuario->assinaturas()->orderBy('dia_cobranca')->orderBy('id')->paginate(10),
            'total' => $usuario->assinaturas()->sum('valor'),
        ]);
    }

    public function criar()
    {
        return view('assinaturas.form', ['assinatura' => new Assinatura()]);
    }

    public function salvar(AssinaturaRequest $request)
    {
        Auth::user()->assinaturas()->create($request->validated());

        return redirect()->route('assinaturas')->with('status', 'Assinatura adicionada.');
    }

    public function editar($id)
    {
        $assinatura = Auth::user()->assinaturas()->findOrFail($id);

        return view('assinaturas.form', ['assinatura' => $assinatura]);
    }

    public function atualizar(AssinaturaRequest $request, $id)
    {
        $assinatura = Auth::user()->assinaturas()->findOrFail($id);

        $assinatura->update($request->validated());

        return redirect()->route('assinaturas')->with('status', 'Assinatura atualizada.');
    }

    public function excluir($id)
    {
        Auth::user()->assinaturas()->findOrFail($id)->delete();

        return redirect()->route('assinaturas')->with('status', 'Assinatura excluída.');
    }
}
