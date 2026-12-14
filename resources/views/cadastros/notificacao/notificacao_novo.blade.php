@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notificacao-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir notificação?'])

@section('content')
<div class="hcp-container notificacao-form-container">

    {{-- Cabeçalho --}}
    <header class="notificacao-form-heading">
        <div class="notificacao-form-heading-content">
            <div class="notificacao-form-icon">
                <i class="bi bi-bell"></i>
            </div>

            <div>
                <span class="notificacao-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Nova Notificação</h1>

                <p>
                    Cadastre uma notificação para utilização no portal de ocorrências.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card notificacao-form-card">

        <div class="notificacao-form-card-header">
            <div class="notificacao-form-section-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h2>Dados da notificação</h2>
                <p>Preencha os campos para cadastrar uma nova notificação.</p>
            </div>
        </div>

        <div class="hcp-card-body notificacao-form-card-body">
            <form action="{{ route('store_notificacao') }}" method="POST" novalidate>
                @csrf

                <div class="notificacao-form-fields">
                    <div class="notificacao-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="notificacao-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao') }}"
                            placeholder="Digite a descrição da notificação"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="notificacao-form-help">
                            Informe uma descrição clara e objetiva.
                        </small>
                    </div>
                </div>

                {{-- Rodapé --}}
                <div class="notificacao-form-footer">
                    <p>
                        <span>*</span>
                        Campos obrigatórios
                    </p>

                    <div class="notificacao-form-actions">
                        <a
                            href="{{ route('tela_notificacao_cadastro') }}"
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
                            Salvar notificação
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
		padding-top: 0px;
		padding-bottom: 0px;
	}
</style>
