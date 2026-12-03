<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar | Norte</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/login.css')
</head>
<body>
<main class="login">
        <section class="brand">
        <span class="brand__ring brand__ring--top" aria-hidden="true"></span>
        <span class="brand__ring brand__ring--bottom" aria-hidden="true"></span>

        <a href="#" class="logo" aria-label="Norte">
            <span class="logo__mark">N</span>
            <span class="logo__name">norte</span>
        </a>

        <div class="brand__content">
            <p class="eyebrow eyebrow--light">Seu dinheiro, na direção certa</p>
            <h1 class="brand__title">Clareza hoje.<br>Liberdade amanhã.</h1>
            <p class="brand__text">
                Organize sua vida financeira sem planilhas complicadas e tome decisões melhores todos os dias.
            </p>

        </div>

        <p class="brand__footer">Simples. Seguro. Feito para você.</p>
    </section>

        <section class="form-side">
        <div class="form-box">
            <p class="eyebrow">Boas-vindas de volta</p>
            <h2 class="form-box__title">Entre na sua conta</h2>
            <p class="form-box__subtitle">Continue construindo uma vida financeira mais leve.</p>

            @if (session('status'))
                <div class="alert alert--success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert--danger" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('usuario.login') }}" method="POST" class="form">
                @csrf
                <div class="field">
                    <label for="email" class="field__label">E-mail</label>
                    <div class="input">
                        <svg class="input__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="voce@email.com" autocomplete="email" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password" class="field__label">Senha</label>
                    <div class="input">
                        <svg class="input__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                        <input type="password" id="password" name="senha" placeholder="Sua senha" autocomplete="current-password" required>
                        <button type="button" class="input__toggle" id="togglePassword" aria-label="Mostrar senha">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn--primary">
                    Entrar
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <p class="signup">Ainda não tem uma conta? <a href="{{ route('register') }}" class="link">Criar conta</a></p>
        </div>
    </section>
</main>

<script>
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', show ? 'Ocultar senha' : 'Mostrar senha');
    });
</script>
</body>
</html>
