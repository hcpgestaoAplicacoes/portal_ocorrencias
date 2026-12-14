@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/problema-tipo-incidente.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir problema por tipo de incidente?'])

@section('content')
<div class="hcp-container problema-tipo-incidente-container">

    {{-- Cabeçalho --}}
    <header class="problema-tipo-incidente-heading">
        <div class="problema-tipo-incidente-heading-content">
            <div class="problema-tipo-incidente-heading-icon">
                <i class="bi bi-bug"></i>
            </div>

            <div class="problema-tipo-incidente-heading-text">
                <span class="problema-tipo-incidente-eyebrow">
                    GESTÃO DE INCIDENTES
                </span>

                <h1>Problemas por Tipo de Incidente</h1>

                <p>
                    Consulte e gerencie os problemas cadastrados no sistema.
                </p>
            </div>
        </div>

        <a
            href="{{ route('tela_problema_tipo_incidente_novo') }}"
            class="hcp-btn hcp-btn-primary problema-tipo-incidente-new-btn"
        >
            <i class="bi bi-plus-lg"></i>
            Novo Problema
        </a>
    </header>

    {{-- Pesquisa --}}
    <section class="hcp-card problema-tipo-incidente-search-card">

        <div class="problema-tipo-incidente-card-header">
            <div class="problema-tipo-incidente-card-header-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar problemas</h2>
                <p>Informe o nome para localizar um registro.</p>
            </div>
        </div>

        <div class="problema-tipo-incidente-card-body">
            <form
                action="{{ route('tela_problema_tipo_incidente_pesquisa') }}"
                method="POST"
                class="problema-tipo-incidente-search-form"
            >
                @csrf

                <div class="problema-tipo-incidente-search-field">
                    <label for="pesq" class="problema-tipo-incidente-label">
                        Nome
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="form-control"
                        value="{{ old('pesq', $pesq ?? '') }}"
                        placeholder="Digite o nome para pesquisar..."
                    >
                </div>

                <div class="problema-tipo-incidente-filter-field">
                    <label for="pesq2" class="problema-tipo-incidente-label">
                        Pesquisar por
                    </label>

                    <select
                        id="pesq2"
                        name="pesq2"
                        class="form-select"
                    >
                        <option value="1" selected>NOME</option>
                    </select>
                </div>

                <div class="problema-tipo-incidente-search-actions">
                    <button
                        type="submit"
                        id="btn"
                        name="btn"
                        class="hcp-btn hcp-btn-primary"
                    >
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
    <section class="hcp-card problema-tipo-incidente-list-card">

        <div class="problema-tipo-incidente-card-header problema-tipo-incidente-list-header">
            <div class="problema-tipo-incidente-card-header-icon">
                <i class="bi bi-list-ul"></i>
            </div>

            <div class="problema-tipo-incidente-list-title">
                <h2>Problemas cadastrados</h2>
                <p>Visualize, altere ou exclua os registros disponíveis.</p>
            </div>

            <span class="problema-tipo-incidente-count">
                <i class="bi bi-collection"></i>
                {{ count($problema_incidentes) }}
                {{ count($problema_incidentes) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="problema-tipo-incidente-table-wrapper">
            <table class="hcp-table problema-tipo-incidente-table" id="my_table">
                <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col" class="problema-tipo-incidente-action-column">
                            Alterar
                        </th>
                        <th scope="col" class="problema-tipo-incidente-action-column">
                            Excluir
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($problema_incidentes as $problema_incidente)
                        <tr>
                            <td class="problema-tipo-incidente-name">
                                {{ $problema_incidente->descricao }}
                            </td>

                            <td class="problema-tipo-incidente-action-column">
                                <a
                                    href="{{ route('tela_problema_tipo_incidente_alterar', $problema_incidente->id) }}"
                                    class="problema-tipo-incidente-action-btn problema-tipo-incidente-action-edit"
                                    aria-label="Alterar problema"
                                    title="Alterar"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>

                            <td class="problema-tipo-incidente-action-column">
                                <a
                                    href="{{ route('tela_problema_tipo_incidente_excluir', $problema_incidente->id) }}"
                                    class="problema-tipo-incidente-action-btn problema-tipo-incidente-action-delete"
                                    aria-label="Excluir problema"
                                    title="Excluir"
                                >
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="problema-tipo-incidente-empty-state">
                                    <div class="problema-tipo-incidente-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <strong>Nenhum problema encontrado</strong>

                                    <p>
                                        Não existem registros para exibir com os critérios atuais.
                                    </p>

                                    <a
                                        href="{{ route('tela_problema_tipo_incidente_novo') }}"
                                        class="hcp-btn hcp-btn-primary"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                        Cadastrar problema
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

<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>
@endsection
