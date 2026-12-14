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

                <h1>Alterar Notificação</h1>

                <p>
                    Atualize a descrição da notificação cadastrada no portal.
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
                <p>Altere as informações necessárias e salve as modificações.</p>
            </div>
        </div>

        <div class="hcp-card-body notificacao-form-card-body">
            <form
                action="{{ route('update_notificacao', $notificacao[0]->id) }}"
                method="POST"
                novalidate
            >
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
                            value="{{ old('descricao', $notificacao[0]->descricao) }}"
                            placeholder="Digite a descrição da notificação"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="notificacao-form-help">
                            Revise a descrição antes de salvar as alterações.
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
                            Salvar alterações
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
