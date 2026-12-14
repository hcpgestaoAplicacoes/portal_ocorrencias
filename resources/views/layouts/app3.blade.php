
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Portal de Ocorrências - Qualidade - HCP</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/design-system-hcp.css') }}" rel="stylesheet">
    <link href="{{ asset('css/portal-ocorrencias-layout.css') }}" rel="stylesheet">
    <link href="{{ asset('css/acompanhar-ocorrencia.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/identificacao-ocorrencia.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/alterar-senha.css') }}">
    <link rel="stylesheet" href="{{ asset('css/email-reset.css') }}">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">

    @stack('styles')
    @if(request()->routeIs('listagemOcorrenciasQualidadeValidar', 'validar_ocorrencia', 'listagemOcorrencias'))
        <link rel="stylesheet" href="{{ asset('css/notificacoes-validacao.css') }}?v={{ filemtime(public_path('css/notificacoes-validacao.css')) }}">
    @endif
</head>

<body class="hcp-occurrences-app">

    <div id="app">

        {{-- Cabeçalho institucional --}}
        <header class="hcp-navbar occurrences-navbar">

            <div class="occurrences-navbar-inner">

                <a class="hcp-navbar-brand occurrences-brand" href="{{ url('/') }}">

                    <img
                        src="{{ asset('imagens/gestao2.png') }}"
                        alt="HCP - Gestão Hospitalar"
                    >

                    <span class="occurrences-brand-divider"></span>

                    <span class="occurrences-brand-text">
                        Portal de Ocorrências
                        <small>Qualidade e Segurança</small>
                    </span>

                </a>

                <nav class="occurrences-user-nav" aria-label="Navegação do usuário">
                    @if(Auth::check())
                        @if(request()->routeIs('listagemOcorrenciasQualidadeValidar', 'validar_ocorrencia', 'listagemOcorrencias'))
                            @include('fluxo_qualidade.qualidade.partials.notificacoes_validacao')
                        @endif
                        <a
                            href="{{ route('logout') }}"
                            class="hcp-btn hcp-btn-outline"
                            onclick="event.preventDefault();
                                    try {
                                        const soundPreferenceKey = 'validation-notifications-{{ Auth::id() }}-{{ Auth::user()->unidade_id }}-sound-enabled';
                                        const soundPreference = localStorage.getItem(soundPreferenceKey);
                                        localStorage.clear();
                                        if (soundPreference !== null) localStorage.setItem(soundPreferenceKey, soundPreference);
                                    } catch (_) {}
                                    document.getElementById('logout-form').submit();"
                        >
                            <i class="bi bi-box-arrow-right"></i>
                            Sair
                        </a>

                        <form
                            id="logout-form"
                            action="{{ route('logout') }}"
                            method="POST"
                            style="display: none;"
                        >
                            @csrf
                        </form>
                    @else
                        <div class="occurrence-header-label">
                            <i class="bi bi-shield-check"></i>
                            <span>Qualidade e Segurança</span>
                        </div>
                    @endif
                </nav>

            </div>

        </header>

        {{-- Conteúdo das páginas --}}
        <main class="hcp-container occurrences-main" id="main-content">

            @yield('content')

        </main>

        {{-- Rodapé institucional --}}
        <footer class="occurrences-footer">

            <div class="occurrences-footer-inner">

                <span class="occurrences-footer-brand">
                    <i class="bi bi-heart-pulse"></i>
                    HCP
                </span>

                <span class="occurrences-footer-text">
                    Portal de Notificação de Ocorrências
                </span>

                <span class="occurrences-footer-caption">
                    Qualidade e melhoria contínua
                </span>

            </div>

        </footer>

    </div>

    @stack('scripts')
    @if(Auth::check() && request()->routeIs('listagemOcorrenciasQualidadeValidar', 'validar_ocorrencia', 'listagemOcorrencias'))
        <script src="{{ asset('js/notificacoes-validacao.js') }}?v={{ filemtime(public_path('js/notificacoes-validacao.js')) }}" defer></script>
    @endif

</body>
</html>
