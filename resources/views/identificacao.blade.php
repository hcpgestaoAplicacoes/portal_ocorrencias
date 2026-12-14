@extends('layouts.app3')

@section('content')
    <div class="identificacao-page">

        <header class="identificacao-header">
            <div class="identificacao-header-icon">
                <i class="bi bi-person-badge"></i>
            </div>

            <div>
                <span class="identificacao-eyebrow">PORTAL DE OCORRÊNCIAS</span>
                <h1>Identificação da ocorrência</h1>
                <p>Informe seus dados para continuar com o registro da notificação.</p>
            </div>
        </header>

        <div class="hcp-card identificacao-card">
            <div class="identificacao-card-header">
                <div class="identificacao-card-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h2>Dados do notificante</h2>
                    <p>Preencha as informações solicitadas abaixo.</p>
                </div>
            </div>

            <div class="hcp-card-body">
                @if ($errors->any())
                    <div class="hcp-alert hcp-alert-error identificacao-alert">
                        <i class="bi bi-exclamation-circle"></i>

                        <div>
                            <strong>Não foi possível prosseguir</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('storeIdentificacaoOcorrencia') }}" method="POST">
                    @csrf

                    <div class="identificacao-instructions">
                        <i class="bi bi-info-circle"></i>
                        <p>
                            Informe o <strong>Nome Completo</strong> ou <strong>Matrícula</strong> para Prosseguir:
                        </p>
                    </div>

                    <div class="hcp-form-group identificacao-form-group">
                        <label for="identificacao" class="hcp-form-label">
                            Nome completo ou Matrícula
                            <span class="identificacao-required">*</span>
                        </label>

                        <div class="identificacao-input-wrapper">
                            <i class="bi bi-person-lines-fill"></i>

                            <input
                                type="text"
                                name="identificacao"
                                id="identificacao"
                                class="hcp-form-control"
                                placeholder="Ex.: Maria da Silva ou xxxxxx"
                                value="{{ old('identificacao') }}"
                                autocomplete="name"
                                maxlength="255"
                                required
                                autofocus
                            >
                        </div>

                        <small class="identificacao-help">
                            Esses dados serão utilizados para identificar o responsável pelo relato.
                        </small>
                    </div>

                    <div class="identificacao-actions">
                        <a href="{{ url('/') }}" class="hcp-btn hcp-btn-outline">
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            Prosseguir
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <footer class="identificacao-footer">
            <i class="bi bi-shield-check"></i>
            Portal de Ocorrências — HCP Gestão
        </footer>

    </div>
@endsection

<style>
    #main-content {
        padding-bottom: 0px;
        padding-top: 10px;
    }
</style>