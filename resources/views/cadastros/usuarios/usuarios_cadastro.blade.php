@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
@endpush

@section('content')
<div class="hcp-container usuarios-container">

    {{-- Cabeçalho --}}
    <header class="usuarios-heading">
        <div class="usuarios-heading-content">
            <div class="usuarios-heading-icon">
                <i class="bi bi-people"></i>
            </div>

            <div class="usuarios-heading-text">
                <span class="usuarios-eyebrow">
                    GESTÃO DE ACESSOS
                </span>

                <h1>Cadastro de Usuários</h1>

                <p>
                    Gerencie os usuários, consulte seus dados e acompanhe seus status.
                </p>
            </div>
        </div>

        <a
            href="{{ route('tela_usuarios_novo') }}"
            class="hcp-btn hcp-btn-primary usuarios-new-btn"
        >
            <i class="bi bi-plus-lg"></i>
            Novo Usuário
        </a>
    </header>

    @include('cadastros.classificacao_dano.alertas')

    {{-- Pesquisa --}}
    <section class="hcp-card usuarios-search-card">

        <div class="usuarios-card-header">
            <div class="usuarios-card-header-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar usuários</h2>
                <p>Informe o nome para localizar um registro.</p>
            </div>
        </div>

        <div class="usuarios-card-body">
            <form
                action="{{ route('tela_usuarios_pesquisa') }}"
                method="POST"
                class="usuarios-search-form"
                novalidate
            >
                @csrf

                <div class="usuarios-search-field">
                    <label for="pesq" class="usuarios-label">
                        Nome
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="form-control"
                        value="{{ old('pesq', $pesq ?? '') }}"
                        placeholder="Digite o nome para pesquisar..."
                        autocomplete="off"
                    >
                </div>

                <div class="usuarios-filter-field">
                    <label for="pesq2" class="usuarios-label">
                        Pesquisar por
                    </label>

                    <select
                        id="pesq2"
                        name="pesq2"
                        class="form-select"
                    >
                        <option
                            value="1"
                            @selected(old('pesq2', $pesq2 ?? '1') == '1')
                        >
                            NOME
                        </option>
                    </select>
                </div>

                <div class="usuarios-search-actions">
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
                        href="{{ route('cadastroGestores') }}"
                        class="hcp-btn hcp-btn-outline usuarios-managers-btn"
                    >
                        <i class="bi bi-person-badge"></i>
                        Gestores
                    </a>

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
    <section class="hcp-card usuarios-list-card">

        <div class="usuarios-card-header usuarios-list-header">
            <div class="usuarios-card-header-icon">
                <i class="bi bi-list-ul"></i>
            </div>

            <div class="usuarios-list-title">
                <h2>Usuários cadastrados</h2>
                <p>Visualize, altere, ative ou inative os usuários disponíveis.</p>
            </div>

            <span class="usuarios-count">
                <i class="bi bi-collection"></i>
                {{ count($usuarios) }}
                {{ count($usuarios) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="usuarios-table-wrapper">
            <table class="hcp-table usuarios-table" id="my_table">
                <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col">E-mail</th>
                        <th scope="col" class="usuarios-status-column">
                            Status
                        </th>
                        <th scope="col" class="usuarios-action-column">
                            Alterar
                        </th>
                        <th scope="col" class="usuarios-action-column">
                            Ativar/Inativar
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td class="usuarios-name">
                                {{ $usuario->name }}
                            </td>

                            <td class="usuarios-email">
                                {{ $usuario->email }}
                            </td>

                            <td class="usuarios-status-column">
                                @if ($usuario->status == \App\Models\User::STATUS_ATIVO)
                                    <span class="usuarios-status usuarios-status-active">
                                        <span class="usuarios-status-dot"></span>
                                        Ativo
                                    </span>
                                @else
                                    <span class="usuarios-status usuarios-status-inactive">
                                        <span class="usuarios-status-dot"></span>
                                        Inativo
                                    </span>
                                @endif
                            </td>

                            <td class="usuarios-action-column">
                                <a
                                    href="{{ route('tela_usuarios_alterar', $usuario->id) }}"
                                    class="usuarios-action-btn usuarios-action-edit"
                                    aria-label="Alterar usuário {{ $usuario->name }}"
                                    title="Alterar usuário"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>

                            <td class="usuarios-action-column">
                                <a
                                    href="{{ route('tela_usuarios_excluir', $usuario->id) }}"
                                    class="usuarios-action-btn usuarios-action-delete"
                                    aria-label="{{ $usuario->status == \App\Models\User::STATUS_ATIVO ? 'Inativar' : 'Ativar' }} usuário {{ $usuario->name }}"
                                    title="{{ $usuario->status == \App\Models\User::STATUS_ATIVO ? 'Inativar' : 'Ativar' }} usuário"
                                >
                                    <i class="bi {{ $usuario->status == \App\Models\User::STATUS_ATIVO ? 'bi-person-dash' : 'bi-person-check' }}"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="usuarios-empty-state">
                                    <div class="usuarios-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <strong>Nenhum usuário encontrado</strong>

                                    <p>
                                        Não existem registros para exibir com os critérios atuais.
                                    </p>

                                    <a
                                        href="{{ route('tela_usuarios_novo') }}"
                                        class="hcp-btn hcp-btn-primary"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                        Cadastrar usuário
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
