@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/classificacao-ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas')

@section('content')
    <div class="hcp-container classificacao-ocorrencia-form-container">

        <div class="classificacao-ocorrencia-form-heading">
			<div class="classificacao-ocorrencia-form-heading-content">
				<div class="classificacao-ocorrencia-form-icon">
					<i class="bi bi-pencil-square"></i>
				</div>

				<div>
					<span class="classificacao-ocorrencia-form-eyebrow">
						CADASTROS OPERACIONAIS
					</span>

					<h1>Alterar Classificação da Ocorrência</h1>

					<p>
						Atualize a descrição e o texto da classificação selecionada.
					</p>
				</div>
			</div>
        </div>

        <div class="hcp-card classificacao-ocorrencia-form-card">

            <div class="hcp-card-header classificacao-ocorrencia-form-card-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clipboard2-check"></i>

                    <div>
                        <h2>Editar classificação</h2>
                        <span>Altere os campos abaixo e salve as modificações.</span>
                    </div>
                </div>
            </div>

            <div class="hcp-card-body classificacao-ocorrencia-form-card-body">

                <form
                    action="{{ route('update_classificacao_ocorrencia', $classificacao_ocorrencia[0]->id) }}"
                    method="POST"
                    novalidate
                >
                    @csrf

                    <div class="mb-4">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                            <span class="classificacao-ocorrencia-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control @error('descricao') is-invalid @enderror"
                            value="{{ old('descricao', $classificacao_ocorrencia[0]->descricao) }}"
                            placeholder="Informe a descrição da classificação"
                            maxlength="255"
                            required
                        >

                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="texto" class="hcp-form-label">
                            Texto
                            <span class="classificacao-ocorrencia-form-required">*</span>
                        </label>

                        <textarea
                            id="texto"
                            name="texto"
                            class="hcp-form-control classificacao-ocorrencia-form-textarea @error('texto') is-invalid @enderror"
                            rows="6"
                            placeholder="Informe o texto da classificação da ocorrência"
                            required
                        >{{ old('texto', $classificacao_ocorrencia[0]->texto) }}</textarea>

                        @error('texto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="classificacao-ocorrencia-form-help">
                            Utilize este campo para detalhar a classificação da ocorrência.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="hcp-form-label">Status <span class="classificacao-ocorrencia-form-required">*</span></label>
                        <select id="status" name="status" class="hcp-form-control @error('status') is-invalid @enderror" required>
                            <option value="1" @selected(old('status', (int) $classificacao_ocorrencia[0]->status) == '1')>Ativo</option>
                            <option value="0" @selected(old('status', (int) $classificacao_ocorrencia[0]->status) == '0')>Inativo</option>
                        </select>
                        <small class="classificacao-ocorrencia-form-help">Somente classificações ativas aparecem nos formulários de notificação.</small>
                    </div>

                    <div class="classificacao-ocorrencia-form-footer">
                        <p>
                            <span class="classificacao-ocorrencia-form-required">*</span>
                            Campos obrigatórios
                        </p>

                        <div class="classificacao-ocorrencia-form-actions">
                            <a
                                href="{{ route('tela_classificacao_ocorrencia_cadastro') }}"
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
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

<style>
	#main-content {
		padding-top: 0px;
		padding-bottom: 0px;
	}
</style>
