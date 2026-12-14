@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/descricao-ocorrencia.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir descrição?'])

@section('content')
<div class="hcp-container descricao-ocorrencia-container">

    {{-- Cabeçalho --}}
    <header class="descricao-ocorrencia-heading">
        <div class="descricao-ocorrencia-heading-content">
            <div class="descricao-ocorrencia-heading-icon">
                <i class="bi bi-card-list"></i>
            </div>

            <div>
                <span class="descricao-ocorrencia-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Descrições da Ocorrência</h1>

                <p>
                    Gerencie as descrições vinculadas à ocorrência
                    <strong>{{ $ocorrencia[0]->descricao }}</strong>.
                </p>
            </div>
        </div>

        <a
            href="{{ route('tela_desc_ocorrencia_novo', $ocorrencia[0]->id) }}"
            class="descricao-ocorrencia-new-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Nova descrição
        </a>
    </header>

    {{-- Pesquisa --}}
    <section class="hcp-card descricao-ocorrencia-search-card">

        <div class="descricao-ocorrencia-card-header">
            <div class="descricao-ocorrencia-section-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar descrições</h2>
                <p>Utilize o campo abaixo para localizar uma descrição.</p>
            </div>
        </div>

        <div class="hcp-card-body descricao-ocorrencia-card-body">
            <form
                action="{{ route('tela_desc_ocorrencia_pesquisa', $ocorrencia[0]->id) }}"
                method="POST"
                class="descricao-ocorrencia-search-form"
            >
                @csrf

                <div class="descricao-ocorrencia-search-field">
                    <label for="pesq" class="hcp-form-label">
                        Nome da descrição
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="hcp-form-control"
                        value="{{ old('pesq', $pesq ?? '') }}"
                        placeholder="Digite o nome da descrição"
                    >
                </div>

                <div class="descricao-ocorrencia-search-filter">
                    <label for="pesq2" class="hcp-form-label">
                        Pesquisar por
                    </label>

                    <select
                        id="pesq2"
                        name="pesq2"
                        class="hcp-form-control"
                    >
                        <option value="1" selected>NOME</option>
                    </select>
                </div>

                <div class="descricao-ocorrencia-search-actions">
                    <button type="submit" id="btn" name="btn" class="hcp-btn hcp-btn-primary">
                        <i class="bi bi-search"></i>
                        Pesquisar
                    </button>

                    <a
                        href="{{ route('tela_ocorrencia_cadastro') }}"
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
    <section class="hcp-card descricao-ocorrencia-list-card">

        <div class="descricao-ocorrencia-card-header descricao-ocorrencia-list-header">
            <div class="descricao-ocorrencia-list-title">
                <div class="descricao-ocorrencia-section-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h2>Descrições cadastradas</h2>
                    <p>Descrições disponíveis para esta ocorrência.</p>
                </div>
            </div>

            <span class="descricao-ocorrencia-count">
                <i class="bi bi-card-text"></i>
                {{ count($descricao_ocorrencia) }}
                {{ count($descricao_ocorrencia) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="descricao-ocorrencia-table-body">
            @if (count($descricao_ocorrencia) > 0)
                <div class="descricao-ocorrencia-table-wrapper">
                    <table class="descricao-ocorrencia-table">
                        <thead>
                            <tr>
                                <th scope="col">Nome</th>
                                <th scope="col" class="descricao-ocorrencia-action-column">
                                    Alterar
                                </th>
                                <th scope="col" class="descricao-ocorrencia-action-column">
                                    Excluir
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($descricao_ocorrencia as $ocorr)
                                <tr>
                                    <td>
                                        <div class="descricao-ocorrencia-name-cell">
                                            <span class="descricao-ocorrencia-row-icon">
                                                <i class="bi bi-card-text"></i>
                                            </span>

                                            <span>{{ $ocorr->descricao }}</span>
                                        </div>
                                    </td>

                                    <td class="descricao-ocorrencia-action-column">
                                        <a
                                            href="{{ route('tela_desc_ocorrencia_alterar', [$ocorrencia[0]->id, $ocorr->id]) }}"
                                            class="descricao-ocorrencia-action-btn descricao-ocorrencia-action-edit"
                                            aria-label="Alterar descrição {{ $ocorr->descricao }}"
                                            title="Alterar"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Alterar</span>
                                        </a>
                                    </td>

                                    <td class="descricao-ocorrencia-action-column">
                                        <a
                                            href="{{ route('tela_desc_ocorrencia_excluir', [$ocorrencia[0]->id, $ocorr->id]) }}"
                                            class="descricao-ocorrencia-action-btn descricao-ocorrencia-action-delete"
                                            aria-label="Excluir descrição {{ $ocorr->descricao }}"
                                            title="Excluir"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            <span>Excluir</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="descricao-ocorrencia-empty-state">
                    <div class="descricao-ocorrencia-empty-icon">
                        <i class="bi bi-inbox"></i>
                    </div>

                    <strong>Nenhuma descrição encontrada</strong>

                    <p>
                        Não há descrições cadastradas ou nenhum registro corresponde
                        à pesquisa realizada.
                    </p>

                    <a
                        href="{{ route('tela_desc_ocorrencia_novo', $ocorrencia[0]->id) }}"
                        class="hcp-btn hcp-btn-primary"
                    >
                        <i class="bi bi-plus-circle"></i>
                        Nova descrição
                    </a>
                </div>
            @endif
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