@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/classificacao-ocorrencia.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas')

@section('content')
<div class="hcp-container classificacao-ocorrencia-container">

    {{-- Cabeçalho --}}
    <div class="classificacao-ocorrencia-heading">
        <div class="classificacao-ocorrencia-heading-content">
            <div class="classificacao-ocorrencia-heading-icon">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>

            <div>
                <span class="classificacao-ocorrencia-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Classificação da Ocorrência</h1>

                <p>
                    Consulte, cadastre e gerencie as classificações de ocorrência.
                </p>
            </div>
        </div>

        <a
            href="{{ route('tela_classificacao_ocorrencia_novo') }}"
            class="hcp-btn hcp-btn-primary classificacao-ocorrencia-new-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Nova classificação
        </a>
    </div>

    {{-- Pesquisa --}}
    <div class="hcp-card classificacao-ocorrencia-search-card">
        <div class="hcp-card-header classificacao-ocorrencia-card-header">
            <div class="classificacao-ocorrencia-section-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar classificações</h2>
                <p>Utilize a descrição para localizar um registro.</p>
            </div>
        </div>

        <div class="hcp-card-body">
            <form
                action="{{ route('tela_classificacao_ocorrencia_pesquisa') }}"
                method="POST"
                class="classificacao-ocorrencia-search-form"
            >
                @csrf

                <div class="classificacao-ocorrencia-search-field">
                    <label for="pesq" class="hcp-form-label">
                        Termo da pesquisa
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="hcp-form-control"
                        placeholder="Digite a descrição da classificação"
                        value="{{ old('pesq', $pesq ?? '') }}"
                    >
                </div>

                <div class="classificacao-ocorrencia-search-type">
                    <label for="pesq2" class="hcp-form-label">
                        Pesquisar por
                    </label>

                    <select
                        id="pesq2"
                        name="pesq2"
                        class="hcp-form-control"
                    >
                        <option value="1" selected>Nome</option>
                    </select>
                </div>

                <div class="classificacao-ocorrencia-search-actions">
                    <button type="submit" id="btn" name="btn" class="hcp-btn hcp-btn-primary">
                        <i class="bi bi-search"></i>
                        Pesquisar
                    </button>

                    <a href="{{ url('/home/home_cadastros') }}" class="hcp-btn hcp-btn-outline">
                        <i class="bi bi-arrow-left"></i>
                        Voltar
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Listagem --}}
    <div class="hcp-card classificacao-ocorrencia-list-card">
        <div class="hcp-card-header classificacao-ocorrencia-card-header classificacao-ocorrencia-list-header">
            <div class="classificacao-ocorrencia-section-icon">
                <i class="bi bi-list-ul"></i>
            </div>

            <div>
                <h2>Classificações cadastradas</h2>
                <p>Registros disponíveis para consulta e manutenção.</p>
            </div>

            <span class="classificacao-ocorrencia-count">
                {{ count($classificacao_ocorrencia) }}
                {{ count($classificacao_ocorrencia) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="hcp-card-body classificacao-ocorrencia-table-body">
            <div class="table-responsive">
                <table class="table hcp-table classificacao-ocorrencia-table" id="my_table">
                    <thead>
                        <tr>
                            <th scope="col">Descrição</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="classificacao-ocorrencia-actions-column">
                                Ações
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($classificacao_ocorrencia as $classificacao)
                            <tr>
                                <td>
                                    <div class="classificacao-ocorrencia-description">
                                        <span class="classificacao-ocorrencia-row-icon">
                                            <i class="bi bi-clipboard2-check"></i>
                                        </span>

                                        <span>
                                            {{ $classificacao->descricao }}
                                        </span>
                                    </div>
                                </td>

                                <td>{{ $classificacao->status ? 'Ativo' : 'Inativo' }}</td>

                                <td>
                                    <div class="classificacao-ocorrencia-row-actions">
                                        <a
                                            href="{{ route('tela_classificacao_ocorrencia_alterar', $classificacao->id) }}"
                                            class="classificacao-ocorrencia-action-btn classificacao-ocorrencia-edit-btn"
                                            aria-label="Alterar classificação"
                                            title="Alterar classificação"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Alterar</span>
                                        </a>

                                        <a
                                            href="{{ route('tela_classificacao_ocorrencia_excluir', $classificacao->id) }}"
                                            class="classificacao-ocorrencia-action-btn classificacao-ocorrencia-delete-btn"
                                            aria-label="Excluir classificação"
                                            title="Excluir classificação"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            <span>Excluir</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="classificacao-ocorrencia-empty-state">
                                        <div class="classificacao-ocorrencia-empty-icon">
                                            <i class="bi bi-inbox"></i>
                                        </div>

                                        <h3>Nenhuma classificação encontrada</h3>

                                        <p>
                                            Não há registros para exibir com os critérios informados.
                                        </p>

                                        <a
                                            href="{{ route('tela_classificacao_ocorrencia_novo') }}"
                                            class="hcp-btn hcp-btn-primary"
                                        >
                                            <i class="bi bi-plus-circle"></i>
                                            Cadastrar classificação
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
