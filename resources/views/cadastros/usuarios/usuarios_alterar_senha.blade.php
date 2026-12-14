@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/usuario-senha-form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/usuarios-form.css') }}">
@endpush

@section('content')
<div class="hcp-container usuarios-senha-form-container">

    {{-- Cabeçalho --}}
    <header class="usuarios-senha-form-heading">
        <div class="usuarios-senha-form-heading-content">
            <div class="usuarios-senha-form-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

            <div class="usuarios-senha-form-heading-text">
                <span class="usuarios-senha-form-eyebrow">GESTÃO DE ACESSOS</span>
                <h1>Alterar Senha do Usuário</h1>
                <p>Defina uma nova senha para a conta do usuário selecionado.</p>
            </div>
        </div>
    </header>

    @include('cadastros.classificacao_dano.alertas')

    {{-- Formulário --}}
    <section class="hcp-card usuarios-senha-form-card">
        <div class="usuarios-senha-form-card-header">
            <div class="usuarios-senha-form-card-header-icon">
                <i class="bi bi-key"></i>
            </div>

            <div>
                <h2>Credenciais de acesso</h2>
                <p>Informe e confirme a nova senha do usuário.</p>
            </div>
        </div>

        <div class="usuarios-senha-form-card-body">
            <form
                action="{{ route('update_usuarios_senha', $usuarios[0]->id) }}"
                method="POST"
                class="usuarios-senha-form"
                novalidate
            >
                @csrf

                <div class="usuarios-senha-form-fields">
                    {{-- Nova senha --}}
                    <div class="usuarios-senha-form-group">
                        <label for="password" class="hcp-form-label usuarios-senha-form-label">
                            Nova senha
                            <span class="usuarios-senha-form-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control hcp-form-control usuarios-senha-form-control @error('password') is-invalid @enderror"
                            placeholder="Digite a nova senha"
                            autocomplete="new-password"
                            required
                        >

                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror

                        <small class="usuarios-senha-form-help">
                            Escolha uma senha segura conforme os requisitos do sistema.
                        </small>
                    </div>

                    {{-- Confirmar senha --}}
                    <div class="usuarios-senha-form-group">
                        <label for="password_confirmation" class="hcp-form-label usuarios-senha-form-label">
                            Confirmar nova senha
                            <span class="usuarios-senha-form-required" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control hcp-form-control usuarios-senha-form-control"
                            placeholder="Digite novamente a nova senha"
                            autocomplete="new-password"
                            aria-describedby="password-confirmation-error"
                            required
                        >

                        <small
                            id="password-confirmation-error"
                            class="usuarios-senha-form-help"
                            aria-live="polite"
                            hidden
                        ></small>
                    </div>
                </div>

                {{-- Campos ocultos --}}

                {{-- Rodapé --}}
                <footer class="usuarios-senha-form-footer">
                    <div class="usuarios-senha-form-legend">
                        <span class="usuarios-senha-form-required">*</span>
                        Campos obrigatórios
                    </div>

                    <div class="usuarios-senha-form-actions">
                        <a
                            href="{{ route('tela_usuarios_alterar', $usuarios[0]->id) }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-check2-circle"></i>
                            Salvar nova senha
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
		const senha = document.getElementById('password');
		const confirmarSenha = document.getElementById('password_confirmation');
		const mensagem = document.getElementById('password-confirmation-error');

		if (!senha || !confirmarSenha || !mensagem) {
			return;
		}

		let timeoutValidacao = null;

		function animarCampo() {
			confirmarSenha.classList.remove('usuarios-senha-shake');
			void confirmarSenha.offsetWidth;
			confirmarSenha.classList.add('usuarios-senha-shake');
		}

		function validarSenhas() {
			const preenchidas =
				senha.value !== '' && confirmarSenha.value !== '';

			const diferentes =
				preenchidas && senha.value !== confirmarSenha.value;

			confirmarSenha.setCustomValidity(
				diferentes ? 'As senhas não são iguais.' : ''
			);

			confirmarSenha.classList.toggle('is-invalid', diferentes);

			mensagem.textContent = diferentes
				? 'As senhas informadas não coincidem.'
				: '';

			mensagem.hidden = !diferentes;

			if (diferentes) {
				animarCampo();
			}
		}

		function agendarValidacao() {
			clearTimeout(timeoutValidacao);

			// Aguarda o usuário terminar de digitar.
			timeoutValidacao = setTimeout(validarSenhas, 800);
		}

		senha.addEventListener('input', agendarValidacao);
		confirmarSenha.addEventListener('input', agendarValidacao);

		confirmarSenha.addEventListener('animationend', function () {
			confirmarSenha.classList.remove('usuarios-senha-shake');
		});
	});
</script>
@endsection
