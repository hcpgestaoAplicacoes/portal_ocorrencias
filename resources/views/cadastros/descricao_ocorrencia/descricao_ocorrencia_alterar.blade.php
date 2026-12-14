@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/descricao-ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir descrição?'])

@section('content')
<div class="hcp-container descricao-ocorrencia-form-container">

    <header class="descricao-ocorrencia-form-heading">
        <div class="descricao-ocorrencia-form-heading-content">
            <div class="descricao-ocorrencia-form-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div class="descricao-ocorrencia-form-heading-text">
                <span class="descricao-ocorrencia-form-eyebrow">CADASTROS OPERACIONAIS</span>
                <h1>Alterar Descrição da Ocorrência</h1>
                <p>Atualize a descrição e confira a ocorrência vinculada ao cadastro.</p>
            </div>
        </div>
    </header>

    <section class="hcp-card descricao-ocorrencia-form-card">
        <div class="descricao-ocorrencia-form-card-header">
            <div class="descricao-ocorrencia-form-section-icon">
                <i class="bi bi-card-text"></i>
            </div>

            <div>
                <h2>Dados da descrição</h2>
                <p>Edite as informações do cadastro selecionado.</p>
            </div>
        </div>

        <div class="hcp-card-body descricao-ocorrencia-form-card-body">
            <form
                action="{{ route('update_desc_ocorrencia', [$ocorrencia[0]->id, $descricao_ocorrencia[0]->id]) }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="descricao-ocorrencia-form-fields">
                    <div class="descricao-ocorrencia-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="documents-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao', $descricao_ocorrencia[0]->descricao) }}"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="descricao-ocorrencia-form-help">
                            Informe a descrição que identificará este tipo de ocorrência.
                        </small>
                    </div>

                    <div class="descricao-ocorrencia-form-field">
                        <label for="ocorrencia_id" class="hcp-form-label">
                            Ocorrência
                            <span class="documents-required">*</span>
                        </label>

                        <select
                            id="ocorrencia_id"
                            name="ocorrencia_id"
                            class="hcp-form-control @error('ocorrencia_id') is-invalid @enderror"
                            required
                        >
                            <option
                                value="{{ $ocorrencia[0]->id }}"
                                @selected(old('ocorrencia_id', $descricao_ocorrencia[0]->ocorrencia_id) == $ocorrencia[0]->id)
                            >
                                {{ $ocorrencia[0]->descricao }}
                            </option>
                        </select>

                        @error('ocorrencia_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="descricao-ocorrencia-form-help">
                            Ocorrência à qual esta descrição está vinculada.
                        </small>
                    </div>
                </div>

                <footer class="descricao-ocorrencia-form-footer">
                    <p class="descricao-ocorrencia-form-required-note">
                        <span class="documents-required">*</span>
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

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-check2-circle"></i>
                            Salvar alterações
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
