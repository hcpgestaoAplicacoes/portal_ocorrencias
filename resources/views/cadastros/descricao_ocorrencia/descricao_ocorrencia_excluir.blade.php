@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/descricao-ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir descrição?'])

@section('content')
<div class="hcp-container descricao-ocorrencia-form-container descricao-ocorrencia-delete-container">

    <header class="descricao-ocorrencia-form-heading">
        <div class="descricao-ocorrencia-form-heading-content">
            <div class="descricao-ocorrencia-form-icon descricao-ocorrencia-delete-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div class="descricao-ocorrencia-form-heading-text">
                <span class="descricao-ocorrencia-form-eyebrow">CADASTROS OPERACIONAIS</span>
                <h1>Excluir Descrição da Ocorrência</h1>
                <p>Confira os dados antes de confirmar a exclusão do cadastro.</p>
            </div>
        </div>
    </header>

    <section class="hcp-card descricao-ocorrencia-form-card descricao-ocorrencia-delete-card">
        <div class="descricao-ocorrencia-form-card-header">
            <div class="descricao-ocorrencia-form-section-icon descricao-ocorrencia-delete-section-icon">
                <i class="bi bi-card-text"></i>
            </div>

            <div>
                <h2>Dados da descrição</h2>
                <p>As informações abaixo estão disponíveis somente para consulta.</p>
            </div>
        </div>

        <div class="hcp-card-body descricao-ocorrencia-form-card-body">
            <form
                action="{{ route('destroy_desc_ocorrencia', [$ocorrencia[0]->id, $descricao_ocorrencia[0]->id]) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $descricao_ocorrencia[0]->descricao }}"
            >
                @csrf

                <div class="descricao-ocorrencia-form-fields">
                    <div class="descricao-ocorrencia-form-field">
                        <label for="descricao" class="hcp-form-label">Descrição</label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control"
                            value="{{ $descricao_ocorrencia[0]->descricao }}"
                            readonly
                        >
                    </div>

                    <div class="descricao-ocorrencia-form-field">
                        <label for="ocorrencia_id_visualizacao" class="hcp-form-label">
                            Ocorrência
                        </label>

                        <input
                            type="text"
                            id="ocorrencia_id_visualizacao"
                            class="hcp-form-control"
                            value="{{ $ocorrencia[0]->descricao }}"
                            readonly
                        >

                        {{-- Mantém o ID disponível para o backend. --}}
                        <input
                            type="hidden"
                            name="ocorrencia_id"
                            value="{{ $descricao_ocorrencia[0]->ocorrencia_id }}"
                        >
                    </div>
                </div>

                <div class="descricao-ocorrencia-delete-warning" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <div>
                        <strong>Confirmação de exclusão</strong>
                        <p>
                            Deseja realmente excluir esta descrição da ocorrência?
                            Essa operação pode não ser reversível.
                        </p>
                    </div>
                </div>

                <footer class="descricao-ocorrencia-form-footer">
                    <p class="descricao-ocorrencia-delete-note">
                        <i class="bi bi-info-circle"></i>
                        Confira os dados antes de continuar.
                    </p>

                    <div class="descricao-ocorrencia-form-actions">
                        <a
                            href="{{ route('tela_desc_ocorrencia_cadastro', $ocorrencia[0]->id) }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-danger">
                            <i class="bi bi-trash3"></i>
                            Excluir descrição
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