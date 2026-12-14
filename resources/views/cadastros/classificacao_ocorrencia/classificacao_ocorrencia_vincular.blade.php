@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/vincular-classificacao-ocorrencia.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas')

@section('content')
<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>

<div class="hcp-container vincular-classificacao-ocorrencia-container">

    {{-- Cabeçalho --}}
    <header class="vincular-classificacao-ocorrencia-heading">
        <div class="vincular-classificacao-ocorrencia-heading-content">
            <div class="vincular-classificacao-ocorrencia-heading-icon">
                <i class="bi bi-link-45deg"></i>
            </div>

            <div class="vincular-classificacao-ocorrencia-heading-text">
                <span class="vincular-classificacao-ocorrencia-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Vincular Classificação da Ocorrência</h1>

                <p>
                    Relacione uma classificação de ocorrência a uma classificação de dano.
                </p>
            </div>
        </div>
    </header>

    {{-- Formulário de vinculação --}}
    <section class="hcp-card vincular-classificacao-ocorrencia-card">

        <div class="vincular-classificacao-ocorrencia-card-header">
            <div class="vincular-classificacao-ocorrencia-card-header-icon">
                <i class="bi bi-diagram-3"></i>
            </div>

            <div>
                <h2>Dados da Vinculação</h2>
                <p>Selecione as classificações que deverão ser relacionadas.</p>
            </div>
        </div>

        <div class="hcp-card-body vincular-classificacao-ocorrencia-card-body">

            <form
                action="{{ route('store_vincular_classificacao_ocorrencia') }}"
                method="POST"
                novalidate
            >
                @csrf

                <div class="vincular-classificacao-ocorrencia-fields">

                    <div class="vincular-classificacao-ocorrencia-field">
                        <label
                            for="classificacao_ocorrencia_id"
                            class="vincular-classificacao-ocorrencia-label"
                        >
                            Classificação da Ocorrência
                            <span class="vincular-classificacao-ocorrencia-required">*</span>
                        </label>

                        <select
                            id="classificacao_ocorrencia_id"
                            name="classificacao_ocorrencia_id"
                            class="form-select hcp-form-control @error('classificacao_ocorrencia_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Selecione uma classificação</option>

                            @foreach ($classificacao_ocorrencia as $co)
                                <option
                                    value="{{ $co->id }}"
                                    @selected(old('classificacao_ocorrencia_id') == $co->id)
                                >
                                    {{ $co->descricao }}
                                </option>
                            @endforeach
                        </select>
                        @error('classificacao_ocorrencia_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="vincular-classificacao-ocorrencia-help">
                            Selecione a classificação correspondente à ocorrência.
                        </small>
                    </div>

                    <div class="vincular-classificacao-ocorrencia-field">
                        <label
                            for="classificacao_dano_id"
                            class="vincular-classificacao-ocorrencia-label"
                        >
                            Classificação do Dano
                            <span class="vincular-classificacao-ocorrencia-required">*</span>
                        </label>

                        <select
                            id="classificacao_dano_id"
                            name="classificacao_dano_id"
                            class="form-select hcp-form-control @error('classificacao_dano_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Selecione uma classificação</option>

                            @foreach ($classificacao_dano as $cd)
                                <option
                                    value="{{ $cd->id }}"
                                    @selected(old('classificacao_dano_id') == $cd->id)
                                >
                                    {{ $cd->descricao }}
                                </option>
                            @endforeach
                        </select>
                        @error('classificacao_dano_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="vincular-classificacao-ocorrencia-help">
                            Selecione a classificação de dano que será vinculada.
                        </small>
                    </div>

                </div>

                <footer class="vincular-classificacao-ocorrencia-footer">
                    <div class="vincular-classificacao-ocorrencia-legend">
                        <span class="vincular-classificacao-ocorrencia-required">*</span>
                        Campos obrigatórios
                    </div>

                    <div class="vincular-classificacao-ocorrencia-actions">
                        <a
                            href="{{ url('/home/home_cadastros') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-primary">
                            <i class="bi bi-link-45deg"></i>
                            Salvar vinculação
                        </button>
                    </div>
                </footer>
            </form>
        </div>
    </section>

    {{-- Vínculos existentes --}}
    @if ($qtd > 0)
        <section class="hcp-card vincular-classificacao-ocorrencia-list-card">

            <div class="vincular-classificacao-ocorrencia-card-header">
                <div class="vincular-classificacao-ocorrencia-card-header-icon">
                    <i class="bi bi-list-check"></i>
                </div>

                <div class="vincular-classificacao-ocorrencia-list-heading-text">
                    <h2>Vinculações Existentes</h2>
                    <p>Confira as classificações já relacionadas.</p>
                </div>

                <span class="vincular-classificacao-ocorrencia-count">
                    {{ $qtd }} {{ $qtd == 1 ? 'vínculo' : 'vínculos' }}
                </span>
            </div>

            <div class="vincular-classificacao-ocorrencia-table-wrapper">
                <table class="table vincular-classificacao-ocorrencia-table">
                    <thead>
                        <tr>
                            <th>Classificação da Ocorrência</th>
                            <th>Classificação do Dano</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($classificacao_ocorrencia_dano as $vinculo)
                            <tr>
                                <td>
                                    @foreach ($classificacao_ocorrencia as $co)
                                        @if ($co->id == $vinculo->classificacao_ocorrencia)
                                            {{ $co->descricao }}
                                            @break
                                        @endif
                                    @endforeach
                                </td>

                                <td>
                                    @foreach ($classificacao_dano as $cd)
                                        @if ($cd->id == $vinculo->classificacao_dano)
                                            {{ $cd->descricao }}
                                            @break
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

</div>
@endsection
