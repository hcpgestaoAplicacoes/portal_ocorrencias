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

                <h1>Novo Processo por Tipo de Incidente</h1>

                <p>
                    Cadastre um processo e associe-o ao tipo de incidente correspondente.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card processo-tipo-incidente-form-card">

        <div class="processo-tipo-incidente-form-card-header">
            <div class="processo-tipo-incidente-form-card-header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h2>Dados do Processo</h2>
                <p>Preencha as informações para cadastrar o processo.</p>
            </div>
        </div>

        <div class="hcp-card-body processo-tipo-incidente-form-card-body">

            <form
                action="{{ route('store_processo_tipo_incidente') }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="processo-tipo-incidente-form-fields">

                    {{-- Descrição --}}
                    <div class="processo-tipo-incidente-form-group">
                        <label
                            for="descricao"
                            class="hcp-form-label processo-tipo-incidente-form-label"
                        >
                            Descrição
                            <span class="processo-tipo-incidente-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="form-control hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao') }}"
                            placeholder="Informe a descrição do processo"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="processo-tipo-incidente-form-help">
                            Informe o nome que identifica o processo.
                        </small>
                    </div>

                    {{-- Tipo de Incidente --}}
                    <div class="processo-tipo-incidente-form-group">
                        <label
                            for="tipo_incidente_id"
                            class="hcp-form-label processo-tipo-incidente-form-label"
                        >
                            Tipo de Incidente
                            <span class="processo-tipo-incidente-form-required">*</span>
                        </label>

                        <select
                            id="tipo_incidente_id"
                            name="tipo_incidente_id"
                            class="form-select hcp-form-control @error('tipo_incidente_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Selecione um tipo de incidente</option>

                            @foreach ($incidentes as $incidente)
                                <option
                                    value="{{ $incidente->tipo_incidente_id }}"
                                    {{ (string) old('tipo_incidente_id') === (string) $incidente->tipo_incidente_id ? 'selected' : '' }}
                                >
                                    {{ $incidente->descricao }}
                                </option>
                            @endforeach
                        </select>

                        @error('tipo_incidente_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="processo-tipo-incidente-form-help">
                            Selecione o tipo de incidente ao qual este processo pertence.
                        </small>
                    </div>

                </div>

                {{-- Ações --}}
                <div class="processo-tipo-incidente-form-footer">
                    <div class="processo-tipo-incidente-form-legend">
                        <span class="processo-tipo-incidente-form-required">*</span>
                        Campos obrigatórios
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
