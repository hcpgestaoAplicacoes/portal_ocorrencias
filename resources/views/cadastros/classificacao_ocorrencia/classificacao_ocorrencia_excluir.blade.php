@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/classificacao-ocorrencia-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas')

@section('content')
    <div class="hcp-container classificacao-ocorrencia-form-container classificacao-ocorrencia-delete-container">

        <div class="classificacao-ocorrencia-form-heading">
			<div class="classificacao-ocorrencia-form-heading-content">
				<div class="classificacao-ocorrencia-form-icon classificacao-ocorrencia-delete-icon">
					<i class="bi bi-trash3"></i>
				</div>

				<div>
					<span class="classificacao-ocorrencia-form-eyebrow">
						CADASTROS OPERACIONAIS
					</span>

					<h1>Excluir Classificação da Ocorrência</h1>

					<p>
						Confira os dados abaixo antes de confirmar a exclusão.
					</p>
				</div>
			</div>
        </div>

        <div class="hcp-card classificacao-ocorrencia-form-card classificacao-ocorrencia-delete-card">

            <div class="classificacao-ocorrencia-form-card-header">
                <i class="bi bi-clipboard2-x classificacao-ocorrencia-delete-header-icon"></i>

                <div>
                    <h2>Dados da classificação</h2>
                    <span>Os campos abaixo estão disponíveis apenas para consulta.</span>
                </div>
            </div>

            <div class="hcp-card-body classificacao-ocorrencia-form-card-body">

                <form
                    action="{{ route('destroy_classificacao_ocorrencia', $classificacao_ocorrencia[0]->id) }}"
                    method="POST"
                    data-confirmar-exclusao
                    data-descricao="{{ $classificacao_ocorrencia[0]->descricao }}"
                >
                    @csrf

                    <div class="mb-4">
                        <label for="descricao" class="hcp-form-label">
                            Descrição
                        </label>

                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="hcp-form-control classificacao-ocorrencia-delete-readonly"
                            value="{{ $classificacao_ocorrencia[0]->descricao }}"
                            readonly
                        >
                    </div>

                    <div class="mb-4">
                        <label for="texto" class="hcp-form-label">
                            Texto
                        </label>

                        <textarea
                            id="texto"
                            name="texto"
                            class="hcp-form-control classificacao-ocorrencia-form-textarea classificacao-ocorrencia-delete-readonly"
                            rows="6"
                            readonly
                        >{{ $classificacao_ocorrencia[0]->texto }}</textarea>
                    </div>

                    <div class="classificacao-ocorrencia-delete-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>

                        <div>
                            <strong>Confirmação de exclusão</strong>
                            <p>
                                Deseja realmente excluir esta classificação da ocorrência?
                                Verifique os dados antes de continuar.
                            </p>
                        </div>
                    </div>

                    <div class="classificacao-ocorrencia-form-footer">
                        <p>
                            <i class="bi bi-info-circle"></i>
                            Esta operação exige confirmação.
                        </p>

                        <div class="classificacao-ocorrencia-form-actions">
                            <a
                                href="{{ route('tela_classificacao_ocorrencia_cadastro') }}"
                                class="hcp-btn hcp-btn-outline"
                            >
                                <i class="bi bi-arrow-left"></i>
                                Voltar
                            </a>

                            <button
                                type="submit"
                                class="hcp-btn classificacao-ocorrencia-delete-button"
                            >
                                <i class="bi bi-trash3"></i>
                                Confirmar exclusão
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
