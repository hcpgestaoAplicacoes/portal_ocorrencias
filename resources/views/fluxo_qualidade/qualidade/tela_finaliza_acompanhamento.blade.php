@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/protocolo-londres.css') }}?v={{ filemtime(public_path('css/protocolo-londres.css')) }}">
<link rel="stylesheet" href="{{ asset('css/finaliza-acompanhamento.css') }}?v={{ filemtime(public_path('css/finaliza-acompanhamento.css')) }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@php
$registro = $ocorrencia[0];
$unidadeEspecial = (int) $registro->unidade_id === 7;
$temAnalises = in_array((int) $registro->deliberacao, [2, 3], true);
$formatarData = fn ($data) => $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '—';
$descricaoPorId = fn ($itens, $id) => optional(collect($itens)->firstWhere('id', $id))->descricao ?? '—';
$campo = fn ($valor) => filled($valor) ? $valor : '—';
$gestorResponsavel = optional(collect($gestores)->firstWhere('id', $registro->gestor))->nome ?? 'Não informado';
$deliberacao = [2 => 'Análise de fatores contribuintes', 3 => 'Reunião de evento adverso'][$registro->deliberacao] ?? 'Acompanhamento';
$porques = collect($cincoPqs ?? []);
$causasRaiz = $porques->where('causa_raiz', 1);
$planos = collect($cincoWdoisH ?? [])->unique(fn ($plano) => json_encode([$plano->what, $plano->why, $plano->where, $plano->when, $plano->who, $plano->how, $plano->how_much]))->values();
$protocolos = collect($protocoloLondres ?? []);
$recomendacoes = collect($recomendacoesProt ?? []);
$complemento = collect($complementoProt ?? [])->first();
$arquivoPlano = collect($arquivo ?? [])->first();
$analisesEvento = collect($analise ?? [])->sortByDesc('id')->values();
$tiposFatores = [1 => 'Fatores do paciente', 2 => 'Fatores tecnológicos e individuais', 3 => 'Fatores profissionais', 4 => 'Fatores da equipe', 5 => 'Fatores do ambiente de trabalho', 6 => 'Fatores organizacionais e administrativos', 7 => 'Fatores do contexto institucional'];
$nomesFatores = [
1 => 'Condições clínicas (complexidade e gravidade)', 2 => 'Linguagem de comunicação', 3 => 'Fatores sociais',
4 => 'Estrutura da tarefa e sua transparência', 5 => 'Disponibilidade e uso de protocolos', 6 => 'Disponibilidade e precisão dos resultados e dos testes', 7 => 'Auxílio e tomada de decisão',
8 => 'Conhecimentos e habilidades', 9 => 'Competências', 10 => 'Saúde física e mental', 11 => 'Comunicação verbal', 12 => 'Comunicação escrita', 13 => 'Supervisão ou solicitação de ajuda', 14 => 'Liderança de equipe',
15 => 'Disponibilidade de profissionais qualificados', 16 => 'Carga de trabalho e características de equipamentos', 17 => 'Disponibilidade e manutenção de equipamentos', 18 => 'Apoio administrativo e gerencial', 19 => 'Ambiente físico',
20 => 'Recursos e restrições financeiras', 21 => 'Estrutura organizacional', 22 => 'Políticas, padrões e objetivos', 23 => 'Prioridade e cultura de segurança',
24 => 'Contexto regulatório e econômico', 25 => 'Sistema do serviço de saúde', 26 => 'Ligações com organizações externas',
];
$dadosOcorrencia = [
'Nome do paciente' => $campo($registro->nome_paciente),
$unidadeEspecial ? 'Atendimento do paciente' : 'Registro' => $campo($registro->registro),
$unidadeEspecial ? 'Data do evento' : 'Data da ocorrência' => $formatarData($unidadeEspecial ? $registro->data_relato : $registro->data_ocorrencia),
$unidadeEspecial ? 'Data da notificação' : 'Data do relato' => $formatarData($unidadeEspecial ? $registro->data_ocorrencia : $registro->data_relato),
$unidadeEspecial ? 'Setor' : 'Setor notificante' => $descricaoPorId($processo, $registro->processo_id),
'Ocorrência relacionada à' => $descricaoPorId($ocorren, $registro->ocorrencia_id),
'Descrição da ocorrência' => $descricaoPorId($descricao_ocorrencia, $registro->descricao_id),
'Classificação da ocorrência' => $descricaoPorId($classificacao_ocorrencia, $registro->classificacao_ocorrencia_id),
'Classificação do dano' => $descricaoPorId($classificacao_dano, $registro->classificacao_dano_id),
];
if ($unidadeEspecial) {
$dadosOcorrencia['Idade'] = $campo($registro->idade);
$dadosOcorrencia['Data de internação'] = $formatarData($registro->data_internacao);
$dadosOcorrencia['Turno'] = $campo($registro->turno);
$dadosOcorrencia['Classificação do tipo do evento'] = $campo($registro->tipo_classificacao_descricao);
$dadosOcorrencia['Data da ação corretiva'] = $formatarData($registro->data_acao_corretiva);
} else {
$dadosOcorrencia['Setor notificado'] = $descricaoPorId($origem, $registro->origem_id);
$dadosOcorrencia['Tipo de notificação'] = $descricaoPorId($notificacao, $registro->notificacao_id);
$dadosOcorrencia['Data de nascimento'] = $formatarData($registro->data_nascimento);
$dadosOcorrencia['Tipo de incidente'] = $descricaoPorId($tipo_incidentes, $registro->tipo_incidente_id);
$dadosOcorrencia['Processo do incidente'] = $descricaoPorId($processo_tipo_incidentes, $registro->processo_tipo_incidente_id);
$dadosOcorrencia['Problema do incidente'] = $descricaoPorId($problema_tipo_incidentes, $registro->problema_tipo_incidente_id);
$dadosOcorrencia['Data da ação corretiva'] = $formatarData($registro->data_acao_corretiva);
$dadosOcorrencia['Responsável pela ação'] = $campo($registro->responsavel_acao);
if (in_array((int) $registro->origem_id, [49, 108], true)) $dadosOcorrencia['Chamados no GLPI'] = $campo($registro->chamados);
}
@endphp

@section('content')
<div class="pl-page fa-page">
    <header class="pl-header">
        <div class="pl-header-main"><span class="pl-header-icon"><i class="bi bi-clipboard-check"></i></span>
            <div><span class="pl-eyebrow">GESTÃO DE OCORRÊNCIAS</span>
                <h1>Finalizar acompanhamento</h1>
                <p>Revise os registros e decida sobre o encerramento da ocorrência.</p>
            </div>
        </div><a href="{{ route('listagemOcorrenciasQualidadeValidar') }}" class="hcp-btn hcp-btn-outline"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    @if(session('success'))<div class="alert alert-success" role="alert"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>@endif
    @if(session('error'))<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><span>{{ session('error') }}</span></div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle-fill"></i>
        <div><strong>Revise a justificativa informada.</strong>
            <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    </div>@endif

    <section class="pl-context" aria-label="Ocorrência selecionada">
        <div class="pl-context-id"><span>Ocorrência em acompanhamento</span><strong>{{ $registro->numero }}</strong></div><span class="fa-deliberacao">{{ $deliberacao }}</span>
    </section>

    <section class="fa-review" aria-labelledby="fa-review-title">
        <div class="fa-section-heading">
            <div><span class="pl-eyebrow">CONFERÊNCIA</span>
                <h2 id="fa-review-title">Registros para revisão</h2>
                <p>Abra os detalhes antes de aprovar ou devolver o acompanhamento.</p>
            </div>
        </div>
        <div class="fa-review-grid">
            <article class="fa-review-card"><span class="fa-review-icon"><i class="bi bi-file-earmark-medical"></i></span>
                <div>
                    <h3>Ocorrência</h3>
                    <p>Dados da notificação, classificação, descrição e anexo.</p>
                </div><button type="button" class="pl-btn pl-btn-outline" data-bs-toggle="modal" data-bs-target="#modalOcorrencia"><i class="bi bi-eye"></i> Visualizar</button>
            </article>
            @if($analisesEvento->isNotEmpty())
            <article class="fa-review-card"><span class="fa-review-icon"><i class="bi bi-chat-left-text"></i></span>
                <div>
                    <h3>Análise do evento</h3>
                    <p>{{ $analisesEvento->count() }} {{ $analisesEvento->count() === 1 ? 'registro do gestor' : 'registros do gestor' }} · último em {{ $formatarData(optional($analisesEvento->first())->created_at) }}</p>
                </div><button type="button" class="pl-btn pl-btn-outline" data-bs-toggle="modal" data-bs-target="#modalAnaliseEvento"><i class="bi bi-eye"></i> Visualizar</button>
            </article>
            @endif
            @if($temAnalises)
            <article class="fa-review-card"><span class="fa-review-icon"><i class="bi bi-question-circle"></i></span>
                <div>
                    <h3>Cinco porquês</h3>
                    <p>{{ $porques->count() }} {{ $porques->count() === 1 ? 'resposta registrada' : 'respostas registradas' }} · {{ $causasRaiz->count() }} {{ $causasRaiz->count() === 1 ? 'causa raiz' : 'causas raiz' }}</p>
                </div><button type="button" class="pl-btn pl-btn-outline" data-bs-toggle="modal" data-bs-target="#modalPorques"><i class="bi bi-eye"></i> Visualizar</button>
            </article>
            <article class="fa-review-card"><span class="fa-review-icon"><i class="bi bi-list-check"></i></span>
                <div>
                    <h3>Plano 5W2H</h3>
                    <p>{{ $planos->count() }} {{ $planos->count() === 1 ? 'ação registrada' : 'ações registradas' }}{{ $arquivoPlano ? ' · PDF anexado' : '' }}</p>
                </div><button type="button" class="pl-btn pl-btn-outline" data-bs-toggle="modal" data-bs-target="#modalPlano"><i class="bi bi-eye"></i> Visualizar</button>
            </article>
            <article class="fa-review-card"><span class="fa-review-icon"><i class="bi bi-diagram-3"></i></span>
                <div>
                    <h3>Protocolo de Londres</h3>
                    <p>{{ $protocolos->count() }} {{ $protocolos->count() === 1 ? 'grupo analisado' : 'grupos analisados' }} · {{ $recomendacoes->count() }} {{ $recomendacoes->count() === 1 ? 'recomendação' : 'recomendações' }}</p>
                </div><button type="button" class="pl-btn pl-btn-outline" data-bs-toggle="modal" data-bs-target="#modalProtocolo"><i class="bi bi-eye"></i> Visualizar</button>
            </article>
            @endif
        </div>
    </section>

    <section class="fa-decision" aria-labelledby="fa-decision-title">
        <div class="fa-section-heading">
            <div><span class="pl-eyebrow">DECISÃO FINAL</span>
                <h2 id="fa-decision-title">Encerramento da ocorrência</h2>
                <p>Responsável pelo acompanhamento: <strong>{{ $gestorResponsavel }}</strong></p>
            </div>
        </div>
        <div class="fa-decision-body">
            <p><i class="bi bi-info-circle"></i> A aprovação encerra o acompanhamento. A reprovação devolve a ocorrência para revisão do gestor.</p>
            <div class="fa-actions"><a href="{{ route('listagemOcorrenciasQualidadeValidar') }}" class="fa-btn fa-btn-cancel">Cancelar</a><button type="button" class="fa-btn fa-btn-reject" data-bs-toggle="modal" data-bs-target="#modalReprovar"><i class="bi bi-arrow-counterclockwise"></i> Reprovar acompanhamento</button><button type="button" class="fa-btn fa-btn-approve" data-bs-toggle="modal" data-bs-target="#modalAprovar"><i class="bi bi-check2-circle"></i> Aprovar e finalizar</button></div>
        </div>
    </section>
</div>

<div class="modal fade pl-modal fa-modal" id="modalOcorrencia" tabindex="-1" aria-labelledby="modalOcorrenciaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div><span class="pl-modal-eyebrow">NOTIFICAÇÃO</span>
                    <h2 class="modal-title" id="modalOcorrenciaTitulo">Ocorrência {{ $registro->numero }}</h2>
                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="pl-details-grid">@foreach($dadosOcorrencia as $rotulo => $valor)<div class="pl-detail"><span>{{ $rotulo }}</span><strong>{{ $valor }}</strong></div>@endforeach</div>
                <div class="pl-details-text">
                    <div><span>Descrição do evento</span>
                        <p>{{ $campo($registro->descricao_evento) }}</p>
                    </div>
                    <div><span>Ação corretiva imediata</span>
                        <p>{{ $campo($registro->acao_corretiva) }}</p>
                    </div>
                </div>@if($registro->anexo)<div class="pl-attachment"><i class="bi bi-paperclip"></i><a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}" target="_blank" rel="noopener">{{ $registro->anexo }}</a></div>@endif
            </div>
            <div class="modal-footer"><button type="button" class="fa-btn fa-btn-cancel" data-bs-dismiss="modal">Fechar</button></div>
        </div>
    </div>
</div>

@if($temAnalises)
<div class="modal fade pl-modal fa-modal" id="modalAnaliseEvento" tabindex="-1" aria-labelledby="modalAnaliseEventoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div><span class="pl-modal-eyebrow">REGISTRO DO GESTOR</span>
                    <h2 class="modal-title" id="modalAnaliseEventoTitulo">Análise do evento</h2>
                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">@forelse($analisesEvento as $indice => $analiseEvento)<div class="fa-why"><span class="fa-item-number">{{ str_pad($indice + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div><small>Registrada em {{ $formatarData($analiseEvento->created_at) }}</small>
                        <p class="fa-analysis-text">{{ $campo($analiseEvento->mensagem) }}</p>
                    </div>
                </div>@empty<p class="fa-empty">Nenhuma análise do evento registrada.</p>@endforelse</div>
            <div class="modal-footer"><button type="button" class="fa-btn fa-btn-cancel" data-bs-dismiss="modal">Fechar</button></div>
        </div>
    </div>
</div>

<div class="modal fade pl-modal fa-modal" id="modalPorques" tabindex="-1" aria-labelledby="modalPorquesTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div><span class="pl-modal-eyebrow">ANÁLISE DE CAUSA</span>
                    <h2 class="modal-title" id="modalPorquesTitulo">Cinco porquês</h2>
                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">@forelse($porques as $indice => $porque)<div class="fa-why"><span class="fa-item-number">{{ str_pad($indice + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div><small>Pergunta</small>
                        <p>{{ $porque->pergunta }}</p><small>Resposta</small><strong>{{ $porque->resposta }}</strong>@if($porque->causa_raiz == 1)<span class="fa-root-label"><i class="bi bi-check-circle"></i> Causa raiz</span>@endif
                    </div>
                </div>@empty<p class="fa-empty">Nenhuma resposta registrada.</p>@endforelse</div>
            <div class="modal-footer"><button type="button" class="fa-btn fa-btn-cancel" data-bs-dismiss="modal">Fechar</button></div>
        </div>
    </div>
</div>

<div class="modal fade pl-modal fa-modal" id="modalPlano" tabindex="-1" aria-labelledby="modalPlanoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div><span class="pl-modal-eyebrow">PLANO DE AÇÃO</span>
                    <h2 class="modal-title" id="modalPlanoTitulo">5W2H</h2>
                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">@if($causasRaiz->isNotEmpty())<h3 class="fa-modal-section-title">Causas raiz</h3>
                <div class="fa-root-list">@foreach($causasRaiz as $causa)<span>{{ $causa->resposta }}</span>@endforeach</div>@endif<h3 class="fa-modal-section-title">Ações registradas</h3>@forelse($planos as $indice => $plano)<div class="fa-plan">
                    <div class="fa-plan-heading"><span class="fa-item-number">{{ str_pad($indice + 1, 2, '0', STR_PAD_LEFT) }}</span><strong>Ação {{ $indice + 1 }}</strong></div>
                    <div class="fa-plan-grid">
                        <div><span>O quê?</span>
                            <p>{{ $plano->what }}</p>
                        </div>
                        <div><span>Por quê?</span>
                            <p>{{ $plano->why }}</p>
                        </div>
                        <div><span>Onde?</span>
                            <p>{{ $plano->where }}</p>
                        </div>
                        <div><span>Quando?</span>
                            <p>{{ $plano->when }}</p>
                        </div>
                        <div><span>Quem?</span>
                            <p>{{ $plano->who }}</p>
                        </div>
                        <div><span>Como?</span>
                            <p>{{ $plano->how }}</p>
                        </div>
                        <div><span>Quanto custa?</span>
                            <p>{{ $plano->how_much }}</p>
                        </div>
                    </div>
                </div>@empty<p class="fa-empty">Nenhuma ação preenchida no formulário.</p>@endforelse
                @if($arquivoPlano)
                    <a class="fa-file-link" href="{{ asset('storage/ocorrencias/plano_acao/' . $arquivoPlano->arquivo) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf"></i> Abrir plano de ação em PDF</a>
                @endif
            </div>
            <div class="modal-footer"><button type="button" class="fa-btn fa-btn-cancel" data-bs-dismiss="modal">Fechar</button></div>
        </div>
    </div>
</div>

<div class="modal fade pl-modal fa-modal" id="modalProtocolo" tabindex="-1" aria-labelledby="modalProtocoloTitulo" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div><span class="pl-modal-eyebrow">ANÁLISE DE FATORES</span>
                    <h2 class="modal-title" id="modalProtocoloTitulo">Protocolo de Londres</h2>
                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <h3 class="fa-modal-section-title">Fatores contribuintes</h3>@forelse($protocolos as $protocolo)<div class="fa-protocol"><strong>{{ $tiposFatores[$protocolo->tipos_fatores] ?? 'Grupo ' . $protocolo->tipos_fatores }}</strong>
                    <div class="fa-factor-list">@foreach(array_filter(explode(',', (string) $protocolo->fatores_contribuintes)) as $fator)<span>{{ $nomesFatores[trim($fator)] ?? 'Fator ' . trim($fator) }}</span>@endforeach</div>
                    <p>{{ $campo($protocolo->descricao) }}</p>
                </div>@empty<p class="fa-empty">Nenhum fator registrado.</p>@endforelse
                @if($recomendacoes->isNotEmpty())<h3 class="fa-modal-section-title">Recomendações</h3>@foreach($recomendacoes as $recomendacao)<div class="fa-recommendation">
                    <div><span>Fator contribuinte / melhoria</span><strong>{{ $campo($recomendacao->fator_contribuinte_melhoria) }}</strong></div>
                    <div><span>Ação corretiva</span><strong>{{ $campo($recomendacao->acao_corretiva) }}</strong></div>
                    <div><span>Responsável</span><strong>{{ $campo($recomendacao->responsavel) }}</strong></div>
                    <div><span>Quando</span><strong>{{ $campo($recomendacao->quando) }}</strong></div>
                    <div><span>Onde</span><strong>{{ $campo($recomendacao->onde) }}</strong></div>
                </div>@endforeach
            @endif
                @if($complemento)<h3 class="fa-modal-section-title">Verificação</h3>
                <div class="pl-details-grid">
                    <div class="pl-detail"><span>Matriz de tolerabilidade</span><strong>{{ [1 => 'Inaceitável', 2 => 'Tolerável', 3 => 'Não evitável'][$complemento->matriz_tolerabilidade] ?? '—' }}</strong></div>
                    <div class="pl-detail"><span>Data de verificação</span><strong>{{ $formatarData($complemento->data_verificacao) }}</strong></div>
                    <div class="pl-detail"><span>Ação proposta implantada</span><strong>{{ $complemento->acao_proposta_implantada == 1 ? 'Sim' : 'Não' }}</strong></div>@if($complemento->acao_proposta_implantada == 0)<div class="pl-detail"><span>Novo prazo para verificação</span><strong>{{ $formatarData($complemento->novo_prazo_verificacao) }}</strong></div>@endif<div class="pl-detail"><span>Conclusão da verificação</span><strong>{{ $complemento->conclusao_verificacao == 1 ? 'Encerrado' : 'Mantido' }}</strong></div>
                    <div class="pl-detail"><span>Responsável pela verificação</span><strong>{{ optional(collect($gestores)->firstWhere('id', $complemento->responsavel_verificacao))->nome ?? '—' }}</strong></div>
                </div>@endif
            </div>
            <div class="modal-footer"><button type="button" class="fa-btn fa-btn-cancel" data-bs-dismiss="modal">Fechar</button></div>
        </div>
    </div>
</div>
@endif

<div class="modal fade pl-modal fa-modal fa-decision-modal" id="modalAprovar" tabindex="-1" aria-labelledby="modalAprovarTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('finaliza_acompanhamento', $registro->id) }}" method="POST">@csrf<div class="modal-header">
                    <div><span class="pl-modal-eyebrow">CONFIRMAÇÃO</span>
                        <h2 class="modal-title" id="modalAprovarTitulo">Aprovar acompanhamento</h2>
                    </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p>Esta ação encerrará o acompanhamento da ocorrência <strong>{{ $registro->numero }}</strong>.</p><label for="justificativaAprovacao">Justificativa <span aria-hidden="true">*</span></label><textarea id="justificativaAprovacao" name="justificativa" class="hcp-form-control" rows="4" required>{{ old('justificativa') }}</textarea>
                </div>
                <div class="modal-footer"><button type="button" class="fa-btn fa-btn-cancel" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="fa-btn fa-btn-approve"><i class="bi bi-check2-circle"></i> Confirmar aprovação</button></div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade pl-modal fa-modal fa-decision-modal" id="modalReprovar" tabindex="-1" aria-labelledby="modalReprovarTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('reprovar_acompanhamento', $registro->id) }}" method="POST">@csrf<div class="modal-header">
                    <div><span class="pl-modal-eyebrow">DEVOLUÇÃO</span>
                        <h2 class="modal-title" id="modalReprovarTitulo">Reprovar acompanhamento</h2>
                    </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    @if($fluxoAnaliseEvento ?? false)
                    <p>A ocorrência <strong>{{ $registro->numero }}</strong> volta para o gestor refazer a <strong>análise do evento</strong>. Informe o motivo da devolução e o novo prazo.</p>
                    @else
                    <p>Informe o motivo da devolução da ocorrência <strong>{{ $registro->numero }}</strong> para revisão.</p>
                    @endif
                    <label for="justificativaReprovacao">Justificativa <span aria-hidden="true">*</span></label><textarea id="justificativaReprovacao" name="justificativa" class="hcp-form-control" rows="4" required>{{ old('justificativa') }}</textarea>
                    @if($fluxoAnaliseEvento ?? false)
                    {{-- Novo prazo da etapa, exibido na listagem do gestor. --}}
                    <label for="prazoReprovacao" class="mt-3">Prazo para a análise do evento <span aria-hidden="true">*</span></label>
                    <input type="date" id="prazoReprovacao" name="prazo" class="hcp-form-control" required value="{{ old('prazo', ($prazoAnaliseEvento ?? null) ? \Illuminate\Support\Carbon::parse($prazoAnaliseEvento)->format('Y-m-d') : '') }}">
                    @endif
                </div>
                <div class="modal-footer"><button type="button" class="fa-btn fa-btn-cancel" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="fa-btn fa-btn-reject"><i class="bi bi-arrow-counterclockwise"></i> Confirmar reprovação</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
