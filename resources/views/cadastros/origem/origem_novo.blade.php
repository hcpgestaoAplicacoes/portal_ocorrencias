@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/origem-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir setor?'])

@section('content')
<div class="hcp-container origem-form-container">

    {{-- Cabeçalho --}}
    <header class="origem-form-heading">
        <div class="origem-form-heading-content">
            <div class="origem-form-icon">
                <i class="bi bi-diagram-3"></i>
            </div>

            <div class="origem-form-heading-text">
                <span class="origem-form-eyebrow">
                    GESTÃO DE SETORES
                </span>

                <h1>Novo Setor</h1>

                <p>
                    Preencha os dados para cadastrar um novo setor no portal.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card origem-form-card">

        <div class="origem-form-card-header">
            <div class="origem-form-section-icon">
                <i class="bi bi-card-list"></i>
            </div>

            <div>
                <h2>Dados do setor</h2>
                <p>Informe a descrição para identificar o setor.</p>
            </div>
        </div>

        <div class="hcp-card-body origem-form-card-body">
            <form
                action="{{ route('store_origem') }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="origem-form-fields">
                    <div class="origem-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="origem-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao') }}"
                            maxlength="255"
                            placeholder="Digite a descrição do setor"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="origem-form-help">
                            Campo obrigatório para identificar o setor no sistema.
                        </small>
                    </div>
                </div>

                {{-- Rodapé --}}
                <footer class="origem-form-footer">
                    <p class="origem-form-required-note">
                        <span class="origem-form-required">*</span>
                        Campos obrigatórios
                    </p>

                    <div class="origem-form-actions">
                        <a
                            href="{{ route('tela_origem_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" id="Salvar" name="Salvar" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-check2-circle"></i>
                            Salvar setor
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
