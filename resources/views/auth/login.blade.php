@extends('layouts.app3')

@section('content')
    <div class="login-page">

        <div class="login-header">
            <h2>Acesso ao sistema</h2>
            <p>Entre com suas credenciais para continuar.</p>
        </div>

        <div class="login-card">
            <div class="login-card-header">
                <div class="login-card-header-icon">
                    <i class="bi bi-person-lock"></i>
                </div>

                <div>
                    <h2>Login</h2>
                    <p>Informe seu e-mail e sua senha.</p>
                </div>
            </div>

            <div class="login-card-body">

                @if ($errors->any())
                    <div class="hcp-alert hcp-alert-error login-alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <div>
                            <strong>Não foi possível realizar o acesso.</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="hcp-form-group">
                        <label for="email" class="hcp-form-label">
                            E-mail <span class="login-required">*</span>
                        </label>

                        <div class="login-input-wrapper">
                            <i class="bi bi-envelope"></i>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="hcp-form-control login-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="seu.email@hcp.org.br"
                                required
                                autocomplete="email"
                                autofocus
                            >
                        </div>

                        @error('email')
                            <span class="login-field-error" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="hcp-form-group">
                        <label for="password" class="hcp-form-label">
                            Senha <span class="login-required">*</span>
                        </label>

                        <div class="login-input-wrapper">
                            <i class="bi bi-lock"></i>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="hcp-form-control login-input @error('password') is-invalid @enderror"
                                placeholder="Digite sua senha"
                                required
                                autocomplete="current-password"
                            >

                            <button
                                type="button"
                                class="login-password-toggle"
                                id="togglePassword"
                                aria-label="Mostrar senha"
                                title="Mostrar senha"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        @error('password')
                            <span class="login-field-error" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="login-form-options">
                        @if (Route::has('emailReset'))
                            <a href="{{ route('telaEmail') }}" class="login-forgot-password">
                                <i class="bi bi-question-circle"></i>
                                Esqueceu sua senha?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="hcp-btn hcp-btn-primary login-submit">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Entrar no sistema
                    </button>
                </form>
            </div>

            <div class="login-card-footer">
                <i class="bi bi-shield-check"></i>
                Acesso restrito a usuários autorizados
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');

            if (togglePassword && password) {
                togglePassword.addEventListener('click', function () {
                    const showing = password.type === 'text';

                    password.type = showing ? 'password' : 'text';

                    const icon = this.querySelector('i');
                    icon.classList.toggle('bi-eye', showing);
                    icon.classList.toggle('bi-eye-slash', !showing);

                    this.setAttribute(
                        'aria-label',
                        showing ? 'Mostrar senha' : 'Ocultar senha'
                    );

                    this.setAttribute(
                        'title',
                        showing ? 'Mostrar senha' : 'Ocultar senha'
                    );
                });
            }
        });
    </script>
@endsection

<style>
    #main-content {
        padding-bottom: 0px;
    }
</style>