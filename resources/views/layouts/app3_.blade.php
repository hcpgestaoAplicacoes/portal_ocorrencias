<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Ocorrências - Qualidade - HCPGESTÃO</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/design-system-hcp.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div id="app">
        <nav class="hcp-navbar">
            <a class="hcp-navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('imagens/gestao2.png') }}" alt="HCP Gestão">
                <span>Portal de Ocorrências</span>
            </a>
            <ul class="hcp-navbar-nav">
                @guest
                @else
                    <li class="nav-item dropdown" style="list-style: none;">
                        <a class="hcp-nav-link" href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();">
                            <b>{{ Auth::user()->name }}</b>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
        </nav>

        <main class="hcp-container" style="padding-top: 2rem; padding-bottom: 3rem;">
            @yield('content')
        </main>
    </div>
</body>
</html>