@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/protocolo-londres.css') }}?v={{ filemtime(public_path('css/protocolo-londres.css')) }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/protocolo-londres.js') }}?v={{ filemtime(public_path('js/protocolo-londres.js')) }}"></script>
@endpush

@php
    $registro = $ocorrencia[0];
    $unidadeEspecial = (int) $registro->unidade_id === 7;
    $formatarData = fn ($data) => $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '—';
    $descricaoPorId = fn ($itens, $id) => optional(collect($itens)->firstWhere('id', $id))->descricao ?? '—';
    $campo = fn ($valor) => filled($valor) ? $valor : '—';
    $grupos = [
        1 => ['titulo' => 'Fatores do paciente', 'icone' => 'bi-person-heart', 'fatores' => [1 => 'Condições clínicas (complexidade e gravidade)', 2 => 'Linguagem de comunicação', 3 => 'Fatores sociais']],
        2 => ['titulo' => 'Fatores tecnológicos e individuais', 'icone' => 'bi-cpu', 'fatores' => [4 => 'Estrutura da tarefa e sua transparência', 5 => 'Disponibilidade e uso de protocolos', 6 => 'Disponibilidade e precisão dos resultados e dos testes', 7 => 'Auxílio e tomada de decisão']],
        3 => ['titulo' => 'Fatores profissionais', 'icone' => 'bi-person-badge', 'fatores' => [8 => 'Conhecimentos e habilidades', 9 => 'Competências', 10 => 'Saúde física e mental']],
        4 => ['titulo' => 'Fatores da equipe', 'icone' => 'bi-people', 'fatores' => [11 => 'Comunicação verbal', 12 => 'Comunicação escrita', 13 => 'Supervisão ou solicitação de ajuda', 14 => 'Liderança de equipe']],
        5 => ['titulo' => 'Fatores do ambiente de trabalho', 'icone' => 'bi-building', 'fatores' => [15 => 'Disponibilidade de profissionais qualificados', 16 => 'Carga de trabalho e características de equipamentos', 17 => 'Disponibilidade e manutenção de equipamentos', 18 => 'Apoio administrativo e gerencial', 19 => 'Ambiente físico']],
        6 => ['titulo' => 'Fatores organizacionais e administrativos', 'icone' => 'bi-diagram-3', 'fatores' => [20 => 'Recursos e restrições financeiras', 21 => 'Estrutura organizacional', 22 => 'Políticas, padrões e objetivos', 23 => 'Prioridade e cultura de segurança']],
        7 => ['titulo' => 'Fatores do contexto institucional', 'icone' => 'bi-bank', 'fatores' => [24 => 'Contexto regulatório e econômico', 25 => 'Sistema do serviço de saúde', 26 => 'Ligações com organizações externas']],
    ];
    $protocoloPorTipo = collect($protocolo ?? [])->keyBy('tipos_fatores');
    $tiposSelecionados = array_map('strval', (array) old('tipos_fatores', $protocoloPorTipo->keys()->all()));
    $descricoesAnteriores = old('descricao');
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
    } else {
        $dadosOcorrencia['Setor notificado'] = $descricaoPorId($origem, $registro->origem_id);
        $dadosOcorrencia['Tipo de notificação'] = $descricaoPorId($notificacao, $registro->notificacao_id);
        $dadosOcorrencia['Data de nascimento'] = $formatarData($registro->data_nascimento);
        $dadosOcorrencia['Tipo de incidente'] = $descricaoPorId($tipo_incidentes, $registro->tipo_incidente_id);
        $dadosOcorrencia['Processo do incidente'] = $descricaoPorId($processo_tipo_incidentes, $registro->processo_tipo_incidente_id);
        $dadosOcorrencia['Problema do incidente'] = $descricaoPorId($problema_tipo_incidentes, $registro->problema_tipo_incidente_id);
        $dadosOcorrencia['Data da ação corretiva'] = $formatarData($registro->data_acao_corretiva);
        $dadosOcorrencia['Responsável pela ação'] = $campo($registro->responsavel_acao);
    }
@endphp

@section('content')
<div class="pl-page">
    <header class="pl-header">
        <div class="pl-header-main">
            <span class="pl-header-icon"><i class="bi bi-diagram-3"></i></span>
            <div><span class="pl-eyebrow">GESTÃO DE OCORRÊNCIAS</span><h1>Protocolo de Londres</h1><p>Analise o evento adverso e identifique os fatores que contribuíram para sua ocorrência.</p></div>
        </div>
        <a href="{{ route('listagemOcorrencias') }}" class="hcp-btn hcp-btn-outline"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    @if($errors->any())
    <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><strong>Revise as informações do protocolo.</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
    @endif

    <section class="pl-context" aria-label="Ocorrência selecionada">
        <div class="pl-context-id"><span>Ocorrência em análise</span><strong>{{ $registro->numero }}</strong></div>
        <div class="pl-context-actions">
            @isset($reprovacao)
            <button type="button" class="pl-btn pl-btn-rejected" data-bs-toggle="modal" data-bs-target="#justificativaReprovacao"><i class="bi bi-clipboard-x"></i> Ver justificativa da reprovação</button>
            @endisset
            <button type="button" class="pl-btn pl-btn-outline" data-bs-toggle="modal" data-bs-target="#modalOcorrencia"><i class="bi bi-eye"></i> Visualizar ocorrência</button>
        </div>
    </section>

    <div class="pl-intro"><i class="bi bi-info-circle"></i><p>Selecione os grupos de fatores envolvidos, marque ao menos um fator contribuinte em cada grupo e descreva o contexto da ocorrência.</p></div>

    <form action="{{ route('storeProtocoloLondres', $registro->id) }}" method="POST" id="formProtocoloLondres">
        @csrf
        <div class="pl-groups">
            @foreach($grupos as $codigo => $grupo)
            @php
                $ativo = in_array((string) $codigo, $tiposSelecionados, true);
                $registroSalvo = $protocoloPorTipo->get($codigo);
                $nomeFatores = $codigo === 1 ? 'fatores_contribuintes' : 'fatores_contribuintes' . $codigo;
                $fatoresSalvos = $registroSalvo ? explode(',', $registroSalvo->fatores_contribuintes) : [];
                $fatoresMarcados = array_map('strval', (array) old($nomeFatores, $fatoresSalvos));
                $posicaoDescricao = array_search((string) $codigo, $tiposSelecionados, true);
                $descricao = is_array($descricoesAnteriores)
                    ? ($descricoesAnteriores[$posicaoDescricao] ?? '')
                    : ($registroSalvo->descricao ?? '');
            @endphp
            <section class="pl-group {{ $ativo ? 'is-active' : '' }}" data-factor-group aria-labelledby="pl-grupo-{{ $codigo }}">
                <div class="pl-group-heading">
                    <label class="pl-group-toggle" for="tipos_fatores{{ $codigo }}">
                        <input type="checkbox" name="tipos_fatores[]" id="tipos_fatores{{ $codigo }}" value="{{ $codigo }}" data-group-toggle @checked($ativo)>
                        <span class="pl-group-icon"><i class="bi {{ $grupo['icone'] }}"></i></span>
                        <span class="pl-group-title"><small>GRUPO {{ str_pad($codigo, 2, '0', STR_PAD_LEFT) }}</small><strong id="pl-grupo-{{ $codigo }}">{{ $grupo['titulo'] }}</strong></span>
                    </label>
                    <span class="pl-group-state">{{ $ativo ? 'Selecionado' : 'Opcional' }}</span>
                </div>
                <div class="pl-group-content">
                    <div class="pl-group-options">
                        <span class="pl-field-title">Fatores contribuintes</span>
                        @foreach($grupo['fatores'] as $fatorCodigo => $fatorTexto)
                        <label class="pl-factor-option" for="fatores_contribuintes{{ $fatorCodigo }}">
                            <input type="checkbox" name="{{ $nomeFatores }}[]" id="fatores_contribuintes{{ $fatorCodigo }}" value="{{ $fatorCodigo }}" data-factor-option @checked(in_array((string) $fatorCodigo, $fatoresMarcados, true)) @disabled(!$ativo)>
                            <span>{{ $fatorTexto }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div class="pl-group-description">
                        <label class="pl-field-title" for="descricao{{ $codigo }}">Contextualização da ocorrência</label>
                        <textarea class="form-control" name="descricao[]" id="descricao{{ $codigo }}" rows="5" placeholder="Descreva como os fatores selecionados contribuíram para o evento." data-group-description @disabled(!$ativo)>{{ $descricao }}</textarea>
                        <small>Descreva os fatos observados para este grupo.</small>
                    </div>
                </div>
            </section>
            @endforeach
        </div>
        <p class="pl-form-feedback" id="plFormFeedback" role="alert" aria-live="polite"></p>
        <div class="pl-form-actions"><a href="{{ route('listagemOcorrencias') }}" class="hcp-btn hcp-btn-outline">Cancelar</a><button type="submit" class="hcp-btn hcp-btn-primary"><i class="bi bi-check2-circle"></i> Salvar protocolo</button></div>
    </form>
</div>

@isset($reprovacao)
<div class="modal fade pl-modal" id="justificativaReprovacao" tabindex="-1" aria-labelledby="justificativaReprovacaoTitulo" aria-hidden="true" data-show-on-load="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><div><span class="pl-modal-eyebrow">REVISÃO NECESSÁRIA</span><h2 class="modal-title" id="justificativaReprovacaoTitulo">Justificativa da reprovação</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body"><p>{{ $reprovacao[0]->justificativa }}</p></div>
        <div class="modal-footer"><button type="button" class="hcp-btn hcp-btn-outline" data-bs-dismiss="modal">Entendi</button></div>
    </div></div>
</div>
@endisset

<div class="modal fade pl-modal" id="modalOcorrencia" tabindex="-1" aria-labelledby="modalOcorrenciaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content">
        <div class="modal-header"><div><span class="pl-modal-eyebrow">NOTIFICAÇÃO</span><h2 class="modal-title" id="modalOcorrenciaTitulo">Ocorrência {{ $registro->numero }}</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body">
            <div class="pl-details-grid">
                @foreach($dadosOcorrencia as $rotulo => $valor)
                <div class="pl-detail"><span>{{ $rotulo }}</span><strong>{{ $valor }}</strong></div>
                @endforeach
            </div>
            <div class="pl-details-text">
                <div><span>Descrição do evento</span><p>{{ $campo($registro->descricao_evento) }}</p></div>
                <div><span>Ação corretiva imediata</span><p>{{ $campo($registro->acao_corretiva) }}</p></div>
            </div>
            @if($registro->anexo)
            <div class="pl-attachment"><i class="bi bi-paperclip"></i><a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}" target="_blank" rel="noopener">{{ $registro->anexo }}</a></div>
            @endif
        </div>
        <div class="modal-footer"><button type="button" class="hcp-btn hcp-btn-outline" data-bs-dismiss="modal">Fechar</button></div>
    </div></div>
</div>
@endsection
