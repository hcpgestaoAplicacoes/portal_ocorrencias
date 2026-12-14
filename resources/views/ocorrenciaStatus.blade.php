@extends('layouts.app3')

@section('content')

<div class="occurrence-tracking-page">

    {{-- Cabeçalho da página --}}
    <div class="occurrence-page-heading">
        <div class="occurrence-page-heading-content">
            <span class="occurrence-eyebrow">
                QUALIDADE E SEGURANÇA
            </span>

            <h1>
                <i class="bi bi-search"></i>
                Acompanhar ocorrência
            </h1>

            <p>
                Consulte o andamento e as informações da sua notificação
                utilizando o código de referência.
            </p>
        </div>

        <a href="{{ url('/') }}"
           class="hcp-btn hcp-btn-outline occurrence-back-button">
            <i class="bi bi-arrow-left"></i>
            Voltar ao início
        </a>
    </div>

    {{-- Pesquisa da ocorrência --}}
    <section class="hcp-card occurrence-search-card">

        <div class="hcp-card-header occurrence-card-heading">
            <div class="occurrence-card-heading-icon">
                <i class="bi bi-upc-scan"></i>
            </div>

            <div>
                <h2>Consultar notificação</h2>
                <p>Informe o código recebido ao registrar a ocorrência.</p>
            </div>
        </div>

        <div class="hcp-card-body occurrence-search-body">

            @if ($errors->any())
                <div class="hcp-alert hcp-alert-error occurrence-validation-alert"
                     role="alert">
                    <i class="bi bi-exclamation-triangle"></i>

                    <div>
                        <strong>Não foi possível realizar a consulta.</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('acompanharOcorrenciaPesquisa') }}"
                  method="POST">

                @csrf

                <div class="occurrence-search-field">
                    <label for="code_reference" class="hcp-form-label">
                        Número da ocorrência
                        <span class="occurrence-required">*</span>
                    </label>

                    <div class="occurrence-search-input-group">

                        <div class="occurrence-input-wrapper">
                            <i class="bi bi-hash"></i>

                            <input
                                type="text"
                                name="code_reference"
                                id="code_reference"
                                class="hcp-form-control occurrence-code-input"
                                placeholder="Ex.: HCP123/2026"
                                value="{{ old('code_reference') }}"
                                autocomplete="off"
                                required
                                aria-describedby="occurrence-code-help"
                            >
                        </div>

                        <button type="submit"
                                class="hcp-btn hcp-btn-primary occurrence-search-button">
                            <i class="bi bi-search"></i>
                            Pesquisar
                        </button>

                    </div>

                    <small id="occurrence-code-help"
                           class="occurrence-field-help">
                        <i class="bi bi-info-circle"></i>
                        Digite o código exatamente como foi informado.
                    </small>
                </div>

            </form>

        </div>
    </section>

    {{-- Resultado da pesquisa --}}
    @if ($ocorrencia && count($ocorrencia) > 0)

        @php
            $item = $ocorrencia[0];

            $statusOcorrencia = [
                0 => [
                    'texto' => 'Não iniciada',
                    'classe' => 'occurrence-status-pending',
                    'icone' => 'bi-clock'
                ],
                1 => [
                    'texto' => 'Encerrada',
                    'classe' => 'occurrence-status-completed',
                    'icone' => 'bi-check-circle'
                ],
                2 => [
                    'texto' => 'Em andamento',
                    'classe' => 'occurrence-status-progress',
                    'icone' => 'bi-arrow-repeat'
                ],
                3 => [
                    'texto' => 'Atrasada',
                    'classe' => 'occurrence-status-delayed',
                    'icone' => 'bi-exclamation-circle'
                ],
                4 => [
                    'texto' => 'Cancelada',
                    'classe' => 'occurrence-status-cancelled',
                    'icone' => 'bi-x-circle'
                ],
            ];

            $status = $statusOcorrencia[$item->status] ?? [
                'texto' => 'Status não informado',
                'classe' => 'occurrence-status-unknown',
                'icone' => 'bi-question-circle'
            ];

            $deliberacoes = [
                1 => 'Acompanhamento Mensal',
                2 => 'Fatores Contribuintes',
                3 => 'Reunião Evento Adverso',
                4 => 'Improcedente',
            ];
        @endphp

        <section class="hcp-card occurrence-result-card">

            <div class="hcp-card-header occurrence-card-heading">
                <div class="occurrence-card-heading-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <div>
                    <h2>Resultado da consulta</h2>
                    <p>Informações referentes à ocorrência localizada.</p>
                </div>

                <span class="occurrence-result-indicator">
                    <i class="bi bi-check-circle"></i>
                    Localizada
                </span>
            </div>

            <div class="hcp-card-body occurrence-result-body">

                {{-- Resumo --}}
                <div class="occurrence-result-summary">

                    <div class="occurrence-summary-icon">
                        <i class="bi bi-clipboard2-check"></i>
                    </div>

                    <div class="occurrence-summary-content">
                        <span>Código da ocorrência</span>

                        <strong>{{ $item->code_reference }}</strong>
                    </div>

                    <div class="occurrence-status {{ $status['classe'] }}">
                        <i class="bi {{ $status['icone'] }}"></i>
                        {{ $status['texto'] }}
                    </div>

                </div>

                {{-- Informações --}}
                <div class="occurrence-details-grid">

                    <div class="occurrence-detail-item">
                        <span class="occurrence-detail-label">
                            <i class="bi bi-person-badge"></i>
                            Gestor responsável
                        </span>

                        <strong class="occurrence-detail-value">
                            {{ $item->nomeGestor ?: 'Não informado' }}
                        </strong>
                    </div>

                    <div class="occurrence-detail-item">
                        <span class="occurrence-detail-label">
                            <i class="bi bi-diagram-3"></i>
                            Setor responsável
                        </span>

                        <strong class="occurrence-detail-value">
                            @if ($item->fluxo_setor == 1)
                                GESTOR
                            @else
                                QUALIDADE
                            @endif
                        </strong>
                    </div>

                    <div class="occurrence-detail-item occurrence-detail-full">
                        <span class="occurrence-detail-label">
                            <i class="bi bi-card-checklist"></i>
                            Deliberação
                        </span>

                        <strong class="occurrence-detail-value">
                            {{ $deliberacoes[$item->deliberacao] ?? 'Não informada' }}
                        </strong>
                    </div>

                </div>

                {{-- Orientação --}}
                <div class="occurrence-result-note">
                    <i class="bi bi-info-circle"></i>

                    <p>
                        As informações acima correspondem ao estado atual
                        da ocorrência registrado no sistema.
                    </p>
                </div>

            </div>

            <div class="hcp-card-footer occurrence-result-footer">
                <a href="{{ url('/') }}"
                   class="hcp-btn hcp-btn-outline">
                    <i class="bi bi-arrow-left"></i>
                    Voltar ao início
                </a>

                <button type="button"
                        class="hcp-btn hcp-btn-primary"
                        onclick="window.location.reload()">
                    <i class="bi bi-search"></i>
                    Nova consulta
                </button>
            </div>

        </section>

    @elseif (request()->isMethod('post') && !$errors->any())

        <div class="hcp-card occurrence-empty-result">
            <div class="occurrence-empty-icon">
                <i class="bi bi-search"></i>
            </div>

            <h2>Nenhuma ocorrência encontrada</h2>

            <p>
                Não foi possível localizar uma ocorrência com os dados
                informados. Verifique o código e tente novamente.
            </p>

        </div>

    @endif

</div>

@endsection