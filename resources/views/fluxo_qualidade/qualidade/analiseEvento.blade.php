@extends('layouts.app3')

@php
    $registro = $ocorrencia[0];
    $unidadeEspecial = $unidade[0]->id == 7;

    $formatarData = function ($data) {
        return $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '';
    };

    $descricaoPorId = function ($itens, $id) {
        return optional(collect($itens)->firstWhere('id', $id))->descricao ?? 'Não informado';
    };

    $mensagemInicial = '';
    if ($registro->classificacao_ocorrencia_id == 4 && $registro->classificacao_dano_id == 1) {
        $mensagemInicial = 'A notificação ' . $registro->numero . ' foi classificada como sem dano. O prazo para resposta é de até 10 dias. Solicitamos análise dos fatores contribuintes e registro das ações de melhoria para prevenção de recorrências. Atenciosamente, Gerenciamento de Risco.';
    } elseif ($registro->classificacao_ocorrencia_id == 5 && $registro->classificacao_dano_id == 2) {
        $mensagemInicial = 'A notificação ' . $registro->numero . ' foi classificada como dano leve. O prazo para resposta é de até 7 dias. Pedimos a análise da ocorrência e registro das ações de melhoria para prevenção de recorrências. Atenciosamente, Gerenciamento de Risco.';
    } elseif ($registro->classificacao_ocorrencia_id == 5 && $registro->classificacao_dano_id == 3) {
        $mensagemInicial = 'A notificação ' . $registro->numero . ' foi classificada como dano moderado. O prazo para resposta é de até 5 dias. Solicitamos análise dos fatores contribuintes e plano de ação para mitigação de riscos. Atenciosamente, Gerenciamento de Risco.';
    }
@endphp

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/acompanhamento-mensal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/analise-evento.css') }}">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('js/analise-evento.js') }}"></script>
@endpush

@section('content')
<div class="hcp-container acompanhamento-container analise-evento-container">
    <header class="acompanhamento-header">
        <div class="acompanhamento-header-content">
            <div class="acompanhamento-header-icon">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div>
                <span class="acompanhamento-eyebrow">GESTÃO DE OCORRÊNCIAS</span>
                <h1 class="acompanhamento-title">Análise de evento</h1>
                <p class="acompanhamento-subtitle">Defina o responsável, o prazo e a comunicação para análise dos fatores contribuintes.</p>
            </div>
        </div>

        <a href="{{ route('validar_ocorrencia', $registro->id) }}" class="btn-hcp btn-back">
            <i class="bi bi-arrow-left"></i>
            Voltar
        </a>
    </header>

    @if(session('success'))
        <div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    <section class="acompanhamento-identificacao" aria-label="Ocorrência selecionada">
        <div class="acompanhamento-identificacao-icon">
            <i class="bi bi-file-earmark-text"></i>
        </div>
        <div class="acompanhamento-identificacao-info">
            <span>Ocorrência selecionada</span>
            <strong>{{ $registro->numero }}</strong>
        </div>
        <button type="button" class="btn-hcp btn-hcp-outline acompanhamento-visualizar" data-bs-toggle="modal" data-bs-target="#modalOcorrencia">
            <i class="bi bi-eye"></i>
            Visualizar ocorrência
        </button>
    </section>

    <form action="{{ route('storeAnaliseEvento', $registro->id) }}" method="POST" id="formAnaliseEvento">
        @csrf

        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header">
                <div class="acompanhamento-card-icon"><i class="bi bi-people"></i></div>
                <div>
                    <h2>Responsáveis pela análise</h2>
                    <p>Indique quem conduzirá a análise e quem deverá ser notificado.</p>
                </div>
            </div>
            <div class="acompanhamento-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="acompanhamento-field">
                            <label for="responsavel">Responsável pela análise <span class="acompanhamento-required">*</span></label>
                            <select name="responsavel" id="responsavel" class="form-select form-select-sm" required>
                                <option value="">Selecione...</option>
                                @foreach($gestores as $gestor)
                                    <option value="{{ $gestor->id }}" {{ old('responsavel') == $gestor->id ? 'selected' : '' }}>{{ $gestor->nome }}</option>
                                @endforeach
                            </select>
                            @error('responsavel')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="acompanhamento-field">
                            <label for="responsaveis_sinalizar">Sinalizar responsáveis</label>
                            <select name="responsaveis_sinalizar[]" id="responsaveis_sinalizar" class="form-control js-select2-responsaveis" multiple>
                                @foreach($gestores as $gestor)
                                    <option value="{{ $gestor->id }}" {{ in_array($gestor->id, old('responsaveis_sinalizar', [])) ? 'selected' : '' }}>{{ $gestor->nome }}</option>
                                @endforeach
                            </select>
                            <small class="acompanhamento-help">Pesquise e selecione os responsáveis que devem receber a comunicação.</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header">
                <div class="acompanhamento-card-icon"><i class="bi bi-calendar-event"></i></div>
                <div>
                    <h2>Prazo da análise</h2>
                    <p>Defina a data limite para a conclusão da análise de evento.</p>
                </div>
            </div>
            <div class="acompanhamento-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="acompanhamento-field">
                            <label for="prazo">Prazo <span class="acompanhamento-required">*</span></label>
                            <input type="date" name="prazo" id="prazo" class="form-control form-select-sm" value="{{ old('prazo') }}" required>
                            @error('prazo')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header">
                <div class="acompanhamento-card-icon"><i class="bi bi-chat-left-text"></i></div>
                <div>
                    <h2>Mensagem para os responsáveis</h2>
                    <p>Revise e personalize a comunicação que acompanhará a solicitação de análise.</p>
                </div>
            </div>
            <div class="acompanhamento-card-body">
                <div class="acompanhamento-field">
                    <label for="mensagem">Mensagem</label>
                    <textarea name="mensagem" id="mensagem" class="form-control acompanhamento-mensagem"><?php if($ocorrencia[0]->classificacao_ocorrencia_id == 4 && $ocorrencia[0]->classificacao_dano_id == 1){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como sem dano. O prazo para resposta é de até 10 dias. Solicitamos análise dos fatores contribuintes e registro das ações de melhoria para prevenção de recorrências. Atenciosamente, Gerenciamento de Risco.';} elseif ($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 2){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como dano leve. O prazo para resposta é de até 7 dias. Pedimos a análise da ocorrência e registro das ações de melhoria para prevenção de recorrências. Atenciosamente, Gerenciamento de Risco.';} elseif($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 3){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como dano moderado. O prazo para resposta é de até 5 dias. Solicitamos análise dos fatores contribuintes e plano de ação para mitigação de riscos. Atenciosamente, Gerenciamento de Risco.';} elseif($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 4){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como dano grave e requer análise prioritária. O prazo para resposta é de até 3 dias. Solicitamos avaliação urgente e retorno com as medidas adotadas. Atenciosamente, Gerenciamento de Risco.'; } ?>
                    </textarea>
                    <small class="acompanhamento-help">A mensagem será utilizada no fluxo de comunicação da ocorrência.</small>
                </div>
            </div>
        </section>

        <div class="acompanhamento-actions">
            <a href="{{ route('validar_ocorrencia', $registro->id) }}" class="btn-hcp btn-hcp-outline">Cancelar</a>
            <button type="submit" class="btn-hcp btn-hcp-success" id="btnSalvar">
                <i class="bi bi-check-circle"></i>
                Encaminhar análise
            </button>
        </div>
    </form>
</div>

<div class="modal fade acompanhamento-modal" id="modalOcorrencia" tabindex="-1" aria-labelledby="modalOcorrenciaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <span class="acompanhamento-eyebrow">DETALHAMENTO</span>
                    <h5 class="modal-title" id="modalOcorrenciaLabel">Ocorrência {{ $registro->numero }}</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body">
                <section class="modal-ocorrencia-section">
                    <h6><i class="bi bi-person-vcard"></i> Dados da ocorrência</h6>
                    <div class="row">
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Nome do paciente</label><input class="form-control" value="{{ $registro->nome_paciente }}" readonly></div></div>
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Registro / atendimento</label><input class="form-control" value="{{ $registro->registro }}" readonly></div></div>

                        @if($unidadeEspecial)
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Idade</label><input class="form-control" value="{{ $registro->idade }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Turno</label><input class="form-control" value="{{ $registro->turno }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data de internação</label><input class="form-control" value="{{ $formatarData($registro->data_internacao) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data do evento</label><input class="form-control" value="{{ $formatarData($registro->data_relato) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data da notificação</label><input class="form-control" value="{{ $formatarData($registro->data_ocorrencia) }}" readonly></div></div>
                        @else
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data da ocorrência</label><input class="form-control" value="{{ $formatarData($registro->data_ocorrencia) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data do relato</label><input class="form-control" value="{{ $formatarData($registro->data_relato) }}" readonly></div></div>
                        @endif

                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Setor notificante</label><input class="form-control" value="{{ $descricaoPorId($processo, $registro->processo_id) }}" readonly></div></div>
                        @if(!$unidadeEspecial)
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Setor notificado</label><input class="form-control" value="{{ $descricaoPorId($origem, $registro->origem_id) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Tipo de notificação</label><input class="form-control" value="{{ $descricaoPorId($notificacao, $registro->notificacao_id) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data de nascimento</label><input class="form-control" value="{{ $formatarData($registro->data_nascimento) }}" readonly></div></div>
                        @endif
                    </div>
                </section>

                <section class="modal-ocorrencia-section">
                    <h6><i class="bi bi-clipboard2-pulse"></i> Classificação</h6>
                    <div class="row">
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Ocorrência relacionada</label><input class="form-control" value="{{ $descricaoPorId($ocorren, $registro->ocorrencia_id) }}" readonly></div></div>
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Descrição da ocorrência</label><input class="form-control" value="{{ $descricaoPorId($descricao_ocorrencia, $registro->descricao_id) }}" readonly></div></div>
                        @if($unidadeEspecial && $registro->tipo_classificacao_descricao)
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Classificação do tipo de evento</label><input class="form-control" value="{{ $registro->tipo_classificacao_descricao }}" readonly></div></div>
                        @endif
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Classificação da ocorrência</label><input class="form-control" value="{{ $descricaoPorId($classificacao_ocorrencia, $registro->classificacao_ocorrencia_id) }}" readonly></div></div>
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Classificação do dano</label><input class="form-control" value="{{ $descricaoPorId($classificacao_dano, $registro->classificacao_dano_id) }}" readonly></div></div>
                    </div>
                </section>

                @if(!$unidadeEspecial)
                    <section class="modal-ocorrencia-section">
                        <h6><i class="bi bi-diagram-2"></i> Tipo de incidente</h6>
                        <div class="row">
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Tipo de incidente</label><input class="form-control" value="{{ $descricaoPorId($tipo_incidentes, $registro->tipo_incidente_id) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Processo do incidente</label><input class="form-control" value="{{ $descricaoPorId($processo_tipo_incidentes, $registro->processo_tipo_incidente_id) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Problema do incidente</label><input class="form-control" value="{{ $descricaoPorId($problema_tipo_incidentes, $registro->problema_tipo_incidente_id) }}" readonly></div></div>
                        </div>
                    </section>
                @endif

                <section class="modal-ocorrencia-section">
                    <h6><i class="bi bi-card-text"></i> Descrição e ação imediata</h6>
                    <div class="row">
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Descrição do evento</label><textarea class="form-control" readonly>{{ $registro->descricao_evento }}</textarea></div></div>
                        <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Ação corretiva imediata</label><textarea class="form-control" readonly>{{ $registro->acao_corretiva }}</textarea></div></div>
                        @if(!$unidadeEspecial)
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data da ação corretiva</label><input class="form-control" value="{{ $formatarData($registro->data_acao_corretiva) }}" readonly></div></div>
                            <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Responsável pela ação</label><input class="form-control" value="{{ $registro->responsavel_acao }}" readonly></div></div>
                        @endif
                    </div>
                </section>

                <section class="modal-ocorrencia-section">
                    <h6><i class="bi bi-paperclip"></i> Anexo</h6>
                    @if($registro->anexo)
                        <a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}" target="_blank" rel="noopener noreferrer" class="modal-ocorrencia-anexo">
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
