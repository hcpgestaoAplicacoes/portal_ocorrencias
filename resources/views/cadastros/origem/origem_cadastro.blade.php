@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/origem.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir setor?'])

@section('content')
<div class="hcp-container origem-container">

    {{-- Cabeçalho --}}
    <header class="origem-heading">
        <div class="origem-heading-content">
            <div class="origem-heading-icon">
                <i class="bi bi-diagram-3"></i>
            </div>

            <div>
                <span class="origem-eyebrow">
                    GESTÃO DE SETORES
                </span>

                <h1>Cadastro de Setores</h1>

                <p>
                    Consulte, cadastre e gerencie os setores registrados no portal.
                </p>
            </div>
        </div>

        {{-- Botão de cadastro no cabeçalho --}}
        <a
            href="{{ route('tela_origem_novo') }}"
            class="hcp-btn hcp-btn-primary origem-new-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Novo setor
        </a>
    </header>

    {{-- Pesquisa --}}
    <section class="hcp-card origem-search-card">

        <div class="origem-card-header">
            <div class="origem-section-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar origens</h2>
                <p>Utilize o nome para localizar um registro.</p>
            </div>
        </div>

        <div class="origem-card-body">
            <form
                action="{{ route('tela_origem_pesquisa') }}"
                method="POST"
                class="origem-search-form"
            >
                @csrf

                <div class="origem-search-field">
                    <label for="pesq" class="hcp-form-label">
                        Nome do setor
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="hcp-form-control"
                        value="{{ old('pesq', $pesq ?? '') }}"
                        placeholder="Digite o nome do setor"
                    >
                </div>

                <div class="origem-search-filter">
                    <label for="pesq2" class="hcp-form-label">
                        Campo de pesquisa
                    </label>

                    <select id="pesq2" name="pesq2" class="hcp-form-control">
                        <option value="1" selected>Nome</option>
                    </select>
                </div>

                <div class="origem-search-actions">
                    <button type="submit" id="btn" name="btn" class="hcp-btn hcp-btn-primary">
                        <i class="bi bi-search"></i>
                        Pesquisar
                    </button>

                    <a
                        href="{{ url('/home/home_cadastros') }}"
                        class="hcp-btn hcp-btn-outline"
                    >
                        <i class="bi bi-arrow-left"></i>
                        Voltar
                    </a>
                </div>
            </form>
        </div>
    </section>

    {{-- Listagem --}}
    <section class="hcp-card origem-list-card">

        <div class="origem-card-header origem-list-header">
            <div class="origem-list-title">
                <div class="origem-section-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h2>Setores cadastrados</h2>
                    <p>Registros disponíveis para consulta e manutenção.</p>
                </div>
            </div>

            <span class="origem-count">
                <i class="bi bi-collection"></i>
                {{ count($origem) }}
                {{ count($origem) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="origem-table-wrapper">
            <table class="hcp-table origem-table" id="my_table">
                <thead>
                    <tr>
                        <th>Nome do setor</th>
                        <th class="origem-action-column">Alterar</th>
                        <th class="origem-action-column">Excluir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($origem as $item)
                        <tr>
                            <td>
                                <div class="origem-name-cell">
                                    <div class="origem-row-icon">
                                        <i class="bi bi-diagram-3"></i>
                                    </div>

                                    <span>{{ $item->descricao }}</span>
                                </div>
                            </td>

                            <td class="origem-action-column">
                                <a
                                    href="{{ route('tela_origem_alterar', $item->id) }}"
                                    class="origem-action-btn origem-action-edit"
                                    title="Alterar setor"
                                    aria-label="Alterar setor {{ $item->descricao }}"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>

                            <td class="origem-action-column">
                                <a
                                    href="{{ route('tela_origem_excluir', $item->id) }}"
                                    class="origem-action-btn origem-action-delete"
                                    title="Excluir setor"
                                    aria-label="Excluir setor {{ $item->descricao }}"
                                >
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="origem-empty-state">
                                    <div class="origem-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <strong>Nenhum setor encontrado</strong>

                                    <p>
                                        Não há registros para exibir com os critérios atuais.
                                    </p>

                                    <a
                                        href="{{ route('tela_origem_novo') }}"
                                        class="hcp-btn hcp-btn-primary"
                                    >
                                        <i class="bi bi-plus-circle"></i>
                                        Cadastrar setor
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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