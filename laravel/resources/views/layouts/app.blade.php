@php
    $usuario = auth()->user();
    $hoje = \Illuminate\Support\Str::ucfirst(now('America/Sao_Paulo')->locale('pt_BR')->translatedFormat('l, j \d\e F'));
    $menu = [
        ['rota' => 'visao-geral', 'nome' => 'Visão geral', 'curto' => 'Início', 'icone' => 'inicio'],
        ['rota' => 'movimentacoes', 'nome' => 'Movimentações', 'curto' => 'Movimentos', 'icone' => 'movimentos'],
        ['rota' => 'planejamento', 'nome' => 'Planejamento', 'curto' => 'Planejar', 'icone' => 'planejar'],
        ['rota' => 'perfil', 'nome' => 'Meu perfil', 'curto' => 'Perfil', 'icone' => 'perfil'],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | Norte</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    @vite('resources/css/painel.css')
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a href="{{ route('principal') }}" class="logo logo--light" aria-label="Norte">
            <span class="logo__mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M8 24V8l16 16V8"/></svg></span>
            <span class="logo__name">norte</span>
        </a>

        <nav class="sidebar__nav" aria-label="Menu">
            @foreach ($menu as $item)
                <a href="{{ $item['rota'] ? route($item['rota']) : '#' }}" @class(['ativo' => $item['rota'] && request()->routeIs($item['rota'], $item['rota'] . '.*')])
                    @if ($item['rota'] && request()->routeIs($item['rota'], $item['rota'] . '.*')) aria-current="page" @endif>
                    @include('layouts.icone', ['nome' => $item['icone']])
                    {{ $item['nome'] }}
                </a>
            @endforeach
        </nav>

        <form action="{{ route('usuario.logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar__sair">Sair da conta</button>
        </form>
    </aside>

    <div class="app__main">
        <header class="topbar">
            <div>
                <small>{{ $hoje }}</small>
                <p>Olá, {{ $usuario->primeiroNome() }}</p>
            </div>
            <div class="topbar__acoes">
                <a href="{{ route('perfil') }}" class="avatar-btn">
                    <span>{{ $usuario->iniciais() }}</span>
                    <div>
                        <strong>{{ $usuario->nome }}</strong>
                        <small>Conta pessoal</small>
                    </div>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </a>
            </div>
        </header>

        <main class="conteudo">
            <div class="mobile-topo">
                <a href="{{ route('principal') }}" class="logo" aria-label="Norte">
                    <span class="logo__mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M8 24V8l16 16V8"/></svg></span>
                    <span class="logo__name">norte</span>
                </a>
            </div>
            <div class="mobile-saudacao">
                <small>{{ $hoje }}</small>
                <p>Olá, {{ $usuario->primeiroNome() }}</p>
            </div>

            @yield('conteudo')
        </main>
    </div>

    <nav class="bottom-nav" aria-label="Menu">
        @foreach ($menu as $item)
            <a href="{{ $item['rota'] ? route($item['rota']) : '#' }}" @class(['ativo' => $item['rota'] && request()->routeIs($item['rota'], $item['rota'] . '.*')])>
                @include('layouts.icone', ['nome' => $item['icone']])
                <span>{{ $item['curto'] }}</span>
            </a>
        @endforeach
    </nav>
</div>
@stack('scripts')
</body>
</html>
