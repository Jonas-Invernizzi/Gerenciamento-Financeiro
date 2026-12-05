<div @class(['conta', 'conta--paga' => $conta->paga])>
    <span @class(['letra', 'letra--verde' => $conta->paga, 'letra--vermelho' => $conta->vencida(), 'letra--coral' => ! $conta->paga && ! $conta->vencida()])>{{ mb_strtoupper(mb_substr($conta->descricao, 0, 1)) }}</span>
    <div>
        <strong>{{ $conta->descricao }}</strong>
        <small>
            {{ $conta->vencimento->format('d/m/Y') }}
            <span @class(['situacao', 'situacao--vencida' => $conta->vencida(), 'situacao--paga' => $conta->paga])>{{ $conta->situacao() }}</span>
        </small>
    </div>
    <b>{{ $conta->valorFormatado() }}</b>
    @if (! $conta->paga)
        <form action="{{ route('contas.pagar', $conta) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="conta__pagar">Marcar como paga</button>
        </form>
    @else
        <span></span>
    @endif
    <a href="{{ route('contas.editar', $conta) }}" aria-label="Editar {{ $conta->descricao }}">
        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/></svg>
    </a>
</div>
