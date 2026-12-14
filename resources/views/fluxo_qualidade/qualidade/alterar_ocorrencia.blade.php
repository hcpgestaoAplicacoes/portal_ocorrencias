@extends('layouts.app3')

@php
    $registroOcorrencia = $ocorrencia[0];
    $dataInput = static function ($valor) {
        if (!$valor) return '';
        try { return \Illuminate\Support\Carbon::parse($valor)->format('Y-m-d'); }
        catch (\Throwable $e) { return ''; }
    };
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registronotificacao-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/alterar-ocorrencia.css') }}">
@endpush

@section('content')
<main class="hcp-container notificacao-form-container alterar-ocorrencia-container">
    <header class="notificacao-page-header alterar-header">
        <div class="alterar-page-heading d-flex">
            <div class="notificacao-page-icon me-4"><i class="bi bi-pencil-square"></i></div>
            <div>
                <span class="notificacao-page-eyebrow">GERENCIAMENTO DE RISCO</span>
                <h1 class="alterar-page-title">Alterar Notificação de Ocorrência</h1>
                <p class="alterar-page-subtitle">Atualize as informações e classificações da ocorrência registrada.</p>
            </div>
        </div>
        <a href="{{ route('validar_ocorrencia', $registroOcorrencia->id) }}" class="hcp-btn hcp-btn-outline alterar-voltar"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    <section class="alterar-identificacao">
        <div class="notificacao-section-icon"><i class="bi bi-clipboard-check"></i></div>
        <div class="alterar-identificacao-info">
            <span>Ocorrência em edição</span>
            <strong>{{ $registroOcorrencia->numero }}</strong>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-warning" role="alert">
            <strong><i class="bi bi-exclamation-triangle"></i> Verifique os campos informados.</strong>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('update_registro_ocorrencia', $registroOcorrencia->id) }}" method="POST" enctype="multipart/form-data" id="formID">
        @csrf
        <input type="hidden" name="gestor" id="gestor" value="">
        <section class="hcp-card notificacao-section">
            <div class="notificacao-section-header">
                <div class="notificacao-section-icon"><i class="bi bi-person-vcard"></i></div>
                <div><h2>Identificação e notificação</h2><p>Dados do paciente, datas e setores envolvidos.</p></div>
                <span class="notificacao-step">01</span>
            </div>
            <div class="hcp-card-body"><div class="row g-3">
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="data_ocorrencia">Data da ocorrência <span class="notificacao-required">*</span></label>
                    <input class="hcp-form-control" type="date" name="data_ocorrencia" id="data_ocorrencia" value="{{ old('data_ocorrencia', $dataInput($registroOcorrencia->data_ocorrencia)) }}" required>
                    @error('data_ocorrencia')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="nome_paciente">Nome do paciente</label>
                    <input class="hcp-form-control" type="text" name="nome_paciente" id="nome_paciente" value="{{ old('nome_paciente', $registroOcorrencia->nome_paciente) }}">
                    @error('nome_paciente')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="data_relato">Data do relato <span class="notificacao-required">*</span></label>
                    <input class="hcp-form-control" type="date" name="data_relato" id="data_relato" value="{{ old('data_relato', $dataInput($registroOcorrencia->data_relato)) }}" required>
                    @error('data_relato')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="data_nascimento">Data de nascimento</label>
                    <input class="hcp-form-control" type="date" name="data_nascimento" id="data_nascimento" value="{{ old('data_nascimento', $dataInput($registroOcorrencia->data_nascimento)) }}">
                    @error('data_nascimento')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="processo_id">Setor notificante <span class="notificacao-required">*</span></label>
                    <select class="hcp-form-control js-ocorrencia-select" name="processo_id" id="processo_id" data-placeholder="Selecione..." required>
                        <option value="">Selecione...</option>
                        @foreach($processo as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('processo_id', $registroOcorrencia->processo_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('processo_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="registro">Registro</label>
                    <input class="hcp-form-control" type="text" name="registro" id="registro" value="{{ old('registro', $registroOcorrencia->registro) }}">
                    @error('registro')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="origem_id">Setor notificado <span class="notificacao-required">*</span></label>
                    <select class="hcp-form-control js-ocorrencia-select" name="origem_id" id="origem_id" data-placeholder="Selecione..." required>
                        <option value="">Selecione...</option>
                        @foreach($origem as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('origem_id', $registroOcorrencia->origem_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('origem_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="notificacao_id">Esta notificação é? <span class="notificacao-required">*</span></label>
                    <select class="hcp-form-control js-ocorrencia-select" name="notificacao_id" id="notificacao_id" data-placeholder="Selecione..." required>
                        <option value="">Selecione...</option>
                        @foreach($notificacao as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('notificacao_id', $registroOcorrencia->notificacao_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('notificacao_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
            </div></div>
        </section>
        <section class="hcp-card notificacao-section">
            <div class="notificacao-section-header">
                <div class="notificacao-section-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                <div><h2>Detalhes da ocorrência</h2><p>Descrição do evento e ações corretivas.</p></div>
                <span class="notificacao-step">02</span>
            </div>
            <div class="hcp-card-body"><div class="row g-3">
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="ocorrencia_id">Ocorrência relacionada à <span class="notificacao-required">*</span></label>
                    <select class="hcp-form-control js-ocorrencia-select" name="ocorrencia_id" id="ocorrencia_id" data-placeholder="Selecione..." required onchange="ocorrencia_itens()">
                        <option value="">Selecione...</option>
                        @foreach($ocorren as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('ocorrencia_id', $registroOcorrencia->ocorrencia_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('ocorrencia_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="descricao_id">Descrição da ocorrência <span class="notificacao-required">*</span></label>
                    <select class="hcp-form-control js-ocorrencia-select" name="descricao_id" id="descricao_id" data-placeholder="Selecione..." required>
                        <option value="">Selecione...</option>
                        @foreach($descricao_ocorrencia as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('descricao_id', $registroOcorrencia->descricao_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('descricao_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-12"><div class="notificacao-form-group">
                    <label for="descricao_evento">Descrição do evento <span class="notificacao-required">*</span></label>
                    <textarea class="hcp-form-control" name="descricao_evento" id="descricao_evento" rows="4" required>{{ old('descricao_evento', $registroOcorrencia->descricao_evento) }}</textarea>
                    @error('descricao_evento')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-12"><div class="notificacao-form-group">
                    <label for="acao_corretiva">Ação corretiva imediata</label>
                    <textarea class="hcp-form-control" name="acao_corretiva" id="acao_corretiva" rows="4">{{ old('acao_corretiva', $registroOcorrencia->acao_corretiva) }}</textarea>
                    @error('acao_corretiva')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="data_acao_corretiva">Data da ação corretiva</label>
                    <input class="hcp-form-control" type="date" name="data_acao_corretiva" id="data_acao_corretiva" value="{{ old('data_acao_corretiva', $dataInput($registroOcorrencia->data_acao_corretiva)) }}">
                    @error('data_acao_corretiva')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="responsavel_acao">Responsável pela ação</label>
                    <input class="hcp-form-control" type="text" name="responsavel_acao" id="responsavel_acao" value="{{ old('responsavel_acao', $registroOcorrencia->responsavel_acao) }}">
                    @error('responsavel_acao')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
            </div></div>
        </section>
        <section class="hcp-card notificacao-section">
            <div class="notificacao-section-header">
                <div class="notificacao-section-icon"><i class="bi bi-diagram-3"></i></div>
                <div><h2>Classificação do evento</h2><p>Classificações e relacionamentos do incidente.</p></div>
                <span class="notificacao-step">03</span>
            </div>
            <div class="hcp-card-body"><div class="row g-3">
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="classificacao_ocorrencia_id">Classificação da ocorrência <span class="notificacao-required">*</span></label>
                    <select class="hcp-form-control js-ocorrencia-select" name="classificacao_ocorrencia_id" id="classificacao_ocorrencia_id" data-placeholder="Selecione..." required>
                        <option value="">Selecione...</option>
                        @foreach($classificacao_ocorrencia as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('classificacao_ocorrencia_id', $registroOcorrencia->classificacao_ocorrencia_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    <small id="titleClasOcorr" class="notificacao-field-help" aria-live="polite"></small>
                    @error('classificacao_ocorrencia_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="classificacao_dano_id">Classificação do dano</label>
                    <select class="hcp-form-control js-ocorrencia-select" name="classificacao_dano_id" id="classificacao_dano_id" data-placeholder="Selecione...">
                        <option value="">Selecione...</option>
                        @foreach($classificacao_dano as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('classificacao_dano_id', $registroOcorrencia->classificacao_dano_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    <small id="titleClasDano" class="notificacao-field-help" aria-live="polite"></small>
                    @error('classificacao_dano_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="tipo_incidentes_id">Tipo de incidente</label>
                    <select class="hcp-form-control js-ocorrencia-select" name="tipo_incidente_id" id="tipo_incidentes_id" data-placeholder="Selecione...">
                        <option value="">Selecione...</option>
                        @foreach($tipo_incidentes as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('tipo_incidente_id', $registroOcorrencia->tipo_incidente_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('tipo_incidente_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="processo_tipo_incidentes_id">Processo (tipo de incidente)</label>
                    <select class="hcp-form-control js-ocorrencia-select" name="processo_tipo_incidente_id" id="processo_tipo_incidentes_id" data-placeholder="Selecione...">
                        <option value="">Selecione...</option>
                        @foreach($processo_tipo_incidentes as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('processo_tipo_incidente_id', $registroOcorrencia->processo_tipo_incidente_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('processo_tipo_incidente_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
                <div class="col-md-6"><div class="notificacao-form-group">
                    <label for="problema_tipo_incidente_id">Problema (tipo de incidente)</label>
                    <select class="hcp-form-control js-ocorrencia-select" name="problema_tipo_incidente_id" id="problema_tipo_incidente_id" data-placeholder="Selecione...">
                        <option value="">Selecione...</option>
                        @foreach($problema_tipo_incidentes as $opcao)
                            <option value="{{ $opcao->id }}" @selected(old('problema_tipo_incidente_id', $registroOcorrencia->problema_tipo_incidente_id) == $opcao->id)>{{ $opcao->descricao }}</option>
                        @endforeach
                    </select>
                    @error('problema_tipo_incidente_id')<small class="text-danger">{{ $message }}</small>@enderror
                </div></div>
            </div></div>
        </section>
        <section class="hcp-card notificacao-section">
            <div class="notificacao-section-header">
                <div class="notificacao-section-icon"><i class="bi bi-paperclip"></i></div>
                <div><h2>Anexos da ocorrência</h2><p>Consulte os arquivos atuais ou selecione novos anexos.</p></div>
                <span class="notificacao-step">04</span>
            </div>
            <div class="hcp-card-body">
                <div class="row g-3">
                    <div class="col-md-6"><div class="notificacao-form-group">
                        <label for="anexo">Anexo principal</label>
                        @if($registroOcorrencia->anexo)
                            <a class="alterar-ocorrencia-anexo" href="{{ asset('storage/ocorrencias/anexos/' . $registroOcorrencia->anexo) }}" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-file-earmark-arrow-down"></i> {{ $registroOcorrencia->anexo }}
                            </a>
                        @endif
                        <input type="file" class="hcp-form-control" name="anexo" id="anexo" accept=".pdf,.jpg,.jpeg,.png">
                        @error('anexo')<small class="text-danger">{{ $message }}</small>@enderror
                    </div></div>
                    <div class="col-md-6"><div class="notificacao-form-group">
                        <label for="anexo_secundario">Anexo secundário</label>
                        @if($registroOcorrencia->anexo_secundario)
                            <a class="alterar-ocorrencia-anexo" href="{{ asset('storage/ocorrencias/anexos/' . $registroOcorrencia->anexo_secundario) }}" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-file-earmark-arrow-down"></i> {{ $registroOcorrencia->anexo_secundario }}
                            </a>
                        @endif
                        <div id="campoAnexoSecundario" @if(!$registroOcorrencia->anexo_secundario) hidden @endif>
                            <input type="file" class="hcp-form-control" name="anexo_secundario" id="anexo_secundario" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        @unless($registroOcorrencia->anexo_secundario)
                            <button type="button" class="hcp-btn hcp-btn-outline alterar-ocorrencia-add-anexo" id="addAnexo2">
                                <i class="bi bi-plus-lg"></i> Adicionar anexo secundário
                            </button>
                        @endunless
                        @error('anexo_secundario')<small class="text-danger">{{ $message }}</small>@enderror
                    </div></div>
                </div>
            </div>
        </section>
        <div class="notificacao-form-actions">
            <a href="{{ route('validar_ocorrencia', $registroOcorrencia->id) }}" class="hcp-btn hcp-btn-outline">Cancelar</a>
            <button class="hcp-btn hcp-btn-primary" type="submit" name="submit" id="submit"><i class="bi bi-check2-circle"></i> Salvar alterações</button>
        </div>
    </form>
</main>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        window.alterarOcorrenciaDados = <?php echo json_encode([
            'classificacaoDano' => $classificacao_dano,
            'classificacaoOcorrencia' => $classificacao_ocorrencia,
            'processosTipo' => $processo_tipo_incidentes,
            'problemasTipo' => $problema_tipo_incidentes,
            'selecionados' => [
                'descricao_id' => old('descricao_id', $registroOcorrencia->descricao_id),
                'classificacao_dano_id' => old('classificacao_dano_id', $registroOcorrencia->classificacao_dano_id),
                'processo_tipo_incidente_id' => old('processo_tipo_incidente_id', $registroOcorrencia->processo_tipo_incidente_id),
                'problema_tipo_incidente_id' => old('problema_tipo_incidente_id', $registroOcorrencia->problema_tipo_incidente_id),
            ],
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    </script>
    <script src="{{ asset('js/alterar-ocorrencia.js') }}"></script>
@endpush
