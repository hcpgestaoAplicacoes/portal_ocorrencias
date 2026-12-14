@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/classificacao-dano-form.css') }}">
@endpush

@section('content')
<div class="hcp-container classificacao-dano-form-container">

    {{-- Cabeçalho --}}
    <div class="classificacao-dano-form-heading">
        <div class="classificacao-dano-form-heading-content">
            <div class="classificacao-dano-form-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <span class="classificacao-dano-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Alterar Classificação do Dano</h1>

                <p>
                    Atualize a descrição e os detalhes da classificação selecionada.
                </p>
            </div>
        </div>
    </div>

    {{-- Formulário de edição --}}
    <div class="hcp-card classificacao-dano-form-card">

        <div class="hcp-card-header classificacao-dano-form-card-header">
            <div class="classificacao-dano-form-section-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>

            <div>
                <h2>Editar dados da classificação</h2>
                <p>
                    Confira as informações antes de salvar as alterações.
                </p>
            </div>
        </div>

        <div class="hcp-card-body">
            <form
                action="{{ route('update_classificacao_dano', $classificacao_dano[0]->id) }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="classificacao-dano-form-fields">

                    {{-- Descrição --}}
                    <div class="classificacao-dano-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="classificacao-dano-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao', $classificacao_dano[0]->descricao) }}"
                            placeholder="Informe a descrição da classificação"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="classificacao-dano-form-help">
                            Informe o nome que identifica esta classificação.
                        </small>
                    </div>

                    {{-- Texto --}}
                    <div class="classificacao-dano-form-field">
                        <label for="texto" class="hcp-form-label">
                            Texto
                            <span class="classificacao-dano-required">*</span>
                        </label>

                        <textarea
                            id="texto"
                            name="texto"
                            class="hcp-form-control classificacao-dano-form-textarea @error('texto') is-invalid @enderror"
                            rows="6"
                            placeholder="Descreva os detalhes desta classificação"
                            required
                        >{{ old('texto', $classificacao_dano[0]->texto) }}</textarea>

                        @error('texto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="classificacao-dano-form-help">
                            Revise ou atualize as informações relacionadas à classificação do dano.
                        </small>
                    </div>

                </div>

                {{-- Campos ocultos mantidos para compatibilidade --}}
                <input
                    type="hidden"
                    id="tela"
                    name="tela"
                    value="alterar_classificacao_dano"
                >

                <input
                    type="hidden"
                    id="user_id"
                    name="user_id"
                    value="{{ Auth::id() }}"
                >

                <input
                    type="hidden"
                    id="idTabela"
                    name="idTabela"
                    value=""
                >

                {{-- Ações --}}
                <div class="classificacao-dano-form-actions">
                    <a
                        href="{{ route('tela_classificacao_dano_cadastro') }}"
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
                        Salvar alterações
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
@include('cadastros.classificacao_dano.alertas')
@endsection

<style>
	#main-content {
		padding-top: 0px;
		padding-bottom: 0px;
	}
</style>
