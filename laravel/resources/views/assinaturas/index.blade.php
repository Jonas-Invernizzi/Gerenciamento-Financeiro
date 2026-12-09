@extends('layouts.app')

@section('titulo', 'Assinaturas')

@section('conteudo')
    <div class="modulo-topo">
        <div>
            <span class="eyebrow">Seus gastos fixos</span>
            <h1>Assinaturas</h1>
            <small>Serviços que são cobrados todo mês.</small>
        </div>
        <a href="{{ route('assinaturas.criar') }}" class="modulo-topo__botao">
            <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Nova assinatura
        </a>
    </div>

    @if (session('status'))
        <div class="alerta" role="status">{{ session('status') }}</div>
    @endif

    <div class="resumo">
        <article>
            <span class="resumo__icone resumo__icone--saida">↘</span>
            <div>
                <small>Total por mês</small>
                <strong>R$ {{ number_format($total, 2, ',', '.') }}</strong>
            </div>
        </article>
        <article>
            <span class="resumo__icone resumo__icone--entrada">↻</span>
            <div>
                <small>Assinaturas cadastradas</small>
                <strong>{{ $assinaturas->total() }}</strong>
            </div>
        </article>
    </div>

    <div class="lista">
        @forelse ($assinaturas as $assinatura)
            <div class="movimento">
                <span class="letra letra--roxo">{{ $assinatura->letra() }}</span>
                <div>
                    <strong>{{ $assinatura->nome }}</strong>
                    <small>Todo dia {{ $assinatura->dia_cobranca }}</small>
                </div>
                <b>R$ {{ number_format($assinatura->valor, 2, ',', '.') }}</b>
                <a href="{{ route('assinaturas.editar', $assinatura) }}" aria-label="Opções para {{ $assinatura->nome }}">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/></svg>
                </a>
            </div>
        @empty
            <p class="vazio">Nenhuma assinatura cadastrada.</p>
        @endforelse

        @if ($assinaturas->hasPages())
            <div class="paginas">
                @if ($assinaturas->onFirstPage())
                    <span></span>
                @else
                    <a href="{{ $assinaturas->previousPageUrl() }}">Anterior</a>
                @endif
                <small>Página {{ $assinaturas->currentPage() }} de {{ $assinaturas->lastPage() }}</small>
                @if ($assinaturas->hasMorePages())
                    <a href="{{ $assinaturas->nextPageUrl() }}">Próxima</a>
                @else
                    <span></span>
                @endif
            </div>
        @endif
    </div>
@endsection
