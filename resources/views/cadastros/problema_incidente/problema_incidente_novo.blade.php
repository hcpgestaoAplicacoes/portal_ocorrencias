@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/problema-tipo-incidente-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir problema por tipo de incidente?'])

@section('content')
<div class="hcp-container problema-tipo-incidente-form-container">

    {{-- Cabeçalho --}}
    <header class="problema-tipo-incidente-form-heading">
        <div class="problema-tipo-incidente-form-heading-content">
            <div class="problema-tipo-incidente-form-heading-icon">
                <i class="bi bi-bug"></i>
            </div>

            <div class="problema-tipo-incidente-form-heading-text">
                <span class="problema-tipo-incidente-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Novo Problema por Tipo de Incidente</h1>

                <p>
                    Cadastre um problema para organizar a gestão de incidentes.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card problema-tipo-incidente-form-card">

        <div class="problema-tipo-incidente-form-card-header">
            <div class="problema-tipo-incidente-form-card-header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h2>Dados do Problema</h2>
                <p>Preencha a descrição para cadastrar o novo registro.</p>
            </div>
        </div>

        <div class="hcp-card-body problema-tipo-incidente-form-card-body">

            <form
                action="{{ route('store_problema_tipo_incidente') }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="problema-tipo-incidente-form-fields">

                    <div class="problema-tipo-incidente-form-group">
                        <label
                            for="descricao"
                            class="hcp-form-label problema-tipo-incidente-form-label"
                        >
                            Descrição
                            <span class="problema-tipo-incidente-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="form-control hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao') }}"
                            placeholder="Informe a descrição do problema"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="problema-tipo-incidente-form-help">
                            Informe o nome que identifica o problema relacionado ao incidente.
                        </small>
                    </div>

                </div>

                {{-- Ações --}}
                <div class="problema-tipo-incidente-form-footer">
                    <div class="problema-tipo-incidente-form-legend">
                        <span class="problema-tipo-incidente-form-required">*</span>
                        Campos obrigatórios
                    </div>

                    <div class="problema-tipo-incidente-form-actions">
                        <a
                            href="{{ route('tela_problema_tipo_incidente_cadastro') }}"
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
                            Salvar cadastro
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
