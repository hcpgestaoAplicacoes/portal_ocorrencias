
@extends('layouts.app3')

@php
    $registro = $ocorrencia[0];
    $unidadeEspecial = $unidade[0]->id == 7;

    $formatarData = function ($data) {
        return $data
            ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y')
            : '';
    };

    $mensagemInicial = '';

    if ($registro->classificacao_ocorrencia_id == 1) {
        $mensagemInicial = 'A notificação ' . $registro->numero . ' foi classificada como não conformidade. Solicitamos o acompanhamento da ocorrência e a definição de ações corretivas e preventivas, garantindo a melhoria contínua dos processos. Atenciosamente, Gerenciamento de Risco.';
    } elseif ($registro->classificacao_ocorrencia_id == 2) {
        $mensagemInicial = 'A notificação ' . $registro->numero . ' foi classificada como circunstância de risco, indicando um potencial significativo de dano. Recomendamos a avaliação do risco e a adoção de medidas preventivas para mitigar impactos futuros. Atenciosamente, Gerenciamento de Risco.';
    } elseif ($registro->classificacao_ocorrencia_id == 3) {
        $mensagemInicial = 'A notificação ' . $registro->numero . ' foi classificada como Near Miss (Quase Erro), ou seja, um evento que foi identificado e interrompido antes de atingir o paciente. Recomendamos o monitoramento e a implementação de melhorias no processo para prevenir recorrências. Atenciosamente, Gerenciamento de Risco.';
    } elseif ($registro->classificacao_ocorrencia_id == 4) {
        $mensagemInicial = 'A notificação ' . $registro->numero . ' foi classificada como dano grave e requer análise prioritária. O prazo para resposta é de até 3 dias. Solicitamos avaliação urgente e retorno com as medidas adotadas. Atenciosamente, Gerenciamento de Risco.';
    }
@endphp
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ asset('js/acompanhamento-mensal.js') }}"></script>
@endpush

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/acompanhamento-mensal.css') }}">
@endpush

@section('content')
<div class="hcp-container acompanhamento-container">

    {{-- Cabeçalho --}}
    <header class="acompanhamento-header">
        <div class="acompanhamento-header-content">
            <div class="acompanhamento-header-icon">
                <i class="bi bi-calendar2-check"></i>
            </div>

            <div>
                <span class="acompanhamento-eyebrow">GESTÃO DE OCORRÊNCIAS</span>
                <h1 class="acompanhamento-title">Acompanhamento mensal pelo processo</h1>
                <p class="acompanhamento-subtitle">
                    Configure os responsáveis e o planejamento de acompanhamento da ocorrência.
                </p>
            </div>
        </div>

        <a href="{{ route('validar_ocorrencia', $registro->id) }}"
           class="btn-hcp btn-back">
            <i class="bi bi-arrow-left"></i>
            Voltar
        </a>
    </header>

    @if(session('success'))
        <div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
    @elseif($errors->any())
        <div class="alert alert-danger" role="alert"><strong><i class="bi bi-exclamation-triangle me-2"></i>Não foi possível concluir a operação.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul></div>
    @endif

    {{-- Identificação da ocorrência --}}
    <section class="acompanhamento-identificacao">
        <div class="acompanhamento-identificacao-icon">
            <i class="bi bi-file-earmark-text"></i>
        </div>

        <div class="acompanhamento-identificacao-info">
            <span>Ocorrência selecionada</span>
            <strong>{{ $registro->numero }}</strong>
        </div>

        <button type="button"
                class="btn-hcp btn-hcp-outline acompanhamento-visualizar"
                data-bs-toggle="modal"
                data-bs-target="#modalOcorrencia">
            <i class="bi bi-eye"></i>
            Visualizar ocorrência
        </button>
    </section>

    {{-- Formulário --}}
    <form action="{{ route('storeAcompanhamentoMensalProcesso', $registro->id) }}"
          method="POST"
          id="formAcompanhamento">

        @csrf

        {{-- Configuração do acompanhamento --}}
        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header">
                <div class="acompanhamento-card-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h2>Responsáveis pelo acompanhamento</h2>
                    <p>Defina quem será responsável e quem deverá receber as notificações.</p>
                </div>
            </div>

            <div class="acompanhamento-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="acompanhamento-field">
                            <label for="responsavel">
                                Responsável pelo acompanhamento
                                <span class="acompanhamento-required">*</span>
                            </label>

                            <select name="responsavel"
                                    id="responsavel"
                                    class="form-control form-select  form-select-sm"
                                    data-live-search="true"
                                    data-width="100%"
                                    title="Selecione o responsável..."
                                    required>
                                <option value="">Selecione...</option>

                                @foreach($gestores as $gestor)
                                    <option value="{{ $gestor->id }}"
                                        {{ old('responsavel') == $gestor->id ? 'selected' : '' }}>
                                        {{ $gestor->nome }}
                                    </option>
                                @endforeach
                            </select>

                            @error('responsavel')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="acompanhamento-field">
                            <label for="responsaveis_sinalizar">
                                Sinalizar responsáveis
                            </label>

                            <select name="responsaveis_sinalizar[]"
                                    id="responsaveis_sinalizar"
                                    class="form-control js-select2-responsaveis"
                                    multiple>

                                @foreach($gestores as $gestor)
                                    <option value="{{ $gestor->id }}"
                                        {{ in_array($gestor->id, old('responsaveis_sinalizar', [])) ? 'selected' : '' }}>
                                        {{ $gestor->nome }}
                                    </option>
                                @endforeach

                            </select>

                            @error('responsaveis_sinalizar')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            <small class="acompanhamento-help">
                                Pesquise e selecione os responsáveis que deverão ser notificados.
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- Periodicidade --}}
        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header">
                <div class="acompanhamento-card-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <div>
                    <h2>Planejamento do acompanhamento</h2>
                    <p>Defina a frequência e a data inicial para revisão da ocorrência.</p>
                </div>
            </div>

            <div class="acompanhamento-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="acompanhamento-field">
                            <label for="frequencia">
                                Frequência do acompanhamento
                                <span class="acompanhamento-required">*</span>
                            </label>

                            <select name="frequencia"
                                    id="frequencia"
                                    class="form-select form-select-sm"
                                    required>
                                <option value="">Selecione...</option>
                                <option value="mensal" {{ old('frequencia') == 'mensal' ? 'selected' : '' }}>
                                    Mensal
                                </option>
                                <option value="trimestral" {{ old('frequencia') == 'trimestral' ? 'selected' : '' }}>
                                    Trimestral
                                </option>
                            </select>

                            @error('frequencia')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="acompanhamento-field">
                            <label for="data_revisao">
                                Primeira data de revisão
                                <span class="acompanhamento-required">*</span>
                            </label>

                            <input type="date"
                                   class="form-control form-select-sm"
                                   name="data_revisao"
                                   id="data_revisao"
                                   value="{{ old('data_revisao') }}"
                                   required>

                            @error('data_revisao')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- Mensagem --}}
        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header">
                <div class="acompanhamento-card-icon">
                    <i class="bi bi-chat-left-text"></i>
                </div>

                <div>
                    <h2>Mensagem de acompanhamento</h2>
                    <p>Revise e personalize a mensagem que será encaminhada aos responsáveis.</p>
                </div>
            </div>

            <div class="acompanhamento-card-body">
                <div class="acompanhamento-field">
                    <label for="mensagem">
                        Mensagem
                        <span class="acompanhamento-required">*</span>
                    </label>

                    

                    <textarea class="form form-control acompanhamento-mensagem" name="mensagem" id="mensagem"><?php if($ocorrencia[0]->classificacao_ocorrencia_id == 4 && $ocorrencia[0]->classificacao_dano_id == 1){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como sem dano. O prazo para resposta é de até 10 dias. Solicitamos análise dos fatores contribuintes e registro das ações de melhoria para prevenção de recorrências. Atenciosamente, Gerenciamento de Risco.';} elseif ($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 2){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como dano leve. O prazo para resposta é de até 7 dias. Pedimos a análise da ocorrência e registro das ações de melhoria para prevenção de recorrências. Atenciosamente, Gerenciamento de Risco.';} elseif($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 3){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como dano moderado. O prazo para resposta é de até 5 dias. Solicitamos análise dos fatores contribuintes e plano de ação para mitigação de riscos. Atenciosamente, Gerenciamento de Risco.';} elseif($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 4){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como dano grave e requer análise prioritária. O prazo para resposta é de até 3 dias. Solicitamos avaliação urgente e retorno com as medidas adotadas. Atenciosamente, Gerenciamento de Risco.'; } ?></textarea>

                    @error('mensagem')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="acompanhamento-help">
                        A mensagem será enviada conforme o fluxo de acompanhamento configurado.
                    </small>
                </div>
            </div>
        </section>

        {{-- Ações --}}
        <div class="acompanhamento-actions">
            <a href="{{ route('validar_ocorrencia', $registro->id) }}"
               class="btn-hcp btn-hcp-outline">
                Cancelar
            </a>

            <button type="submit" class="btn-hcp btn-hcp-success" id="btnSalvar">
                <i class="bi bi-check-circle"></i>
                Salvar acompanhamento
            </button>
        </div>

    </form>
</div>

{{-- Modal de visualização da ocorrência --}}
<div class="modal fade acompanhamento-modal" id="modalOcorrencia" tabindex="-1" aria-labelledby="modalOcorrenciaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <span class="acompanhamento-eyebrow">DETALHAMENTO</span>
                    <h5 class="modal-title" id="modalOcorrenciaLabel">
                        Ocorrência {{ $registro->numero }}
                    </h5>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Fechar"></button>
            </div>

            <div class="modal-body">

                {{-- Dados gerais --}}
                <section class="modal-ocorrencia-section">
                    <h6>
                        <i class="bi bi-person-vcard"></i>
                        Dados da ocorrência
                    </h6>

                    <div class="row">

                        @if(!$unidadeEspecial)

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Data da ocorrência</label>
                                    <input class="form-control" value="{{ $formatarData($registro->data_ocorrencia) }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Nome do paciente</label>
                                    <input class="form-control" value="{{ $registro->nome_paciente }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Data do relato</label>
                                    <input class="form-control" value="{{ $formatarData($registro->data_relato) }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Registro</label>
                                    <input class="form-control" value="{{ $registro->registro }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Setor notificante</label>
                                    <select class="form-select" disabled>
                                        @foreach($processo as $item)
                                            @if($item->id == $registro->processo_id)
                                                <option selected>{{ $item->descricao }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Setor notificado</label>
                                    <select class="form-select" disabled>
                                        @foreach($origem as $item)
                                            @if($item->id == $registro->origem_id)
                                                <option selected>{{ $item->descricao }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Esta notificação é?</label>
                                    <select class="form-select" disabled>
                                        @foreach($notificacao as $item)
                                            @if($item->id == $registro->notificacao_id)
                                                <option selected>{{ $item->descricao }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Data de nascimento</label>
                                    <input class="form-control" value="{{ $formatarData($registro->data_nascimento) }}" readonly>
                                </div>
                            </div>

                        @else

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Nome do paciente</label>
                                    <input class="form-control" value="{{ $registro->nome_paciente }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Atendimento do paciente</label>
                                    <input class="form-control" value="{{ $registro->registro }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Idade</label>
                                    <input class="form-control" value="{{ $registro->idade }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Data de internação</label>
                                    <input class="form-control" value="{{ $formatarData($registro->data_internacao) }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Data do evento</label>
                                    <input class="form-control" value="{{ $formatarData($registro->data_relato) }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Data da notificação</label>
                                    <input class="form-control" value="{{ $formatarData($registro->data_ocorrencia) }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Turno</label>
                                    <input class="form-control" value="{{ $registro->turno }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Setor</label>
                                    <select class="form-select" disabled>
                                        @foreach($processo as $item)
                                            @if($item->id == $registro->processo_id)
                                                <option selected>{{ $item->descricao }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        @endif
                    </div>
                </section>

                {{-- Classificação --}}
                <section class="modal-ocorrencia-section">
                    <h6>
                        <i class="bi bi-list-check"></i>
                        Classificação da ocorrência
                    </h6>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="modal-ocorrencia-field">
                                <label>{{ $unidadeEspecial ? 'Tipo do evento' : 'Ocorrência relacionada à' }}</label>
                                <select class="form-select" disabled>
                                    @foreach($ocorren as $item)
                                        @if($item->id == $registro->ocorrencia_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modal-ocorrencia-field">
                                <label>{{ $unidadeEspecial ? 'Classificação do tipo do evento' : 'Descrição da ocorrência' }}</label>
                                <select class="form-select" disabled>
                                    @foreach($descricao_ocorrencia as $item)
                                        @if($item->id == $registro->descricao_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>

                                @if($unidadeEspecial)
                                    <input class="form-control mt-2"
                                           value="{{ $registro->tipo_classificacao_descricao }}"
                                           readonly>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modal-ocorrencia-field">
                                <label>Classificação de ocorrência</label>
                                <select class="form-select" disabled>
                                    @foreach($classificacao_ocorrencia as $item)
                                        @if($item->id == $registro->classificacao_ocorrencia_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modal-ocorrencia-field">
                                <label>Classificação do dano</label>
                                <select class="form-select" disabled>
                                    @foreach($classificacao_dano as $item)
                                        @if($item->id == $registro->classificacao_dano_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @if(!$unidadeEspecial)

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Tipo de incidente</label>
                                    <select class="form-select" disabled>
                                        @foreach($tipo_incidentes as $item)
                                            @if($item->id == $registro->tipo_incidente_id)
                                                <option selected>{{ $item->descricao }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Processo (tipo de incidente)</label>
                                    <select class="form-select" disabled>
                                        @foreach($processo_tipo_incidentes as $item)
                                            @if($item->id == $registro->processo_tipo_incidente_id)
                                                <option selected>{{ $item->descricao }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Problema (tipo de incidente)</label>
                                    <select class="form-select" disabled>
                                        @foreach($problema_tipo_incidentes as $item)
                                            @if($item->problema_id == $registro->problema_tipo_incidente_id)
                                                <option selected>{{ $item->descricao }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        @endif
                    </div>
                </section>

                {{-- Descrição --}}
                <section class="modal-ocorrencia-section">
                    <h6>
                        <i class="bi bi-card-text"></i>
                        Descrição e ações corretivas
                    </h6>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="modal-ocorrencia-field">
                                <label>Descrição do evento</label>
                                <textarea class="form-control" readonly>{{ $registro->descricao_evento }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modal-ocorrencia-field">
                                <label>Ação corretiva imediata</label>
                                <textarea class="form-control" readonly>{{ $registro->acao_corretiva }}</textarea>
                            </div>
                        </div>

                        @if(!$unidadeEspecial)

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Data da ação corretiva</label>
                                    <input class="form-control" value="{{ $formatarData($registro->data_acao_corretiva) }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Responsável pela ação</label>
                                    <input class="form-control" value="{{ $registro->responsavel_acao }}" readonly>
                                </div>
                            </div>

                        @else

                            <div class="col-md-6">
                                <div class="modal-ocorrencia-field">
                                    <label>Nº da notificação NOTIVISA</label>
                                    <input class="form-control" value="{{ $registro->n_notivisa }}" readonly>
                                </div>
                            </div>

                        @endif
                    </div>
                </section>

                {{-- Anexo --}}
                <section class="modal-ocorrencia-section">
                    <h6>
                        <i class="bi bi-paperclip"></i>
                        Anexos
                    </h6>

                    @if($registro->anexo)
                        <a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="modal-ocorrencia-anexo">
                            <i class="bi bi-file-earmark-arrow-down"></i>
                            {{ $registro->anexo }}
                            <i class="bi bi-box-arrow-up-right ms-auto"></i>
                        </a>
                    @else
                        <p class="text-muted small mb-0">Nenhum anexo disponível.</p>
                    @endif
                </section>

            </div>

        </div>
    </div>
</div>
@endsection
