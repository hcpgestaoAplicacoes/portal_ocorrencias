@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/problema-tipo-incidente-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir problema por tipo de incidente?'])

@section('content')
<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>

<div class="hcp-container problema-tipo-incidente-form-container">

    <header class="problema-tipo-incidente-form-heading">
        <div class="problema-tipo-incidente-form-heading-content">
            <div class="problema-tipo-incidente-form-heading-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div class="problema-tipo-incidente-form-heading-text">
                <span class="problema-tipo-incidente-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Alterar Problema por Tipo de Incidente</h1>

                <p>
                    Atualize a descrição do problema cadastrado.
                </p>
            </div>
        </div>
    </header>

    <section class="hcp-card problema-tipo-incidente-form-card">

        <div class="problema-tipo-incidente-form-card-header">
            <div class="problema-tipo-incidente-form-card-header-icon">
                <i class="bi bi-card-text"></i>
            </div>

            <div>
                <h2>Dados do Problema</h2>
                <p>Altere as informações necessárias para este cadastro.</p>
            </div>
        </div>

        <div class="hcp-card-body problema-tipo-incidente-form-card-body">

            <form
                action="{{ route('update_problema_tipo_incidente', $problema_incidentes[0]->id) }}"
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
                            class="form-control hcp-form-control @error('descricao') is-invalid @enderror"
                            type="text"
                            id="descricao"
                            name="descricao"
                            maxlength="255"
                            value="{{ old('descricao', $problema_incidentes[0]->descricao) }}"
                            placeholder="Informe a descrição do problema"
                            autocomplete="off"
                            required
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="problema-tipo-incidente-form-help">
                            Campo obrigatório.
                        </small>
                    </div>

                </div>

                <footer class="problema-tipo-incidente-form-footer">
                    <div class="problema-tipo-incidente-form-legend">
                        <span class="problema-tipo-incidente-form-required">*</span>
                        Campos obrigatórios
                    </div>

                    <div class="problema-tipo-incidente-form-actions">
                        <a
                            href="{{ route('tela_problema_tipo_incidente_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-check-lg"></i>
                            Salvar alterações
                        </button>
                    </div>
                </footer>

            </form>

        </div>
    </section>
</div>
@endsection
