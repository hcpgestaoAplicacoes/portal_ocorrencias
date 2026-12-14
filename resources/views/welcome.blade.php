
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Portal de Ocorrências - Qualidade - HCP</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/design-system-hcp.css') }}" rel="stylesheet">
    <link href="{{ asset('css/portal-ocorrencias.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
</head>

<body class="occurrence-page">

    {{-- Cabeçalho institucional --}}
    <header class="occurrence-header">
        <div class="occurrence-header-inner">

            <a class="occurrence-brand" href="{{ url('/') }}">
                <img
                    src="{{ asset('imagens/gestaoOLD.png') }}"
                    alt="Logo HCP"
                    class="occurrence-brand-logo">

                <span class="occurrence-brand-divider"></span>

                <span class="occurrence-brand-title">
                    Portal de Notificação
                    <small>de Ocorrências</small>
                </span>
            </a>

            <div class="occurrence-header-label">
                <a href="{{ route('login') }}" class="hcp-btn hcp-btn-primary" style="min-width: 180px;">
                        <i class="bi bi-person"></i> Login (Gestor)
                    </a>
            </div>

        </div>
    </header>

    <main class="occurrence-main">

        {{-- Mensagens de validação --}}
        @if ($errors->any())
            <div class="occurrence-alert" role="alert">
                <div class="occurrence-alert-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>

                <div>
                    <strong>Não foi possível continuar.</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Opções de registro --}}
        <section class="occurrence-options">

            <div class="occurrence-section-heading">
                <div>
                    <span class="occurrence-eyebrow">REGISTRO</span>
                    <h2>Como deseja registrar?</h2>
                    <p>Selecione uma das opções para prosseguir.</p>
                </div>
            </div>

            <div class="occurrence-options-grid">

                {{-- Ocorrência identificada --}}
                <article class="occurrence-option-card occurrence-card-identified">

                    <div class="occurrence-card-top">
                        <div class="occurrence-card-icon">
                            <i class="bi bi-person-vcard"></i>
                        </div>

                        <span class="occurrence-card-tag">
                            Identificação
                        </span>
                    </div>

                    <h3>Notificação identificada</h3>

                    <p class="occurrence-card-description">
                        Informe seus dados para registrar a ocorrência
                        de forma identificada.
                    </p>

                    <ul class="occurrence-benefits">
                        <li>
                            <i class="bi bi-check-circle"></i>
                            Registro com identificação
                        </li>
                        <li>
                            <i class="bi bi-check-circle"></i>
                            Preenchimento dos dados do notificante
                        </li>
                    </ul>

                    <a
                        href="{{ route('identificacaoOcorrencia') }}"
                        class="occurrence-action occurrence-action-primary"
                    >
                        <span>Registrar ocorrência</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </article>

                {{-- Ocorrência anônima --}}
                <article class="occurrence-option-card occurrence-card-anonymous">

                    <div class="occurrence-card-top">
                        <div class="occurrence-card-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>

                        <span class="occurrence-card-tag">
                            Anonimato
                        </span>
                    </div>

                    <h3>Notificação anônima</h3>

                    <p class="occurrence-card-description">
                        Registre uma ocorrência sem informar sua identidade,
                        conforme as regras do processo de notificação.
                    </p>

                    <ul class="occurrence-benefits">
                        <li>
                            <i class="bi bi-check-circle"></i>
                            Sem identificação pessoal no registro
                        </li>
                        <li>
                            <i class="bi bi-check-circle"></i>
                            Foco na descrição da ocorrência
                        </li>
                    </ul>

                    <a
                        href="{{ route('selecionarUnidade', 1) }}"
                        class="occurrence-action occurrence-action-secondary"
                    >
                        <span>Prosseguir anonimamente</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </article>

            </div>

        </section>

        {{-- Acompanhamento de ocorrência --}}
        <section class="occurrence-tracking">

            <div class="occurrence-tracking-icon">
                <i class="bi bi-search"></i>
            </div>

            <div class="occurrence-tracking-content">
                <span class="occurrence-eyebrow">ACOMPANHAMENTO</span>

                <h2>Já registrou uma ocorrência?</h2>

                <p>
                    Acesse a área de acompanhamento para consultar
                    o andamento da sua notificação.
                </p>
            </div>

            <a
                href="{{ route('acompanharOcorrencia') }}"
                class="occurrence-tracking-action"
            >
                Acompanhar notificação
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </section>

        {{-- Rodapé --}}
        <footer class="occurrence-footer">
            <div class="occurrence-footer-brand">
                <i class="bi bi-heart-pulse"></i>
                <span>HCP Gestão</span>
            </div>

            <p>
                Sua colaboração faz a diferença na qualidade dos nossos serviços.
            </p>

            <span class="occurrence-footer-copy">
                Portal de Notificação de Ocorrências
            </span>
        </footer>

    </main>

</body>
</html>