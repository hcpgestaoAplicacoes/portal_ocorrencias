@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gestor-excluir-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir gestor?'])

@section('content')
    @php
        $registro = $gestor[0];
    @endphp

    <div class="hcp-container gestor-excluir-form-container">

        {{-- Cabeçalho --}}
        <header class="gestor-excluir-heading">
            <div class="gestor-excluir-heading-content">
                <div class="gestor-excluir-heading-icon">
                    <i class="bi bi-person-x"></i>
                </div>

                <div>
                    <span class="gestor-excluir-eyebrow">CADASTROS OPERACIONAIS</span>
                    <h1>Deletar gestor</h1>
                    <p>Confira os dados antes de confirmar a exclusão do gestor.</p>
                </div>
            </div>
        </header>

        {{-- Dados do gestor --}}
        <section class="hcp-card gestor-excluir-card">

            <div class="gestor-excluir-card-header">
                <div class="gestor-excluir-card-header-icon">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <h2>Dados do gestor</h2>
                    <p>As informações abaixo estão disponíveis somente para consulta.</p>
                </div>
            </div>

            <div class="gestor-excluir-card-body">
                <form
                    action="{{ route('destroyGestor', $registro->id) }}"
                    method="POST"
                    class="gestor-excluir-form"
                    data-confirmar-exclusao
                    data-descricao="{{ $registro->nome }}"
                >
                    @csrf

                    <div class="gestor-excluir-fields">

                        {{-- Nome --}}
                        <div class="gestor-excluir-field">
                            <label for="gestor-excluir-nome" class="hcp-form-label">
                                Nome
                            </label>

                            <input
                                type="text"
                                id="gestor-excluir-nome"
                                class="form-control hcp-form-control"
                                value="{{ $registro->nome }}"
                                disabled
                            >
                        </div>

                        {{-- E-mail --}}
                        <div class="gestor-excluir-field">
                            <label for="gestor-excluir-email" class="hcp-form-label">
                                E-mail
                            </label>

                            <input
                                type="email"
                                id="gestor-excluir-email"
                                class="form-control hcp-form-control"
                                value="{{ $registro->email }}"
                                disabled
                            >
                        </div>

                        {{-- Nível --}}
                        <div class="gestor-excluir-field">
                            <label for="gestor-excluir-nivel" class="hcp-form-label">
                                Nível
                            </label>

                            <input
                                type="text"
                                id="gestor-excluir-nivel"
                                class="form-control hcp-form-control"
                                value="{{ $registro->nivel }}"
                                disabled
                            >
                        </div>

                        {{-- Status --}}
                        <div class="gestor-excluir-field">
                            <label for="gestor-excluir-status" class="hcp-form-label">
                                Status
                            </label>

                            <input
                                type="text"
                                id="gestor-excluir-status"
                                class="form-control hcp-form-control"
                                value="{{ $registro->status }}"
                                disabled
                            >
                        </div>

                    </div>

                    {{-- Confirmação --}}
                    <div class="gestor-excluir-confirmation">
                        <div class="gestor-excluir-confirmation-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>

                        <div>
                            <h3>Confirmar exclusão</h3>
                            <p>
                                Deseja realmente excluir este gestor?
                                Essa operação poderá afetar os registros e processos
                                vinculados a ele.
                            </p>
                        </div>
                    </div>

                    {{-- Ações --}}
                    <footer class="gestor-excluir-footer">
                        <a
                            href="{{ route('cadastroGestores') }}"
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
                            class="hcp-btn hcp-btn-danger"
                        >
                            <i class="bi bi-trash"></i>
                            Deletar gestor
                        </button>
                    </footer>

                </form>
            </div>
        </section>

    </div>
@endsection
