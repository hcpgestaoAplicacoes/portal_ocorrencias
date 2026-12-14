@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notificacao-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir notificação?'])

@section('content')
<div class="hcp-container notificacao-form-container">

    {{-- Cabeçalho --}}
    <header class="notificacao-form-heading">
        <div class="notificacao-form-heading-content">
            <div class="notificacao-form-icon notificacao-delete-icon">
                <i class="bi bi-bell"></i>
            </div>

            <div>
                <span class="notificacao-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Excluir Notificação</h1>

                <p>
                    Revise os dados antes de confirmar a exclusão do registro.
                </p>
            </div>
        </div>
    </header>

    {{-- Card de exclusão --}}
    <section class="hcp-card notificacao-form-card">

        <div class="notificacao-form-card-header">
            <div class="notificacao-form-section-icon notificacao-delete-header-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div>
                <h2>Dados da notificação</h2>
                <p>O registro abaixo será excluído após a confirmação.</p>
            </div>
        </div>

        <div class="hcp-card-body notificacao-form-card-body">
            <form
                action="{{ route('destroy_notificacao', $notificacao[0]->id) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $notificacao[0]->descricao }}"
            >
                @csrf

                <div class="notificacao-form-fields">
                    <div class="notificacao-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control notificacao-delete-readonly"
                            value="{{ $notificacao[0]->descricao }}"
                            readonly
                        >
                    </div>

                    {{-- Aviso de confirmação --}}
                    <div class="notificacao-delete-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>

                        <div>
                            <strong>Confirma a exclusão desta notificação?</strong>
                            <p>
                                Essa ação poderá ser irreversível. Verifique se
                                selecionou o registro correto antes de continuar.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Rodapé --}}
                <div class="notificacao-form-footer">
                    <p>
                        <i class="bi bi-shield-exclamation"></i>
                        Confirme somente se deseja excluir este registro.
                    </p>

                    <div class="notificacao-form-actions">
                        <a
                            href="{{ route('tela_notificacao_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button
                            type="submit"
                            class="hcp-btn notificacao-delete-button"
                        >
                            <i class="bi bi-trash3"></i>
                            Confirmar exclusão
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

</div>
@endsection

<style>
	#main-content {
		padding-top: 0px;
		padding-bottom: 0px;
	}
</style>
