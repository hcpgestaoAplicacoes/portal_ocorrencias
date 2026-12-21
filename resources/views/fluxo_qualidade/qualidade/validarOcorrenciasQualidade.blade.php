@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ocorrencias-validacao.css') }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/tableFilters.js') }}"></script>
    <script src="{{ asset('js/tableExport.js') }}"></script>
    <script src="{{ asset('js/exportar-tratativas.js') }}?v={{ filemtime(public_path('js/exportar-tratativas.js')) }}"></script>
    <script src="{{ asset('js/validacao-situacao.js') }}?v={{ filemtime(public_path('js/validacao-situacao.js')) }}"></script>
@endpush

@section('content')
<main class="hcp-container ocorrencias-validacao-page">
    <div class="ov-content">
        <header class="ov-page-heading">
            <div class="ov-heading-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>
            <div class="ov-heading-content">
                <span class="ov-eyebrow">QUALIDADE • ENFERMAGEM</span>
                <h1 class="ov-title">Ocorrências para validação</h1>
                <p class="ov-subtitle">Consulte, analise e realize a validação das ocorrências encaminhadas ao setor da Qualidade.</p>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
        @endif

        <section class="ov-workload-summary" aria-label="Resumo das validações">
            <div class="ov-summary-card ov-summary-card-primary ov-summary-card-link" role="button" tabindex="0" data-situacao-atalho="aguardando" title="Filtrar as ocorrências que aguardam validação">
                <span class="ov-summary-icon"><i class="bi bi-clipboard2-check"></i></span>
                <div>
                    <span class="ov-summary-label">Aguardando validação</span>
                    <strong>{{ $ocorrencias->count() }}</strong>
                    <small>registros em análise</small>
                </div>
            </div>

            <div class="ov-summary-card ov-summary-card-warning ov-summary-card-link" role="button" tabindex="0" data-situacao-atalho="acompanhamento" title="Filtrar as ocorrências em acompanhamento">
                <span class="ov-summary-icon"><i class="bi bi-hourglass-split"></i></span>
                <div>
                    <span class="ov-summary-label">Em acompanhamento</span>
                    <strong>{{ $ocorrenciasFinalizar->count() }}</strong>
                    <small>registros com devolutiva</small>
                </div>
            </div>

            <div class="ov-summary-card ov-summary-card-neutral ov-summary-card-link" role="button" tabindex="0" data-situacao-atalho="todas" title="Exibir todas as ocorrências">
                <span class="ov-summary-icon"><i class="bi bi-collection"></i></span>
                <div>
                    <span class="ov-summary-label">Total na lista</span>
                    <strong>{{ $ocorrencias->count() + $ocorrenciasFinalizar->count() }}</strong>
                    <small>ocorrências encontradas</small>
                </div>
            </div>
        </section>

        <section class="ov-toolbar-card" aria-label="Pesquisa e opções da listagem">
            <div class="ov-toolbar-top">
                <a href="{{ route('home') }}" class="btn ov-btn ov-btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    <span>Voltar</span>
                </a>

                <form class="ov-search-form" role="search" method="POST" action="{{ route('listagemOcorrenciasQualValPesq') }}">
                    @csrf
                    <label class="ov-search-field">
                        <i class="bi bi-hash"></i>
                        <input class="form-control" type="search" placeholder="Número da ocorrência" name="numero" value="{{ request('numero') }}" aria-label="Número da ocorrência">
                    </label>

                    <label class="ov-search-field ov-date-field">
                        <i class="bi bi-calendar3"></i>
                        <input class="form-control" type="date" name="data_ocorrencia_pesq" value="{{ request('data') }}" aria-label="Data da ocorrência">
                    </label>

                    <button class="btn ov-btn ov-btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                        <span>Pesquisar</span>
                    </button>

                    @if(request()->filled('numero') || request()->filled('data'))
                        <a href="{{ route('listagemOcorrenciasQualidadeValidar') }}" class="btn ov-btn ov-btn-secondary">
                            Limpar filtros
                        </a>
                    @endif
                </form>
            </div>

            <div class="ov-toolbar-bottom">
                <div class="ov-results-context">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Utilize os filtros para localizar uma ocorrência e personalize
                        as colunas exibidas na tabela.
                    </span>
                </div>

                <div class="ov-toolbar-actions">

                    {{-- Filtro de colunas existente --}}
                    <div class="dropdown ov-columns-dropdown">
                        <button
                            type="button"
                            class="btn ov-btn ov-btn-filter"
                            id="btnFiltrosColunas"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            aria-expanded="false">
                            <i class="bi bi-funnel"></i>
                            <span>Filtrar colunas</span>
                            <i class="bi bi-chevron-down ov-filter-chevron"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end ov-columns-menu" aria-labelledby="btnFiltrosColunas">
                            <li class="dropdown-header">
                                <i class="bi bi-layout-three-columns"></i>
                                Colunas da tabela
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkNumero" checked><span>Número</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkOcorrencia" checked><span>Ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDataOcorrencia"><span>Data da ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDescOcorrencia"><span>Descrição da ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkData" checked><span>Data e prazo</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkValidacao" checked><span>Validação</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkGestor" checked><span>Gestor</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkClassificacaoOcorrencia"><span>Classificação da ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkClassificacaoDano"><span>Classificação do dano</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkSetorNotificante"><span>Setor notificante</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkSetorNotificado"><span>Setor notificado</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDeliberacaoOcorrencia" checked><span>Deliberação da ocorrência</span></label></li>
                        </ul>
                    </div>

                    {{-- Exportação --}}
                    <button
                        type="button"
                        class="btn ov-btn ov-btn-export"
                        data-bs-toggle="modal"
                        data-bs-target="#modalExportacao">

                        <i class="bi bi-file-earmark-spreadsheet"></i>
                        <span>Exportar CSV</span>
                    </button>
                    
                    {{-- Planilha com as tratativas do gestor e as justificativas da qualidade. --}}
                    <form action="{{ route('exportarTratativas') }}" method="POST" class="d-inline" data-exportar-tratativas>
                        @csrf 
                        <button type="submit" class="btn ov-btn ov-btn-export" style="margin-top: 15px;" title="Planilha com as tratativas e as justificativas das ocorrências listadas">
                            <i class="bi bi-table"></i>
                            <span>Exportar tratativas</span>
                        </button>
                    </form>
                </div>
            </div>

        </section>

        <section class="ov-list-card">
            <div class="ov-list-card-header">
                <div class="ov-list-heading">
                    <span class="ov-list-icon"><i class="bi bi-list-check"></i></span>
                    <div>
                        <h2>Registros encaminhados à Qualidade</h2>
                        <p>Ocorrências aguardando análise, validação ou acompanhamento.</p>
                    </div>
                </div>
                <span class="ov-list-tag"><i class="bi bi-shield-check"></i> Qualidade</span>
            </div>

            <div class="dropdown ov-columns-dropdown-menu-end ov-toolbar-actions" data-situacao-filtro>
                <button
                    type="button"
                    class="btn ov-btn ov-btn-filter"
                    id="btnFiltrosColunas"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false">
                    <i class="bi bi-funnel"></i>
                    <span>Filtrar status</span>
                    <i class="bi bi-chevron-down ov-filter-chevron"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end ov-columns-menu-end" aria-labelledby="btnFiltrosColunas">
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <label class="dropdown-item ov-column-option">
                            <button type="button" class="ov-situation-option is-active" data-situacao-opcao="todas" aria-pressed="true">
                                Todas <span class="ov-situation-count">{{ $ocorrencias->count() + $ocorrenciasFinalizar->count() }}</span>
                            </button>
                        </label>
                        <label class="dropdown-item ov-column-option">
                            <button type="button" class="ov-situation-option" data-situacao-opcao="aguardando" aria-pressed="false">
                                Aguardando validação <span class="ov-situation-count">{{ $ocorrencias->count() }}</span>
                            </button>
                        </label>
                        <label class="dropdown-item ov-column-option">
                            <button type="button" class="ov-situation-option" data-situacao-opcao="acompanhamento" aria-pressed="false">
                                Em acompanhamento <span class="ov-situation-count">{{ $ocorrenciasFinalizar->count() }}</span>
                            </button>
                        </label>
                    </li>
                </ul>
            </div>

            <div class="ov-table-scroll">
                <table class="table table-hover align-middle ov-table">
                    <caption class="visually-hidden">Lista de ocorrências encaminhadas à Qualidade para validação.</caption>
                    <thead>
                        <tr>
                            <th id="numero">Número</th>
                            <th id="ocorrencia">Ocorrência</th>
                            <th id="descricaoOcorrencia" style="display:none;">Descrição da ocorrência</th>
                            <th id="data_ocorrencia" style="display:none;">Data da ocorrência</th>
                            <th id="data">Data e prazo</th>
                            <th id="validacao">Validação</th>
                            <th id="gestor">Gestor</th>
                            <th id="classificacaoOcorrencia" style="display:none;">Classificação da ocorrência</th>
                            <th id="classificacaoDano" style="display:none;">Classificação do dano</th>
                            <th id="setorNotificante" style="display:none;">Setor notificante</th>
                            <th id="setorNotificado" style="display:none;">Setor notificado</th>
                            <th id="deliberacaoOcorrencia">Deliberação da ocorrência</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $a = 0; ?>

                        @foreach($ocorrencias as $ocorrencia)
                            @if($ocorrencia->deliberacao == 2)
                                @foreach($analises as $analise)
                                    @if($analise->ocorrencia_id == $ocorrencia->id)
                                        <tr data-ocorrencia-id="{{ $ocorrencia->id }}" data-situacao="aguardando">
                                            <td id="numero<?php echo $a; ?>" class="ov-number-cell">
                                                <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank" rel="noopener" class="ov-view-link" title="Visualizar ocorrência">
                                                    <i class="bi bi-box-arrow-up-right"></i>
                                                </a>
                                                <strong>{{ $ocorrencia->numero }}</strong>
                                            </td>
                                            <td id="ocorrencia<?php echo $a; ?>"><?php echo e($ocorrencia->ocorrencia_desc); ?></td>
                                            <td id="descricaoOcorrencia<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->descricao_ocorren }}</td>
                                            <td id="data_ocorrencia<?php echo $a; ?>" style="display:none;">
                                                {{ date_format(date_create($ocorrencia->data_ocorrencia), 'd/m/Y') }}
                                            </td>
                                            <td id="data<?php echo $a; ?>">
                                                <span class="ov-date-label">Registro</span>
                                                <span class="ov-date-value">{{ date_format(date_create($ocorrencia->created_at), 'd/m/Y') }}</span>
                                            </td>
                                            <td id="validacao<?php echo $a; ?>" class="ov-action-cell">
                                                @if($ocorrencia->fluxo_setor == 2 && Auth::user()->id == $ocorrencia->gestor_id)
                                                    <a href="{{ route('validar_ocorrencia', $ocorrencia->id) }}" class="btn ov-btn ov-btn-validate">
                                                        <i class="bi bi-check2-circle"></i> Validar
                                                    </a>
                                                @else
                                                    <span class="ov-status ov-status-waiting"><i class="bi bi-clock"></i> Aguardando responsável</span>
                                                @endif
                                            </td>
                                            <td id="gestor<?php echo $a; ?>">{{ $ocorrencia->nome_gestor }}</td>
                                            <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->classificacao_ocorrencia_desc }}</td>
                                            <td id="classificacaoDano<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->classificacao_dano_desc }}</td>
                                            <td id="setorNotificante<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->processo_desc }}</td>
                                            <td id="setorNotificado<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->origem_desc }}</td>
                                            <td id="deliberacaoOcorrencia<?php echo $a; ?>">
                                                @if($ocorrencia->deliberacao == 1)
                                                    <span class="ov-decision-tag ov-decision-monitoring"><i class="bi bi-calendar-check"></i> Acompanhamento mensal</span>
                                                @elseif($ocorrencia->deliberacao == 2)
                                                    <span class="ov-decision-tag ov-decision-analysis"><i class="bi bi-diagram-3"></i> Fatores contribuintes</span>
                                                @elseif($ocorrencia->deliberacao == 3)
                                                    <span class="ov-decision-tag ov-decision-meeting"><i class="bi bi-people"></i> Reunião de evento</span>
                                                @endif
                                            </td>
                                            <?php $a++; ?>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                <tr data-ocorrencia-id="{{ $ocorrencia->id }}" data-situacao="aguardando">
                                    <td id="numero<?php echo $a; ?>" class="ov-number-cell">
                                        <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank" rel="noopener" class="ov-view-link" title="Visualizar ocorrência">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                        <strong>{{ $ocorrencia->numero }}</strong>
                                    </td>
                                    <td id="ocorrencia<?php echo $a; ?>">{{ $ocorrencia->ocorrencia_desc }}</td>
                                    <td id="descricaoOcorrencia<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->descricao_ocorren }}</td>
                                    <td id="data_ocorrencia<?php echo $a; ?>" style="display:none;">
                                        {{ date_format(date_create($ocorrencia->data_ocorrencia), 'd/m/Y') }}
                                    </td>
                                    <td id="data<?php echo $a; ?>">
                                        <span class="ov-date-label">Registro</span>
                                        <span class="ov-date-value">{{ date_format(date_create($ocorrencia->created_at), 'd/m/Y') }}</span>
                                    </td>
                                    <td id="validacao<?php echo $a; ?>" class="ov-action-cell">
                                        @if($ocorrencia->fluxo_setor == 2)
                                            <a href="{{ route('validar_ocorrencia', $ocorrencia->id) }}" class="btn ov-btn ov-btn-validate">
                                                <i class="bi bi-check2-circle"></i> Validar
                                            </a>
                                        @else
                                            <span class="ov-status ov-status-waiting"><i class="bi bi-clock"></i> Aguardando encaminhamento</span>
                                        @endif
                                    </td>
                                    <td id="gestor<?php echo $a; ?>">{{ $ocorrencia->nome_gestor }}</td>
                                    <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->classificacao_ocorrencia_desc }}</td>
                                    <td id="classificacaoDano<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->classificacao_dano_desc }}</td>
                                    <td id="setorNotificante<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->processo_desc }}</td>
                                    <td id="setorNotificado<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->origem_desc }}</td>
                                    <td id="deliberacaoOcorrencia<?php echo $a; ?>">
                                        @if($ocorrencia->deliberacao == 1)
                                            <span class="ov-decision-tag ov-decision-monitoring"><i class="bi bi-calendar-check"></i> Acompanhamento mensal</span>
                                        @elseif($ocorrencia->deliberacao == 2)
                                            <span class="ov-decision-tag ov-decision-analysis"><i class="bi bi-diagram-3"></i> Fatores contribuintes</span>
                                        @elseif($ocorrencia->deliberacao == 3)
                                            <span class="ov-decision-tag ov-decision-meeting"><i class="bi bi-people"></i> Reunião de evento</span>
                                        @endif
                                    </td>
                                    <?php $a++; ?>
                                </tr>
                            @endif
                        @endforeach

                        @foreach($ocorrenciasFinalizar as $ocorrencia)
                            <tr data-ocorrencia-id="{{ $ocorrencia->id }}" data-situacao="acompanhamento">
                                <td id="numero<?php echo $a; ?>" class="ov-number-cell">
                                    <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank" rel="noopener" class="ov-view-link" title="Visualizar ocorrência">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                    <strong>{{ $ocorrencia->numero }}</strong>
                                </td>
                                <td id="ocorrencia<?php echo $a; ?>">{{ $ocorrencia->ocorrencia_desc }}</td>
                                <td id="descricaoOcorrencia<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->descricao_ocorren }}</td>
                                <td id="data_ocorrencia<?php echo $a; ?>" style="display:none;">
                                    {{ date_format(date_create($ocorrencia->data_ocorrencia), 'd/m/Y') }}
                                </td>
                                <td id="data<?php echo $a; ?>">
                                    <span class="ov-date-label">Registro</span>
                                    <span class="ov-date-value">{{ date_format(date_create($ocorrencia->created_at), 'd/m/Y') }}</span>
                                    @if($ocorrencia->deliberacao == 2)
                                        @foreach($analises as $analise)
                                            @if($analise->ocorrencia_id == $ocorrencia->id)
                                                <span class="ov-date-separator">Prazo: {{ date_format(date_create($analise->prazo), 'd/m/Y') }}</span>
                                            @endif
                                        @endforeach
                                    @endif
                                    @if($ocorrencia->deliberacao == 3)
                                        @foreach($reunioes as $reuniao)
                                            @if($reuniao->ocorrencia_id == $ocorrencia->id)
                                                <span class="ov-date-separator">Reunião: {{ date_format(date_create($reuniao->data_reuniao), 'd/m/Y') }}</span>
                                            @endif
                                        @endforeach
                                    @endif
                                </td>
                                <td id="validacao<?php echo $a; ?>" class="ov-action-cell">
                                    @if($ocorrencia->deliberacao == 3 && $ocorrencia->concluido == 0)
                                        <a href="{{ route('painel_reuniao', $ocorrencia->id) }}" class="btn ov-btn ov-btn-pending"><i class="bi bi-hourglass-split"></i> Aguardando análise</a>
                                    @elseif($ocorrencia->deliberacao == 3 && $ocorrencia->concluido == 2)
                                        <a href="{{ route('tela_finaliza_acompanhamento', $ocorrencia->id) }}" class="btn ov-btn ov-btn-pending"><i class="bi bi-hourglass-split"></i> Aguardando análise</a>
                                    @else
                                        <a href="{{ route('tela_finaliza_acompanhamento', $ocorrencia->id) }}" class="btn ov-btn ov-btn-pending"><i class="bi bi-hourglass-split"></i> Aguardando análise</a>
                                    @endif
                                </td>
                                <td id="gestor<?php echo $a; ?>">{{ $ocorrencia->nome_gestor }}</td>
                                <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->classificacao_ocorrencia_desc }}</td>
                                <td id="classificacaoDano<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->classificacao_dano_desc }}</td>
                                <td id="setorNotificante<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->processo_desc }}</td>
                                <td id="setorNotificado<?php echo $a; ?>" style="display:none;">{{ $ocorrencia->origem_desc }}</td>
                                <td id="deliberacaoOcorrencia<?php echo $a; ?>">
                                    @if($ocorrencia->deliberacao == 2)
                                        <span class="ov-decision-tag ov-decision-analysis"><i class="bi bi-diagram-3"></i> Fatores contribuintes</span>
                                    @elseif($ocorrencia->deliberacao == 3)
                                        <span class="ov-decision-tag ov-decision-meeting"><i class="bi bi-people"></i> Reunião de evento</span>
                                    @endif
                                </td>
                                <?php $a++; ?>
                            </tr>
                        @endforeach

                        @if($a === 0)
                            <tr>
                                <td colspan="12" class="ov-empty-state">
                                    <span class="ov-empty-icon"><i class="bi bi-inbox"></i></span>
                                    <strong>Nenhuma ocorrência encontrada</strong>
                                    <span>Não há registros para exibir com os critérios atuais.</span>
                                </td>
                            </tr>
                        @endif

                        {{-- Exibida pelo filtro de situação quando o grupo escolhido não tem registros. --}}
                        <tr class="ov-situation-empty" data-situacao-vazio hidden>
                            <td colspan="12" class="ov-empty-state">
                                <span class="ov-empty-icon"><i class="bi bi-funnel"></i></span>
                                <strong>Nenhuma ocorrência nesta situação</strong>
                                <span>Escolha outra situação para ver os demais registros.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="ov-list-card-footer">
                <i class="bi bi-lightbulb"></i>
                <span>Use o filtro de colunas para ajustar as informações exibidas conforme sua análise.</span>
            </div>
        </section>
    </div>
</main>
@endsection


<div class="modal fade ov-export-modal" id="modalExportacao" tabindex="-1"
    data-export-url="{{ route('QualityGenerateCSV') }}"
    aria-labelledby="modalExportacaoLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <div class="ov-export-modal-heading">
                    <span class="ov-export-modal-icon">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </span>

                    <div>
                        <h5 class="modal-title" id="modalExportacaoLabel">
                            Exportação personalizada
                        </h5>
                        <p>Configure os campos que deseja incluir no arquivo CSV.</p>
                    </div>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body">

                <div class="ov-export-info">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Selecione as informações que deverão constar
                        na exportação. A seleção não altera as colunas
                        exibidas na tabela.
                    </span>
                </div>

                <div class="ov-export-selection-header">
                    <div>
                        <h6>Campos disponíveis</h6>
                        <span id="ovExportSelectedCount">0 campos selecionados</span>
                    </div>

                    <button type="button" id="ovExportSelectAll"
                        class="ov-export-select-all">
                        Selecionar todos
                    </button>
                </div>

                <div class="ov-export-fields">

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="numeroFilter" checked>
                        <span>Número da ocorrência</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="ocorrenciaFilter" checked>
                        <span>Ocorrência</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="descricaoOcorrenciaFilter">
                        <span>Descrição da ocorrência</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="dataOcorrenciaFilter">
                        <span>Data da ocorrência</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="aberturaFilter" checked>
                        <span>Data de cadastro</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="statusOcorrenciaFilter" checked>
                        <span>Status da ocorrência</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="gestorFilter" checked>
                        <span>Gestor</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="classificacaoOcorrenciaFilter">
                        <span>Classificação da ocorrência</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="classificacaoDanoFilter">
                        <span>Classificação do dano</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="setorNotificanteFilter">
                        <span>Setor notificante</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="setorNotificadoFilter">
                        <span>Setor notificado</span>
                    </label>

                    <label class="ov-export-field">
                        <input type="checkbox" name="campos_exportacao[]"
                            data-filter="deliberacaoOcorrenciaFilter" checked>
                        <span>Deliberação da ocorrência</span>
                    </label>

                </div>

                <div class="ov-export-summary">
                    <i class="bi bi-check2-circle"></i>
                    <span>
                        <strong id="ovExportSummaryCount">5</strong>
                        campos selecionados para exportação.
                    </span>
                </div>

                <p id="ovExportFeedback" class="ov-export-feedback" role="status" aria-live="polite"></p>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn ov-btn ov-btn-secondary"
                    data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="button" class="btn ov-btn ov-btn-export"
                    id="btnConfirmarExportacao">
                    <i class="bi bi-download"></i>
                    Exportar CSV
                </button>
            </div>

        </div>
    </div>
</div>
