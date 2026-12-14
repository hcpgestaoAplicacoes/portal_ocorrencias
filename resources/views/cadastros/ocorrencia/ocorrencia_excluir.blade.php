@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir ocorrência?'])

@section('content')
<div class="hcp-container ocorrencia-form-container">

    {{-- Cabeçalho --}}
    <header class="ocorrencia-form-heading">
        <div class="ocorrencia-form-heading-content">
            <div class="ocorrencia-form-icon ocorrencia-delete-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div>
                <span class="ocorrencia-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Excluir Ocorrência</h1>

                <p>
                    Revise os dados antes de confirmar a exclusão da ocorrência.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário de exclusão --}}
    <section class="hcp-card ocorrencia-form-card">

        <div class="ocorrencia-form-card-header">
            <div class="ocorrencia-form-section-icon ocorrencia-delete-header-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div>
                <h2>Dados da ocorrência</h2>
                <p>Confira a ocorrência que será excluída.</p>
            </div>
        </div>

        <div class="hcp-card-body ocorrencia-form-card-body">
            <form
                action="{{ route('destroy_ocorrencia', $ocorrencia[0]->id) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $ocorrencia[0]->descricao }}"
            >
                @csrf

                <div class="ocorrencia-form-fields">
                    <div class="ocorrencia-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control ocorrencia-delete-readonly"
                            value="{{ $ocorrencia[0]->descricao }}"
                            readonly
                        >
                    </div>

                    {{-- Aviso de exclusão --}}
                    <div class="ocorrencia-delete-warning" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>

                        <div>
                            <strong>Deseja realmente excluir esta ocorrência?</strong>
                            <p>
                                Esta ação poderá afetar os registros que utilizam
                                esta ocorrência e não poderá ser desfeita por esta tela.
                                Confirme somente se tiver certeza.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Rodapé --}}
                <div class="ocorrencia-form-footer">
                    <p>
                        <i class="bi bi-shield-exclamation"></i>
                        A exclusão exige confirmação.
                    </p>

                    <div class="ocorrencia-form-actions">
                        <a
                            href="{{ route('tela_ocorrencia_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button
                            type="submit"
                            class="hcp-btn ocorrencia-delete-button"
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
        padding-top: 0;
        padding-bottom: 0;
    }
</style>
