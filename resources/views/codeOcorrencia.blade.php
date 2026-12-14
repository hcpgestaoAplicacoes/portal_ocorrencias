@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/code-ocorrencia.css') }}?v={{ filemtime(public_path('css/code-ocorrencia.css')) }}">
@endpush

@section('content')
<section class="code-confirmation" aria-labelledby="code-confirmation-title">
    <div class="hcp-card code-confirmation-card">
        <div class="hcp-card-body">
            @if ($errors->any())
                <div class="hcp-alert hcp-alert-error" role="alert">
                    <ul class="code-confirmation-errors">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($ocorrencia->isNotEmpty())
                <span class="code-confirmation-icon" aria-hidden="true"><i class="bi bi-check2-circle"></i></span>
                <span class="code-confirmation-eyebrow">REGISTRO CONCLUÍDO</span>
                <h1 id="code-confirmation-title">Ocorrência registrada com sucesso</h1>
                <p class="code-confirmation-description">Guarde o número para acompanhar sua ocorrência.</p>

                <div class="code-confirmation-number">
                    <span class="code-confirmation-number-label">Número da ocorrência</span>
                    <div class="code-confirmation-number-content">
                        <strong id="text-to-copy">{{ $ocorrencia[0]->numero }}</strong>
                        <button type="button" class="hcp-btn hcp-btn-outline hcp-btn-sm" id="botaoCopiar" aria-label="Copiar número da ocorrência">
                            <i class="bi bi-clipboard"></i><span>Copiar</span>
                        </button>
                    </div>
                    <span id="copy-feedback" class="code-confirmation-feedback" role="status" aria-live="polite"></span>
                </div>

                <div class="code-confirmation-actions">
                    <a href="{{ route('acompanharOcorrencia') }}" class="hcp-btn hcp-btn-primary">
                        <i class="bi bi-search"></i> Acompanhar ocorrência
                    </a>
                    <a href="{{ url('/') }}" class="hcp-btn hcp-btn-outline">
                        <i class="bi bi-house"></i> Voltar ao início
                    </a>
                </div>
            @else
                <span class="code-confirmation-icon code-confirmation-icon-empty" aria-hidden="true"><i class="bi bi-exclamation-circle"></i></span>
                <h1 id="code-confirmation-title">Ocorrência não encontrada</h1>
                <p class="code-confirmation-description">Não foi possível localizar o número desta ocorrência.</p>
                <a href="{{ url('/') }}" class="hcp-btn hcp-btn-outline"><i class="bi bi-house"></i> Voltar ao início</a>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('botaoCopiar');
        const number = document.getElementById('text-to-copy');
        const feedback = document.getElementById('copy-feedback');

        if (!button || !number || !feedback) return;

        button.addEventListener('click', async function () {
            const value = number.textContent.trim();
            let copied = false;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(value);
                    copied = true;
                } else {
                    const field = document.createElement('textarea');
                    field.value = value;
                    field.style.position = 'fixed';
                    field.style.opacity = '0';
                    document.body.appendChild(field);
                    field.select();
                    copied = document.execCommand('copy');
                    field.remove();
                }
            } catch (_) {
                copied = false;
            }

            feedback.textContent = copied ? 'Número copiado.' : 'Não foi possível copiar. Selecione o número e copie manualmente.';
            feedback.dataset.state = copied ? 'success' : 'error';
            button.focus();
        });
    });
</script>
@endpush
