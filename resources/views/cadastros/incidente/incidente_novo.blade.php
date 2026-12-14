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

            <div>
                <span class="tipo-incidente-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Novo Tipo de Incidente</h1>

                <p>
                    Preencha as informações para cadastrar um novo tipo de incidente no portal.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card tipo-incidente-form-card">

        <div class="tipo-incidente-form-card-header">
            <div class="tipo-incidente-form-section-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h2>Informações do tipo de incidente</h2>
                <p>Informe a descrição do tipo de incidente que deseja cadastrar.</p>
            </div>
        </div>

        <div class="hcp-card-body tipo-incidente-form-card-body">

            <form
                action="{{ route('store_tipo_incidente') }}"
                method="POST"
                class="tipo-incidente-form"
                novalidate
            >
                @csrf

                {{-- Campos --}}
                <div class="tipo-incidente-form-fields">
                    <div class="tipo-incidente-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="tipo-incidente-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao') }}"
                            placeholder="Digite a descrição do tipo de incidente"
                            maxlength="255"
                            required
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="tipo-incidente-form-help">
                            Informe o nome que identificará este tipo de incidente.
                        </small>
                    </div>
                </div>

                {{-- Rodapé --}}
                <footer class="tipo-incidente-form-footer">
                    <p class="tipo-incidente-form-legend">
                        <span class="tipo-incidente-form-required">*</span>
                        Campos obrigatórios
                    </p>

                    <div class="tipo-incidente-form-actions">
                        <a
                            href="{{ route('tela_tipo_incidente_cadastro') }}"
                            id="Voltar"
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
                            <i class="bi bi-check-circle"></i>
                            Salvar tipo de incidente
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
