@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/usuario-cadastro.css') }}">
@endpush

@section('content')
<div class="hcp-container usuario-cadastro-container">

    {{-- Cabeçalho --}}
    <header class="usuario-cadastro-heading">
        <div class="usuario-cadastro-heading-content">
            <div class="usuario-cadastro-heading-icon">
                <i class="bi bi-person-plus"></i>
            </div>

            <div class="usuario-cadastro-heading-text">
                <span class="usuario-cadastro-eyebrow">GESTÃO DE ACESSOS</span>
                <h1>Cadastrar Novo Usuário</h1>
                <p>Preencha os dados para criar uma nova conta de acesso ao sistema.</p>
            </div>
        </div>
    </header>

    @include('cadastros.classificacao_dano.alertas')

    {{-- Formulário --}}
    <section class="hcp-card usuario-cadastro-card">

        <div class="usuario-cadastro-card-header">
            <div class="usuario-cadastro-card-header-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h2>Dados do usuário</h2>
                <p>Informe os dados pessoais e as permissões de acesso.</p>
            </div>
        </div>

        <div class="usuario-cadastro-card-body">
            <form
                action="{{ route('store_usuarios') }}"
                method="POST"
                class="usuario-cadastro-form"
                novalidate
            >
                @csrf

                <div class="usuario-cadastro-fields">

                    {{-- Nome --}}
                    <div class="usuario-cadastro-group">
                        <label for="name" class="usuario-cadastro-label">
                            Nome
                            <span class="usuario-cadastro-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control usuario-cadastro-control"
                            value="{{ old('name') }}"
                            placeholder="Informe o nome do usuário"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >
                    </div>

                    {{-- E-mail --}}
                    <div class="usuario-cadastro-group">
                        <label for="email" class="usuario-cadastro-label">
                            E-mail
                            <span class="usuario-cadastro-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control usuario-cadastro-control"
                            value="{{ old('email') }}"
                            placeholder="Informe o e-mail do usuário"
                            maxlength="255"
                            autocomplete="email"
                            required
                        >
                    </div>

                    {{-- Função --}}
                    <div class="usuario-cadastro-group">
                        <label for="funcao_id" class="usuario-cadastro-label">
                            Função
                            <span class="usuario-cadastro-required" aria-hidden="true">*</span>
                        </label>

                        <select
                            id="funcao_id"
                            name="funcao_id"
                            class="form-select usuario-cadastro-control"
                            required
                        >
                            <option value="">Selecione uma função</option>

                            <option value="1" @selected(old('funcao_id') == 1)>
                                Administrador
                            </option>

                            <option value="2" @selected(old('funcao_id') == 2)>
                                Gestor
                            </option>

                            <option value="3" @selected(old('funcao_id') == 3)>
                                Qualidade
                            </option>

                            <option value="4" @selected(old('funcao_id') == 4)>
                                Gestor Imediato
                            </option>
                        </select>

                        {{-- Gestão de Risco: disponível para Qualidade --}}
                        <div
                            id="usuario-cadastro-risk-wrapper"
                            class="usuario-cadastro-risk-wrapper"
                            @if (old('funcao_id') != 3) hidden @endif
                        >
                            <label for="gestao_risco" class="usuario-cadastro-risk-label">
                                <input
                                    type="checkbox"
                                    id="gestao_risco"
                                    name="gestao_risco"
                                    value="1"
                                    class="form-check-input"
                                    @checked(old('gestao_risco'))
                                >

                                <span>Gestão de Risco</span>
                            </label>
                        </div>
                    </div>

                    {{-- Unidade --}}
                    <div class="usuario-cadastro-group">
                        <label for="unidade_id" class="usuario-cadastro-label">
                            Unidade
                            <span class="usuario-cadastro-required" aria-hidden="true">*</span>
                        </label>

                        <select
                            id="unidade_id"
                            name="unidade_id"
                            class="form-select usuario-cadastro-control"
                            required
                        >
                            <option value="">Selecione uma unidade</option>

                            @foreach ($unidades as $unidade)
                                <option
                                    value="{{ $unidade->id }}"
                                    @selected(old('unidade_id') == $unidade->id)
                                >
                                    {{ $unidade->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Senha --}}
                    <div class="usuario-cadastro-group">
                        <label for="password" class="usuario-cadastro-label">
                            Senha
                            <span class="usuario-cadastro-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control usuario-cadastro-control"
                            placeholder="Crie uma senha"
                            autocomplete="new-password"
                            required
                        >

                        <small class="usuario-cadastro-help">
                            Informe uma senha conforme os requisitos do sistema.
                        </small>
                    </div>

                    {{-- Confirmar senha --}}
                    <div class="usuario-cadastro-group">
                        <label for="password_confirmation" class="usuario-cadastro-label">
                            Confirmar senha
                            <span class="usuario-cadastro-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control usuario-cadastro-control"
                            placeholder="Digite novamente a senha"
                            autocomplete="new-password"
                            aria-describedby="usuario-cadastro-password-error"
                            required
                        >

                        <small
                            id="usuario-cadastro-password-error"
                            class="usuario-cadastro-password-error"
                            aria-live="polite"
                            hidden
                        ></small>
                    </div>

                </div>

                {{-- Campos ocultos --}}

                {{-- Rodapé --}}
                <footer class="usuario-cadastro-footer">
                    <div class="usuario-cadastro-legend">
                        <span class="usuario-cadastro-required">*</span>
                        Campos obrigatórios
                    </div>

                    <div class="usuario-cadastro-actions">
                        <a
                            href="{{ route('tela_usuarios_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-person-check"></i>
                            Cadastrar usuário
                        </button>
                    </div>
                </footer>
            </form>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.usuario-cadastro-form');
    const funcao = document.getElementById('funcao_id');
    const riskWrapper = document.getElementById('usuario-cadastro-risk-wrapper');
    const senha = document.getElementById('password');
    const confirmarSenha = document.getElementById('password_confirmation');
    const mensagem = document.getElementById('usuario-cadastro-password-error');

    if (funcao && riskWrapper) {
        function atualizarGestaoRisco() {
            riskWrapper.hidden = funcao.value !== '3';
        }

        funcao.addEventListener('change', atualizarGestaoRisco);
        atualizarGestaoRisco();
    }

    if (!form || !senha || !confirmarSenha || !mensagem) {
        return;
    }

    let timeoutValidacao = null;
    let ultimoEstadoInvalido = false;

    function animarCampo() {
        confirmarSenha.classList.remove('usuario-cadastro-shake');
        void confirmarSenha.offsetWidth;
        confirmarSenha.classList.add('usuario-cadastro-shake');
    }

    function validarSenhas() {
        const preenchidas =
            senha.value !== '' && confirmarSenha.value !== '';

        const diferentes =
            preenchidas && senha.value !== confirmarSenha.value;

        confirmarSenha.setCustomValidity(
            diferentes ? 'As senhas não coincidem.' : ''
        );

        confirmarSenha.classList.toggle('is-invalid', diferentes);

        mensagem.textContent = diferentes
            ? 'As senhas informadas não coincidem.'
            : '';

        mensagem.hidden = !diferentes;

        if (diferentes && !ultimoEstadoInvalido) {
            animarCampo();
        }

        ultimoEstadoInvalido = diferentes;

        return !diferentes;
    }

    function agendarValidacao() {
        clearTimeout(timeoutValidacao);
        timeoutValidacao = setTimeout(validarSenhas, 800);
    }

    senha.addEventListener('input', agendarValidacao);
    confirmarSenha.addEventListener('input', agendarValidacao);

    confirmarSenha.addEventListener('animationend', function () {
        confirmarSenha.classList.remove('usuario-cadastro-shake');
    });

});
</script>
@endsection
