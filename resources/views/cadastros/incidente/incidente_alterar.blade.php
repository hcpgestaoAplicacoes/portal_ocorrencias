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

                <h1>Alterar Tipo de Incidente</h1>

                <p>
                    Atualize as informações do tipo de incidente cadastrado no sistema.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card tipo-incidente-form-card">

        <div class="tipo-incidente-form-card-header">
            <div class="tipo-incidente-form-card-header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h2>Dados do Tipo de Incidente</h2>
                <p>Altere a descrição do registro selecionado.</p>
            </div>
        </div>

        <div class="hcp-card-body tipo-incidente-form-card-body">

            <form
                action="{{ route('update_tipo_incidente', $incidentes[0]->id) }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="tipo-incidente-form-fields">

                    <div class="tipo-incidente-form-group">
                        <label
                            for="descricao"
                            class="hcp-form-label tipo-incidente-form-label"
                        >
                            Descrição
                            <span class="tipo-incidente-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="form-control hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao', $incidentes[0]->descricao) }}"
                            placeholder="Informe a descrição do tipo de incidente"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="tipo-incidente-form-help">
                            Informe o nome que identifica este tipo de incidente.
                        </small>
                    </div>

                </div>

                {{-- Ações --}}
                <div class="tipo-incidente-form-footer">
                    <div class="tipo-incidente-form-legend">
                        <span class="tipo-incidente-form-required">*</span>
                        Campos obrigatórios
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
                            class="hcp-btn hcp-btn-primary"
                        >
                            <i class="bi bi-check-lg"></i>
                            Salvar alterações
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
