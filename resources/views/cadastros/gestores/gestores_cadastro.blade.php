@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gestores.css') }}">
    <link rel="stylesheet" href="{{ asset('css/listagem-paginacao.css') }}?v={{ filemtime(public_path('css/listagem-paginacao.css')) }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir gestor?'])

@section('content')
    <div class="hcp-container gestores-container">

        {{-- Cabeçalho --}}
        <header class="gestores-heading">
            <div class="gestores-heading-content">
                <div class="gestores-heading-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <span class="gestores-eyebrow">CADASTROS OPERACIONAIS</span>
                    <h1>Gestores cadastrados</h1>
                    <p>Consulte, pesquise e gerencie os gestores do sistema.</p>
                </div>
            </div>

            <a href="{{ route('novoGestor') }}" class="hcp-btn hcp-btn-primary">
                <i class="bi bi-plus-circle"></i>
                Novo gestor
            </a>
        </header>

        {{-- Pesquisa --}}
        <section class="hcp-card gestores-search-card">
            <div class="gestores-section-heading">
                <div class="gestores-section-icon">
                    <i class="bi bi-search"></i>
                </div>

                <div>
                    <h2>Pesquisar gestores</h2>
                    <p>Informe um termo e selecione o campo para pesquisa.</p>
                </div>
            </div>

            <form action="{{ route('pesquisaGestor') }}" method="GET" class="gestores-search-form">

                <div class="gestores-search-fields">
                    <div class="gestores-search-input">
                        <label for="pesq">Termo de pesquisa</label>
                        <input
                            type="text"
                            id="pesq"
                            name="pesq"
                            class="form-control gestores-control"
                            value="{{ old('pesq', $pesq ?? '') }}"
                            placeholder="Digite o nome, e-mail ou status..."
                        >
                    </div>

                    <div class="gestores-search-select">
                        <label for="pesq2">Pesquisar por</label>
                        <select id="pesq2" name="pesq2" class="form-select gestores-control">
                            <option value="1" {{ old('pesq2', $pesq2 ?? '1') == '1' ? 'selected' : '' }}>
                                Nome
                            </option>
                            <option value="2" {{ old('pesq2', $pesq2 ?? '') == '2' ? 'selected' : '' }}>
                                E-mail
                            </option>
                            <option value="3" {{ old('pesq2', $pesq2 ?? '') == '3' ? 'selected' : '' }}>
                                Status
                            </option>
                        </select>
                    </div>

                    <div class="gestores-search-actions">
                        <button type="submit" id="btn" name="btn" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-search"></i>
                            Pesquisar
                        </button>

                        <a href="{{ route('tela_usuarios_cadastro') }}" class="hcp-btn hcp-btn-outline">
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>
                    </div>
                </div>
            </form>
        </section>

        {{-- Listagem --}}
        <section class="hcp-card gestores-list-card">
            <div class="gestores-list-header">
                <div class="gestores-section-heading">
                    <div class="gestores-section-icon">
                        <i class="bi bi-list-ul"></i>
                    </div>

                    <div>
                        <h2>Lista de gestores</h2>
                        <p>Gestores encontrados para consulta e manutenção.</p>
                    </div>
                </div>

                @if (method_exists($gestores, 'total'))
                    <span class="gestores-count">
                        {{ $gestores->total() }}
                        {{ $gestores->total() === 1 ? 'registro' : 'registros' }}
                    </span>
                @endif
            </div>

            <div class="table-responsive gestores-table-wrapper">
                <table class="table gestores-table" id="my_table">
                    <thead>
                        <tr>
                            <th scope="col">Nome</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">Nível</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="gestores-action-column">Alterar</th>
                            <th scope="col" class="gestores-action-column">Excluir</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($gestores as $gestor)
                            <tr>
                                <td class="gestores-name-cell">
                                    {{ $gestor->nome }}
                                </td>

                                <td class="gestores-email-cell">
                                    {{ $gestor->email }}
                                </td>

                                <td>
                                    {{ $gestor->nivel }}
                                </td>

                                <td>
                                    <span class="gestores-status">
                                        {{ $gestor->status }}
                                    </span>
                                </td>

                                <td class="gestores-action-column">
                                    <a
                                        href="{{ route('alterarGestor', $gestor->id) }}"
                                        class="gestores-action-btn gestores-edit-btn"
                                        aria-label="Alterar gestor {{ $gestor->nome }}"
                                        title="Alterar gestor"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                </td>

                                <td class="gestores-action-column">
                                    <a
                                        href="{{ route('deleteGestor', $gestor->id) }}"
                                        class="gestores-action-btn gestores-delete-btn"
                                        aria-label="Excluir gestor {{ $gestor->nome }}"
                                        title="Excluir gestor"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="gestores-empty-state">
                                        <div class="gestores-empty-icon">
                                            <i class="bi bi-person-lines-fill"></i>
                                        </div>

                                        <h3>Nenhum gestor encontrado</h3>
                                        <p>
                                            Não há gestores para exibir com os critérios informados.
                                        </p>

                                        <a href="{{ route('novoGestor') }}" class="hcp-btn hcp-btn-primary">
                                            <i class="bi bi-plus-circle"></i>
                                            Cadastrar gestor
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($gestores, 'links') && $gestores->hasPages())
                <div class="gestores-pagination listagem-paginacao">
                    {{ $gestores->links() }}
                </div>
            @endif
        </section>

    </div>
@endsection
