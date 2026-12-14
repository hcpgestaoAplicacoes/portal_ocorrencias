@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cadastro-home.css') }}">
@endpush

@section('content')
<div class="hcp-container cadastro-home-container">

    {{-- Cabeçalho --}}
    <header class="cadastro-home-header">
        <div>
            <span class="cadastro-home-eyebrow">ADMINISTRAÇÃO DO SISTEMA</span>
            <h1>Central de Cadastros</h1>
            <p>
                Gerencie os registros e as configurações do Portal de Ocorrências.
                Selecione uma opção para continuar.
            </p>
            <a href="{{ route('home') }}" class="hcp-btn hcp-btn-outline cadastro-home-back">
                <i class="bi bi-arrow-left"></i>
                Voltar para a home
            </a>
        </div>

        <div class="cadastro-home-header-icon">
            <i class="bi bi-grid-1x2"></i>
        </div>
    </header>

    {{-- Mensagens de validação --}}
    @if ($errors->any())
        <div class="cadastro-home-alert" role="alert">
            <i class="bi bi-exclamation-triangle"></i>
            <div>
                <strong>Não foi possível concluir a operação.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Cadastros principais --}}
    <section class="cadastro-home-section">
        <div class="cadastro-home-section-header">
            <div>
                <h2>Cadastros operacionais</h2>
                <p>Gerencie as classificações, ocorrências e processos.</p>
            </div>
            <span class="cadastro-home-section-count">10 opções</span>
        </div>

        <div class="cadastro-home-grid">
            <a href="{{ route('tela_classificacao_dano_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-blue">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Classificação do Dano</h3>
                    <p>Gerencie as classificações relacionadas aos danos registrados.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_classificacao_ocorrencia_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-purple">
                    <i class="bi bi-tags"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Classificação de Ocorrência</h3>
                    <p>Administre as categorias utilizadas na classificação das ocorrências.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_notificacao_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-teal">
                    <i class="bi bi-bell"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Notificações</h3>
                    <p>Acesse o cadastro de notificações do sistema.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_ocorrencia_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-red">
                    <i class="bi bi-clipboard2-pulse"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Ocorrências</h3>
                    <p>Gerencie os registros e as configurações de ocorrências.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_origem_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-orange">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Origem</h3>
                    <p>Gerencie as origens associadas aos registros.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_processo_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-blue">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Processos</h3>
                    <p>Administre os processos utilizados no portal.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_tipo_incidente_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-purple">
                    <i class="bi bi-exclamation-diamond"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Tipos de Incidente</h3>
                    <p>Configure os tipos de incidentes disponíveis.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_processo_tipo_incidente_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-teal">
                    <i class="bi bi-diagram-2"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Processos de Incidente</h3>
                    <p>Gerencie os vínculos entre processos e incidentes.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_problema_tipo_incidente_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-orange">
                    <i class="bi bi-tools"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Problemas de Incidente</h3>
                    <p>Administre os problemas associados aos incidentes.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('tela_classificacao_ocorrencia_vincular') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-blue">
                    <i class="bi bi-link-45deg"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Vincular Classificações</h3>
                    <p>Associe classificações de ocorrências conforme as regras do sistema.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>
        </div>
    </section>

    {{-- Administração de acessos --}}
    <section class="cadastro-home-section">
        <div class="cadastro-home-section-header">
            <div>
                <h2>Administração de acessos</h2>
                <p>Gerencie os usuários e os funcionários cadastrados.</p>
            </div>
        </div>

        <div class="cadastro-home-grid cadastro-home-grid-secondary">
            <a href="{{ route('tela_usuarios_cadastro') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-blue">
                    <i class="bi bi-people"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Usuários</h3>
                    <p>Acesse o cadastro de usuários do portal.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            <a href="{{ route('cadastroFuncionarios') }}"
               class="cadastro-home-card">
                <div class="cadastro-home-card-icon icon-teal">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Funcionários</h3>
                    <p>Gerencie os registros de funcionários.</p>
                </div>
                <i class="bi bi-arrow-up-right cadastro-home-card-arrow"></i>
            </a>

            {{-- A rota de Permissões não foi informada no código original. --}}
            <div class="cadastro-home-card cadastro-home-card-disabled"
                 aria-disabled="true">
                <div class="cadastro-home-card-icon icon-gray">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div class="cadastro-home-card-content">
                    <h3>Permissões</h3>
                    <p>Configure este acesso quando a rota estiver definida.</p>
                </div>
                <span class="cadastro-home-coming-soon">Indisponível</span>
            </div>
        </div>
    </section>

</div>
@endsection
