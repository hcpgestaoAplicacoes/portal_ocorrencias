@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/protocolo-londres.css') }}?v={{ filemtime(public_path('css/protocolo-londres.css')) }}">
<link rel="stylesheet" href="{{ asset('css/cinco-porques.css') }}?v={{ filemtime(public_path('css/cinco-porques.css')) }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/cinco-porques.js') }}?v={{ filemtime(public_path('js/cinco-porques.js')) }}"></script>
@endpush

@php
    $registro = $ocorrencia[0];
    $unidadeEspecial = (int) $registro->unidade_id === 7;
    $formatarData = fn ($data) => $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '—';
    $descricaoPorId = fn ($itens, $id) => optional(collect($itens)->firstWhere('id', $id))->descricao ?? '—';
    $campo = fn ($valor) => filled($valor) ? $valor : '—';
    $respostasSalvas = collect($cincoPorques ?? [])->values();
    $houveEnvioAnterior = array_key_exists('pergunta', session()->getOldInput());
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
<div class="pl-page cp-page">
    <header class="pl-header">
        <div class="pl-header-main">
            <span class="pl-header-icon"><i class="bi bi-question-circle"></i></span>
            <div><span class="pl-eyebrow">GESTÃO DE OCORRÊNCIAS</span><h1>Os cinco porquês</h1><p>Investigue as causas do evento em etapas, até identificar a causa raiz.</p></div>
        </div>
        <a href="{{ route('listagemOcorrencias') }}" class="hcp-btn hcp-btn-outline"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    @if($errors->any())
    <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><strong>Revise as informações dos cinco porquês.</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
    @endif

    <section class="pl-context" aria-label="Ocorrência selecionada">
        <div class="pl-context-id"><span>Ocorrência em análise</span><strong>{{ $registro->numero }}</strong></div>
        <button type="button" class="pl-btn pl-btn-outline" data-bs-toggle="modal" data-bs-target="#modalOcorrencia"><i class="bi bi-eye"></i> Visualizar ocorrência</button>
    </section>

    <div class="pl-intro"><i class="bi bi-info-circle"></i><p>Registre uma pergunta e sua resposta em cada etapa utilizada. Marque como causa raiz uma ou mais respostas que serão tratadas no plano de ação.</p></div>

    <form action="{{ route('storePorques', $registro->id) }}" method="POST" id="formCincoPorques">
        @csrf
        <div class="cp-steps">
            @for($indice = 0; $indice < 5; $indice++)
            @php
                $salva = $respostasSalvas->get($indice);
                $pergunta = old('pergunta.' . $indice, $salva->pergunta ?? '');
                $resposta = old('resposta.' . $indice, $salva->resposta ?? '');
                $causaMarcada = $houveEnvioAnterior ? old('causa_raiz' . $indice) == 1 : (int) ($salva->causa_raiz ?? 0) === 1;
                $completa = filled($pergunta) && filled($resposta);
            @endphp
            <section class="cp-step {{ $causaMarcada ? 'is-root' : '' }}" data-why-step aria-labelledby="cp-etapa-{{ $indice }}">
                <div class="cp-step-heading">
                    <span class="cp-step-number">{{ str_pad($indice + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div><span class="cp-step-eyebrow">ETAPA {{ $indice + 1 }} DE 5</span><h2 id="cp-etapa-{{ $indice }}">{{ $indice + 1 }}º porquê</h2></div>
                    <span class="cp-step-status" data-step-status>{{ $causaMarcada ? 'Causa raiz' : ($completa ? 'Preenchida' : 'A preencher') }}</span>
                </div>
                <div class="cp-step-body">
                    <div class="cp-fields">
                        <div class="cp-field"><label for="pergunta{{ $indice }}">Pergunta</label><input type="text" class="hcp-form-control" name="pergunta[]" id="pergunta{{ $indice }}" value="{{ $pergunta }}" placeholder="Por que isso aconteceu?" data-why-question autocomplete="off"></div>
                        <div class="cp-field"><label for="resposta{{ $indice }}">Resposta</label><input type="text" class="hcp-form-control" name="resposta[]" id="resposta{{ $indice }}" value="{{ $resposta }}" placeholder="Descreva a causa identificada" data-why-answer autocomplete="off"></div>
                    </div>
                    <label class="cp-root-option" for="causa_raiz_{{ $indice }}">
                        <input type="checkbox" name="causa_raiz{{ $indice }}" id="causa_raiz_{{ $indice }}" value="1" data-root-cause @checked($causaMarcada) @disabled(!$completa)>
                        <span><strong>Marcar como causa raiz</strong><small>Esta resposta será usada no plano de ação.</small></span>
                    </label>
                </div>
            </section>
            @endfor
        </div>
        <p class="pl-form-feedback" id="cpFormFeedback" role="alert" aria-live="polite"></p>
        <div class="pl-form-actions cp-form-actions">
            <a href="{{ route('listagemOcorrencias') }}" class="hcp-btn cp-action-cancel"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
            <button type="submit" class="hcp-btn cp-action-save"><i class="bi bi-check2-circle" aria-hidden="true"></i> Salvar e continuar</button>
        </div>
    </form>
</div>

<div class="modal fade pl-modal" id="modalOcorrencia" tabindex="-1" aria-labelledby="modalOcorrenciaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content">
        <div class="modal-header"><div><span class="pl-modal-eyebrow">NOTIFICAÇÃO</span><h2 class="modal-title" id="modalOcorrenciaTitulo">Ocorrência {{ $registro->numero }}</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body">
            <div class="pl-details-grid">@foreach($dadosOcorrencia as $rotulo => $valor)<div class="pl-detail"><span>{{ $rotulo }}</span><strong>{{ $valor }}</strong></div>@endforeach</div>
            <div class="pl-details-text"><div><span>Descrição do evento</span><p>{{ $campo($registro->descricao_evento) }}</p></div><div><span>Ação corretiva imediata</span><p>{{ $campo($registro->acao_corretiva) }}</p></div></div>
            @if($registro->anexo)<div class="pl-attachment"><i class="bi bi-paperclip"></i><a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}" target="_blank" rel="noopener">{{ $registro->anexo }}</a></div>@endif
        </div>
        <div class="modal-footer"><button type="button" class="hcp-btn hcp-btn-outline" data-bs-dismiss="modal">Fechar</button></div>
    </div></div>
</div>
@endsection
