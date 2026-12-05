@extends('layouts.app')

@section('titulo', $conta->exists ? 'Editar conta' : 'Nova conta')

@section('conteudo')
    <div class="modulo-topo">
        <div>
            <span class="eyebrow">Seus compromissos</span>
            <h1>{{ $conta->exists ? 'Editar conta' : 'Nova conta' }}</h1>
            <small>Informe o que precisa pagar e até quando.</small>
        </div>
        <a href="{{ route('contas') }}" class="voltar">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h10"/></svg>
            Voltar
        </a>
    </div>

    <div class="config">
        <h2>Dados da conta</h2>

        <form action="{{ $conta->exists ? route('contas.atualizar', $conta) : route('contas.salvar') }}" method="POST" novalidate>
            @csrf
            @if ($conta->exists)
                @method('PUT')
            @endif
            <div class="config__campos">
                <label>
                    <span>Conta</span>
                    <input type="text" name="descricao" value="{{ old('descricao', $conta->descricao) }}" placeholder="Ex.: Aluguel, luz, internet" required
                        @error('descricao') aria-invalid="true" @enderror>
                    @error('descricao') <em class="erro">{{ $message }}</em> @enderror
                </label>
                <label>
                    <span>Valor (R$)</span>
                    <input type="number" name="valor" value="{{ old('valor', $conta->valor) }}" step="0.01" min="0.01" placeholder="0,00" inputmode="decimal" required
                        @error('valor') aria-invalid="true" @enderror>
                    @error('valor') <em class="erro">{{ $message }}</em> @enderror
                </label>
                <label>
                    <span>Vencimento</span>
                    <input type="text" name="vencimento" value="{{ old('vencimento', $conta->vencimento?->format('d/m/Y')) }}" class="campo-data" placeholder="dd/mm/aaaa" maxlength="10" inputmode="numeric" required
                        @error('vencimento') aria-invalid="true" @enderror>
                    @error('vencimento') <em class="erro">{{ $message }}</em> @enderror
                </label>
            </div>
            <button type="submit" class="config__salvar">{{ $conta->exists ? 'Salvar alterações' : 'Adicionar conta' }}</button>
        </form>

        @if ($conta->exists)
            <div class="config__divisoria"></div>

            <form action="{{ route('contas.excluir', $conta) }}" method="POST" onsubmit="return confirm('Excluir esta conta?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="botao-excluir">Excluir conta</button>
            </form>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        // coloca as barras sozinho: 26122026 vira 26/12/2026
        document.querySelectorAll('.campo-data').forEach((campo) => {
            campo.addEventListener('input', () => {
                let numeros = campo.value.replace(/\D/g, '').slice(0, 8);
                if (numeros.length > 4) {
                    numeros = numeros.slice(0, 2) + '/' + numeros.slice(2, 4) + '/' + numeros.slice(4);
                } else if (numeros.length > 2) {
                    numeros = numeros.slice(0, 2) + '/' + numeros.slice(2);
                }
                campo.value = numeros;
            });
        });
    </script>
@endpush
