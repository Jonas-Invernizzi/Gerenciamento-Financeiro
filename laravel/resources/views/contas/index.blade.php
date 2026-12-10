@extends('layouts.app')

@section('titulo', 'Contas a pagar')

@section('conteudo')
    <div class="modulo-topo">
        <div>
            <span class="eyebrow">Seus compromissos</span>
            <h1>Contas a pagar</h1>
            <small>Cadastre suas contas e não perca nenhum vencimento.</small>
        </div>
        <a href="{{ route('contas.criar') }}" class="modulo-topo__botao">
            <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Nova conta
        </a>
    </div>

    @if (session('status'))
        <div class="alerta" role="status">{{ session('status') }}</div>
    @endif

    @if (session('erro'))
        <div class="alerta alerta--erro" role="alert">{{ session('erro') }}</div>
    @endif

    <div class="resumo">
        <article>
            <span class="resumo__icone resumo__icone--saida">R$</span>
            <div>
                <small>Total a pagar</small>
                <strong>R$ {{ number_format($total, 2, ',', '.') }}</strong>
                <em class="neutro">{{ $aPagar->total() }} {{ $aPagar->total() == 1 ? 'conta em aberto' : 'contas em aberto' }}</em>
            </div>
        </article>
        <article>
            <span class="resumo__icone {{ $vencidas > 0 ? 'resumo__icone--saida' : 'resumo__icone--entrada' }}">!</span>
            <div>
                <small>Vencidas</small>
                <strong>{{ $vencidas }}</strong>
                <em @class(['negativo' => $vencidas > 0])>{{ $vencidas > 0 ? 'Pague o quanto antes' : 'Nenhuma conta atrasada' }}</em>
            </div>
        </article>
    </div>

    <div class="lista">
        <div class="dia">Em aberto</div>
        @forelse ($aPagar as $conta)
            @include('contas.linha', ['conta' => $conta])
        @empty
            <p class="vazio">Nenhuma conta em aberto.</p>
        @endforelse
        @include('contas.paginacao', ['paginas' => $aPagar, 'nome' => 'Páginas das contas em aberto'])

        @if ($pagas->isNotEmpty())
            <div class="dia dia--espaco">Pagas</div>
            @foreach ($pagas as $conta)
                @include('contas.linha', ['conta' => $conta])
            @endforeach
            @include('contas.paginacao', ['paginas' => $pagas, 'nome' => 'Páginas das contas pagas'])
        @endif
    </div>
@endsection
