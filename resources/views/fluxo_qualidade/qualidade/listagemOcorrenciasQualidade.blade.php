@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ocorrencias-validacao.css') }}">
<link rel="stylesheet" href="{{ asset('css/ocorrencias-consulta.css') }}?v={{ filemtime(public_path('css/ocorrencias-consulta.css')) }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/tableFilters.js') }}"></script>
<script src="{{ asset('js/tableExport.js') }}"></script>
    <script src="{{ asset('js/exportar-tratativas.js') }}?v={{ filemtime(public_path('js/exportar-tratativas.js')) }}"></script>
@endpush

@section('content')
<div class="ocorrencias-validacao-page">
    <div class="ov-content">
        <header class="ov-page-heading">
            <div class="ov-heading-icon"><i class="bi bi-clipboard2-data"></i></div>
            <div class="ov-heading-content"><span class="ov-eyebrow">QUALIDADE</span>
                <h1 class="ov-title">Listagem de ocorrências — Consulta</h1>
                <p class="ov-subtitle">Consulte as notificações e personalize as informações exibidas e exportadas.</p>
            </div>
        </header>
        <section class="oc-metrics" aria-labelledby="oc-metrics-title">
            <div class="oc-metrics-heading">
                <div>
                    <span class="ov-eyebrow">VISÃO GERAL</span>
                    <h2 id="oc-metrics-title">Ocorrências por deliberação</h2>
                    <p>Totais dos registros encontrados com os filtros atuais, em todas as páginas.</p>
                </div>
                <span class="oc-metrics-total"><i class="bi bi-collection"></i> {{ number_format($qtd, 0, ',', '.') }} {{ $qtd === 1 ? 'ocorrência' : 'ocorrências' }}</span>
            </div>
            @if($qtd > 0)
            <div class="oc-metrics-grid">
                @foreach($metricasDeliberacao as $deliberacao)
                <article class="oc-metric-card oc-decision-{{ $deliberacao->codigo }}">
                    <span class="oc-metric-icon"><i class="bi {{ \App\Support\DeliberacaoOcorrencia::icone($deliberacao->codigo) }}"></i></span>
                    <div class="oc-metric-body">
                        <span class="oc-metric-label">{{ $deliberacao->descricao }}</span>
                        <div class="oc-metric-values"><strong>{{ number_format($deliberacao->total, 0, ',', '.') }}</strong><span>{{ number_format($deliberacao->total * 100 / $qtd, 1, ',', '.') }}% do total</span></div>
                        <span class="oc-metric-track" aria-hidden="true"><span style="width: {{ $deliberacao->total * 100 / $qtd }}%"></span></span>
                    </div>
                </article>
                @endforeach
                @if($semDeliberacao > 0)
                <article class="oc-metric-card oc-metric-card-muted">
                    <span class="oc-metric-icon"><i class="bi bi-question-circle"></i></span>
                    <div class="oc-metric-body">
                        <span class="oc-metric-label">Sem deliberação</span>
                        <div class="oc-metric-values"><strong>{{ number_format($semDeliberacao, 0, ',', '.') }}</strong><span>{{ number_format($semDeliberacao * 100 / $qtd, 1, ',', '.') }}% do total</span></div>
                        <span class="oc-metric-track" aria-hidden="true"><span style="width: {{ $semDeliberacao * 100 / $qtd }}%"></span></span>
                    </div>
                </article>
                @endif
                @if($outrasDeliberacoes > 0)
                <article class="oc-metric-card oc-metric-card-muted">
                    <span class="oc-metric-icon"><i class="bi bi-question-circle"></i></span>
                    <div class="oc-metric-body">
                        <span class="oc-metric-label">Outras deliberações</span>
                        <div class="oc-metric-values"><strong>{{ number_format($outrasDeliberacoes, 0, ',', '.') }}</strong><span>{{ number_format($outrasDeliberacoes * 100 / $qtd, 1, ',', '.') }}% do total</span></div>
                        <span class="oc-metric-track" aria-hidden="true"><span style="width: {{ $outrasDeliberacoes * 100 / $qtd }}%"></span></span>
                    </div>
                </article>
                @endif
            </div>
            @else
            <div class="oc-metrics-empty"><i class="bi bi-inbox"></i> Nenhuma ocorrência encontrada para os filtros atuais.</div>
            @endif
        </section>
        <section class="ov-toolbar-card" aria-label="Pesquisa e opções da listagem">
            <div class="ov-toolbar-top">
                <a href="{{ route('home') }}" class="btn ov-btn ov-btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                <form class="ov-search-form" role="search" method="POST" action="{{ route('listagemOcorrenciasQualidadePesquisar') }}">
                    @csrf
                    <label class="ov-search-field"><i class="bi bi-hash"></i><input class="form-control" type="search" placeholder="Número da ocorrência" name="numero" value="{{ request('numero') }}" aria-label="Número da ocorrência"></label>
                    <button class="btn ov-btn ov-btn-primary" type="submit"><i class="bi bi-search"></i> Pesquisar</button>
                    <a href="{{ route('listagemOcorrenciasQualidade') }}" class="btn ov-btn ov-btn-secondary">Limpar filtros</a>
                </form>
            </div>
            <div class="ov-toolbar-bottom">
                <div class="ov-results-context"><i class="bi bi-info-circle"></i><span>Personalize as colunas da tabela e os campos da exportação.</span></div>
                <div class="ov-toolbar-actions">
                    <div class="dropdown ov-columns-dropdown"><button type="button" class="btn ov-btn ov-btn-filter" id="btnFiltrosColunas" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"><i class="bi bi-funnel"></i> Filtrar colunas <i class="bi bi-chevron-down ov-filter-chevron"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end ov-columns-menu" aria-labelledby="btnFiltrosColunas">
                            <li class="dropdown-header">Colunas da tabela</li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkNumero" data-column="numero" checked><span>Número</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDataOcorrencia" data-column="dataOcorrencia"><span>Data da Ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDataRelato" data-column="dataRelato"><span>Data do Relato</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkSetorNotificante" data-column="setorNotificante"><span>Setor Notificante</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkSetorNotificado" data-column="setorNotificado"><span>Setor Notificado</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkNomePaciente" data-column="nomePaciente"><span>Nome do Paciente</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDataNascimento" data-column="dataNascimento"><span>Data de Nascimento</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkRegistro" data-column="registro"><span>Registro</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkNotificacao" data-column="notificacao"><span>Esta Notificação é?</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkOcorrencia" data-column="ocorrencia" checked><span>Ocorrência Relacionada à</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDescOcorrencia" data-column="descricaoOcorrencia"><span>Descrição Ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDescEvento" data-column="descricaoEvento"><span>Descrição Evento</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkAcaoCorretiva" data-column="acaoCorretiva"><span>Ação Corretiva Imediata</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDataAcaoCorretiva" data-column="dataAcaoCorretiva"><span>Data Ação Corretiva</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkResponsavelAcao" data-column="responsavelAcao"><span>Responsável pela Ação</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkClassificacaoOcorrencia" data-column="classificacaoOcorrencia"><span>Classificação da Ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkClassificacaoDano" data-column="classificacaoDano"><span>Classificação do Dano</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkClassificacaoTipoIncidente" data-column="classificacaoTipoIncidente"><span>Classificação Tipo Incidente</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkProcesso" data-column="processo"><span>Processo</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkProblema" data-column="problema"><span>Problema</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkAbertura" data-column="abertura" checked><span>Abertura</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkGestor" data-column="gestor" checked><span>Gestor</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkDeliberacaoOcorrencia" data-column="deliberacaoOcorrencia" checked><span>Deliberação da Ocorrência</span></label></li>
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="checkStatusOcorrencia" data-column="statusOcorrencia" checked><span>Status da Ocorrência</span></label></li>
                        </ul>
                    </div>
                    <div class="dropdown oc-record-dropdown">
                        <button type="button" class="btn ov-btn ov-btn-filter" id="btnFiltrarRegistros" data-bs-toggle="dropdown" aria-expanded="false" aria-controls="menuFiltrarRegistros">
                            <i class="bi bi-funnel-fill"></i> Filtrar registros <i class="bi bi-chevron-down ov-filter-chevron"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end oc-record-menu" id="menuFiltrarRegistros" aria-labelledby="btnFiltrarRegistros">
                            <li>
                                <h6 class="dropdown-header">Escolha os critérios</h6>
                            </li>
                            <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#filtroRegistro"><i class="bi bi-clipboard2-data"></i><span><strong>Registro</strong><small>Datas, setores e classificação</small></span></button></li>
                            <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#filtroAcoes"><i class="bi bi-lightning-charge"></i><span><strong>Ações</strong><small>Ocorrência e responsável</small></span></button></li>
                        </ul>
                    </div>
                    <button type="button" class="btn ov-btn ov-btn-export" data-bs-toggle="modal" data-bs-target="#modalExportacao"><i class="bi bi-file-earmark-spreadsheet"></i> Exportar CSV</button>
                    {{-- Planilha com as tratativas do gestor e as justificativas da qualidade. --}}
                    <form action="{{ route('exportarTratativas') }}" method="POST" class="d-inline" data-exportar-tratativas>
                        @csrf
                        <button type="submit" class="btn ov-btn ov-btn-export" title="Planilha com as tratativas e as justificativas das ocorrências listadas"><i class="bi bi-table"></i> Exportar tratativas</button>
                    </form>
                </div>
            </div>
        </section>
        <section class="ov-list-card">
            <div class="ov-list-card-header">
                <div class="ov-list-heading"><span class="ov-list-icon"><i class="bi bi-list-check"></i></span>
                    <div>
                        <h2>Ocorrências registradas</h2>
                        <p>Exibindo {{ $ocorrenciasReg->count() }} de {{ number_format($qtd, 0, ',', '.') }} registros encontrados.</p>
                    </div>
                </div><span class="ov-list-tag"><i class="bi bi-shield-check"></i> Qualidade</span>
            </div>
            <div class="ov-table-scroll">
                <table class="table table-hover align-middle ov-table">
                    <caption class="visually-hidden">Listagem de ocorrências para consulta.</caption>
                    <thead>
                        <tr>
                            <th id="numero">Número</th>
                            <th id="dataOcorrencia" style="display:none;">Data da Ocorrência</th>
                            <th id="dataRelato" style="display:none;">Data do Relato</th>
                            <th id="setorNotificante" style="display:none;">Setor Notificante</th>
                            <th id="setorNotificado" style="display:none;">Setor Notificado</th>
                            <th id="nomePaciente" style="display:none;">Nome do Paciente</th>
                            <th id="dataNascimento" style="display:none;">Data de Nascimento</th>
                            <th id="registro" style="display:none;">Registro</th>
                            <th id="notificacao" style="display:none;">Esta Notificação é?</th>
                            <th id="ocorrencia">Ocorrência Relacionada à</th>
                            <th id="descricaoOcorrencia" style="display:none;">Descrição Ocorrência</th>
                            <th id="descricaoEvento" style="display:none;">Descrição Evento</th>
                            <th id="acaoCorretiva" style="display:none;">Ação Corretiva Imediata</th>
                            <th id="dataAcaoCorretiva" style="display:none;">Data Ação Corretiva</th>
                            <th id="responsavelAcao" style="display:none;">Responsável pela Ação</th>
                            <th id="classificacaoOcorrencia" style="display:none;">Classificação da Ocorrência</th>
                            <th id="classificacaoDano" style="display:none;">Classificação do Dano</th>
                            <th id="classificacaoTipoIncidente" style="display:none;">Classificação Tipo Incidente</th>
                            <th id="processo" style="display:none;">Processo</th>
                            <th id="problema" style="display:none;">Problema</th>
                            <th id="gestor">Gestor</th>
                            <th id="abertura">Abertura</th>
                            <th id="deliberacaoOcorrencia">Deliberação da Ocorrência</th>
                            <th id="statusOcorrencia">Status da Ocorrência</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $a = 0; ?>
                        @foreach($ocorrenciasReg as $ocorrencia)
                        @php $deliberacaoCodigo = (int) ($ocorrencia->deliberacao_codigo ?? $ocorrencia->deliberacao); @endphp
                        <tr class="oc-row oc-decision-{{ in_array($deliberacaoCodigo, \App\Support\DeliberacaoOcorrencia::codigos(), true) ? $deliberacaoCodigo : 'other' }}" data-ocorrencia-id="{{ $ocorrencia->id }}">
                            <td id="numero<?php echo $a; ?>">
                                <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank" rel="noopener" aria-label="Visualizar ocorrência {{ $ocorrencia->numero }}"><i class="bi bi-search"></i></a><b>{{ $ocorrencia->numero }}</b>
                            </td>
                            <td id="dataOcorrencia<?php echo $a; ?>" style="display: none;">
                                <?php
                                $date = date_create($ocorrencia->data_ocorrencia);
                                echo date_format($date, "d/m/Y");
                                ?>
                            </td>
                            <td id="dataRelato<?php echo $a; ?>" style="display: none;">
                                <?php
                                $date = date_create($ocorrencia->data_relato);
                                echo date_format($date, "d/m/Y");
                                ?>
                            </td>
                            <td id="setorNotificante<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->processo_desc }}
                            </td>
                            <td id="setorNotificado<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->origem_desc }}
                            </td>
                            <td id="nomePaciente<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->nome_paciente }}
                            </td>
                            <td id="dataNascimento<?php echo $a; ?>" style="display: none;">
                                <?php
                                $dataNascimento = date_create($ocorrencia->data_nascimento);
                                echo date_format($dataNascimento, "d/m/Y");
                                ?>
                            </td>
                            <td id="registro<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->registro }}
                            </td>
                            <td id="notificacao<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->notificacao_desc }}
                            </td>
                            <td id="ocorrencia<?php echo $a; ?>">
                                {{ $ocorrencia->ocorrencia_desc }}
                            </td>
                            <td id="descricaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->descricao_ocorren }}
                            </td>
                            <td id="descricaoEvento<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->descricao_evento }}
                            </td>
                            <td id="acaoCorretiva<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->acao_corretiva }}
                            </td>
                            <td id="dataAcaoCorretiva<?php echo $a; ?>" style="display: none;">
                                <?php
                                $dataAcaoCorretiva = date_create($ocorrencia->data_acao_corretiva);
                                echo date_format($dataAcaoCorretiva, "d/m/Y");
                                ?>
                            </td>
                            <td id="responsavelAcao<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->responsavel_acao }}
                            </td>
                            <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->classificacao_ocorrencia_desc }}
                            </td>
                            <td id="classificacaoDano<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->classificacao_dano_desc }}
                            </td>
                            <td id="classificacaoTipoIncidente<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->tipo_incidente_desc }}
                            </td>
                            <td id="processo<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->processo_tipo_incidente_desc }}
                            </td>
                            <td id="problema<?php echo $a; ?>" style="display: none;">
                                {{ $ocorrencia->problema_tipo_incidente_desc }}
                            </td>

                            <td id="gestor<?php echo $a; ?>">
                                {{ $ocorrencia->nome_gestor }}
                            </td>
                            <td id="abertura<?php echo $a; ?>">
                                <?php
                                $date = date_create($ocorrencia->created_at);
                                echo date_format($date, "d/m/Y");
                                ?>
                            </td>

                            <td id="deliberacaoOcorrencia<?php echo $a; ?>">
                                <span class="oc-decision-label">{{ \App\Support\DeliberacaoOcorrencia::descricao($deliberacaoCodigo) }}</span>
                            </td>
                            <td id="statusOcorrencia<?php echo $a; ?>">
                                @if($ocorrencia->status == 0)
                                Não iniciada
                                @elseif($ocorrencia->status == 1)
                                Encerrada
                                @elseif($ocorrencia->status == 2)
                                Em Andamento
                                @elseif($ocorrencia->status == 3)
                                Atrasada
                                @elseif($ocorrencia->status == 4)
                                Improcedente
                                @elseif($ocorrencia->status == 5)
                                Encerrada Inconclusiva
                                @elseif($ocorrencia->status == 6)
                                Reprovada
                                @endif
                            </td>
                        </tr>
                        <?php $a++; ?>
                        @endforeach

                        @if($a === 0)
                        <tr>
                            <td colspan="24" class="ov-empty-state"><span class="ov-empty-icon"><i class="bi bi-inbox"></i></span><strong>Nenhuma ocorrência encontrada</strong><span>Não há registros para exibir com os critérios atuais.</span></td>
                        </tr>
                        @endif

                    </tbody>
                </table>
            </div>

            <div class="ov-list-card-footer">{{ $ocorrenciasReg->links() }}</div>
        </section>
    </div>
</div>
@include('fluxo_qualidade.qualidade.filtros_listagem_modal', ['modalTipo' => 'Registro'])
@include('fluxo_qualidade.qualidade.filtros_listagem_modal', ['modalTipo' => 'Acoes'])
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
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="numeroFilter" checked><span>Número</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="dataOcorrenciaFilter"><span>Data da Ocorrência</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="dataRelatoFilter"><span>Data do Relato</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="setorNotificanteFilter"><span>Setor Notificante</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="setorNotificadoFilter"><span>Setor Notificado</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="nomePacienteFilter"><span>Nome do Paciente</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="dataNascimentoFilter"><span>Data de Nascimento</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="registroFilter"><span>Registro</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="notificacaoFilter"><span>Esta Notificação é?</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="ocorrenciaFilter" checked><span>Ocorrência Relacionada à</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="descricaoOcorrenciaFilter"><span>Descrição Ocorrência</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="descricaoEventoFilter"><span>Descrição Evento</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="acaoCorretivaFilter"><span>Ação Corretiva Imediata</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="dataAcaoCorretivaFilter"><span>Data Ação Corretiva</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="responsavelAcaoFilter"><span>Responsável pela Ação</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="classificacaoOcorrenciaFilter"><span>Classificação da Ocorrência</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="classificacaoDanoFilter"><span>Classificação do Dano</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="classificacaoTipoIncidenteFilter"><span>Classificação Tipo Incidente</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="processoFilter"><span>Processo</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="problemaFilter"><span>Problema</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="aberturaFilter" checked><span>Abertura</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="gestorFilter" checked><span>Gestor</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="deliberacaoOcorrenciaFilter" checked><span>Deliberação da Ocorrência</span></label>
                    <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="statusOcorrenciaFilter" checked><span>Status da Ocorrência</span></label>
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

@endsection