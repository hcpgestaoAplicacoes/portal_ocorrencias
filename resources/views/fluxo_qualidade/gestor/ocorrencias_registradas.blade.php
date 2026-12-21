@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ocorrencias-validacao.css') }}">
<link rel="stylesheet" href="{{ asset('css/ocorrencias-consulta.css') }}">
<link rel="stylesheet" href="{{ asset('css/gestor-listagem.css') }}?v={{ filemtime(public_path('css/gestor-listagem.css')) }}">
<link rel="stylesheet" href="{{ asset('css/gestor-registradas.css') }}?v={{ filemtime(public_path('css/gestor-registradas.css')) }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/tableFilters.js') }}"></script>
<script src="{{ asset('js/tableExport.js') }}"></script>
@endpush

@php
    // Cartões, coluna e filtro usam as mesmas deliberações da listagem da qualidade.
    $tipos = collect($deliberacoes)
        ->map(fn ($nome, $codigo) => ['nome' => $nome, 'icone' => \App\Support\DeliberacaoOcorrencia::icone($codigo)])
        ->all();
    $statusNomes = [0 => 'Não iniciada', 1 => 'Encerrada', 2 => 'Em andamento', 3 => 'Atrasada', 4 => 'Improcedente', 5 => 'Encerrada inconclusiva', 6 => 'Reprovada'];
    $colunas = [
        'numero' => 'Número', 'dataOcorrencia' => 'Data da ocorrência', 'dataRelato' => 'Data do relato',
        'setorNotificante' => 'Setor notificante', 'setorNotificado' => 'Setor notificado',
        'nomePaciente' => 'Nome do paciente', 'dataNascimento' => 'Data de nascimento', 'registro' => 'Registro',
        'notificacao' => 'Notificação', 'ocorrencia' => 'Ocorrência', 'descricaoOcorrencia' => 'Descrição da ocorrência',
        'descricaoEvento' => 'Descrição do evento', 'acaoCorretiva' => 'Ação corretiva imediata',
        'dataAcaoCorretiva' => 'Data da ação corretiva', 'responsavelAcao' => 'Responsável pela ação',
        'classificacaoOcorrencia' => 'Classificação da ocorrência', 'classificacaoDano' => 'Classificação do dano',
        'classificacaoTipoIncidente' => 'Tipo de incidente', 'processo' => 'Processo do incidente',
        'problema' => 'Problema do incidente', 'gestor' => 'Gestor', 'abertura' => 'Abertura',
        'deliberacaoOcorrencia' => 'Deliberação', 'statusOcorrencia' => 'Status',
        'devolutivaQualidade' => 'Devolutiva da qualidade',
    ];
    $colunasIniciais = ['numero', 'ocorrencia', 'gestor', 'abertura', 'deliberacaoOcorrencia', 'statusOcorrencia', 'devolutivaQualidade'];
    $camposCsv = [
        'numeroFilter' => 'Número', 'dataOcorrenciaFilter' => 'Data da ocorrência',
        'setorNotificanteFilter' => 'Setor notificante', 'setorNotificadoFilter' => 'Setor notificado',
        'nomePacienteFilter' => 'Nome do paciente', 'dataNascimentoFilter' => 'Data de nascimento',
        'registroFilter' => 'Registro', 'notificacaoFilter' => 'Notificação', 'ocorrenciaFilter' => 'Ocorrência',
        'descricaoOcorrenciaFilter' => 'Descrição da ocorrência', 'descricaoEventoFilter' => 'Descrição do evento',
        'acaoCorretivaFilter' => 'Ação corretiva imediata', 'dataAcaoCorretivaFilter' => 'Data da ação corretiva',
        'responsavelAcaoFilter' => 'Responsável pela ação', 'classificacaoOcorrenciaFilter' => 'Classificação da ocorrência',
        'classificacaoDanoFilter' => 'Classificação do dano', 'classificacaoTipoIncidenteFilter' => 'Tipo de incidente',
        'processoFilter' => 'Processo do incidente', 'problemaFilter' => 'Problema do incidente',
        'aberturaFilter' => 'Abertura', 'gestorFilter' => 'Gestor',
        'deliberacaoOcorrenciaFilter' => 'Deliberação', 'statusOcorrenciaFilter' => 'Status',
    ];
    $formatarData = fn ($data) => $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '—';
@endphp

@section('content')
<div class="ocorrencias-validacao-page gestor-listagem-page gestor-registradas-page">
    <div class="ov-content">
        <header class="ov-page-heading"><div class="ov-heading-icon"><i class="bi bi-archive"></i></div><div class="ov-heading-content"><span class="ov-eyebrow">GESTÃO DE OCORRÊNCIAS</span><h1 class="ov-title">Ocorrências registradas</h1><p class="ov-subtitle">Consulte o histórico das ocorrências atribuídas a você.</p></div></header>

        <section class="oc-metrics" aria-labelledby="registradas-metrics-title"><div class="oc-metrics-heading"><div><span class="ov-eyebrow">VISÃO GERAL</span><h2 id="registradas-metrics-title">Ocorrências por deliberação</h2><p>Totais dos registros encontrados com os filtros atuais.</p></div><span class="oc-metrics-total"><i class="bi bi-collection"></i> {{ number_format($qtd, 0, ',', '.') }} {{ $qtd === 1 ? 'ocorrência' : 'ocorrências' }}</span></div>
            @if($qtd > 0)<div class="oc-metrics-grid">@foreach($tipos as $codigo => $tipo)@php $total = (int) ($metricas[$codigo] ?? 0); @endphp<article class="oc-metric-card oc-decision-{{ $codigo }}"><span class="oc-metric-icon"><i class="bi {{ $tipo['icone'] }}"></i></span><div class="oc-metric-body"><span class="oc-metric-label">{{ $tipo['nome'] }}</span><div class="oc-metric-values"><strong>{{ number_format($total, 0, ',', '.') }}</strong><span>{{ number_format($total * 100 / $qtd, 1, ',', '.') }}% do total</span></div><span class="oc-metric-track" aria-hidden="true"><span style="width: {{ $total * 100 / $qtd }}%"></span></span></div></article>@endforeach</div>
            @else<div class="oc-metrics-empty"><i class="bi bi-inbox"></i> Nenhuma ocorrência encontrada para os filtros atuais.</div>@endif
        </section>

        <section class="ov-toolbar-card" aria-label="Pesquisa e opções da listagem"><div class="ov-toolbar-top"><a href="{{ route('home') }}" class="btn ov-btn ov-btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a><form class="ov-search-form" role="search" method="GET" action="{{ route('listagemOcorrenciasRegistradas') }}"><label class="ov-search-field"><i class="bi bi-hash"></i><input class="form-control" type="search" placeholder="Número da ocorrência" name="numero" value="{{ request('numero') }}" aria-label="Número da ocorrência"></label>@if(request('deliberacao'))<input type="hidden" name="deliberacao" value="{{ request('deliberacao') }}">@endif @if(request()->has('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif<button class="btn ov-btn ov-btn-primary" type="submit"><i class="bi bi-search"></i> Pesquisar</button><a href="{{ route('listagemOcorrenciasRegistradas') }}" class="btn ov-btn ov-btn-secondary">Limpar filtros</a></form></div>
            <div class="ov-toolbar-bottom"><div class="ov-results-context"><i class="bi bi-info-circle"></i><span>Personalize as colunas da tabela e os campos da exportação.</span></div><div class="ov-toolbar-actions"><div class="dropdown ov-columns-dropdown"><button type="button" class="btn ov-btn ov-btn-filter" id="btnFiltrosColunas" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"><i class="bi bi-layout-three-columns"></i> Filtrar colunas <i class="bi bi-chevron-down ov-filter-chevron"></i></button><ul class="dropdown-menu dropdown-menu-end ov-columns-menu" aria-labelledby="btnFiltrosColunas"><li class="dropdown-header">Colunas da tabela</li><li><hr class="dropdown-divider"></li>@foreach($colunas as $chave => $rotulo)<li><label class="dropdown-item ov-column-option"><input type="checkbox" id="check{{ ucfirst($chave) }}" data-column="{{ $chave }}" {{ in_array($chave, $colunasIniciais, true) ? 'checked' : '' }}><span>{{ $rotulo }}</span></label></li>@endforeach</ul></div><button type="button" class="btn ov-btn ov-btn-filter" data-bs-toggle="modal" data-bs-target="#modalFiltrosRegistradas"><i class="bi bi-funnel"></i> Filtrar registros</button><button type="button" class="btn ov-btn ov-btn-export" data-bs-toggle="modal" data-bs-target="#modalExportacao"><i class="bi bi-file-earmark-spreadsheet"></i> Exportar CSV</button></div></div>
        </section>

        <section class="ov-list-card"><div class="ov-list-card-header"><div class="ov-list-heading"><span class="ov-list-icon"><i class="bi bi-list-ul"></i></span><div><h2>Histórico de ocorrências</h2><p>{{ $qtd }} {{ $qtd === 1 ? 'registro encontrado' : 'registros encontrados' }}.</p></div></div><span class="ov-list-tag"><i class="bi bi-person-check"></i> Gestor</span></div><div class="ov-table-scroll"><table class="table table-hover align-middle ov-table"><caption class="visually-hidden">Ocorrências registradas atribuídas ao gestor.</caption><thead><tr align="center">@foreach($colunas as $chave => $rotulo)<th id="{{ $chave }}"  align="center" {{ in_array($chave, $colunasIniciais, true) ? '' : 'style=display:none;' }}>{{ $rotulo }}</th>@endforeach</tr></thead><tbody>
            @foreach($ocorrenciasReg as $indice => $ocorrencia)
            @php
                $deliberacaoCodigo = (int) ($ocorrencia->deliberacao_codigo ?? $ocorrencia->deliberacao);
                $deliberacao = \App\Support\DeliberacaoOcorrencia::descricao($deliberacaoCodigo);
                $status = $statusNomes[$ocorrencia->status] ?? 'Não informado';
                // Devolutiva da qualidade (aprovação ou reprovação) desta ocorrência.
                $devolutiva = ($devolutivas ?? collect())->get($ocorrencia->id);
                $valores = [
                    'dataOcorrencia' => $formatarData($ocorrencia->data_ocorrencia), 'dataRelato' => $formatarData($ocorrencia->data_relato),
                    'setorNotificante' => $ocorrencia->processo_desc, 'setorNotificado' => $ocorrencia->origem_desc,
                    'nomePaciente' => $ocorrencia->nome_paciente, 'dataNascimento' => $formatarData($ocorrencia->data_nascimento),
                    'registro' => $ocorrencia->registro, 'notificacao' => $ocorrencia->notificacao_desc,
                    'ocorrencia' => $ocorrencia->ocorrencia_desc, 'descricaoOcorrencia' => $ocorrencia->descricao_ocorren,
                    'descricaoEvento' => $ocorrencia->descricao_evento, 'acaoCorretiva' => $ocorrencia->acao_corretiva,
                    'dataAcaoCorretiva' => $formatarData($ocorrencia->data_acao_corretiva), 'responsavelAcao' => $ocorrencia->responsavel_acao,
                    'classificacaoOcorrencia' => $ocorrencia->classificacao_ocorrencia_desc, 'classificacaoDano' => $ocorrencia->classificacao_dano_desc,
                    'classificacaoTipoIncidente' => $ocorrencia->tipo_incidente_desc, 'processo' => $ocorrencia->processo_tipo_incidente_desc,
                    'problema' => $ocorrencia->problema_tipo_incidente_desc, 'gestor' => $ocorrencia->nome_gestor,
                    'abertura' => $formatarData($ocorrencia->created_at), 'deliberacaoOcorrencia' => $deliberacao,
                    'statusOcorrencia' => $status,
                ];
            @endphp
            <tr class="oc-row oc-decision-{{ in_array($deliberacaoCodigo, \App\Support\DeliberacaoOcorrencia::codigos(), true) ? $deliberacaoCodigo : 'other' }}" data-ocorrencia-id="{{ $ocorrencia->id }}" align="center">
                @foreach($colunas as $chave => $rotulo)
                <td id="{{ $chave }}{{ $indice }}" {{ in_array($chave, $colunasIniciais, true) ? '' : 'style=display:none;' }}>
                    @if($chave === 'numero')<a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank" rel="noopener" aria-label="Visualizar ocorrência {{ $ocorrencia->numero }}"><i class="bi bi-search"></i></a><b>{{ $ocorrencia->numero }}</b>
                    @elseif($chave === 'deliberacaoOcorrencia')<span class="gr-decision-label">{{ $deliberacao }}</span>
                    @elseif($chave === 'statusOcorrencia')<span class="og-status og-status-{{ (int) $ocorrencia->status }}">{{ $status }}</span>
                    @elseif($chave === 'devolutivaQualidade')
                        @if($devolutiva)
                            <button type="button" class="btn ov-btn gr-feedback-btn gr-feedback-{{ $devolutiva['tipo'] }}" data-bs-toggle="modal" data-bs-target="#devolutiva{{ $ocorrencia->id }}">
                                <i class="bi {{ $devolutiva['tipo'] === 'aprovada' ? 'bi-check2-circle' : 'bi-clipboard-x' }}"></i>
                                {{ $devolutiva['tipo'] === 'aprovada' ? 'Tratativa aprovada' : 'Tratativa reprovada' }}
                            </button>
                        @else
                            —
                        @endif
                    @else{{ filled($valores[$chave] ?? null) ? $valores[$chave] : '—' }}@endif
                </td>
                @endforeach
            </tr>
            @endforeach
            @if($ocorrenciasReg->isEmpty())<tr><td colspan="{{ count($colunas) }}" class="ov-empty-state"><span class="ov-empty-icon"><i class="bi bi-inbox"></i></span><strong>Nenhuma ocorrência encontrada</strong><span>Não há registros para exibir com os critérios atuais.</span></td></tr>@endif
        </tbody></table></div></section>
    </div>
</div>

{{-- Justificativa da qualidade de cada ocorrência com devolutiva registrada. --}}
@foreach($ocorrenciasReg as $ocorrencia)
    @php $devolutiva = ($devolutivas ?? collect())->get($ocorrencia->id); @endphp
    @if($devolutiva)
    <div class="modal fade gr-feedback-modal" id="devolutiva{{ $ocorrencia->id }}" tabindex="-1" aria-labelledby="devolutivaTitulo{{ $ocorrencia->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="ov-eyebrow">OCORRÊNCIA {{ $ocorrencia->numero }}</span>
                        <h2 class="modal-title" id="devolutivaTitulo{{ $ocorrencia->id }}">
                            {{ $devolutiva['tipo'] === 'aprovada' ? 'Tratativa aprovada' : 'Tratativa reprovada' }}
                        </h2>
                        <p>Devolutiva registrada em {{ $formatarData($devolutiva['data']) }} pelo setor da Qualidade.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <span class="gr-feedback-label">Justificativa</span>
                    <p class="gr-feedback-text">{{ $devolutiva['justificativa'] }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn ov-btn ov-btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

<div class="modal fade oc-filter-modal" id="modalFiltrosRegistradas" tabindex="-1" aria-labelledby="modalFiltrosRegistradasTitulo" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><div class="oc-filter-heading"><span class="oc-filter-heading-icon"><i class="bi bi-funnel"></i></span><div><span class="ov-eyebrow">CONSULTA DE OCORRÊNCIAS</span><h2 class="modal-title" id="modalFiltrosRegistradasTitulo">Filtrar registros</h2><p>Combine os critérios para consultar o histórico.</p></div></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div><div class="modal-body"><form id="formFiltrosRegistradas" method="GET" action="{{ route('listagemOcorrenciasRegistradas') }}">@if(request('numero'))<input type="hidden" name="numero" value="{{ request('numero') }}">@endif<fieldset class="oc-filter-section"><legend><i class="bi bi-check2-square"></i> Situação e deliberação</legend><div class="oc-filter-grid"><label class="oc-filter-field">Deliberação<select class="form-select" name="deliberacao"><option value="">Todas as deliberações</option>@foreach($tipos as $codigo => $tipo)<option value="{{ $codigo }}" @selected((string) request('deliberacao') === (string) $codigo)>{{ $tipo['nome'] }}</option>@endforeach</select></label><label class="oc-filter-field">Status<select class="form-select" name="status"><option value="">Todos os status</option>@foreach($statusNomes as $codigo => $nome)<option value="{{ $codigo }}" @selected((string) request('status') === (string) $codigo)>{{ $nome }}</option>@endforeach</select></label></div></fieldset></form></div><div class="modal-footer"><a class="btn ov-btn ov-btn-secondary" href="{{ route('listagemOcorrenciasRegistradas') }}">Limpar filtros</a><button type="button" class="btn ov-btn ov-btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" form="formFiltrosRegistradas" class="btn ov-btn ov-btn-primary"><i class="bi bi-funnel"></i> Aplicar filtros</button></div></div></div></div>

<div class="modal fade ov-export-modal" id="modalExportacao" tabindex="-1" data-export-url="{{ route('generateCSV') }}" aria-labelledby="modalExportacaoLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content"><div class="modal-header"><div class="ov-export-modal-heading"><span class="ov-export-modal-icon"><i class="bi bi-file-earmark-spreadsheet"></i></span><div><h5 class="modal-title" id="modalExportacaoLabel">Exportação personalizada</h5><p>Configure os campos que deseja incluir no arquivo CSV.</p></div></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div><div class="modal-body"><div class="ov-export-info"><i class="bi bi-info-circle"></i><span>A seleção para exportação não altera as colunas exibidas na tabela.</span></div><div class="ov-export-selection-header"><div><h6>Campos disponíveis</h6><span id="ovExportSelectedCount">0 campos selecionados</span></div><button type="button" id="ovExportSelectAll" class="ov-export-select-all">Selecionar todos</button></div><div class="ov-export-fields">@foreach($camposCsv as $chave => $rotulo)<label class="ov-export-field"><input type="checkbox" name="campos_exportacao[]" data-filter="{{ $chave }}" {{ in_array($chave, ['numeroFilter', 'ocorrenciaFilter', 'statusOcorrenciaFilter'], true) ? 'checked' : '' }}><span>{{ $rotulo }}</span></label>@endforeach</div><div class="ov-export-summary"><i class="bi bi-check2-circle"></i><span><strong id="ovExportSummaryCount">3</strong> campos selecionados para exportação.</span></div><p id="ovExportFeedback" class="ov-export-feedback" role="status" aria-live="polite"></p></div><div class="modal-footer"><button type="button" class="btn ov-btn ov-btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="button" class="btn ov-btn ov-btn-export" id="btnConfirmarExportacao"><i class="bi bi-download"></i> Exportar CSV</button></div></div></div></div>
@endsection
