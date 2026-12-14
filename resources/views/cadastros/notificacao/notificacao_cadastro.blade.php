@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notificacao.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir notificação?'])

@section('content')
<div class="hcp-container notificacao-container">

    {{-- Cabeçalho --}}
    <div class="notificacao-heading">
        <div class="notificacao-heading-content">
            <div class="notificacao-heading-icon">
                <i class="bi bi-bell"></i>
            </div>

            <div>
                <span class="notificacao-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Cadastro de Notificações</h1>

                <p>
                    Consulte, cadastre e gerencie as notificações do sistema.
                </p>
            </div>
        </div>

        <a
            href="{{ route('tela_notificacao_novo') }}"
            class="hcp-btn hcp-btn-primary notificacao-new-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Nova notificação
        </a>
    </div>

    {{-- Pesquisa --}}
    <div class="hcp-card notificacao-search-card">
        <div class="hcp-card-header notificacao-card-header">
            <div class="notificacao-section-icon">
                <i class="bi bi-search"></i>
            </div>

            <div>
                <h2>Pesquisar notificações</h2>
                <p>Utilize o nome para localizar um registro.</p>
            </div>
        </div>

        <div class="hcp-card-body">
            <form
                action="{{ route('tela_notificacao_pesquisa') }}"
                method="POST"
                class="notificacao-search-form"
            >
                @csrf

                <div class="notificacao-search-field">
                    <label for="pesq" class="hcp-form-label">
                        Termo da pesquisa
                    </label>

                    <input
                        type="text"
                        id="pesq"
                        name="pesq"
                        class="hcp-form-control"
                        placeholder="Digite o nome da notificação"
                        value="{{ old('pesq', $pesq ?? '') }}"
                    >
                </div>

                <div class="notificacao-search-type">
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

                <div class="notificacao-search-actions">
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
    </div>

    {{-- Listagem --}}
    <div class="hcp-card notificacao-list-card">
        <div class="hcp-card-header notificacao-card-header notificacao-list-header">
            <div class="notificacao-section-icon">
                <i class="bi bi-list-ul"></i>
            </div>

            <div>
                <h2>Notificações cadastradas</h2>
                <p>Registros disponíveis para consulta e manutenção.</p>
            </div>

            <span class="notificacao-count">
                {{ count($notificacao) }}
                {{ count($notificacao) === 1 ? 'registro' : 'registros' }}
            </span>
        </div>

        <div class="hcp-card-body notificacao-table-body">
            <div class="table-responsive">
                <table class="table hcp-table notificacao-table" id="my_table">
                    <thead>
                        <tr>
                            <th scope="col">Nome</th>
                            <th scope="col" class="notificacao-actions-column">
                                Ações
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($notificacao as $item)
                            <tr>
                                <td>
                                    <div class="notificacao-description">
                                        <span class="notificacao-row-icon">
                                            <i class="bi bi-bell"></i>
                                        </span>

                                        <span>{{ $item->descricao }}</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="notificacao-row-actions">
                                        <a
                                            href="{{ route('tela_notificacao_alterar', $item->id) }}"
                                            class="notificacao-action-btn notificacao-edit-btn"
                                            aria-label="Alterar notificação {{ $item->descricao }}"
                                            title="Alterar notificação"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Alterar</span>
                                        </a>

                                        <a
                                            href="{{ route('tela_notificacao_excluir', $item->id) }}"
                                            class="notificacao-action-btn notificacao-delete-btn"
                                            aria-label="Excluir notificação {{ $item->descricao }}"
                                            title="Excluir notificação"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            <span>Excluir</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">
                                    <div class="notificacao-empty-state">
                                        <div class="notificacao-empty-icon">
                                            <i class="bi bi-inbox"></i>
                                        </div>

                                        <h3>Nenhuma notificação encontrada</h3>

                                        <p>
                                            Não há registros para exibir com os critérios informados.
                                        </p>

                                        <a
                                            href="{{ route('tela_notificacao_novo') }}"
                                            class="hcp-btn hcp-btn-primary"
                                        >
                                            <i class="bi bi-plus-circle"></i>
                                            Cadastrar notificação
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

<style>
	#main-content {
		padding-top: 0px;
		padding-bottom: 0px;
	}
</style>