@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir ocorrência?'])

@section('content')
<div class="hcp-container ocorrencia-form-container">

    {{-- Cabeçalho --}}
    <header class="ocorrencia-form-heading">
        <div class="ocorrencia-form-heading-content">
            <div class="ocorrencia-form-icon">
                <i class="bi bi-exclamation-circle"></i>
            </div>

            <div>
                <span class="ocorrencia-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Alterar Ocorrência</h1>

                <p>
                    Atualize a descrição da ocorrência cadastrada no portal.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário --}}
    <section class="hcp-card ocorrencia-form-card">

        <div class="ocorrencia-form-card-header">
            <div class="ocorrencia-form-section-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h2>Dados da ocorrência</h2>
                <p>Altere os campos necessários e salve as modificações.</p>
            </div>
        </div>

        <div class="hcp-card-body ocorrencia-form-card-body">
            <form
                action="{{ route('update_ocorrencia', $ocorrencia[0]->id) }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="ocorrencia-form-fields">
                    <div class="ocorrencia-form-field">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="ocorrencia-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao', $ocorrencia[0]->descricao) }}"
                            placeholder="Digite a descrição da ocorrência"
                            maxlength="255"
                            required
                            autofocus
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="ocorrencia-form-help">
                            Informe uma descrição clara e objetiva.
                        </small>
                    </div>
                    <div class="ocorrencia-form-field">
                        <label for="status" class="hcp-form-label">Status <span class="ocorrencia-form-required">*</span></label>
                        <select id="status" name="status" class="hcp-form-control @error('status') is-invalid @enderror" required>
                            <option value="1" @selected(old('status', (int) $ocorrencia[0]->status) == '1')>Ativo</option>
                            <option value="0" @selected(old('status', (int) $ocorrencia[0]->status) == '0')>Inativo</option>
                        </select>
                        <small class="ocorrencia-form-help">Somente ocorrências ativas aparecem nos formulários de notificação.</small>
                    </div>
                </div>

                {{-- Rodapé --}}
                <div class="ocorrencia-form-footer">
                    <p>
                        <span>*</span>
                        Campos obrigatórios
                    </p>

                    <div class="ocorrencia-form-actions">
                        <a
                            href="{{ route('tela_ocorrencia_cadastro') }}"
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
        padding-top: 0;
        padding-bottom: 0;
    }
</style>
