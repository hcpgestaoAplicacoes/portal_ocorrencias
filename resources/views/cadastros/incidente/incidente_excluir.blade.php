@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tipo-incidente-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir tipo de incidente?'])

@section('content')
<div class="hcp-container tipo-incidente-form-container">

    {{-- Cabeçalho --}}
    <header class="tipo-incidente-form-heading">
        <div class="tipo-incidente-form-heading-content">
            <div class="tipo-incidente-form-heading-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div class="tipo-incidente-form-heading-text">
                <span class="tipo-incidente-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Excluir Tipo de Incidente</h1>

                <p>
                    Confira os dados antes de confirmar a exclusão do registro.
                </p>
            </div>
        </div>
    </header>

    {{-- Card de exclusão --}}
    <section class="hcp-card tipo-incidente-form-card tipo-incidente-delete-card">

        <div class="tipo-incidente-form-card-header tipo-incidente-delete-card-header">
            <div class="tipo-incidente-form-card-header-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div>
                <h2>Confirmar exclusão</h2>
                <p>Confira o registro selecionado para exclusão.</p>
            </div>
        </div>

        <div class="hcp-card-body tipo-incidente-form-card-body">

            <form
                action="{{ route('destroy_tipo_incidente', $incidentes[0]->id) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $incidentes[0]->descricao }}"
            >
                @csrf

                {{-- Aviso de exclusão --}}
                <div class="tipo-incidente-delete-warning" role="alert">
                    <div class="tipo-incidente-delete-warning-icon">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>

                    <div>
                        <strong>Atenção: esta ação exige confirmação.</strong>
                        <p>
                            Deseja realmente excluir este Tipo de Incidente?
                            Verifique a descrição abaixo antes de continuar.
                        </p>
                    </div>
                </div>

                {{-- Dados do registro --}}
                <div class="tipo-incidente-form-fields">
                    <div class="tipo-incidente-form-group">
                        <label
                            for="descricao"
                            class="hcp-form-label tipo-incidente-form-label"
                        >
                            Descrição
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            class="form-control hcp-form-control tipo-incidente-delete-readonly"
                            value="{{ $incidentes[0]->descricao }}"
                            readonly
                        >

                        <small class="tipo-incidente-form-help">
                            Este campo é somente para consulta e não pode ser alterado nesta tela.
                        </small>
                    </div>
                </div>

                {{-- Ações --}}
                <div class="tipo-incidente-form-footer">
                    <div class="tipo-incidente-form-legend">
                        <i class="bi bi-info-circle"></i>
                        Confirme os dados antes de excluir.
                    </div>

                    <div class="tipo-incidente-form-actions">
                        <a
                            href="{{ route('tela_tipo_incidente_cadastro') }}"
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
