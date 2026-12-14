@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ocorrencias-validacao.css') }}">
<link rel="stylesheet" href="{{ asset('css/ocorrencias-consulta.css') }}">
<link rel="stylesheet" href="{{ asset('css/gestor-listagem.css') }}?v={{ filemtime(public_path('css/gestor-listagem.css')) }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/tableFilters.js') }}"></script>
<script src="{{ asset('js/tableExport.js') }}"></script>
@endpush

@section('content')
@include('cadastros.classificacao_dano.alertas')
@php
    // Cartões e filtro usam as mesmas deliberações da listagem da qualidade.
    $tipos = collect($deliberacoes)
        ->map(fn ($nome, $codigo) => ['nome' => $nome, 'icone' => \App\Support\DeliberacaoOcorrencia::icone($codigo)])
        ->all();
    $statusNomes = [0 => 'Não iniciada', 1 => 'Encerrada', 2 => 'Em andamento', 3 => 'Atrasada', 4 => 'Improcedente', 5 => 'Encerrada inconclusiva', 6 => 'Reprovada'];
    $colunas = [
        'numero' => 'Número',
        'ocorrencia' => 'Ocorrência',
        'deliberacao' => 'Deliberação',
        'descricaoOcorrencia' => 'Descrição da ocorrência',
        'classificacaoOcorrencia' => 'Classificação da ocorrência',
        'classificacaoDano' => 'Classificação do dano',
        'setorNotificante' => 'Setor notificante',
        'setorNotificado' => 'Setor notificado',
        'lastUpdate' => 'Última atualização',
        'nextUpdate' => 'Próxima atualização',
        'prazo' => 'Prazo',
        'status' => 'Status',
    ];
    $colunasIniciais = ['numero', 'ocorrencia', 'deliberacao', 'lastUpdate', 'nextUpdate', 'prazo', 'status'];
    $camposCsv = [
        'numeroFilter' => 'Número',
        'ocorrenciaFilter' => 'Ocorrência',
        'descricaoOcorrenciaFilter' => 'Descrição da ocorrência',
        'classificacaoOcorrenciaFilter' => 'Classificação da ocorrência',
        'classificacaoDanoFilter' => 'Classificação do dano',
        'setorNotificanteFilter' => 'Setor notificante',
        'setorNotificadoFilter' => 'Setor notificado',
        'deliberacaoOcorrenciaFilter' => 'Deliberação',
        'statusOcorrenciaFilter' => 'Status',
    ];
@endphp
<div class="ocorrencias-validacao-page gestor-listagem-page">
    <div class="ov-content">
        <header class="ov-page-heading">
            <div class="ov-heading-icon"><i class="bi bi-clipboard2-data"></i></div>
            <div class="ov-heading-content">
                <span class="ov-eyebrow">GESTÃO DE OCORRÊNCIAS</span>
                <h1 class="ov-title">Ocorrências para acompanhamento</h1>
                <p class="ov-subtitle">Consulte as ocorrências atribuídas a você e acesse a próxima etapa de cada fluxo.</p>
            </div>
        </header>

        <section class="oc-metrics" aria-labelledby="gestor-metrics-title">
            <div class="oc-metrics-heading">
                <div><span class="ov-eyebrow">VISÃO GERAL</span><h2 id="gestor-metrics-title">Ocorrências por deliberação</h2><p>Totais dos registros encontrados com os filtros atuais.</p></div>
                <span class="oc-metrics-total"><i class="bi bi-collection"></i> {{ number_format($qtd, 0, ',', '.') }} {{ $qtd === 1 ? 'ocorrência' : 'ocorrências' }}</span>
            </div>
            @if($qtd > 0)
            <div class="oc-metrics-grid">
                @foreach($tipos as $codigo => $tipo)
                @php $total = (int) ($metricas[$codigo] ?? 0); @endphp
                <article class="oc-metric-card oc-decision-{{ $codigo }}">
                    <span class="oc-metric-icon"><i class="bi {{ $tipo['icone'] }}"></i></span>
                    <div class="oc-metric-body">
                        <span class="oc-metric-label">{{ $tipo['nome'] }}</span>
                        <div class="oc-metric-values"><strong>{{ number_format($total, 0, ',', '.') }}</strong><span>{{ number_format($total * 100 / $qtd, 1, ',', '.') }}% do total</span></div>
                        <span class="oc-metric-track" aria-hidden="true"><span style="width: {{ $total * 100 / $qtd }}%"></span></span>
                    </div>
                </article>
                @endforeach
            </div>
            @else
            <div class="oc-metrics-empty"><i class="bi bi-inbox"></i> Nenhuma ocorrência encontrada para os filtros atuais.</div>
            @endif
        </section>

        <section class="ov-toolbar-card" aria-label="Pesquisa e opções da listagem">
            <div class="ov-toolbar-top">
                <a href="{{ route('home') }}" class="btn ov-btn ov-btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                <form class="ov-search-form" role="search" method="GET" action="{{ route('listagemOcorrencias') }}">
                    <label class="ov-search-field"><i class="bi bi-hash"></i><input class="form-control" type="search" placeholder="Número da ocorrência" name="numero" value="{{ request('numero') }}" aria-label="Número da ocorrência"></label>
                    @if(request('deliberacao'))<input type="hidden" name="deliberacao" value="{{ request('deliberacao') }}">@endif
                    @if(request()->has('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                    <button class="btn ov-btn ov-btn-primary" type="submit"><i class="bi bi-search"></i> Pesquisar</button>
                    <a href="{{ route('listagemOcorrencias') }}" class="btn ov-btn ov-btn-secondary">Limpar filtros</a>
                </form>
            </div>
            <div class="ov-toolbar-bottom">
                <div class="ov-results-context"><i class="bi bi-info-circle"></i><span>Personalize as colunas da tabela e os campos da exportação.</span></div>
                <div class="ov-toolbar-actions">
                    <div class="dropdown ov-columns-dropdown">
                        <button type="button" class="btn ov-btn ov-btn-filter" id="btnFiltrosColunas" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"><i class="bi bi-layout-three-columns"></i> Filtrar colunas <i class="bi bi-chevron-down ov-filter-chevron"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end ov-columns-menu" aria-labelledby="btnFiltrosColunas">
                            <li class="dropdown-header">Colunas da tabela</li><li><hr class="dropdown-divider"></li>
                            @foreach($colunas as $chave => $rotulo)
                            <li><label class="dropdown-item ov-column-option"><input type="checkbox" id="check{{ ucfirst($chave) }}" data-column="{{ $chave }}" {{ in_array($chave, $colunasIniciais, true) ? 'checked' : '' }}><span>{{ $rotulo }}</span></label></li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn ov-btn ov-btn-filter" data-bs-toggle="modal" data-bs-target="#modalFiltrosGestor"><i class="bi bi-funnel"></i> Filtrar registros</button>
                    <button type="button" class="btn ov-btn ov-btn-export" data-bs-toggle="modal" data-bs-target="#modalExportacao"><i class="bi bi-file-earmark-spreadsheet"></i> Exportar CSV</button>
                </div>
            </div>
        </section>

        <section class="ov-list-card">
            <div class="ov-list-card-header">
                <div class="ov-list-heading"><span class="ov-list-icon"><i class="bi bi-list-check"></i></span><div><h2>Ocorrências atribuídas</h2><p>{{ $qtd }} {{ $qtd === 1 ? 'registro encontrado' : 'registros encontrados' }}.</p></div></div>
                <span class="ov-list-tag"><i class="bi bi-person-check"></i> Gestor</span>
            </div>
            <div class="ov-table-scroll">
                <table class="table table-hover align-middle ov-table">
                    <caption class="visually-hidden">Ocorrências atribuídas ao gestor.</caption>
                    <thead><tr align="center">
                        @foreach($colunas as $chave => $rotulo)
                        <th id="{{ $chave }}" {{ in_array($chave, $colunasIniciais, true) ? '' : 'style=display:none' }}>{{ $rotulo }}</th>
                        @endforeach
                        <th>Ação</th>
                    </tr></thead>
                    <tbody>
                        @foreach($registros as $indice => $item)
                        @php
                            $ocorrencia = $item['ocorrencia'];
                            $fluxo = $item['fluxo'];
                            $etapa = $item['etapa'];
                            $tipo = $item['tipo'] ?? 0;
                            $revisao = $fluxo === 'mensal' ? $acompanhamentosMensais->firstWhere('ocorrencia_id', $ocorrencia->id) : null;
                            $analise = in_array($fluxo, ['fatores', 'evento'], true) ? $analises2->firstWhere('ocorrencia_id', $ocorrencia->id) : null;
                            $rotaAcao = $etapa['rota'];
                            $rotuloAcao = $etapa['rotulo'];
                            $acaoIndisponivel = !$etapa['disponivel'] || !$rotaAcao;
                            // Só vem preenchido no acompanhamento mensal do HSS (unidade 7).
                            $revisaoVencida = !empty($etapa['revisaoVencida']);
                        @endphp
                        <tr class="oc-row oc-decision-{{ in_array((int) $tipo, [1, 2, 3], true) ? $tipo : 'other' }}" data-ocorrencia-id="{{ $ocorrencia->id }}">
                            <td id="numero{{ $indice }}"><a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank" rel="noopener" aria-label="Visualizar ocorrência {{ $ocorrencia->numero }}"><i class="bi bi-search"></i></a><b>{{ $ocorrencia->numero }}</b></td>
                            <td id="ocorrencia{{ $indice }}">{{ $ocorrencia->ocorrencia_desc }}</td>
                            <td id="deliberacao{{ $indice }}"><span class="oc-decision-label">{{ \App\Support\DeliberacaoOcorrencia::descricao($tipo) }}</span></td>
                            <td id="descricaoOcorrencia{{ $indice }}" style="display:none">{{ $ocorrencia->descricao_ocorren }}</td>
                            <td id="classificacaoOcorrencia{{ $indice }}" style="display:none">{{ $ocorrencia->classificacao_ocorrencia_desc }}</td>
                            <td id="classificacaoDano{{ $indice }}" style="display:none">{{ $ocorrencia->classificacao_dano_desc }}</td>
                            <td id="setorNotificante{{ $indice }}" style="display:none">{{ $ocorrencia->setor_notificante_desc }}</td>
                            <td id="setorNotificado{{ $indice }}" style="display:none">{{ $ocorrencia->setor_notificado_desc }}</td>
                            <td id="lastUpdate{{ $indice }}" align="center">{{ $ocorrencia->updated_at ? date('d/m/Y', strtotime($ocorrencia->updated_at)) : '—' }}</td>
                            <td id="nextUpdate{{ $indice }}" align="center" class="{{ $revisaoVencida ? 'og-next-update-vencida' : '' }}">{{ $revisao && $revisao->data_revisao ? date('d/m/Y', strtotime($revisao->data_revisao)) : '—' }}</td>
                            <td id="prazo{{ $indice }}" align="center">{{ $analise && $analise->prazo ? date('d/m/Y', strtotime($analise->prazo)) : '—' }}</td>
                            <td id="status{{ $indice }}" align="center">
                                <span class="og-status og-status-{{ (int) $ocorrencia->status }}">{{ $statusNomes[$ocorrencia->status] ?? 'Não informado' }}</span>
                                @if(!empty($etapa['reprovada']))
                                <br><span class="og-status og-status-6 og-status-reprovada" title="Reprovada pela qualidade: as etapas devem ser refeitas"><i class="bi bi-arrow-counterclockwise"></i> Refazer etapas</span>
                                @endif
                            </td>
                            <td class="og-action" align="center">
                              @if($acaoIndisponivel)
                                <span class="og-action-pending"><i class="bi bi-clock"></i> {{ $etapa['pendencia'] ?? 'Aguardar liberação' }}</span>
                              @else
                                <a class="btn ov-btn ov-btn-primary og-action-button {{ $revisaoVencida ? 'og-action-button-vencida' : '' }}" href="{{ route($rotaAcao, $ocorrencia->id) }}" @if($revisaoVencida) title="Próxima atualização vencida" @endif>{{ $rotuloAcao }} <i class="bi bi-arrow-right"></i></a>
                              @endif
                            </td>
                        </tr>
                        @endforeach
                        @if($registros->isEmpty())
                        <tr><td colspan="{{ count($colunas) + 1 }}" class="ov-empty-state"><span class="ov-empty-icon"><i class="bi bi-inbox"></i></span><strong>Nenhuma ocorrência encontrada</strong><span>Não há registros para exibir com os critérios atuais.</span></td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<div class="modal fade oc-filter-modal" id="modalFiltrosGestor" tabindex="-1" aria-labelledby="modalFiltrosGestorTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="oc-filter-heading">
                    <span class="oc-filter-heading-icon"><i class="bi bi-funnel"></i></span>
                    <div>
                        <span class="ov-eyebrow">CONSULTA DE OCORRÊNCIAS</span>
                        <h2 class="modal-title" id="modalFiltrosGestorTitulo">Filtrar registros</h2>
                        <p>Combine os critérios para encontrar suas ocorrências.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formFiltrosGestor" method="GET" action="{{ route('listagemOcorrencias') }}">
                    @if(request('numero'))<input type="hidden" name="numero" value="{{ request('numero') }}">@endif
                    <fieldset class="oc-filter-section">
                        <legend><i class="bi bi-check2-square"></i> Situação e deliberação</legend>
                        <div class="oc-filter-grid">
                            <label class="oc-filter-field">Deliberação
                                <select class="form-select" name="deliberacao">
                                    <option value="">Todas as deliberações</option>
                                    @foreach($tipos as $codigo => $tipo)
                                    <option value="{{ $codigo }}" @selected((string) request('deliberacao') === (string) $codigo)>{{ $tipo['nome'] }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="oc-filter-field">Status
                                <select class="form-select" name="status">
                                    <option value="">Todos os status</option>
                                    @foreach($statusNomes as $codigo => $nome)
                                    <option value="{{ $codigo }}" @selected((string) request('status') === (string) $codigo)>{{ $nome }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div class="modal-footer">
                <a class="btn ov-btn ov-btn-secondary" href="{{ route('listagemOcorrencias') }}">Limpar filtros</a>
                <button type="button" class="btn ov-btn ov-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" form="formFiltrosGestor" class="btn ov-btn ov-btn-primary text-white"><i class="bi bi-funnel"></i> Aplicar filtros</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade ov-export-modal" id="modalExportacao" tabindex="-1" data-export-url="{{ route('generateCSV') }}" aria-labelledby="modalExportacaoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <div class="modal-header"><div class="ov-export-modal-heading"><span class="ov-export-modal-icon"><i class="bi bi-file-earmark-spreadsheet"></i></span><div><h5 class="modal-title" id="modalExportacaoLabel">Exportação personalizada</h5><p>Configure os campos que deseja incluir no arquivo CSV.</p></div></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body">
            <div class="ov-export-info"><i class="bi bi-info-circle"></i><span>A seleção para exportação não altera as colunas exibidas na tabela.</span></div>
            <div class="ov-export-selection-header"><div><h6>Campos disponíveis</h6><span id="ovExportSelectedCount">0 campos selecionados</span></div><button type="button" id="ovExportSelectAll" class="ov-export-select-all">Selecionar todos</button></div>
            <div class="ov-export-fields">
                @foreach($camposCsv as $chave => $rotulo)
                <label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="{{ $chave }}" {{ in_array($chave, ['numeroFilter', 'ocorrenciaFilter', 'statusOcorrenciaFilter'], true) ? 'checked' : '' }}><span>{{ $rotulo }}</span></label>
                @endforeach
            </div>
            <div class="ov-export-summary"><i class="bi bi-check2-circle"></i><span><strong id="ovExportSummaryCount">3</strong> campos selecionados para exportação.</span></div>
            <p id="ovExportFeedback" class="ov-export-feedback" role="status" aria-live="polite"></p>
        </div>
        <div class="modal-footer"><button type="button" class="btn ov-btn ov-btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="button" class="btn ov-btn ov-btn-export" id="btnConfirmarExportacao"><i class="bi bi-download"></i> Exportar CSV</button></div>
    </div></div>
</div>
@endsection
