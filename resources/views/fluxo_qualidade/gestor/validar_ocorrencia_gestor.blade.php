@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/validacao-ocorrencia.css') }}">
<link rel="stylesheet" href="{{ asset('css/validar-ocorrencia-gestor.css') }}?v={{ filemtime(public_path('css/validar-ocorrencia-gestor.css')) }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@php
    $registro = $ocorrencia[0];
    $unidadeEspecial = (int) $registro->unidade_id === 7;
    $formatarData = fn ($data) => $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '—';
    $descricaoPorId = fn ($itens, $id) => optional(collect($itens)->firstWhere('id', $id))->descricao ?? '—';
    $campo = fn ($valor) => filled($valor) ? $valor : '—';
@endphp

@section('content')
<div class="validacao-container vg-page">
    <header class="validacao-header">
        <div class="validacao-header-content">
            <span class="validacao-header-icon"><i class="bi bi-clipboard2-check"></i></span>
            <div>
                <span class="validacao-eyebrow">Ocorrências / Gestor</span>
                <h1 class="validacao-title">Validar acompanhamento mensal</h1>
                <p class="validacao-subtitle">Confira a notificação e registre a conclusão da ocorrência.</p>
            </div>
        </div>
        <a href="{{ route('listagemOcorrencias') }}" class="btn-hcp btn-hcp-outline"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    @if($errors->any())
    <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><strong>Não foi possível processar a solicitação.</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    </div>
    @endif

    <div class="vg-context"><i class="bi bi-hash"></i><div><span>Ocorrência em validação</span><strong>{{ $registro->numero }}</strong></div><span class="vg-context-tag"><i class="bi bi-calendar-check"></i> Acompanhamento mensal</span></div>

    <section class="validacao-card" aria-labelledby="vg-dados-title">
        <div class="validacao-card-header"><i class="bi bi-person-vcard"></i><h2 id="vg-dados-title">Dados da ocorrência</h2></div>
        <div class="validacao-card-body"><div class="row">
            <div class="col-md-6"><div class="validacao-field"><label>Nome do paciente</label><input class="form-control" value="{{ $campo($registro->nome_paciente) }}" readonly></div></div>
            <div class="col-md-6"><div class="validacao-field"><label>{{ $unidadeEspecial ? 'Atendimento do paciente' : 'Registro' }}</label><input class="form-control" value="{{ $campo($registro->registro) }}" readonly></div></div>
            @if($unidadeEspecial)
                <div class="col-md-6"><div class="validacao-field"><label>Idade</label><input class="form-control" value="{{ $campo($registro->idade) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Data de internação</label><input class="form-control" value="{{ $formatarData($registro->data_internacao) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Data do evento</label><input class="form-control" value="{{ $formatarData($registro->data_relato) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Data da notificação</label><input class="form-control" value="{{ $formatarData($registro->data_ocorrencia) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Turno</label><input class="form-control" value="{{ $campo($registro->turno) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Setor</label><input class="form-control" value="{{ $descricaoPorId($processo, $registro->processo_id) }}" readonly></div></div>
            @else
                <div class="col-md-6"><div class="validacao-field"><label>Data da ocorrência</label><input class="form-control" value="{{ $formatarData($registro->data_ocorrencia) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Data do relato</label><input class="form-control" value="{{ $formatarData($registro->data_relato) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Setor notificante</label><input class="form-control" value="{{ $descricaoPorId($processo, $registro->processo_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Setor notificado</label><input class="form-control" value="{{ $descricaoPorId($origem, $registro->origem_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Tipo de notificação</label><input class="form-control" value="{{ $descricaoPorId($notificacao, $registro->notificacao_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Data de nascimento</label><input class="form-control" value="{{ $formatarData($registro->data_nascimento) }}" readonly></div></div>
            @endif
        </div></div>
    </section>

    <section class="validacao-card" aria-labelledby="vg-classificacao-title">
        <div class="validacao-card-header"><i class="bi bi-tags"></i><h2 id="vg-classificacao-title">Classificação do evento</h2></div>
        <div class="validacao-card-body"><div class="row">
            <div class="col-md-6"><div class="validacao-field"><label>{{ $unidadeEspecial ? 'Tipo do evento' : 'Ocorrência relacionada à' }}</label><input class="form-control" value="{{ $descricaoPorId($ocorren, $registro->ocorrencia_id) }}" readonly></div></div>
            <div class="col-md-6"><div class="validacao-field"><label>{{ $unidadeEspecial ? 'Classificação do tipo do evento' : 'Descrição da ocorrência' }}</label><input class="form-control" value="{{ $descricaoPorId($descricao_ocorrencia, $registro->descricao_id) }}" readonly></div></div>
            @if($unidadeEspecial && $registro->tipo_classificacao_descricao)
            <div class="col-md-6"><div class="validacao-field"><label>Detalhe da classificação</label><input class="form-control" value="{{ $registro->tipo_classificacao_descricao }}" readonly></div></div>
            @endif
            <div class="col-md-6"><div class="validacao-field"><label>Classificação da ocorrência</label><input class="form-control" value="{{ $descricaoPorId($classificacao_ocorrencia, $registro->classificacao_ocorrencia_id) }}" readonly></div></div>
            <div class="col-md-6"><div class="validacao-field"><label>Classificação do dano</label><input class="form-control" value="{{ $descricaoPorId($classificacao_dano, $registro->classificacao_dano_id) }}" readonly></div></div>
            @unless($unidadeEspecial)
                <div class="col-md-6"><div class="validacao-field"><label>Tipo de incidente</label><input class="form-control" value="{{ $descricaoPorId($tipo_incidentes, $registro->tipo_incidente_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Processo do incidente</label><input class="form-control" value="{{ $descricaoPorId($processo_tipo_incidentes, $registro->processo_tipo_incidente_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Problema do incidente</label><input class="form-control" value="{{ $descricaoPorId($problema_tipo_incidentes, $registro->problema_tipo_incidente_id) }}" readonly></div></div>
            @endunless
        </div></div>
    </section>

    <section class="validacao-card" aria-labelledby="vg-relato-title">
        <div class="validacao-card-header"><i class="bi bi-file-earmark-text"></i><h2 id="vg-relato-title">Relato e ação imediata</h2></div>
        <div class="validacao-card-body"><div class="row">
            <div class="col-md-6"><div class="validacao-field"><label>Descrição do evento</label><textarea class="form-control" readonly>{{ $campo($registro->descricao_evento) }}</textarea></div></div>
            <div class="col-md-6"><div class="validacao-field"><label>Ação corretiva imediata</label><textarea class="form-control" readonly>{{ $campo($registro->acao_corretiva) }}</textarea></div></div>
            @unless($unidadeEspecial)
                <div class="col-md-6"><div class="validacao-field"><label>Data da ação corretiva</label><input class="form-control" value="{{ $formatarData($registro->data_acao_corretiva) }}" readonly></div></div>
                <div class="col-md-6"><div class="validacao-field"><label>Responsável pela ação</label><input class="form-control" value="{{ $campo($registro->responsavel_acao) }}" readonly></div></div>
            @endunless
            <div class="col-12"><div class="validacao-field"><label>Anexo da notificação</label>
                <div class="validacao-anexo"><i class="bi bi-paperclip"></i>
                    @if($registro->anexo)
                    <a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}" target="_blank" rel="noopener">{{ $registro->anexo }}</a>
                    @else
                    <span>Nenhum anexo enviado</span>
                    @endif
                </div>
            </div></div>
        </div></div>
    </section>

    <section class="validacao-card vg-finalizacao" aria-labelledby="vg-finalizacao-title">
        <div class="validacao-card-header"><i class="bi bi-check2-circle"></i><h2 id="vg-finalizacao-title">Finalização</h2></div>
        <div class="validacao-card-body">
            <p>Após revisar os dados, registre a justificativa e anexe a evidência da conclusão.</p>
            <button type="button" class="btn-hcp vg-finalizar-button" data-bs-toggle="modal" data-bs-target="#finalizarOcorrencia"><i class="bi bi-check2-circle"></i> Finalizar ocorrência</button>
        </div>
    </section>
</div>

<div class="modal fade vg-modal" id="finalizarOcorrencia" tabindex="-1" aria-labelledby="finalizarOcorrenciaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header"><div class="vg-modal-heading"><span><i class="bi bi-check2-circle"></i></span><div><small>ACOMPANHAMENTO MENSAL</small><h2 class="modal-title" id="finalizarOcorrenciaTitulo">Finalizar ocorrência {{ $registro->numero }}</h2><p>Registre o motivo da conclusão e a evidência, se disponível.</p></div></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <form action="{{ route('storeValidacaoGestor', $registro->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="validacao-field"><label for="justificativa">Justificativa</label><textarea class="form-control" name="justificativa" id="justificativa" rows="4" required>{{ old('justificativa') }}</textarea></div>
                    <div class="validacao-field"><label for="evidencias">Evidência em PDF</label><input type="file" name="evidencias" id="evidencias" class="form-control" accept=".pdf,application/pdf"><small>Selecione um arquivo PDF, caso haja uma evidência para anexar.</small></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-hcp btn-hcp-outline" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn-hcp"><i class="bi bi-check2-circle"></i> Confirmar finalização</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
