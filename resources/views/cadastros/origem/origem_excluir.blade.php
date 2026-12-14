@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/origem-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir setor?'])

@section('content')
<div class="hcp-container origem-form-container origem-delete-container">

    {{-- Cabeçalho --}}
    <header class="origem-form-heading">
        <div class="origem-form-heading-content">
            <div class="origem-form-icon origem-delete-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div class="origem-form-heading-text">
                <span class="origem-form-eyebrow">
                    GESTÃO DE SETORES
                </span>

                <h1>Excluir Setor</h1>

                <p>
                    Confira os dados antes de confirmar a exclusão do cadastro.
                </p>
            </div>
        </div>
    </header>

    {{-- Dados do setor --}}
    <section class="hcp-card origem-form-card origem-delete-card">

        <div class="origem-form-card-header">
            <div class="origem-form-section-icon origem-delete-section-icon">
                <i class="bi bi-card-list"></i>
            </div>

            <div>
                <h2>Dados do setor</h2>
                <p>Confira o cadastro que será excluído.</p>
            </div>
        </div>

        <div class="hcp-card-body origem-form-card-body">
            <form
                action="{{ route('destroy_origem', $origem[0]->id) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $origem[0]->descricao }}"
            >
                @csrf

                <div class="origem-form-fields">
                    <div class="origem-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control"
                            value="{{ $origem[0]->descricao }}"
                            readonly
                        >

                        <small class="origem-form-help">
                            Esta informação será utilizada apenas para conferência.
                        </small>
                    </div>
                </div>

                {{-- Aviso de exclusão --}}
                <div class="origem-delete-warning" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <div>
                        <strong>Confirmação de exclusão</strong>
                        <p>
                            Deseja realmente excluir este setor?
                            Essa operação pode não ser reversível.
                        </p>
                    </div>
                </div>

                {{-- Rodapé --}}
                <footer class="origem-form-footer">
                    <p class="origem-delete-note">
                        <i class="bi bi-info-circle"></i>
                        Confira os dados antes de continuar.
                    </p>

                    <div class="origem-form-actions">
                        <a
                            href="{{ route('tela_origem_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button
                            type="submit"
                            id="Salvar"
                            name="Salvar"
                            class="hcp-btn hcp-btn-danger"
                        >
                            <i class="bi bi-trash3"></i>
                            Excluir setor
                        </button>
                    </div>
                </footer>
            </form>
        </div>
    </section>
</div>

<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>
@endsection
