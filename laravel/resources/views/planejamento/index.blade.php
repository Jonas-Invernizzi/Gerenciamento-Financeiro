@extends('layouts.app')

@section('titulo', 'Planejamento')

@section('conteudo')
    <div class="modulo-topo">
        <div>
            <span class="eyebrow">Seus próximos passos</span>
            <h1>Planejamento</h1>
            <small>Metas possíveis para transformar planos em conquistas.</small>
        </div>
        <a href="{{ route('planejamento.criar') }}" class="modulo-topo__botao">
            <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Criar nova meta
        </a>
    </div>

    @if (session('status'))
        <div class="alerta" role="status">{{ session('status') }}</div>
    @endif

    <div class="metas-topo">
        <div>
            <h2>Minhas metas</h2>
            <small>{{ $emAndamento }} {{ $emAndamento == 1 ? 'objetivo' : 'objetivos' }} em andamento</small>
        </div>
    </div>

    <div class="metas">
        @foreach ($metas as $meta)
            <article class="meta">
                <div class="meta__topo">
                    <a href="{{ route('planejamento.editar', $meta) }}" aria-label="Opções para {{ $meta->nome }}">
                        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/></svg>
                    </a>
                </div>

                <h3>{{ $meta->nome }}</h3>
                <small>{{ $meta->descricao }}</small>

                <div class="meta__valor">
                    <strong>R$ {{ number_format($meta->valor_guardado, 0, ',', '.') }}</strong>
                    <span>de R$ {{ number_format($meta->valor_alvo, 0, ',', '.') }}</span>
                    <b>{{ $meta->porcentagem() }}%</b>
                </div>
                <div class="meta__barra">
                    <i style="width: {{ $meta->porcentagem() }}%"></i>
                </div>

                <footer>
                    @if ($meta->falta() > 0)
                        <span>Faltam R$ {{ number_format($meta->falta(), 0, ',', '.') }}</span>
                    @else
                        <span>Meta concluída!</span>
                    @endif
                </footer>
            </article>
        @endforeach

        <a href="{{ route('planejamento.criar') }}" class="meta-nova">
            <span>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            </span>
            <strong>Adicionar uma meta</strong>
            <small>Comece a planejar seu próximo objetivo</small>
        </a>
    </div>
@endsection
