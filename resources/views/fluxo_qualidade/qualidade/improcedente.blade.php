@extends('layouts.app3')

@php
    $registro = $ocorrencia[0];
    $unidadeEspecial = $unidade[0]->id == 7;
    $formatarData = fn ($data) => $data ? \Illuminate\Support\Carbon::parse($data)->format('d/m/Y') : '';
    $descricaoPorId = fn ($itens, $id) => optional(collect($itens)->firstWhere('id', $id))->descricao ?? 'Não informado';
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/acompanhamento-mensal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/analise-evento.css') }}">
@endpush

@section('content')
<div class="hcp-container acompanhamento-container improcedente-container">
    <header class="acompanhamento-header">
        <div class="acompanhamento-header-content">
            <div class="acompanhamento-header-icon"><i class="bi bi-shield-x"></i></div>
            <div>
                <span class="acompanhamento-eyebrow">GESTÃO DE OCORRÊNCIAS</span>
                <h1 class="acompanhamento-title">Classificar como improcedente</h1>
                <p class="acompanhamento-subtitle">Revise os dados da ocorrência e registre a justificativa para concluir a classificação.</p>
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
        <div class="acompanhamento-identificacao-icon"><i class="bi bi-file-earmark-text"></i></div>
        <div class="acompanhamento-identificacao-info"><span>Ocorrência selecionada</span><strong>{{ $registro->numero }}</strong></div>
        <span class="improcedente-status"><i class="bi bi-exclamation-triangle"></i> Em classificação</span>
    </section>

    <form action="{{ route('storeImprocedente', $registro->id) }}" method="POST" enctype="multipart/form-data" id="formImprocedente">
        @csrf
        <input type="hidden" name="ocorrencia_id" value="{{ $registro->id }}">

        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header"><div class="acompanhamento-card-icon"><i class="bi bi-person-vcard"></i></div><div><h2>Dados da ocorrência</h2><p>Informações registradas no momento da notificação.</p></div></div>
            <div class="acompanhamento-card-body"><div class="row">
                <div class="col-md-6"><div class="acompanhamento-field"><label>Nome do paciente</label><input disabled class="form-control form-control-sm" value="{{ $registro->nome_paciente }}" readonly></div></div>
                <div class="col-md-6"><div class="acompanhamento-field"><label>Registro / atendimento</label><input class="form-control form-control-sm" disabled value="{{ $registro->registro }}" readonly></div></div>
                @if($unidadeEspecial)
                    <div class="col-md-6"><div class="acompanhamento-field"><label>Idade</label><input class="form-control form-control-sm" disabled value="{{ $registro->idade }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Data de internação</label><input class="form-control form-control-sm" disabled value="{{ $formatarData($registro->data_internacao) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Data do evento</label><input class="form-control form-control-sm" disabled value="{{ $formatarData($registro->data_relato) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Data da notificação</label><input class="form-control form-control-sm" disabled value="{{ $formatarData($registro->data_ocorrencia) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Turno</label><input class="form-control form-control-sm" disabled value="{{ $registro->turno }}" readonly></div></div>
                @else
                    <div class="col-md-6"><div class="acompanhamento-field"><label>Data da ocorrência</label><input class="form-control form-control-sm" disabled value="{{ $formatarData($registro->data_ocorrencia) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Data do relato</label><input class="form-control form-control-sm" disabled value="{{ $formatarData($registro->data_relato) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Setor notificado</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($origem, $registro->origem_id) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Tipo de notificação</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($notificacao, $registro->notificacao_id) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Data de nascimento</label><input class="form-control form-control-sm" disabled value="{{ $formatarData($registro->data_nascimento) }}" readonly></div></div>
                @endif
                <div class="col-md-6"><div class="acompanhamento-field"><label>Setor notificante</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($processo, $registro->processo_id) }}" readonly></div></div>
            </div></div>
        </section>

        <section class="acompanhamento-card">
            <div class="acompanhamento-card-header"><div class="acompanhamento-card-icon"><i class="bi bi-clipboard2-pulse"></i></div><div><h2>Classificação e relato</h2><p>Confira como a ocorrência foi identificada e classificada.</p></div></div>
            <div class="acompanhamento-card-body"><div class="row">
                <div class="col-md-6"><div class="acompanhamento-field"><label>Ocorrência relacionada</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($ocorren, $registro->ocorrencia_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="acompanhamento-field"><label>Descrição da ocorrência</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($descricao_ocorrencia, $registro->descricao_id) }}" readonly></div></div>
                
                <div class="col-md-6"><div class="acompanhamento-field"><label>Classificação da ocorrência</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($classificacao_ocorrencia, $registro->classificacao_ocorrencia_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="acompanhamento-field"><label>Classificação do dano</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($classificacao_dano, $registro->classificacao_dano_id) }}" readonly></div></div>
                <div class="col-md-6"><div class="acompanhamento-field"><label>Descrição do evento</label><textarea class="form-control form-control-sm" disabled readonly>{{ $registro->descricao_evento }}</textarea></div></div>
                <div class="col-md-6"><div class="acompanhamento-field"><label>Ação corretiva imediata</label><textarea class="form-control form-control-sm" disabled readonly>{{ $registro->acao_corretiva }}</textarea></div></div>
                
                @if($unidadeEspecial && $registro->tipo_classificacao_descricao)<div class="col-md-6"><div class="acompanhamento-field"><label>Classificação do tipo de evento</label><input class="form-control form-control-sm" disabled value="{{ $registro->tipo_classificacao_descricao }}" readonly></div></div>@endif
                @if(!$unidadeEspecial)
                    <div class="col-md-6"><div class="acompanhamento-field"><label>Tipo de incidente</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($tipo_incidentes, $registro->tipo_incidente_id) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Processo do incidente</label><input class="form-control form-control-sm" disabled" value="{{ $descricaoPorId($processo_tipo_incidentes, $registro->processo_tipo_incidente_id) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Problema do incidente</label><input class="form-control form-control-sm" disabled value="{{ $descricaoPorId($problema_tipo_incidentes, $registro->problema_tipo_incidente_id) }}" readonly></div></div>
                @endif
                @if(!$unidadeEspecial)<div class="col-md-6"><div class="acompanhamento-field"><label>Data da ação corretiva</label><input class="form-control form-control-sm" disabled value="{{ $formatarData($registro->data_acao_corretiva) }}" readonly></div></div><div class="col-md-6"><div class="acompanhamento-field"><label>Responsável pela ação</label><input class="form-control form-control-sm" disabled value="{{ $registro->responsavel_acao }}" readonly></div></div>@endif
            </div></div>
        </section>

        @if($registro->anexo)
            <section class="acompanhamento-card"><div class="acompanhamento-card-header"><div class="acompanhamento-card-icon"><i class="bi bi-paperclip"></i></div><div><h2>Anexo da ocorrência</h2><p>Arquivo vinculado à notificação.</p></div></div><div class="acompanhamento-card-body"><a href="{{ asset('storage/ocorrencias/anexos/' . $registro->anexo) }}" target="_blank" rel="noopener noreferrer" class="modal-ocorrencia-anexo"><i class="bi bi-file-earmark-arrow-down"></i>{{ $registro->anexo }}<i class="bi bi-box-arrow-up-right ms-auto"></i></a></div></section>
        @endif

        <section class="acompanhamento-card improcedente-decisao">
            <div class="acompanhamento-card-header"><div class="acompanhamento-card-icon"><i class="bi bi-pencil-square"></i></div><div><h2>Justificativa da improcedência</h2><p>Explique de forma objetiva o motivo desta classificação.</p></div></div>
            <div class="acompanhamento-card-body"><div class="acompanhamento-field"><label for="justificativa">Justificativa <span class="acompanhamento-required">*</span></label><textarea name="justificativa" id="justificativa" class="form-control acompanhamento-mensagem" required>{{ old('justificativa') }}</textarea>@error('justificativa')<small class="text-danger">{{ $message }}</small>@enderror</div></div>
        </section>

        <div class="acompanhamento-actions"><a href="{{ route('validar_ocorrencia', $registro->id) }}" class="btn-hcp btn-hcp-outline">Revisar</a><button type="submit" class="btn-hcp btn-hcp-success"><i class="bi bi-check-circle"></i> Confirmar improcedência</button></div>
    </form>
</div>
@endsection
