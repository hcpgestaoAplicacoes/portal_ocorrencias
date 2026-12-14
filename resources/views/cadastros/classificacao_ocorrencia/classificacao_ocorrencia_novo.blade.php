@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/classificacao-ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas')

@section('content')
<div class="hcp-container classificacao-ocorrencia-form-container">

    {{-- Cabeçalho --}}
    <div class="classificacao-ocorrencia-form-heading">
        <div class="classificacao-ocorrencia-form-heading-content">
            <div class="classificacao-ocorrencia-form-icon">
                <i class="bi bi-clipboard2-plus"></i>
            </div>

            <div>
                <span class="classificacao-ocorrencia-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Nova Classificação da Ocorrência</h1>

                <p>
                    Cadastre uma classificação e informe os detalhes necessários.
                </p>
            </div>
        </div>
    </div>

    {{-- Formulário --}}
    <div class="hcp-card classificacao-ocorrencia-form-card">

        <div class="hcp-card-header classificacao-ocorrencia-form-card-header">
            <div class="classificacao-ocorrencia-form-section-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <h2>Dados da classificação</h2>
                <p>
                    Preencha os campos abaixo para realizar o cadastro.
                </p>
            </div>
        </div>

        <div class="hcp-card-body">
            <form
                action="{{ route('store_classificacao_ocorrencia') }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="classificacao-ocorrencia-form-fields">

                    {{-- Descrição --}}
                    <div class="classificacao-ocorrencia-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="classificacao-ocorrencia-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao') }}"
                            placeholder="Informe a descrição da classificação"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="classificacao-ocorrencia-form-help">
                            Informe um nome claro para identificar a classificação.
                        </small>
                    </div>

                    {{-- Texto --}}
                    <div class="classificacao-ocorrencia-form-field">
                        <label for="texto" class="hcp-form-label">
                            Texto
                            <span class="classificacao-ocorrencia-required">*</span>
                        </label>

                        <textarea
                            id="texto"
                            name="texto"
                            class="hcp-form-control classificacao-ocorrencia-form-textarea @error('texto') is-invalid @enderror"
                            rows="6"
                            placeholder="Descreva os detalhes desta classificação"
                            required
                        >{{ old('texto') }}</textarea>

                        @error('texto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="classificacao-ocorrencia-form-help">
                            Descreva as informações relacionadas à classificação da ocorrência.
                        </small>
                    </div>

                    <div class="classificacao-ocorrencia-form-field">
                        <label for="status" class="hcp-form-label">Status <span class="classificacao-ocorrencia-required">*</span></label>
                        <select id="status" name="status" class="hcp-form-control @error('status') is-invalid @enderror" required>
                            <option value="1" @selected(old('status', '1') == '1')>Ativo</option>
                            <option value="0" @selected(old('status') == '0')>Inativo</option>
                        </select>
                        <small class="classificacao-ocorrencia-form-help">Somente classificações ativas aparecem nos formulários de notificação.</small>
                    </div>

                </div>

                {{-- Campos ocultos mantidos para compatibilidade --}}

                {{-- Ações --}}
                <div class="classificacao-ocorrencia-form-actions">
                    <a
                        href="{{ route('tela_classificacao_ocorrencia_cadastro') }}"
                        id="Voltar"
                        class="hcp-btn hcp-btn-outline"
                    >
                        <i class="bi bi-arrow-left"></i>
                        Voltar
                    </a>

                    <button
                        type="submit"
                        id="Salvar"
                        name="Salvar"
                        class="hcp-btn hcp-btn-primary"
                    >
                        <i class="bi bi-check2-circle"></i>
                        Salvar classificação
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="classificacao-dano-form-footer">
        <i class="bi bi-info-circle"></i>
        Os campos marcados com <span>*</span> são obrigatórios.
    </div>

</div>
@endsection

<style>
	#main-content {
		padding-top: 0px;
		padding-bottom: 0px;
	}
</style>
