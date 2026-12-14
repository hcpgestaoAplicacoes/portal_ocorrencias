@extends('layouts.app3')

@section('content')
    <div class="reset-email-page">

        <div class="reset-email-heading">
            <h2>Recuperação de senha</h2>
            <p>Receba as instruções para redefinir sua senha por e-mail.</p>
        </div>

        <div class="reset-email-card">

            <div class="reset-email-card-header">
                <div class="reset-email-card-icon">
                    <i class="bi bi-key"></i>
                </div>

                <div>
                    <h2>Redefinir acesso</h2>
                    <p>Informe o e-mail vinculado à sua conta.</p>
                </div>
            </div>

            <div class="reset-email-card-body">

                @if ($errors->any())
                    <div class="hcp-alert hcp-alert-error reset-email-alert">
                        <i class="bi bi-exclamation-circle"></i>

                        <div>
                            <strong>Verifique os dados informados.</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if (session('status'))
                    <div class="hcp-alert hcp-alert-success reset-email-alert" role="alert">
                        <i class="bi bi-check-circle"></i>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                <div class="reset-email-info">
                    <i class="bi bi-info-circle"></i>
                    <span>Digite o e-mail cadastrado no sistema. Se a solicitação for válida, você receberá as instruções para redefinir sua senha.</span>
                </div>

                <form method="POST" action="{{ route('emailReset') }}">
                    @csrf

                    <div class="hcp-form-group">
                        <label for="email" class="hcp-form-label">
                            E-mail cadastrado <span class="reset-email-required">*</span>
                        </label>

                        <div class="reset-email-input-wrapper">
                            <i class="bi bi-envelope"></i>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="hcp-form-control reset-email-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="seu.email@hcpgestao.org.br"
                                required
                                autocomplete="email"
                                autofocus
                            >
                        </div>

                        @error('email')
                            <span class="reset-email-field-error" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="reset-email-actions">
                        <a href="{{ url('/login') }}" class="hcp-btn hcp-btn-outline">
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-envelope-arrow-up"></i>
                            Enviar e-mail
                        </button>
                    </div>
                </form>
            </div>

            <div class="reset-email-card-footer">
                <i class="bi bi-shield-check"></i>
                Recuperação de acesso — HCP Gestão
            </div>
        </div>
    </div>
@endsection