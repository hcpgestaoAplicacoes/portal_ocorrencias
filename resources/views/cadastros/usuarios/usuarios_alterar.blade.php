@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/usuario-editar.css') }}">
@endpush

@section('content')
<div class="hcp-container usuario-editar-container">

    {{-- Cabeçalho --}}
    <header class="usuario-editar-heading">
        <div class="usuario-editar-heading-content">
            <div class="usuario-editar-heading-icon">
                <i class="bi bi-person-gear"></i>
            </div>

            <div class="usuario-editar-heading-text">
                <span class="usuario-editar-eyebrow">GESTÃO DE ACESSOS</span>
                <h1>Alterar Usuário</h1>
                <p>Atualize os dados, a função e a unidade do usuário cadastrado.</p>
            </div>
        </div>
    </header>

    @include('cadastros.classificacao_dano.alertas')

    {{-- Formulário --}}
    <section class="hcp-card usuario-editar-card">

        <div class="usuario-editar-card-header">
            <div class="usuario-editar-card-header-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h2>Dados do usuário</h2>
                <p>Confira e atualize as informações da conta.</p>
            </div>
        </div>

        <div class="usuario-editar-card-body">
            <form
                action="{{ route('update_usuarios', $usuarios[0]->id) }}"
                method="POST"
                class="usuario-editar-form"
                novalidate
            >
                @csrf

                <div class="usuario-editar-fields">

                    {{-- Nome --}}
                    <div class="usuario-editar-group">
                        <label for="name" class="usuario-editar-label">
                            Nome
                            <span class="usuario-editar-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control usuario-editar-control"
                            value="{{ old('name', $usuarios[0]->name) }}"
                            placeholder="Informe o nome do usuário"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >
                    </div>

                    {{-- E-mail --}}
                    <div class="usuario-editar-group">
                        <label for="email" class="usuario-editar-label">
                            E-mail
                            <span class="usuario-editar-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control usuario-editar-control"
                            value="{{ old('email', $usuarios[0]->email) }}"
                            placeholder="Informe o e-mail do usuário"
                            maxlength="255"
                            autocomplete="email"
                            required
                        >
                    </div>

                    {{-- Função --}}
                    <div class="usuario-editar-group">
                        <label for="funcao_id" class="usuario-editar-label">
                            Função
                            <span class="usuario-editar-required" aria-hidden="true">*</span>
                        </label>

                        <select
                            id="funcao_id"
                            name="funcao_id"
                            class="form-select usuario-editar-control"
                            required
                        >
                            <option value="1" @selected(old('funcao_id', $usuarios[0]->funcao_id) == 1)>
                                Administrador
                            </option>

                            <option value="2" @selected(old('funcao_id', $usuarios[0]->funcao_id) == 2)>
                                Gestor
                            </option>

                            <option value="3" @selected(old('funcao_id', $usuarios[0]->funcao_id) == 3)>
                                Qualidade
                            </option>

                            <option value="4" @selected(old('funcao_id', $usuarios[0]->funcao_id) == 4)>
                                Gestor Imediato
                            </option>
                        </select>

                        {{-- Gestão de Risco --}}
                        <div
                            id="usuario-editar-risk-wrapper"
                            class="usuario-editar-risk-wrapper"
                            @if (old('funcao_id', $usuarios[0]->funcao_id) != 3) hidden @endif
                        >
                            <label for="gestao_risco" class="usuario-editar-risk-label">
                                <input
                                    type="checkbox"
                                    id="gestao_risco"
                                    name="gestao_risco"
                                    value="1"
                                    class="form-check-input"
                                    @checked(old('funcao_id') !== null ? old('gestao_risco') : $usuarios[0]->gestao_risco)
                                >

                                <span>Gestão de Risco</span>
                            </label>
                        </div>
                    </div>

                    {{-- Unidade --}}
                    <div class="usuario-editar-group">
                        <label for="unidade_id" class="usuario-editar-label">
                            Unidade
                            <span class="usuario-editar-required" aria-hidden="true">*</span>
                        </label>

                        <select
                            id="unidade_id"
                            name="unidade_id"
                            class="form-select usuario-editar-control"
                            required
                        >
                            <option value="">Selecione uma unidade</option>

                            @foreach ($unidades as $unidade)
                                <option
                                    value="{{ $unidade->id }}"
                                    @selected(old('unidade_id', $usuarios[0]->unidade_id) == $unidade->id)
                                >
                                    {{ $unidade->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- Painel de alteração de senha --}}
                <div class="usuario-editar-password-panel">
                    <div class="usuario-editar-password-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <div class="usuario-editar-password-content">
                        <strong>Precisa alterar a senha?</strong>
                        <p>A alteração de senha é realizada em uma tela separada.</p>
                    </div>

                    <a
                        href="{{ route('tela_usuarios_alterar_senha', $usuarios[0]->id) }}"
                        class="hcp-btn hcp-btn-outline usuario-editar-password-btn"
                    >
                        <i class="bi bi-key"></i>
                        Alterar senha
                    </a>
                </div>

                {{-- Campos ocultos --}}

                {{-- Rodapé --}}
                <footer class="usuario-editar-footer">
                    <div class="usuario-editar-legend">
                        <span class="usuario-editar-required">*</span>
                        Campos obrigatórios
                    </div>

                    <div class="usuario-editar-actions">
                        <a
                            href="{{ route('tela_usuarios_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-check2-circle"></i>
                            Salvar alterações
                        </button>
                    </div>
                </footer>

            </form>
        </div>
    </section>
</div>

<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const funcao = document.getElementById('funcao_id');
    const riskWrapper = document.getElementById('usuario-editar-risk-wrapper');

    if (!funcao || !riskWrapper) {
        return;
    }

    function atualizarGestaoRisco() {
        riskWrapper.hidden = funcao.value !== '3';
    }

    funcao.addEventListener('change', atualizarGestaoRisco);
    atualizarGestaoRisco();
});
</script>
@endsection
