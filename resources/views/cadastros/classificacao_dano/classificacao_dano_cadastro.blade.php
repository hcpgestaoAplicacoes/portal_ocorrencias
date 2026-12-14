
@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/classificacao-dano.css') }}">
@endpush

@section('content')
<div class="hcp-container classificacao-dano-container">

    {{-- Cabeçalho --}}
    <header class="classificacao-dano-header">
        <div class="classificacao-dano-heading">
            <div class="classificacao-dano-heading-icon">
                <i class="bi bi-shield-exclamation"></i>
            </div>

            <div>
                <span class="classificacao-dano-eyebrow">CADASTROS OPERACIONAIS</span>
                <h1>Classificação do Dano</h1>
                <p>Consulte e gerencie as classificações de danos do portal.</p>
            </div>
        </div>

        <a href="{{ route('tela_classificacao_dano_novo') }}"
           class="hcp-btn hcp-btn-primary classificacao-dano-new">
            <i class="bi bi-plus-lg"></i>
            Nova classificação
        </a>
    </header>

    {{-- Pesquisa --}}
    <section class="hcp-card classificacao-dano-search-card">
        <div class="classificacao-dano-section-heading">
            <div>
                <h2><i class="bi bi-search"></i> Pesquisar classificações</h2>
                <p>Informe o nome para localizar um registro.</p>
            </div>
        </div>

        <form action="{{ route('tela_classificacao_dano_pesquisa') }}"
              method="POST"
              class="classificacao-dano-search-form">
            @csrf

            <div class="classificacao-dano-search-field">
                <label for="pesq" class="hcp-form-label">Nome da classificação</label>
                <input
                    type="text"
                    id="pesq"
                    name="pesq"
                    class="hcp-form-control"
                    value="{{ old('pesq', $pesq ?? '') }}"
                    placeholder="Digite o nome para pesquisar..."
                >
            </div>

            <div class="classificacao-dano-filter-field">
                <label for="pesq2" class="hcp-form-label">Pesquisar por</label>
                <select id="pesq2" name="pesq2" class="hcp-form-control">
                    <option value="1" selected>Nome</option>
                </select>
            </div>

            <div class="classificacao-dano-search-actions">
                <button type="submit" class="hcp-btn hcp-btn-primary">
                    <i class="bi bi-search"></i>
                    Pesquisar
                </button>

                <a href="{{ url('/home/home_cadastros') }}" class="hcp-btn hcp-btn-outline">
                    <i class="bi bi-arrow-left"></i>
                    Voltar
                </a>
            </div>
        </form>
    </section>

    {{-- Listagem --}}
    <section class="hcp-card classificacao-dano-list-card">
        <div class="classificacao-dano-list-header">
            <div>
                <h2>Classificações cadastradas</h2>
                <p>Registros disponíveis para gerenciamento.</p>
            </div>

            <span class="classificacao-dano-record-count">
                {{ is_countable($classificacao_dano) ? count($classificacao_dano) : 0 }}
                {{ is_countable($classificacao_dano) && count($classificacao_dano) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        @if(count($classificacao_dano) > 0)
            <div class="classificacao-dano-table-wrapper">
                <table class="hcp-table classificacao-dano-table">
                    <thead>
                        <tr>
                            <th scope="col">Nome</th>
                            <th scope="col" class="classificacao-dano-actions-heading">
                                Ações
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($classificacao_dano as $classificacao)
                            <tr>
                                <td>
                                    <div class="classificacao-dano-name">
                                        <span class="classificacao-dano-name-icon">
                                            <i class="bi bi-tag"></i>
                                        </span>
                                        <span>{{ $classificacao->descricao }}</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="classificacao-dano-row-actions">
                                        <a
                                            href="{{ route('tela_classificacao_dano_alterar', $classificacao->id) }}"
                                            class="classificacao-dano-action classificacao-dano-action-edit"
                                            title="Alterar classificação"
                                            aria-label="Alterar classificação {{ $classificacao->descricao }}"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Alterar</span>
                                        </a>

                                        <a
                                            href="{{ route('tela_classificacao_dano_excluir', $classificacao->id) }}"
                                            class="classificacao-dano-action classificacao-dano-action-delete"
                                            title="Excluir classificação"
                                            aria-label="Excluir classificação {{ $classificacao->descricao }}"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            <span>Excluir</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="classificacao-dano-empty">
                <div class="classificacao-dano-empty-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <h3>Nenhuma classificação encontrada</h3>
                <p>
                    Não existem registros para exibir com os critérios informados.
                    Você pode cadastrar uma nova classificação.
                </p>
                <a href="{{ route('tela_classificacao_dano_novo') }}"
                   class="hcp-btn hcp-btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    Nova classificação
                </a>
            </div>
        @endif
    </section>

</div>
@include('cadastros.classificacao_dano.alertas')
@endsection
