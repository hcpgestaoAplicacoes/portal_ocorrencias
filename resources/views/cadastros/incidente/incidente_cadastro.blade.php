@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tipo-incidente.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir tipo de incidente?'])

@section('content')
<div class="hcp-container tipo-incidente-container">

    {{-- Cabeçalho --}}
    <header class="tipo-incidente-heading">
        <div class="tipo-incidente-heading-content">
            <div class="tipo-incidente-heading-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div>
                <span class="tipo-incidente-eyebrow">
                    GESTÃO DE INCIDENTES
                </span>

                <h1>Cadastro de Tipos de Incidente</h1>

                <p>
                    Consulte, cadastre e gerencie os tipos de incidente registrados no portal.
                </p>
            </div>
        </div>

        {{-- Botão de cadastro no cabeçalho --}}
        <a
            href="{{ route('tela_tipo_incidente_novo') }}"
            class="hcp-btn hcp-btn-primary tipo-incidente-new-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Novo tipo de incidente
        </a>
    </header>

    {{-- Pesquisa --}}
    <section class="hcp-card tipo-incidente-search-card">

        <div class="tipo-incidente-card-header">
            <div class="tipo-incidente-section-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar tipos de incidente</h2>
                <p>Utilize o nome para localizar um registro.</p>
            </div>
        </div>

        <div class="tipo-incidente-card-body">
            <form
                action="{{ route('tela_tipo_incidente_pesquisa') }}"
                method="POST"
                class="tipo-incidente-search-form"
            >
                @csrf

                <div class="tipo-incidente-search-field">
                    <label for="pesq" class="hcp-form-label">
                        Nome do tipo de incidente
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="hcp-form-control"
                        value="{{ old('pesq', $pesq ?? '') }}"
                        placeholder="Digite o nome do tipo de incidente"
                    >
                </div>

                <div class="tipo-incidente-search-filter">
                    <label for="pesq2" class="hcp-form-label">
                        Campo de pesquisa
                    </label>

                    <select id="pesq2" name="pesq2" class="hcp-form-control">
                        <option value="1" selected>Nome</option>
                    </select>
                </div>

                <div class="tipo-incidente-search-actions">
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
    <section class="hcp-card tipo-incidente-list-card">

        <div class="tipo-incidente-card-header tipo-incidente-list-header">
            <div class="tipo-incidente-list-title">
                <div class="tipo-incidente-section-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h2>Tipos de incidente cadastrados</h2>
                    <p>Registros disponíveis para consulta e manutenção.</p>
                </div>
            </div>

            <span class="tipo-incidente-count">
                <i class="bi bi-collection"></i>
                {{ count($incidentes) }}
                {{ count($incidentes) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="tipo-incidente-table-wrapper">
            <table class="hcp-table tipo-incidente-table" id="my_table">
                <thead>
                    <tr>
                        <th>Nome do tipo de incidente</th>
                        <th class="tipo-incidente-action-column">Alterar</th>
                        <th class="tipo-incidente-action-column">Excluir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($incidentes as $incidente)
                        <tr>
                            <td>
                                <div class="tipo-incidente-name-cell">
                                    <div class="tipo-incidente-row-icon">
                                        <i class="bi bi-exclamation-triangle"></i>
                                    </div>

                                    <span>{{ $incidente->descricao }}</span>
                                </div>
                            </td>

                            <td class="tipo-incidente-action-column">
                                <a
                                    href="{{ route('tela_tipo_incidente_alterar', $incidente->id) }}"
                                    class="tipo-incidente-action-btn tipo-incidente-action-edit"
                                    title="Alterar tipo de incidente"
                                    aria-label="Alterar tipo de incidente {{ $incidente->descricao }}"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>

                            <td class="tipo-incidente-action-column">
                                <a
                                    href="{{ route('tela_tipo_incidente_excluir', $incidente->id) }}"
                                    class="tipo-incidente-action-btn tipo-incidente-action-delete"
                                    title="Excluir tipo de incidente"
                                    aria-label="Excluir tipo de incidente {{ $incidente->descricao }}"
                                >
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="tipo-incidente-empty-state">
                                    <div class="tipo-incidente-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <strong>Nenhum tipo de incidente encontrado</strong>

                                    <p>
                                        Não há registros para exibir com os critérios atuais.
                                    </p>

                                    <a
                                        href="{{ route('tela_tipo_incidente_novo') }}"
                                        class="hcp-btn hcp-btn-primary"
                                    >
                                        <i class="bi bi-plus-circle"></i>
                                        Cadastrar tipo de incidente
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
