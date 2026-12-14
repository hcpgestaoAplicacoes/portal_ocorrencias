@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ocorrencia.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir ocorrência?'])

@section('content')
<div class="hcp-container ocorrencia-container">

    {{-- Cabeçalho --}}
    <header class="ocorrencia-heading">
        <div class="ocorrencia-heading-content">
            <div class="ocorrencia-heading-icon">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>

            <div>
                <span class="ocorrencia-eyebrow">
                    GESTÃO DE OCORRÊNCIAS
                </span>

                <h1>Cadastro de Ocorrências</h1>

                <p>
                    Consulte, cadastre e gerencie as ocorrências registradas no portal.
                </p>
            </div>
        </div>

        {{-- Botão de cadastro no cabeçalho --}}
        <a
            href="{{ route('tela_ocorrencia_novo_') }}"
            class="hcp-btn hcp-btn-primary ocorrencia-new-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Nova ocorrência
        </a>
    </header>

    {{-- Pesquisa --}}
    <section class="hcp-card ocorrencia-search-card">

        <div class="ocorrencia-card-header">
            <div class="ocorrencia-section-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar ocorrências</h2>
                <p>Utilize a descrição para localizar um registro.</p>
            </div>
        </div>

        <div class="ocorrencia-card-body">
            <form
                action="{{ route('tela_ocorrencia_pesquisa') }}"
                method="POST"
                class="ocorrencia-search-form"
            >
                @csrf

                <div class="ocorrencia-search-field">
                    <label for="pesq" class="hcp-form-label">
                        Nome / descrição
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="hcp-form-control"
                        value="{{ old('pesq', $pesq ?? '') }}"
                        placeholder="Digite a descrição da ocorrência"
                    >
                </div>

                <div class="ocorrencia-search-filter">
                    <label for="pesq2" class="hcp-form-label">
                        Campo de pesquisa
                    </label>

                    <select id="pesq2" name="pesq2" class="hcp-form-control">
                        <option value="1" selected>Nome</option>
                    </select>
                </div>

                <div class="ocorrencia-search-actions">
                    <button type="submit" class="hcp-btn hcp-btn-primary">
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
    <section class="hcp-card ocorrencia-list-card">

        <div class="ocorrencia-card-header ocorrencia-list-header">
            <div class="ocorrencia-list-title">
                <div class="ocorrencia-section-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h2>Ocorrências cadastradas</h2>
                    <p>Registros disponíveis para consulta e manutenção.</p>
                </div>
            </div>

            <span class="ocorrencia-count">
                <i class="bi bi-collection"></i>
                {{ count($ocorrencia) }}
                {{ count($ocorrencia) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="ocorrencia-table-wrapper">
            <table class="hcp-table ocorrencia-table">
                <thead>
                    <tr>
                        <th>Nome / descrição</th>
                        <th>Status</th>
                        <th class="ocorrencia-action-column">Descrições</th>
                        <th class="ocorrencia-action-column">Alterar</th>
                        <th class="ocorrencia-action-column">Excluir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($ocorrencia as $item)
                        <tr>
                            <td>
                                <div class="ocorrencia-name-cell">
                                    <div class="ocorrencia-row-icon">
                                        <i class="bi bi-clipboard2-pulse"></i>
                                    </div>

                                    <span>{{ $item->descricao }}</span>
                                </div>
                            </td>

                            <td>{{ $item->status ? 'Ativo' : 'Inativo' }}</td>

                            <td class="ocorrencia-action-column">
                                <a
                                    href="{{ route('tela_desc_ocorrencia_cadastro', $item->id) }}"
                                    class="ocorrencia-action-btn ocorrencia-action-details"
                                    title="Gerenciar descrições"
                                    aria-label="Gerenciar descrições da ocorrência {{ $item->descricao }}"
                                >
                                    <i class="bi bi-card-text"></i>
                                </a>
                            </td>

                            <td class="ocorrencia-action-column">
                                <a
                                    href="{{ route('tela_ocorrencia_alterar', $item->id) }}"
                                    class="ocorrencia-action-btn ocorrencia-action-edit"
                                    title="Alterar ocorrência"
                                    aria-label="Alterar ocorrência {{ $item->descricao }}"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>

                            <td class="ocorrencia-action-column">
                                <a
                                    href="{{ route('tela_ocorrencia_excluir', $item->id) }}"
                                    class="ocorrencia-action-btn ocorrencia-action-delete"
                                    title="Excluir ocorrência"
                                    aria-label="Excluir ocorrência {{ $item->descricao }}"
                                >
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="ocorrencia-empty-state">
                                    <div class="ocorrencia-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <strong>Nenhuma ocorrência encontrada</strong>

                                    <p>
                                        Não há registros para exibir com os critérios atuais.
                                    </p>

                                    <a
                                        href="{{ route('tela_ocorrencia_novo_') }}"
                                        class="hcp-btn hcp-btn-primary"
                                    >
                                        <i class="bi bi-plus-circle"></i>
                                        Cadastrar ocorrência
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
