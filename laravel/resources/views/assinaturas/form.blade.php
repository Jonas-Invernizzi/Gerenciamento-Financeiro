@extends('layouts.app')

@section('titulo', $assinatura->exists ? 'Editar assinatura' : 'Nova assinatura')

@section('conteudo')
    <div class="modulo-topo">
        <div>
            <span class="eyebrow">Seus gastos fixos</span>
            <h1>{{ $assinatura->exists ? 'Editar assinatura' : 'Nova assinatura' }}</h1>
            <small>Informe quanto custa e em que dia é cobrada.</small>
        </div>
        <a href="{{ route('assinaturas') }}" class="voltar">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h10"/></svg>
            Voltar
        </a>
    </div>

    <div class="config">
        <h2>Dados da assinatura</h2>

        <form action="{{ $assinatura->exists ? route('assinaturas.atualizar', $assinatura) : route('assinaturas.salvar') }}" method="POST" novalidate>
            @csrf
            @if ($assinatura->exists)
                @method('PUT')
            @endif
            <div class="config__campos">
                <label>
                    <span>Nome</span>
                    <input type="text" name="nome" value="{{ old('nome', $assinatura->nome) }}" placeholder="Ex.: Netflix, academia, internet" required
                        @error('nome') aria-invalid="true" @enderror>
                    @error('nome') <em class="erro">{{ $message }}</em> @enderror
                </label>
                <label>
                    <span>Valor por mês (R$)</span>
                    <input type="number" name="valor" value="{{ old('valor', $assinatura->valor) }}" step="0.01" min="0.01" placeholder="0,00" inputmode="decimal" required
                        @error('valor') aria-invalid="true" @enderror>
                    @error('valor') <em class="erro">{{ $message }}</em> @enderror
                </label>
                <label>
                    <span>Dia da cobrança</span>
                    <input type="number" name="dia_cobranca" value="{{ old('dia_cobranca', $assinatura->dia_cobranca) }}" min="1" max="31" placeholder="1 a 31" inputmode="numeric" required
                        @error('dia_cobranca') aria-invalid="true" @enderror>
                    @error('dia_cobranca') <em class="erro">{{ $message }}</em> @enderror
                </label>
            </div>
            <button type="submit" class="config__salvar">{{ $assinatura->exists ? 'Salvar alterações' : 'Adicionar assinatura' }}</button>
        </form>

        @if ($assinatura->exists)
            <div class="config__divisoria"></div>

            <form action="{{ route('assinaturas.excluir', $assinatura) }}" method="POST" onsubmit="return confirm('Excluir esta assinatura?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="botao-excluir">Excluir assinatura</button>
            </form>
        @endif
    </div>
@endsection
