@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/processo-tipo-incidente.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir processo por tipo de incidente?'])

@section('content')
<div class="hcp-container processo-tipo-incidente-container">

    {{-- Cabeçalho --}}
    <header class="processo-tipo-incidente-heading">
        <div class="processo-tipo-incidente-heading-content">
            <div class="processo-tipo-incidente-heading-icon">
                <i class="bi bi-diagram-3"></i>
            </div>

            <div class="processo-tipo-incidente-heading-text">
                <span class="processo-tipo-incidente-eyebrow">
                    GESTÃO DE INCIDENTES
                </span>

                <h1>Processos por Tipo de Incidente</h1>

                <p>
                    Consulte e gerencie os processos associados aos tipos de incidente.
                </p>
            </div>
        </div>

        <a
            href="{{ route('tela_processo_tipo_incidente_novo') }}"
            class="hcp-btn hcp-btn-primary processo-tipo-incidente-new-btn"
        >
            <i class="bi bi-plus-lg"></i>
            Novo Processo
        </a>
    </header>

    {{-- Pesquisa --}}
    <section class="hcp-card processo-tipo-incidente-search-card">

        <div class="processo-tipo-incidente-card-header">
            <div class="processo-tipo-incidente-card-header-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar processos</h2>
                <p>Utilize o campo abaixo para localizar um processo.</p>
            </div>
        </div>

        <div class="processo-tipo-incidente-card-body">
            <form
                action="{{ route('tela_processo_tipo_incidente_pesquisa') }}"
                method="POST"
                class="processo-tipo-incidente-search-form"
            >
                @csrf

                <div class="processo-tipo-incidente-search-field">
                    <label for="pesq" class="processo-tipo-incidente-label">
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

                <div class="processo-tipo-incidente-filter-field">
                    <label for="pesq2" class="processo-tipo-incidente-label">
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

                <div class="processo-tipo-incidente-search-actions">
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
    <section class="hcp-card processo-tipo-incidente-list-card">

        <div class="processo-tipo-incidente-card-header processo-tipo-incidente-list-header">
            <div class="processo-tipo-incidente-card-header-icon">
                <i class="bi bi-list-ul"></i>
            </div>

            <div class="processo-tipo-incidente-list-title">
                <h2>Processos cadastrados</h2>
                <p>Visualize, altere ou exclua os registros disponíveis.</p>
            </div>

            <span class="processo-tipo-incidente-count">
                <i class="bi bi-collection"></i>
                {{ count($processo_incidentes) }}
                {{ count($processo_incidentes) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="processo-tipo-incidente-table-wrapper">
            <table class="hcp-table processo-tipo-incidente-table" id="my_table">
                <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col" class="processo-tipo-incidente-action-column">
                            Alterar
                        </th>
                        <th scope="col" class="processo-tipo-incidente-action-column">
                            Excluir
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($processo_incidentes as $processo_incidente)
                        <tr>
                            <td class="processo-tipo-incidente-name">
                                {{ $processo_incidente->descricao }}
                            </td>

                            <td class="processo-tipo-incidente-action-column">
                                <a
                                    href="{{ route('tela_processo_tipo_incidente_alterar', $processo_incidente->id) }}"
                                    class="processo-tipo-incidente-action-btn processo-tipo-incidente-action-edit"
                                    aria-label="Alterar processo"
                                    title="Alterar"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>

                            <td class="processo-tipo-incidente-action-column">
                                <a
                                    href="{{ route('tela_processo_tipo_incidente_excluir', $processo_incidente->id) }}"
                                    class="processo-tipo-incidente-action-btn processo-tipo-incidente-action-delete"
                                    aria-label="Excluir processo"
                                    title="Excluir"
                                >
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="processo-tipo-incidente-empty-state">
                                    <div class="processo-tipo-incidente-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <strong>Nenhum processo encontrado</strong>

                                    <p>
                                        Não existem registros para exibir com os critérios atuais.
                                    </p>

                                    <a
                                        href="{{ route('tela_processo_tipo_incidente_novo') }}"
                                        class="hcp-btn hcp-btn-primary"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                        Cadastrar processo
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
