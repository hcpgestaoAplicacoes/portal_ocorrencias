@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/validacao-ocorrencia.css') }}">
@endpush

@php
    $registro = $ocorrencia[0];

    $formatarData = function ($data, $hora = false) {
        if (empty($data)) {
            return '';
        }

        return \Illuminate\Support\Carbon::parse($data)->format(
            $hora ? 'd/m/Y H:i:s' : 'd/m/Y'
        );
    };

    $unidadeEspecial = $registro->unidade_id == 7;

    $rotaAlteracao = $unidadeEspecial
        ? route('alterar_ocorrencia_hss', $registro->id)
        : route('alterar_ocorrencia', $registro->id);
@endphp

@section('content')
<div class="validacao-container">

    {{-- Cabeçalho --}}
    <header class="validacao-header">
        <div class="validacao-header-content">
            <div class="validacao-header-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>

            <div>
                <span class="validacao-eyebrow">Ocorrências / Qualidade</span>
                <h1 class="validacao-title">Validar ocorrência</h1>
                <p class="validacao-subtitle">
                    Confira as informações e defina o encaminhamento da ocorrência.
                </p>
            </div>
        </div>

        <a href="{{ route('listagemOcorrenciasQualidadeValidar') }}"
           class="btn-hcp btn-hcp-outline">
            <i class="bi bi-arrow-left"></i>
            Voltar
        </a>
    </header>

    {{-- Erros de validação --}}
    @if ($errors->any())
        <div class="alert alert-danger d-flex gap-2 align-items-start">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Não foi possível processar a solicitação.</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('valida_ocorrencia_qualidade', $registro->id) }}"
          method="POST"
          id="formID"
          enctype="multipart/form-data">

        @csrf

        {{-- Dados da ocorrência --}}
        <section class="validacao-card">
            <div class="validacao-card-header">
                <i class="bi bi-file-earmark-text"></i>
                <h5>Dados da ocorrência</h5>
            </div>

            <div class="validacao-card-body">
                <div class="row">

                    @if (!$unidadeEspecial)

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Data da ocorrência</label>
                                <input type="text" class="form-control"
                                       value="{{ $formatarData($registro->data_ocorrencia, true) }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Nome do paciente</label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->nome_paciente }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Data do relato</label>
                                <input type="text" class="form-control"
                                       value="{{ $formatarData($registro->data_relato) }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Registro</label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->registro }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Setor notificante</label>
                                <select class="form-select" disabled>
                                    @foreach ($processo as $item)
                                        @if ($item->id == $registro->processo_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Setor notificado</label>
                                <select class="form-select" disabled>
                                    @foreach ($origem as $item)
                                        @if ($item->id == $registro->origem_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Esta notificação é?</label>
                                <select class="form-select" disabled>
                                    @foreach ($notificacao as $item)
                                        @if ($item->id == $registro->notificacao_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Data de nascimento</label>
                                <input type="text" class="form-control"
                                       value="{{ $formatarData($registro->data_nascimento) }}"
                                       readonly>
                            </div>
                        </div>

                    @else

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Nome do paciente</label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->nome_paciente }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Atendimento do paciente</label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->registro }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Idade <span class="validacao-required">*</span></label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->idade }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Data de internação <span class="validacao-required">*</span></label>
                                <input type="text" class="form-control"
                                       value="{{ $formatarData($registro->data_internacao) }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Data do evento <span class="validacao-required">*</span></label>
                                <input type="text" class="form-control"
                                       value="{{ $formatarData($registro->data_relato) }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Data da notificação <span class="validacao-required">*</span></label>
                                <input type="text" class="form-control"
                                       value="{{ $formatarData($registro->data_ocorrencia) }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Turno <span class="validacao-required">*</span></label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->turno }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Setor</label>
                                <select class="form-select" disabled>
                                    @foreach ($processo as $item)
                                        @if ($item->id == $registro->processo_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    @endif
                </div>
            </div>
        </section>

        {{-- Classificação da ocorrência --}}
        <section class="validacao-card">
            <div class="validacao-card-header">
                <i class="bi bi-list-check"></i>
                <h5>Classificação da ocorrência</h5>
            </div>

            <div class="validacao-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="validacao-field">
                            <label>{{ $unidadeEspecial ? 'Tipo do evento' : 'Ocorrência relacionada à' }}</label>
                            <select class="form-select" disabled>
                                @foreach ($ocorren as $item)
                                    @if ($item->id == $registro->ocorrencia_id)
                                        <option selected>{{ $item->descricao }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="validacao-field">
                            <label>{{ $unidadeEspecial ? 'Classificação do tipo do evento' : 'Descrição da ocorrência' }}</label>
                            <select class="form-select" disabled>
                                @foreach ($descricao_ocorrencia as $item)
                                    @if ($item->id == $registro->descricao_id)
                                        <option selected>{{ $item->descricao }}</option>
                                    @endif
                                @endforeach
                            </select>

                            @if ($unidadeEspecial)
                                <input type="text" class="form-control mt-2"
                                       value="{{ $registro->tipo_classificacao_descricao }}"
                                       readonly>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="validacao-field">
                            <label>Classificação de ocorrência</label>
                            <select class="form-select" disabled>
                                @foreach ($classificacao_ocorrencia as $item)
                                    @if ($item->id == $registro->classificacao_ocorrencia_id)
                                        <option selected title="{{ $item->texto }}">
                                            {{ $item->descricao }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="validacao-field">
                            <label>Classificação do dano</label>
                            <select class="form-select" disabled>
                                @foreach ($classificacao_dano as $item)
                                    @if ($item->id == $registro->classificacao_dano_id)
                                        <option selected title="{{ $item->texto }}">
                                            {{ $item->descricao }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if (!$unidadeEspecial)
                        <div class="col-md-12">
                            <div class="validacao-field">
                                <label>Tipo de incidente</label>
                                <select class="form-select" disabled>
                                    @foreach ($tipo_incidentes as $item)
                                        @if ($item->id == $registro->tipo_incidente_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Processo (tipo de incidente)</label>
                                <select class="form-select" disabled>
                                    @foreach ($processo_tipo_incidentes as $item)
                                        @if ($item->id == $registro->processo_tipo_incidente_id)
                                            <option selected>{{ $item->descricao }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Problema (tipo de incidente)</label>
                                <select class="form-select" disabled>
                                    @foreach ($problema_tipo_incidentes as $item)
                                        @if ($item->problema_id == $registro->problema_tipo_incidente_id)
                                            <option value="{{ $item->id }}" selected>
                                                {{ $item->descricao }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @else
                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Nº da notificação NOTIVISA <span class="validacao-required">*</span></label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->n_notivisa }}" readonly>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </section>

        {{-- Detalhamento --}}
        <section class="validacao-card">
            <div class="validacao-card-header">
                <i class="bi bi-card-text"></i>
                <h5>Detalhamento e ações corretivas</h5>
            </div>

            <div class="validacao-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="validacao-field">
                            <label>Descrição do evento</label>
                            <textarea class="form-control" readonly>{{ $registro->descricao_evento }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="validacao-field">
                            <label>Ação corretiva imediata</label>
                            <textarea class="form-control" readonly>{{ $registro->acao_corretiva }}</textarea>
                        </div>
                    </div>

                    @if (!$unidadeEspecial)
                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Data da ação corretiva</label>
                                <input type="text" class="form-control"
                                       value="{{ $formatarData($registro->data_acao_corretiva) }}"
                                       readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="validacao-field">
                                <label>Responsável pela ação</label>
                                <input type="text" class="form-control"
                                       value="{{ $registro->responsavel_acao }}" readonly>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </section>

        {{-- Anexos --}}
        <section class="validacao-card">
            <div class="validacao-card-header">
                <i class="bi bi-paperclip"></i>
                <h5>Documentos anexados</h5>
            </div>

            <div class="validacao-card-body">

                <div class="validacao-field">
                    <label>Anexo principal</label>

                    @if ($registro->anexo)
                        <div class="validacao-anexo">
                            <i class="bi bi-file-earmark-arrow-down"></i>
                            <a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}"
                               target="_blank" rel="noopener noreferrer">
                                {{ $registro->anexo }}
                            </a>
                        </div>
                    @else
                        <p class="text-muted small mb-0">Nenhum anexo principal disponível.</p>
                    @endif
                </div>

                @if ($registro->anexo_secundario)
                    <div class="validacao-field">
                        <label>Anexo secundário</label>

                        <div class="validacao-anexo">
                            <i class="bi bi-file-earmark-arrow-down"></i>
                            <a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo_secundario) }}"
                               target="_blank" rel="noopener noreferrer">
                                {{ $registro->anexo_secundario }}
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </section>

        {{-- Alteração --}}
        <div class="d-flex justify-content-end mb-4">
            <a href="{{ $rotaAlteracao }}" class="btn-hcp btn-hcp-outline">
                <i class="bi bi-pencil-square"></i>
                Alterar ocorrência
            </a>
        </div>

        {{-- Validação --}}
        <section class="validacao-card">
            <div class="validacao-card-header">
                <i class="bi bi-check2-circle"></i>
                <h5>Encaminhamento da ocorrência</h5>
            </div>

            <div class="validacao-card-body">

                <p class="text-muted small mb-3">
                    Selecione o status correspondente ao encaminhamento desta ocorrência.
                </p>

                <input type="hidden" name="gestor" id="gestor" value="">

                <div class="validacao-status-list">

                    <label class="validacao-status-option">
                        <input type="radio" name="status" value="1" required>
                        <span>Acompanhamento Mensal pelo Processo</span>
                    </label>

                    <label class="validacao-status-option">
                        <input type="radio" name="status" value="6" required>
                        <span>Análise do Evento</span>
                    </label>

                    <label class="validacao-status-option">
                        <input type="radio" name="status" value="2" required>
                        <span>Análise dos Fatores Contribuintes</span>
                    </label>

                    <!--label class="validacao-status-option">
                        <input type="radio" name="status" value="3" required>
                        <span>Reunião de Evento Adverso</span>
                    </label-->

                    <label class="validacao-status-option">
                        <input type="radio" name="status" value="4" required>
                        <span>Improcedente</span>
                    </label>

                    <label class="validacao-status-option">
                        <input type="radio" name="status" value="5" required>
                        <span>Finalizar Ocorrência</span>
                    </label>

                </div>

                <div class="validacao-actions">
                    <a href="{{ route('listagemOcorrenciasQualidadeValidar') }}"
                       class="btn-hcp btn-hcp-outline">
                        Cancelar
                    </a>

                    <button type="submit" class="btn-hcp btn-hcp-success" id="submit">
                        <i class="bi bi-check-lg"></i>
                        Validar ocorrência
                    </button>
                </div>

            </div>
        </section>

    </form>

    {{-- Área de resultado mantida --}}
    <div class="div-exibicao" id="divExibicao" style="display: none;">
        <button type="button" class="btn-hcp btn-hcp-outline mb-3" onclick="voltar()">
            <i class="bi bi-arrow-left"></i>
            Voltar
        </button>

        <div id="Resultado"></div>
    </div>

</div>
@endsection