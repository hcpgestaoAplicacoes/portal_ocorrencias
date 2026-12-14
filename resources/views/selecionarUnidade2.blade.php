@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registronotificacao-form.css') }}">
@endpush

@section('content')
<main class="hcp-container notificacao-form-container">

    {{-- ERROS DE VALIDAÇÃO --}}
    @if ($errors->any())
        <div class="alert alert-warning notificacao-form-alert" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>
                <strong>Verifique as informações preenchidas</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

        <div class="hcp-container" style="padding-top: -2.2rem; padding-bottom: 3rem;">
            <div class="hcp-section-title">
                <p style="color: var(--hcp-text-muted);">Selecione a Unidade para registrar a ocorrência</p>
            <div class="hcp-section-divider"></div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.0rem; max-width: 980px; margin: 0 auto;">
            @foreach($unidades as $unidade)
                @if($unidade->id == 7)
                    <a href="{{ route('novaOcorrenciaIdentificadaHss', array($funcionario, $unidade->id)) }}" title="{{ $unidade->nome }}" style="text-decoration: none;">
                @else
                    <a href="{{ route('novaOcorrenciaIdentificada', array($funcionario, $unidade->id)) }}" title="{{ $unidade->nome }}" style="text-decoration: none;">
                @endif
                    <div class="hcp-card hcp-unit-card" style="text-align: center;">
                        <div style="padding: 1.0rem;">
                            <img src="{{ asset('storage/') }}/{{ $unidade->caminho }}" style="height: 65px; width: 70%; object-fit: contain; border-radius: var(--radius-md); margin-bottom: 0.75rem;" alt="{{ $unidade->nome }}">
                            <h5 style="font-family: var(--hcp-font-heading); font-weight: 700; color: var(--hcp-text-title); font-size: 0.8rem; margin: 0;">
                                {{ $unidade->sigla }}
                            </h5>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@endsection

<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>