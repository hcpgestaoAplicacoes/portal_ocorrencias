@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/index-graphics.css') }}?v={{ filemtime(public_path('css/index-graphics.css')) }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/index-graphics.js') }}?v={{ filemtime(public_path('js/index-graphics.js')) }}"></script>
@endpush

@section('content')
@php
    $graficos = [
        'total_notificacoes' => ['Total de notificações', 'bi-bell'],
        'classificacao_ocorrencia' => ['Tipo de ocorrência', 'bi-tags'],
        'classificacao_dano' => ['Classificação do dano', 'bi-heart-pulse'],
        'tipo_incidente' => ['Tipo de incidente', 'bi-shield-exclamation'],
        'setor_notificante' => ['Setor notificante', 'bi-building-up'],
        'setor_notificado' => ['Setor notificado', 'bi-building-down'],
        'evasoes' => ['Total de evasões', 'bi-box-arrow-right'],
        'status' => ['Status', 'bi-activity'],
        'ocorrencia' => ['Ocorrência', 'bi-clipboard2-pulse'],
        'descricao' => ['Descrição', 'bi-card-text'],
        'relatorio' => ['Relatório por filtros', 'bi-funnel'],
        'gestao_risco' => ['Gestão de risco por setor', 'bi-clipboard2-data'],
        'relatorios_farmacia' => ['Medicamentos e farmácia', 'bi-capsule-pill'],
    ];
    $graficoSolicitado = request('grafico');
    $graficoInicial = is_string($graficoSolicitado) && isset($graficos[$graficoSolicitado]) ? $graficoSolicitado : 'total_notificacoes';
@endphp

<div class="graphics-page" id="graphicsPage" data-url="{{ route('index_graphics.data') }}" data-risk-print-url="{{ route('index_graphics.gestao_risco.imprimir') }}" data-initial="{{ $graficoInicial }}" data-current-month="{{ now('America/Recife')->month }}" data-current-year="{{ now('America/Recife')->year }}">
    <header class="graphics-header">
        <div class="graphics-header-icon"><i class="bi bi-bar-chart-line"></i></div>
        <div>
            <span class="graphics-eyebrow">INDICADORES DA UNIDADE</span>
            <h1>Gráficos e relatórios</h1>
            <p>Explore os dados das ocorrências sem sair desta página.</p>
        </div>
        <a href="{{ route('home') }}" class="graphics-back"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="graphics-layout">
        <nav class="graphics-navigation" aria-label="Escolher gráfico">
            <div class="graphics-navigation-heading"><span>VISUALIZAÇÕES</span><strong>Selecione um indicador</strong></div>
            @foreach ($graficos as $chave => [$titulo, $icone])
                <button type="button" class="graphics-nav-item {{ $chave === $graficoInicial ? 'is-active' : '' }}" data-graph="{{ $chave }}" aria-pressed="{{ $chave === $graficoInicial ? 'true' : 'false' }}">
                    <i class="bi {{ $icone }}"></i><span>{{ $titulo }}</span><i class="bi bi-chevron-right graphics-nav-arrow"></i>
                </button>
            @endforeach
        </nav>

        <div class="graphics-main">
            <section class="graphics-filter-card" aria-labelledby="graphics-filters-title">
                <div class="graphics-section-heading"><div><span class="graphics-eyebrow">PESQUISA</span><h2 id="graphics-filters-title">Filtrar dados</h2></div><span class="graphics-section-icon"><i class="bi bi-funnel"></i></span></div>
                <form id="graphicsFilters" novalidate>
                    <div class="graphics-filter-grid" id="graphicsDateFilters">
                        <label>Mês<select name="mes" class="form-select"><option value="">Todos os meses</option>@foreach ([1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'] as $numero => $nome)<option value="{{ $numero }}" @selected((string) request('mes') === (string) $numero)>{{ $nome }}</option>@endforeach</select></label>
                        <label>Ano<input type="number" name="ano" class="form-control" min="2000" max="2100" placeholder="Todos os anos" value="{{ request('ano') }}"></label>
                    </div>

                    <div class="graphics-risk-filter" id="graphicsRiskFilter" hidden>
                        <label>Setor notificado
                            <select name="setor_risco_id" class="form-select">
                                <option value="">Todos os setores do relatório</option>
                                @foreach ($setoresRisco as $setor)
                                    <option value="{{ $setor['origem_id'] }}" @disabled($setor['origem_id'] === null) @selected(request('origem_id') !== null && in_array((int) request('origem_id'), $setor['origem_ids'] ?? [$setor['origem_id']], true))>{{ $setor['titulo'] }}{{ $setor['origem_id'] === null ? ' · ID pendente' : '' }}</option>
                                @endforeach
                            </select>
                        </label>
                        <p>Panorama mensal por setor notificado, com classificações e indicadores calculados das ocorrências.</p>
                    </div>

                    <p class="graphics-pharmacy-filter-note" id="graphicsPharmacyFilterNote" hidden>Selecione um mês e um ano para gerar cada relatório. A lista de ocorrências usa o mês escolhido; o resumo mostra todos os meses do ano.</p>

                    <div class="graphics-report-filters" id="graphicsReportFilters" hidden>
                        <div class="graphics-filter-grid">
                            <label>Tipo de período<select name="periodo" class="form-select"><option value="">Todo o período</option><option value="mensal" @selected(request('periodo') === 'mensal')>Mensal</option><option value="trimestral" @selected(request('periodo') === 'trimestral')>Trimestral</option><option value="anual" @selected(request('periodo') === 'anual')>Anual</option></select></label>
                            <label>Mês e ano de referência<input type="month" name="referencia" class="form-control" value="{{ is_string(request('referencia')) ? request('referencia') : '' }}"></label>
                            <label>Setor notificado<select name="origem_id" class="form-select"><option value="">Todos</option>@foreach($origens as $item)<option value="{{ $item->id }}" @selected((string) request('origem_id') === (string) $item->id)>{{ $item->descricao }}</option>@endforeach</select></label>
                            <label>Setor notificante<select name="processo_id" class="form-select"><option value="">Todos</option>@foreach($processos as $item)<option value="{{ $item->id }}" @selected((string) request('processo_id') === (string) $item->id)>{{ $item->descricao }}</option>@endforeach</select></label>
                            <label>Ocorrência relacionada<select name="ocorrencia_id" class="form-select"><option value="">Todas</option>@foreach($tiposOcorrencia as $item)<option value="{{ $item->id }}" @selected((string) request('ocorrencia_id') === (string) $item->id)>{{ $item->descricao }}</option>@endforeach</select></label>
                            <label>Descrição<select name="descricao_id" class="form-select"><option value="">Todas</option>@foreach($descricoes as $item)<option value="{{ $item->id }}" @selected((string) request('descricao_id') === (string) $item->id)>{{ $item->descricao }}</option>@endforeach</select></label>
                            <label>Classificação<select name="classificacao_ocorrencia_id" class="form-select"><option value="">Todas</option>@foreach($classificacoes as $item)<option value="{{ $item->id }}" @selected((string) request('classificacao_ocorrencia_id') === (string) $item->id)>{{ $item->descricao }}</option>@endforeach</select></label>
                        </div>
                    </div>

                    <div class="graphics-filter-actions"><button type="button" id="graphicsClear" class="graphics-button graphics-button-secondary">Limpar filtros</button><button type="submit" class="graphics-button graphics-button-primary"><i class="bi bi-search"></i> Pesquisar</button></div>
                </form>
            </section>

            <section class="graphics-result-card" aria-labelledby="graphics-result-title">
                <div class="graphics-section-heading"><div><span class="graphics-eyebrow">RESULTADO</span><h2 id="graphics-result-title">{{ $graficos[$graficoInicial][0] }}</h2><p id="graphicsPeriodLabel">Todos os períodos</p></div><div class="graphics-result-actions"><button type="button" id="graphicsPrint" class="graphics-button graphics-button-secondary"><i class="bi bi-printer"></i> <span>Imprimir gráfico</span></button></div></div>
                <div id="graphicsFeedback" class="graphics-feedback" role="status" aria-live="polite">Carregando dados...</div>
                <div id="graphicsTotal" class="graphics-total mb-4" hidden><span>Total encontrado</span><strong id="graphicsTotalValue">0</strong></div>
                <div id="graphicsChartWrap" class="graphics-chart-wrap" hidden><canvas id="graphicsChart" role="img" aria-label="Gráfico de ocorrências"></canvas></div>
                <section id="graphicsRankingPanel" class="graphics-ranking" aria-labelledby="graphicsRankingTitle" hidden>
                    <header class="graphics-ranking-header">
                        <img src="{{ asset('imagens/gestao2.png') }}" alt="Logo Gestão HCP" class="graphics-ranking-logo">
                        <div class="graphics-ranking-heading"><span class="graphics-eyebrow">QUALIDADE E SEGURANÇA</span><h3 id="graphicsRankingTitle">Ranking de setores notificantes</h3><p>Os cinco setores com mais ocorrências registradas em <strong id="graphicsRankingPeriod">todos os períodos</strong>.</p></div>
                        <button type="button" id="graphicsPrintRank" data-base-url="{{ route('index_graphics.imprimir_rank') }}" class="graphics-button graphics-button-primary"><i class="bi bi-printer"></i> Imprimir rank</button>
                    </header>
                    <div id="graphicsRankingEmpty" class="graphics-ranking-empty" hidden>Nenhum setor notificante registrou ocorrências no período selecionado.</div>
                    <div id="graphicsRankingContent" hidden>
                        <div class="graphics-ranking-subtitle">PÓDIO DOS SETORES</div>
                        <div id="graphicsPodium" class="graphics-podium"></div>
                        <div id="graphicsRankingRemainder" class="graphics-ranking-remainder"></div>
                    </div>
                    <footer class="graphics-ranking-footer">Critério: quantidade de ocorrências por setor notificante. Em caso de empate, ordem alfabética.</footer>
                </section>
                <div id="graphicsReport" class="graphics-report" hidden>
                    <div class="graphics-report-summary"><span>Registros encontrados</span><strong id="graphicsReportTotal">0</strong></div>
                    <div class="graphics-table-scroll"><table class="table table-hover align-middle"><thead><tr><th>Número</th><th>Data</th><th>Setor notificado</th><th>Setor notificante</th><th>Ocorrência</th><th>Descrição</th><th>Classificação</th></tr></thead><tbody id="graphicsReportRows"></tbody></table></div>
                    <div class="graphics-pagination"><button type="button" id="graphicsPrev" class="graphics-button graphics-button-secondary">Anterior</button><span id="graphicsPageLabel"></span><button type="button" id="graphicsNext" class="graphics-button graphics-button-secondary">Próxima</button></div>
                </div>
                <div id="graphicsRiskReport" class="graphics-risk-report" hidden></div>
                <div id="graphicsPharmacyReports" class="graphics-pharmacy-reports" hidden>
                    <p>Escolha um dos três modelos para abrir a prévia, conferir os dados e imprimir.</p>
                    @foreach ($relatoriosFarmacia as $chave => $relatorio)
                        <article class="graphics-pharmacy-card">
                            <span class="graphics-pharmacy-card-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div><h3>{{ $relatorio['titulo'] }}</h3><p>{{ $relatorio['descricao'] }}</p></div>
                            <a class="graphics-button graphics-button-primary" data-pharmacy-report href="{{ route('index_graphics.relatorios_farmacia.imprimir', ['tipo' => $chave, 'mes' => request('mes') ?: now('America/Recife')->month, 'ano' => request('ano') ?: now('America/Recife')->year]) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-text"></i> Gerar relatório</a>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
