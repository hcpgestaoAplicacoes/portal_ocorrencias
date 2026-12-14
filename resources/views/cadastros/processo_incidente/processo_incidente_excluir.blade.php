@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/processo-tipo-incidente-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir processo por tipo de incidente?'])

@section('content')
<div class="hcp-container processo-tipo-incidente-form-container">

    {{-- Cabeçalho --}}
    <header class="processo-tipo-incidente-form-heading">
        <div class="processo-tipo-incidente-form-heading-content">
            <div class="processo-tipo-incidente-form-heading-icon">
                <i class="bi bi-diagram-3"></i>
            </div>

            <div class="processo-tipo-incidente-form-heading-text">
                <span class="processo-tipo-incidente-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Excluir Processo por Tipo de Incidente</h1>

                <p>
                    Confira os dados antes de confirmar a exclusão do processo.
                </p>
            </div>
        </div>
    </header>

    {{-- Card de exclusão --}}
    <section class="hcp-card processo-tipo-incidente-form-card processo-tipo-incidente-delete-card">

        <div class="processo-tipo-incidente-form-card-header processo-tipo-incidente-delete-card-header">
            <div class="processo-tipo-incidente-form-card-header-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div>
                <h2>Confirmar exclusão</h2>
                <p>Confira o registro selecionado antes de prosseguir.</p>
            </div>
        </div>

        <div class="hcp-card-body processo-tipo-incidente-form-card-body">

            <form
                action="{{ route('destroy_processo_tipo_incidente', $processo_incidentes[0]->id) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $processo_incidentes[0]->descricao }}"
            >
                @csrf

                {{-- Aviso de exclusão --}}
                <div class="processo-tipo-incidente-delete-warning" role="alert">
                    <div class="processo-tipo-incidente-delete-warning-icon">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>

                    <div>
                        <strong>Atenção: exclusão de registro</strong>
                        <p>
                            Deseja realmente excluir este Processo por Tipo de Incidente?
                            Confira a descrição abaixo antes de confirmar.
                        </p>
                    </div>
                </div>

                {{-- Dados do registro --}}
                <div class="processo-tipo-incidente-form-fields">
                    <div class="processo-tipo-incidente-form-group">
                        <label
                            for="descricao"
                            class="hcp-form-label processo-tipo-incidente-form-label"
                        >
                            Descrição
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            class="form-control hcp-form-control processo-tipo-incidente-delete-readonly"
                            value="{{ $processo_incidentes[0]->descricao }}"
                            readonly
                        >

                        <small class="processo-tipo-incidente-form-help">
                            Campo somente para consulta. Não é possível alterar os dados nesta tela.
                        </small>
                    </div>
                </div>

                {{-- Ações --}}
                <div class="processo-tipo-incidente-form-footer">
                    <div class="processo-tipo-incidente-form-legend">
                        <i class="bi bi-info-circle"></i>
                        Confira o registro antes de excluir.
                    </div>

                    <div class="processo-tipo-incidente-form-actions">
                        <a
                            href="{{ route('tela_processo_tipo_incidente_cadastro') }}"
                            id="Voltar"
                            name="Voltar"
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
                            Excluir registro
                        </button>
                    </div>
                </div>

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
