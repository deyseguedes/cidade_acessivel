<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cidade Acessível | @yield('title', 'Dashboard')</title>

    {{-- Estrutura para Acessibilidade --}}
    <meta name="description" content="Plataforma de cadastro e visualização de pontos de acessibilidade.">

    {{-- 🛑 LINK PARA O SEU CSS (ou use um CDN do Bootstrap) --}}
    {{-- Exemplo usando CSS simples para alto contraste --}}
    <style>
        :root {
            --color-primary: #0056b3; /* Azul escuro */
            --color-secondary: #007bff; /* Azul claro (para botões) */
            --color-background: #f4f4f4; /* Fundo claro */
            --color-text-light: #fff; /* Texto em fundo escuro */
            --color-text-dark: #212529; /* Texto principal (Alto Contraste) */
            --color-focus: #ffc107; /* Amarelo brilhante para foco/skip links */
        }
        body {
            font-family: Arial, sans-serif;
            background-color: var(--color-background);
            color: var(--color-text-dark);
            line-height: 1.6;
        }
        /* Garantindo Alto Contraste */
        .card, .form-container {
            background-color: var(--color-text-light);
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
        }
        /* Foco no Teclado (crucial para navegação assistiva) */
        a:focus, button:focus, input:focus, select:focus, textarea:focus {
            outline: 3px solid var(--color-focus);
            outline-offset: 2px;
        }
        .main-button {
            background-color: var(--color-secondary);
            color: var(--color-text-light);
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            border-radius: 4px;
        }
        .main-button:hover {
            background-color: var(--color-primary);
        }
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--color-focus);
            color: var(--color-text-dark);
            padding: 8px;
            z-index: 1000;
        }
        .skip-link:focus {
            top: 0;
        }
    </style>
</head>
<body>

    {{-- 1. SKIP LINK (Link para Pular a Navegação - Acessibilidade por teclado) --}}
    <a href="#main-content" class="skip-link">Pular para o conteúdo principal</a>

    {{-- 2. CABEÇALHO SEMÂNTICO (header) --}}
    <header style="background-color: var(--color-primary); color: var(--color-text-light); padding: 20px;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <a href="/" style="color: var(--color-text-light); text-decoration: none;">
                <h1 style="margin: 0;" role="banner">Cidade Acessível</h1>
            </a>
            <nav role="navigation">
                <ul style="list-style: none; padding: 0; margin: 10px 0 0; display: flex; gap: 15px;">
                    <li><a class="main-button" href="{{ route('locations.index') }}">Locais Cadastrados</a></li>
                    <li><a class="main-button" href="{{ route('locations.create') }}">Novo Cadastro</a></li>
                    {{-- 🛑 Use rotas nomeadas aqui --}}
                </ul>
            </nav>
        </div>
    </header>

    {{-- 3. CONTEÚDO PRINCIPAL SEMÂNTICO --}}
    <main id="main-content" style="max-width: 1200px; margin: 20px auto; padding: 0 15px;">
        @if (session('success'))
            {{-- Feedback de Sucesso (com role="alert" para leitores de tela) --}}
            <div role="alert" style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- 4. RODAPÉ SEMÂNTICO (footer) --}}
    <footer style="padding: 20px; text-align: center; border-top: 1px solid #ccc; margin-top: 40px;">
        <p>&copy; {{ date('Y') }} Cidade Acessível. Todos os direitos reservados.</p>
        <p><small>Compromisso com a Acessibilidade WCAG AA.</small></p>
    </footer>

    {{-- Você pode adicionar seu JS global aqui --}}
    @yield('scripts')

</body>
</html>
