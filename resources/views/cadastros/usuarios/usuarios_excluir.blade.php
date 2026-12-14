@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/usuario-excluir.css') }}">
@endpush

@section('content')
    @php
        $usuario = $usuarios[0];

        $funcoes = [
            1 => 'Administrador',
            2 => 'Gestor',
            3 => 'Qualidade',
            4 => 'Gestor Imediato',
        ];

        $nomeFuncao = $funcoes[$usuario->funcao_id] ?? 'Não identificada';
        $acao = $usuario->status == \App\Models\User::STATUS_ATIVO ? 'Inativar' : 'Ativar';
    @endphp

    <div class="hcp-container usuario-excluir-container">

        {{-- Cabeçalho --}}
        <header class="usuario-excluir-heading">
            <div class="usuario-excluir-heading-content">
                <div class="usuario-excluir-heading-icon">
                    <i class="bi bi-person-x"></i>
                </div>

                <div>
                    <span class="usuario-excluir-eyebrow" style="color: var(--hcp-primary);">
                        CADASTROS OPERACIONAIS
                    </span>

                    <h1>{{ $acao }} usuário</h1>

                    <p>
                        Consulte os dados e confirme a {{ strtolower($acao) === 'ativar' ? 'ativação' : 'inativação' }}
                        do usuário selecionado.
                    </p>
                </div>
            </div>
        </header>

        @include('cadastros.classificacao_dano.alertas')

        {{-- Formulário --}}
        <section class="hcp-card usuario-excluir-card">

            <div class="usuario-excluir-card-header">
                <div class="usuario-excluir-card-header-icon">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <h2>Dados do usuário</h2>
                    <p>Confira as informações antes de confirmar a operação.</p>
                </div>
            </div>

            <div class="usuario-excluir-card-body">
                <form
                    action="{{ route('destroy_usuarios', $usuario->id) }}"
                    method="POST"
                    class="usuario-excluir-form"
                    data-confirmar-status
                    data-acao="{{ $acao }}"
                    data-nome="{{ $usuario->name }}"
                >
                    @csrf

                    <div class="usuario-excluir-fields">

                        <div class="usuario-excluir-field">
                            <label for="usuario-excluir-name">
                                Nome completo
                            </label>

                            <input
                                type="text"
                                id="usuario-excluir-name"
                                class="form-control usuario-excluir-control"
                                value="{{ $usuario->name }}"
                                readonly
                            >
                        </div>

                        <div class="usuario-excluir-field">
                            <label for="usuario-excluir-email">
                                E-mail
                            </label>

                            <input
                                type="email"
                                id="usuario-excluir-email"
                                class="form-control usuario-excluir-control"
                                value="{{ $usuario->email }}"
                                readonly
                            >
                        </div>

                        <div class="usuario-excluir-field">
                            <label for="usuario-excluir-funcao">
                                Função
                            </label>

                            <input
                                type="text"
                                id="usuario-excluir-funcao"
                                class="form-control usuario-excluir-control"
                                value="{{ $nomeFuncao }}"
                                readonly
                            >
                        </div>

                    </div>

                    {{-- Confirmação --}}
                    <div class="usuario-excluir-confirmation">
                        <div class="usuario-excluir-confirmation-icon">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>

                        <div>
                            <h3>Confirmar operação</h3>

                            <p>
                                Deseja realmente {{ strtolower($acao) }} este usuário?
                                Confira os dados acima antes de continuar.
                            </p>
                        </div>
                    </div>

                    {{-- Ações --}}
                    <footer class="usuario-excluir-footer">
                        <a
                            href="{{ route('tela_usuarios_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button
                            type="submit"
                            id="Salvar"
                            name="Salvar"
                            class="hcp-btn hcp-btn-primary usuario-excluir-submit"
                        >
                            <i class="bi bi-person-check"></i>
                            {{ $acao }} usuário
                        </button>
                    </footer>
                </form>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('[data-confirmar-status]');
    if (!formulario) return;

    formulario.addEventListener('submit', async (event) => {
        if (formulario.dataset.confirmado === 'true') return;
        event.preventDefault();

        const acao = formulario.dataset.acao;
        const mensagem = `Deseja ${acao.toLowerCase()} o usuário ${formulario.dataset.nome}?`;
        const confirmado = window.Swal
            ? (await window.Swal.fire({
                icon: 'question',
                title: `${acao} usuário?`,
                text: mensagem,
                showCancelButton: true,
                confirmButtonText: `Sim, ${acao.toLowerCase()}`,
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'hcp-alert-popup',
                    confirmButton: 'hcp-alert-button',
                    cancelButton: 'hcp-alert-button hcp-alert-button-secondary',
                },
            })).isConfirmed
            : window.confirm(mensagem);

        if (confirmado) {
            formulario.dataset.confirmado = 'true';
            formulario.requestSubmit ? formulario.requestSubmit() : formulario.submit();
        }
    });
});
</script>
@endpush
