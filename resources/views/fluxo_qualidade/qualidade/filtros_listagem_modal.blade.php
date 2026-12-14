@php
    $registro = $modalTipo === 'Registro';
    $prefixo = $registro ? 'filtroRegistro' : 'filtroAcoes';
    $titulo = $registro ? 'Filtrar por registro' : 'Filtrar por ações';
    $valores = request()->input($prefixo, []);
@endphp
<div class="modal fade oc-filter-modal" id="filtro{{ $modalTipo }}" tabindex="-1" aria-labelledby="filtro{{ $modalTipo }}Titulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="oc-filter-heading">
                    <span class="oc-filter-heading-icon"><i class="bi {{ $registro ? 'bi-clipboard2-data' : 'bi-lightning-charge' }}"></i></span>
                    <div>
                        <span class="ov-eyebrow">CONSULTA DE OCORRÊNCIAS</span>
                        <h2 class="modal-title" id="filtro{{ $modalTipo }}Titulo">{{ $titulo }}</h2>
                        <p>Combine critérios para encontrar as ocorrências desejadas.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formFiltro{{ $modalTipo }}" action="{{ route('listagemOcorrenciasQualidade') }}" method="GET">
                    <fieldset class="oc-filter-section">
                        <legend><i class="bi bi-calendar3"></i> Período</legend>
                        <div class="oc-filter-grid">
                            @foreach([
                                'data_abertura' => 'Abertura',
                                'finalizada_data' => 'Finalização',
                            ] as $campo => $rotulo)
                                <div class="oc-filter-range">
                                    <span class="oc-filter-label">{{ $rotulo }}</span>
                                    <div class="oc-filter-date-pair">
                                        <label>De <input class="form-control" type="date" name="{{ $prefixo }}[{{ $campo }}_inicio]" value="{{ $valores[$campo.'_inicio'] ?? '' }}"></label>
                                        <label>Até <input class="form-control" type="date" name="{{ $prefixo }}[{{ $campo }}_fim]" value="{{ $valores[$campo.'_fim'] ?? '' }}"></label>
                                    </div>
                                </div>
                            @endforeach
                            @unless($registro)
                                <label class="oc-filter-field">Data da ocorrência
                                    <input class="form-control" type="date" name="{{ $prefixo }}[data_ocorrencia]" value="{{ $valores['data_ocorrencia'] ?? '' }}">
                                </label>
                            @endunless
                        </div>
                    </fieldset>
                    <fieldset class="oc-filter-section">
                        <legend><i class="bi bi-building"></i> Setores</legend>
                        <div class="oc-filter-grid">
                            <label class="oc-filter-field">Setor notificante
                                <select class="form-select" name="{{ $prefixo }}[setor_notificante]">
                                    <option value="">Todos os setores</option>
                                    @foreach($processo as $item)
                                        <option value="{{ $item->id }}" @selected((string) ($valores['setor_notificante'] ?? '') === (string) $item->id)>{{ $item->descricao }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="oc-filter-field">Setor notificado
                                <select class="form-select" name="{{ $prefixo }}[setor_notificado]">
                                    <option value="">Todos os setores</option>
                                    @foreach($origem as $item)
                                        <option value="{{ $item->id }}" @selected((string) ($valores['setor_notificado'] ?? '') === (string) $item->id)>{{ $item->descricao }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </fieldset>
                    @if($registro)
                        <fieldset class="oc-filter-section">
                            <legend><i class="bi bi-check2-square"></i> Situação e deliberação</legend>
                            <div class="oc-filter-grid">
                                <label class="oc-filter-field">Status
                                    <select class="form-select" name="{{ $prefixo }}[statusOcor]">
                                        <option value="">Todos os status</option>
                                        @foreach([0 => 'Não iniciada', 1 => 'Encerrada', 2 => 'Em andamento', 3 => 'Atrasada', 4 => 'Improcedente', 5 => 'Encerrada inconclusiva', 6 => 'Reprovada'] as $codigo => $rotulo)
                                            <option value="{{ $codigo }}" @selected((string) ($valores['statusOcor'] ?? '') === (string) $codigo)>{{ $rotulo }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <div class="oc-filter-field">
                                    <span>Deliberação</span>
                                    <div class="oc-filter-checks">
                                        @foreach([1 => 'Acompanhamento mensal', 2 => 'Análise dos fatores contribuintes', 3 => 'Reunião de evento adverso', 4 => 'Improcedente'] as $codigo => $rotulo)
                                            <label><input type="checkbox" name="{{ $prefixo }}[deliberacoes][]" value="{{ $codigo }}" @checked(in_array((string) $codigo, array_map('strval', (array) ($valores['deliberacoes'] ?? [])), true))> {{ $rotulo }}</label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset class="oc-filter-section">
                            <legend><i class="bi bi-tags"></i> Classificação</legend>
                            <div class="oc-filter-grid">
                                @foreach([
                                    'ocorrencia_relacionada' => ['Ocorrência relacionada à', $todas_ocorrencias],
                                    'descricao_ocorrencia' => ['Descrição da ocorrência', $descricao_ocorrencias],
                                    'classificacao_ocorrencia' => ['Classificação da ocorrência', $classificacao_ocorrencias],
                                    'classificacao_dano' => ['Classificação do dano', $classificacao_danos],
                                    'classificacao_tipo_incidente' => ['Tipo de incidente', $classificacao_tipo_incidentes],
                                    'processo_tipo_incidente' => ['Processo do incidente', $processo_tipo_incidentes],
                                    'problema_tipo_incidente' => ['Problema do incidente', $problema_tipo_incidentes],
                                ] as $campo => [$rotulo, $opcoes])
                                    <label class="oc-filter-field">{{ $rotulo }}
                                        <select class="form-select" name="{{ $prefixo }}[{{ $campo }}]">
                                            <option value="">Todos</option>
                                            @foreach($opcoes as $item)
                                                <option value="{{ $item->id }}" @selected((string) ($valores[$campo] ?? '') === (string) $item->id)>{{ $item->descricao }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @else
                        <fieldset class="oc-filter-section">
                            <legend><i class="bi bi-person-check"></i> Responsável</legend>
                            <label class="oc-filter-field">Responsável pela ação
                                <input class="form-control" type="text" name="{{ $prefixo }}[responsavel_acao]" value="{{ $valores['responsavel_acao'] ?? '' }}" placeholder="Digite o nome do responsável">
                            </label>
                        </fieldset>
                    @endif
                </form>
            </div>
            <div class="modal-footer">
                <a class="btn ov-btn ov-btn-secondary" href="{{ route('listagemOcorrenciasQualidade') }}">Limpar filtros</a>
                <button type="button" class="btn ov-btn ov-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" form="formFiltro{{ $modalTipo }}" class="btn ov-btn ov-btn-primary"><i class="bi bi-funnel"></i> Aplicar filtros</button>
            </div>
        </div>
    </div>
</div>
