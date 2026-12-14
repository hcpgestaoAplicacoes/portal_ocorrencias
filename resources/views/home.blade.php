@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')
    @php
        $funcaoId = Auth::user()->funcao_id;
        $temAcessoGestao = in_array($funcaoId, [1, 3]);
        $temAcessoValidacao = in_array($funcaoId, [1, 2, 3]);
    @endphp

    <div class="hcp-container dashboard-container">
        <div class="dashboard-layout">

            {{-- Menu lateral --}}
            <aside class="hcp-card dashboard-sidebar">
                <div class="dashboard-brand">
                    <div class="dashboard-logo">
                        <img
                            src="{{ asset('imagens/gestaoOLD.png') }}"
                            alt="{{ $unidade[0]->nome }}"
                        >
                    </div>

                    <span class="dashboard-brand-caption">Bem-vindo ao</span>
                    <h2>Portal de Ocorrências</h2>
                    <span class="dashboard-unit">{{ $unidade[0]->nome }}</span>
                </div>

                <nav class="dashboard-nav" aria-label="Menu principal">
                    <span class="dashboard-nav-label">MENU PRINCIPAL</span>

                    @if($funcaoId == 1)
                        <a class="dashboard-nav-link"
                        href="{{ route('home_cadastros') }}">
                            <i class="bi bi-database"></i>
                            <span>Cadastros</span>
                            <i class="bi bi-chevron-right dashboard-nav-arrow"></i>
                        </a>
                    @endif

                    @if($temAcessoValidacao)
                        @if(in_array($funcaoId, [1, 2]))
                            <a class="dashboard-nav-link"
                            href="{{ route('listagemOcorrencias') }}">
                                <i class="bi bi-clipboard-check"></i>
                                <span>Ocorrências - Validação</span>
                                <i class="bi bi-chevron-right dashboard-nav-arrow"></i>
                            </a>

                            <a class="dashboard-nav-link"
                            href="{{ route('listagemOcorrenciasRegistradas') }}">
                                <i class="bi bi-search"></i>
                                <span>Ocorrências - Consulta</span>
                                <i class="bi bi-chevron-right dashboard-nav-arrow"></i>
                            </a>
                        @endif

                        @if(in_array($funcaoId, [1, 3]))
                            <a class="dashboard-nav-link"
                            href="{{ route('listagemOcorrenciasQualidadeValidar') }}">
                                <i class="bi bi-clipboard-check"></i>
                                <span>Ocorrências - Validação</span>
                                <i class="bi bi-chevron-right dashboard-nav-arrow"></i>
                            </a>

                            <a class="dashboard-nav-link"
                            href="{{ route('listagemOcorrenciasQualidade') }}">
                                <i class="bi bi-search"></i>
                                <span>Ocorrências - Consulta</span>
                                <i class="bi bi-chevron-right dashboard-nav-arrow"></i>
                            </a>
                        @endif
                    @endif

                    @if($temAcessoGestao)
                        <a class="dashboard-nav-link"
                        href="{{ route('index_graphics') }}">
                            <i class="bi bi-bar-chart-line"></i>
                            <span>Gráficos e indicadores</span>
                            <i class="bi bi-chevron-right dashboard-nav-arrow"></i>
                        </a>
                    @endif

                    <div class="dashboard-nav-divider"></div>

                    <form action="{{ route('logout') }}" method="POST"
                        class="dashboard-logout-form">
                        @csrf
                        <button type="submit" class="dashboard-nav-link dashboard-logout">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Sair do sistema</span>
                        </button>
                    </form>
                </nav>

                <div class="dashboard-sidebar-footer">
                    <i class="bi bi-shield-check"></i>
                    <span>Portal institucional HCP Gestão</span>
                </div>
            </aside>

            {{-- Conteúdo principal --}}
            <main class="dashboard-main">

                <header class="dashboard-header">
                    <div>
                        <span class="dashboard-eyebrow">PAINEL DE CONTROLE</span>
                        <h1>Olá, {{ Auth::user()->name }}!</h1>
                        <p>Acompanhe as ocorrências e as pendências da sua unidade.</p>
                    </div>

                    @if($temAcessoGestao)
                        <a href="{{ route('configHome') }}"
                        class="dashboard-settings-link"
                        aria-label="Configurações do painel"
                        title="Configurações">
                            <i class="bi bi-gear"></i>
                        </a>
                    @endif
                </header>

                {{-- Mensagens --}}
                @if($errors->any())
                    <div class="dashboard-alert" role="alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <div>
                            <strong>Verifique as informações</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="dashboard-alert dashboard-alert-success" role="status">
                        <i class="bi bi-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($temAcessoGestao)
                    {{-- Indicadores --}}
                    <section class="dashboard-stats">
                        <article class="dashboard-stat-card">
                            <div class="dashboard-stat-icon dashboard-stat-icon-danger">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div>
                                <span class="dashboard-stat-label">Fora do prazo</span>
                                <strong class="dashboard-stat-value">
                                    {{ $ocorrenciasAnalise->count() + $ocorrenciasMensal->count() }}
                                </strong>
                                <span class="dashboard-stat-description">
                                    Pendências nos dois acompanhamentos
                                </span>
                            </div>
                        </article>

                        <article class="dashboard-stat-card">
                            <div class="dashboard-stat-icon dashboard-stat-icon-warning">
                                <i class="bi bi-clipboard-data"></i>
                            </div>
                            <div>
                                <span class="dashboard-stat-label">Análise de fatores</span>
                                <strong class="dashboard-stat-value">
                                    {{ $ocorrenciasAnalise->count() }}
                                </strong>
                                <span class="dashboard-stat-description">
                                    Ocorrências aguardando análise
                                </span>
                            </div>
                        </article>

                        <article class="dashboard-stat-card">
                            <div class="dashboard-stat-icon dashboard-stat-icon-primary">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div>
                                <span class="dashboard-stat-label">Acompanhamento mensal</span>
                                <strong class="dashboard-stat-value">
                                    {{ $ocorrenciasMensal->count() }}
                                </strong>
                                <span class="dashboard-stat-description">
                                    Ocorrências fora do prazo
                                </span>
                            </div>
                        </article>
                    </section>

                    {{-- Ocorrências em análise --}}
                    <section class="hcp-card dashboard-table-card">
                        <div class="dashboard-section-header">
                            <div class="dashboard-section-title">
                                <div class="dashboard-section-icon dashboard-section-icon-danger">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <h2>Análise de fatores contribuintes</h2>
                                    <p>Ocorrências que ultrapassaram o prazo previsto.</p>
                                </div>
                            </div>

                            <span class="dashboard-count dashboard-count-danger">
                                {{ $ocorrenciasAnalise->count() }}
                            </span>
                        </div>

                        @if($ocorrenciasAnalise->count() > 0)
                            <div class="dashboard-table-wrapper">
                                <table class="hcp-table dashboard-table">
                                    <thead>
                                        <tr>
                                            <th>Nº Ocorrência</th>
                                            <th>Data</th>
                                            <th>Gestor</th>
                                            <th>Classificação</th>
                                            <th>Prazo</th>
                                            <th class="dashboard-action-column">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ocorrenciasAnalise as $oco)
                                            <tr>
                                                <td>
                                                    <strong class="dashboard-occurrence-number">
                                                        {{ $oco->numero }}
                                                    </strong>
                                                </td>
                                                <td>
                                                    {{ $oco->data_ocorrencia
                                                        ? date('d/m/Y', strtotime($oco->data_ocorrencia))
                                                        : '—' }}
                                                </td>
                                                <td>
                                                    @php
                                                        $gestorOcorrencia = $gestores->firstWhere('id', $oco->gestor);
                                                    @endphp
                                                    {{ $gestorOcorrencia->nome ?? 'Não informado' }}
                                                </td>
                                                <td>
                                                    <span class="dashboard-classification">
                                                        {{ $oco->descricaoCO }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="dashboard-deadline">
                                                        <i class="bi bi-calendar-x"></i>
                                                        {{ $oco->prazo
                                                            ? date('d/m/Y', strtotime($oco->prazo))
                                                            : '—' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('tela_finaliza_acompanhamento', $oco->id) }}"
                                                    class="dashboard-action-button">
                                                        Analisar
                                                        <i class="bi bi-arrow-up-right"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="dashboard-empty-state">
                                <div class="dashboard-empty-icon">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                                <strong>Nenhuma pendência nesta etapa</strong>
                                <p>Não há ocorrências fora do prazo para análise de fatores contribuintes.</p>
                            </div>
                        @endif
                    </section>

                    {{-- Acompanhamento mensal --}}
                    <section class="hcp-card dashboard-table-card">
                        <div class="dashboard-section-header">
                            <div class="dashboard-section-title">
                                <div class="dashboard-section-icon dashboard-section-icon-warning">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <div>
                                    <h2>Acompanhamento mensal</h2>
                                    <p>Ocorrências com acompanhamento mensal fora do prazo.</p>
                                </div>
                            </div>

                            <span class="dashboard-count dashboard-count-warning">
                                {{ $ocorrenciasMensal->count() }}
                            </span>
                        </div>

                        @if($ocorrenciasMensal->count() > 0)
                            <div class="dashboard-table-wrapper">
                                <table class="hcp-table dashboard-table">
                                    <thead>
                                        <tr>
                                            <th>Nº Ocorrência</th>
                                            <th>Data</th>
                                            <th>Gestor</th>
                                            <th>Classificação</th>
                                            <th>Prazo</th>
                                            <th class="dashboard-action-column">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ocorrenciasMensal as $oco2)
                                            <tr>
                                                <td>
                                                    <strong class="dashboard-occurrence-number">
                                                        {{ $oco2->numero }}
                                                    </strong>
                                                </td>
                                                <td>
                                                    {{ $oco2->data_ocorrencia
                                                        ? date('d/m/Y', strtotime($oco2->data_ocorrencia))
                                                        : '—' }}
                                                </td>
                                                <td>
                                                    @php
                                                        $gestorOcorrencia = $gestores->firstWhere('id', $oco2->gestor);
                                                    @endphp
                                                    {{ $gestorOcorrencia->nome ?? 'Não informado' }}
                                                </td>
                                                <td>
                                                    <span class="dashboard-classification">
                                                        {{ $oco2->descricaoCO }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="dashboard-deadline">
                                                        <i class="bi bi-calendar-x"></i>
                                                        {{ $oco2->prazo
                                                            ? date('d/m/Y', strtotime($oco2->prazo))
                                                            : '—' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('tela_finaliza_acompanhamento', $oco2->id) }}"
                                                    class="dashboard-action-button">
                                                        Analisar
                                                        <i class="bi bi-arrow-up-right"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="dashboard-empty-state">
                                <div class="dashboard-empty-icon">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                                <strong>Nenhuma pendência mensal</strong>
                                <p>Não há ocorrências de acompanhamento mensal fora do prazo.</p>
                            </div>
                        @endif
                    </section>

                    {{-- Ocorrências Repetidas --}}
                    <section class="hcp-card dashboard-table-card">
                        <div class="dashboard-section-header">
                            <div class="dashboard-section-title">
                                <div class="dashboard-section-icon dashboard-section-icon-warning">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <div>
                                    <h2>Ocorrências Repetidas</h2>
                                    <p>Ocorrências que foram cadastradas repetidamente.</p>
                                </div>
                            </div>

                            <span class="dashboard-count dashboard-count-warning">
                                {{ $ocorrenciasMensal->count() }}
                            </span>
                        </div>

                        @if($qtd > 0 && (Auth::user()->funcao_id == 1 || Auth::user()->funcao_id == 3))
                            <div class="dashboard-table-wrapper">
                                <table class="hcp-table dashboard-table">
                                    <thead>
                                        <tr>
                                            <th>Data do Relato</th>
                                            <th>Data da Ocorrência</th>
                                            <th><center>Validar</center></th>
                                            <th>Ocorrências</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($repetidas as $rep)
                                        <tr>
                                            <td><center>{{ date('d/m/Y', strtotime($rep->data_relato)) }}</center></td>
                                            <td><center>{{ date('d/m/Y', strtotime($rep->data_ocorrencia)) }}</center></td>
                                            <td>
                                                <form action="{{ route('tela_finalizar_ocorrencia_rep') }}" method="GET" style="display: inline;">
                                                    @csrf
                                                    <input type="hidden" name="id_ocorrencias" value="{{ $rep->id_ocorrencias }}">
                                                    <button type="submit" class="hcp-btn-sm hcp-btn-primary hcp-btn-sm" style="border: none; cursor: pointer;">
                                                        <i class="bi bi-check"></i> Validar
                                                    </button>
                                                </form>
                                            </td>
                                            <td>{{ $rep->ids_ocorrencias }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="dashboard-empty-state">
                                <div class="dashboard-empty-icon">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                                <strong>Nenhuma pendência mensal</strong>
                                <p>Não há ocorrências de acompanhamento mensal fora do prazo.</p>
                            </div>
                        @endif
                    </section>


                @else
                    {{-- Boas-vindas para os demais perfis --}}
                    <section class="hcp-card dashboard-welcome-card">
                        <div class="dashboard-welcome-illustration">
                            <i class="bi bi-clipboard2-check"></i>
                        </div>
                        <span class="dashboard-eyebrow">PORTAL HCP</span>
                        <h2>Bem-vindo ao Portal de Ocorrências</h2>
                        <p>
                            Utilize o menu lateral para acessar as funcionalidades
                            disponíveis para o seu perfil.
                        </p>
                    </section>
                @endif

            </main>
        </div>
    </div>
@endsection