@extends('layouts.app3')

@php
    $registro = $ocorrencia[0];
    $formatarData = fn ($data) => $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '';
    $descricaoPorId = fn ($itens, $id) => optional(collect($itens)->firstWhere('id', $id))->descricao ?? 'Não informado';
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/acompanhamento-mensal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/analise-evento.css') }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@section('content')
<div class="hcp-container acompanhamento-container finalizar-ocorrencia-container">
    <header class="acompanhamento-header">
        <div class="acompanhamento-header-content">
            <div class="acompanhamento-header-icon"><i class="bi bi-check2-circle"></i></div>
            <div>
                <span class="acompanhamento-eyebrow">GESTÃO DE OCORRÊNCIAS</span>
                <h1 class="acompanhamento-title">Finalizar ocorrência</h1>
                <p class="acompanhamento-subtitle">Revise as informações e confirme o encerramento da ocorrência.</p>
            </div>
        </div>
        <a href="{{ route('validar_ocorrencia', $registro->id) }}" class="btn-hcp btn-back"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    @if(session('success'))
        <div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-4"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="acompanhamento-identificacao" aria-label="Ocorrência selecionada">
        <div class="acompanhamento-identificacao-icon"><i class="bi bi-file-earmark-check"></i></div>
        <div class="acompanhamento-identificacao-info"><span>Ocorrência selecionada</span><strong>{{ $registro->numero }}</strong></div>
        <button type="button" class="btn-hcp btn-hcp-outline acompanhamento-visualizar" data-bs-toggle="modal" data-bs-target="#modalOcorrencia"><i class="bi bi-eye"></i> Visualizar ocorrência</button>
    </section>

    <section class="acompanhamento-card finalizar-confirmacao-card">
        <div class="acompanhamento-card-header"><div class="acompanhamento-card-icon"><i class="bi bi-flag"></i></div><div><h2>Encerramento da ocorrência</h2><p>Esta ação concluirá o fluxo de validação para a ocorrência selecionada.</p></div></div>
        <div class="acompanhamento-card-body">
            <div class="finalizar-resumo"><i class="bi bi-info-circle"></i><p>Antes de finalizar, confira os detalhes da ocorrência e registre a justificativa do encerramento.</p></div>
            <div class="acompanhamento-actions"><a href="{{ route('listagemOcorrenciasQualidadeValidar') }}" class="btn-hcp btn-hcp-outline">Cancelar</a><button type="button" class="btn-hcp btn-hcp-success" data-bs-toggle="modal" data-bs-target="#modalFinalizar"><i class="bi bi-check2-circle"></i> Finalizar ocorrência</button></div>
        </div>
    </section>
</div>

<div class="modal fade acompanhamento-modal" id="modalOcorrencia" tabindex="-1" aria-labelledby="modalOcorrenciaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content">
        <div class="modal-header"><div><span class="acompanhamento-eyebrow">DETALHAMENTO</span><h5 class="modal-title" id="modalOcorrenciaLabel">Ocorrência {{ $registro->numero }}</h5></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body">
            <section class="modal-ocorrencia-section"><h6><i class="bi bi-person-vcard"></i> Dados da ocorrência</h6><div class="row">
                <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Nome do paciente</label><input class="form-control" value="{{ $registro->nome_paciente }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Registro / atendimento</label><input class="form-control" value="{{ $registro->registro }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data da ocorrência</label><input class="form-control" value="{{ $formatarData($registro->data_ocorrencia) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data do relato</label><input class="form-control" value="{{ $formatarData($registro->data_relato) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Setor notificante</label><input class="form-control" value="{{ $descricaoPorId($processo, $registro->processo_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Setor notificado</label><input class="form-control" value="{{ $descricaoPorId($origem, $registro->origem_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Tipo de notificação</label><input class="form-control" value="{{ $descricaoPorId($notificacao, $registro->notificacao_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data de nascimento</label><input class="form-control" value="{{ $formatarData($registro->data_nascimento) }}" readonly></div></div>
            </div></section>
            <section class="modal-ocorrencia-section"><h6><i class="bi bi-clipboard2-pulse"></i> Classificação</h6><div class="row">
                <div class="col-md-6"><div class="modal-ocorrencia-field"><label>Ocorrência relacionada</label><input class="form-control" value="{{ $descricaoPorId($ocorren, $registro->ocorrencia_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Descrição da ocorrência</label><input class="form-control" value="{{ $descricaoPorId($descricao_ocorrencia, $registro->descricao_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Classificação da ocorrência</label><input class="form-control" value="{{ $descricaoPorId($classificacao_ocorrencia, $registro->classificacao_ocorrencia_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Classificação do dano</label><input class="form-control" value="{{ $descricaoPorId($classificacao_dano, $registro->classificacao_dano_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Tipo de incidente</label><input class="form-control" value="{{ $descricaoPorId($tipo_incidentes, $registro->tipo_incidente_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Processo do incidente</label><input class="form-control" value="{{ $descricaoPorId($processo_tipo_incidentes, $registro->processo_tipo_incidente_id) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Problema do incidente</label><input class="form-control" value="{{ $descricaoPorId($problema_tipo_incidentes, $registro->problema_tipo_incidente_id) }}" readonly></div></div>
            </div></section>
            <section class="modal-ocorrencia-section"><h6><i class="bi bi-card-text"></i> Descrição e ação imediata</h6><div class="row"><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Descrição do evento</label><textarea class="form-control" readonly>{{ $registro->descricao_evento }}</textarea></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Ação corretiva imediata</label><textarea class="form-control" readonly>{{ $registro->acao_corretiva }}</textarea></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Data da ação corretiva</label><input class="form-control" value="{{ $formatarData($registro->data_acao_corretiva) }}" readonly></div></div><div class="col-md-6"><div class="modal-ocorrencia-field"><label>Responsável pela ação</label><input class="form-control" value="{{ $registro->responsavel_acao }}" readonly></div></div></div></section>
            <section class="modal-ocorrencia-section"><h6><i class="bi bi-paperclip"></i> Anexo</h6>@if($registro->anexo)<a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}" target="_blank" rel="noopener noreferrer" class="modal-ocorrencia-anexo"><i class="bi bi-file-earmark-arrow-down"></i>{{ $registro->anexo }}<i class="bi bi-box-arrow-up-right ms-auto"></i></a>@else<p class="text-muted small mb-0">Nenhum anexo disponível.</p>@endif</section>
        </div>
    </div></div>
</div>

<div class="modal fade acompanhamento-modal" id="modalFinalizar" tabindex="-1" aria-labelledby="modalFinalizarLabel" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <form action="{{ route('finalizar_ocorrencia', $registro->id) }}" method="POST">
            @csrf
            <div class="modal-header"><div><span class="acompanhamento-eyebrow">CONFIRMAÇÃO</span><h5 class="modal-title" id="modalFinalizarLabel">Finalizar ocorrência</h5></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <div class="modal-body"><p class="finalizar-modal-alert"><i class="bi bi-exclamation-triangle"></i> Esta ação encerrará a ocorrência <strong>{{ $registro->numero }}</strong>.</p><div class="acompanhamento-field mb-0"><label for="justificativa">Justificativa <span class="acompanhamento-required">*</span></label><textarea name="justificativa" id="justificativa" class="form-control" required>{{ old('justificativa') }}</textarea></div></div>
            <div class="modal-footer">
                <button type="button" class="btn-hcp btn-hcp-outline" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn-hcp btn-hcp-success"><i class="bi bi-check2-circle"></i> Confirmar finalização</button>
            </div>
        </form>
    </div></div>
</div>
@endsection
