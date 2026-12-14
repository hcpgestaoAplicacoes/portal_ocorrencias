@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/descricao-ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir descrição?'])

@section('content')
<div class="hcp-container descricao-ocorrencia-form-container">

    {{-- Cabeçalho --}}
    <header class="descricao-ocorrencia-form-heading">
        <div class="descricao-ocorrencia-form-heading-content">
            <div class="descricao-ocorrencia-form-icon">
                <i class="bi bi-card-text"></i>
            </div>

            <div>
                <span class="descricao-ocorrencia-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Nova Descrição da Ocorrência</h1>

                <p>
                    Cadastre uma descrição para a ocorrência
                    <strong>{{ $ocorrencia[0]->descricao }}</strong>.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card descricao-ocorrencia-form-card">

        <div class="descricao-ocorrencia-form-card-header">
            <div class="descricao-ocorrencia-form-section-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h2>Dados da descrição</h2>
                <p>Preencha os campos para cadastrar uma nova descrição.</p>
            </div>
        </div>

        <div class="hcp-card-body descricao-ocorrencia-form-card-body">
            <form
                action="{{ route('store_desc_ocorrencia', $ocorrencia[0]->id) }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="descricao-ocorrencia-form-fields">
                    <div class="descricao-ocorrencia-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="descricao-ocorrencia-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao') }}"
                            placeholder="Digite a descrição da ocorrência"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="descricao-ocorrencia-form-help">
                            Informe uma descrição clara e objetiva.
                        </small>
                    </div>
                </div>

                {{-- Campos de controle --}}

                {{-- Rodapé --}}
                <div class="descricao-ocorrencia-form-footer">
                    <p>
                        <span>*</span>
                        Campos obrigatórios
                    </p>

                    <div class="descricao-ocorrencia-form-actions">
                        <a
                            href="{{ route('tela_desc_ocorrencia_cadastro', $ocorrencia[0]->id) }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button
                            type="submit"
                            class="hcp-btn hcp-btn-primary"
                        >
                            <i class="bi bi-check-circle"></i>
                            Salvar descrição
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
