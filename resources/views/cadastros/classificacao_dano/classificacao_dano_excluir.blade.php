@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/classificacao-dano-form.css') }}">
@endpush

@section('content')
<div class="hcp-container classificacao-dano-form-container classificacao-dano-delete-container">

    {{-- Cabeçalho --}}
    <div class="classificacao-dano-form-heading">
        <div class="classificacao-dano-form-heading-content">
            <div class="classificacao-dano-delete-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div>
                <span class="classificacao-dano-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Excluir Classificação do Dano</h1>

                <p>
                    Confira os dados antes de confirmar a exclusão.
                </p>
            </div>
        </div>
    </div>

    {{-- Card de confirmação --}}
    <div class="hcp-card classificacao-dano-form-card">

        <div class="hcp-card-header classificacao-dano-form-card-header">
            <div class="classificacao-dano-form-section-icon classificacao-dano-delete-section-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <h2>Dados da classificação</h2>
                <p>As informações abaixo não podem ser editadas nesta tela.</p>
            </div>
        </div>

        <div class="hcp-card-body">

            {{-- Aviso de exclusão --}}
            <div class="classificacao-dano-delete-warning" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>

                <div>
                    <strong>Confirmação necessária</strong>
                    <p>
                        Deseja realmente excluir esta classificação do dano?
                        Após a confirmação, o registro poderá não ser recuperável.
                    </p>
                </div>
            </div>

            <form
                action="{{ route('destroy_classificacao_dano', $classificacao_dano[0]->id) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $classificacao_dano[0]->descricao }}"
            >
                @csrf

                <div class="classificacao-dano-form-fields">

                    {{-- Descrição --}}
                    <div class="classificacao-dano-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control classificacao-dano-delete-readonly"
                            value="{{ $classificacao_dano[0]->descricao }}"
                            readonly
                        >
                    </div>

                    {{-- Texto --}}
                    <div class="classificacao-dano-form-field">
                        <label for="texto" class="hcp-form-label">
                            Texto
                        </label>

                        <textarea
                            id="texto"
                            name="texto"
                            class="hcp-form-control classificacao-dano-form-textarea classificacao-dano-delete-readonly"
                            rows="6"
                            readonly
                        >{{ $classificacao_dano[0]->texto }}</textarea>
                    </div>

                </div>

                {{-- Campos ocultos mantidos para compatibilidade --}}
                <input
                    type="hidden"
                    id="tela"
                    name="tela"
                    value="excluir_classificacao_dano"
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
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        id="Salvar"
                        name="Salvar"
                        class="hcp-btn classificacao-dano-delete-button"
                    >
                        <i class="bi bi-trash3"></i>
                        Confirmar exclusão
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="classificacao-dano-form-footer classificacao-dano-delete-footer">
        <i class="bi bi-shield-check"></i>
        Confira a descrição e o texto antes de confirmar a operação.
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
