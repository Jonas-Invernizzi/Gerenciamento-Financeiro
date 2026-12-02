@extends('layouts.app')

@section('titulo', 'Visão geral')

@section('conteudo')
    <section class="saldo">
        <div class="saldo__topo">
            <div>
                <span>Saldo disponível</span>
                <strong>R$ {{ number_format($saldo, 2, ',', '.') }}</strong>
            </div>
            <button type="button" id="ocultarSaldo" aria-label="Ocultar saldo">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
            </button>
        </div>
        <div class="saldo__numeros">
            <div>
                <span class="saldo__seta saldo__seta--entrada">↗</span>
                <span>Entradas <strong>R$ {{ number_format($entradas, 2, ',', '.') }}</strong></span>
            </div>
            <div>
                <span class="saldo__seta saldo__seta--saida">↘</span>
                <span>Saídas <strong>R$ {{ number_format($saidas, 2, ',', '.') }}</strong></span>
            </div>
        </div>
    </section>

    <div class="visao-grid">
        <section class="recentes">
            <div class="secao-topo">
                <div>
                    <span>Movimentações</span>
                    <small>Últimas atividades</small>
                </div>
                <a href="{{ route('movimentacoes') }}">Ver todas</a>
            </div>

            @forelse ($recentes as $movimentacao)
                <a href="{{ route('movimentacoes.editar', $movimentacao) }}" class="recente">
                    <span class="letra letra--{{ $movimentacao->cor() }}">{{ $movimentacao->letra() }}</span>
                    <span class="recente__texto">
                        <strong>{{ $movimentacao->descricao }}</strong>
                        <small>{{ $movimentacao->categoria }} • {{ $movimentacao->dataCurta() }}</small>
                    </span>
                    <strong @class(['positivo' => $movimentacao->tipo == 'entrada'])>{{ $movimentacao->valorFormatado() }}</strong>
                </a>
            @empty
                <p class="vazio">Nenhuma movimentação ainda.</p>
            @endforelse
        </section>

    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('ocultarSaldo').addEventListener('click', () => {
            document.querySelector('.saldo').classList.toggle('saldo--oculto');
        });
    </script>
@endpush
