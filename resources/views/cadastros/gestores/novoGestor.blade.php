@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gestor-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir gestor?'])

@section('content')
    <div class="hcp-container gestor-form-container">

        {{-- Cabeçalho --}}
        <header class="gestor-form-heading">
            <div class="gestor-form-heading-content">
                <div class="gestor-form-heading-icon">
                    <i class="bi bi-person-plus"></i>
                </div>

                <div>
                    <span class="gestor-form-eyebrow">CADASTROS OPERACIONAIS</span>
                    <h1>Cadastrar novo gestor</h1>
                    <p>Preencha os dados abaixo para cadastrar um gestor no sistema.</p>
                </div>
            </div>
        </header>

        {{-- Formulário --}}
        <section class="hcp-card gestor-form-card">

            <div class="gestor-form-card-header">
                <div class="gestor-form-card-header-icon">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <h2>Dados do gestor</h2>
                    <p>Informe os dados cadastrais e a unidade vinculada.</p>
                </div>
            </div>

            <div class="gestor-form-card-body">
                <form
                    action="{{ route('storeGestor') }}"
                    method="POST"
                    class="gestor-form"
                    novalidate
                >
                    @csrf

                    <div class="gestor-form-fields">

                        {{-- Nome --}}
                        <div class="gestor-form-field">
                            <label for="gestor-nome" class="hcp-form-label">
                                Nome <span class="gestor-form-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="gestor-nome"
                                name="nome"
                                class="form-control hcp-form-control @error('nome') is-invalid @enderror"
                                value="{{ old('nome') }}"
                                placeholder="Digite o nome completo"
                                maxlength="255"
                                autocomplete="name"
                                required
                            >

                            @error('nome')
                                <span class="gestor-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- E-mail --}}
                        <div class="gestor-form-field">
                            <label for="gestor-email" class="hcp-form-label">
                                E-mail <span class="gestor-form-required">*</span>
                            </label>

                            <input
                                type="email"
                                id="gestor-email"
                                name="email"
                                class="form-control hcp-form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="email@example.com"
                                maxlength="255"
                                autocomplete="email"
                                required
                            >

                            @error('email')
                                <span class="gestor-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Nível --}}
                        <div class="gestor-form-field">
                            <label for="gestor-nivel" class="hcp-form-label">
                                Nível <span class="gestor-form-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="gestor-nivel"
                                name="nivel"
                                class="form-control hcp-form-control @error('nivel') is-invalid @enderror"
                                value="{{ old('nivel') }}"
                                placeholder="Informe o nível do gestor"
                                maxlength="255"
                                required
                            >

                            @error('nivel')
                                <span class="gestor-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Unidade --}}
                        <div class="gestor-form-field">
                            <label for="gestor-unidade" class="hcp-form-label">
                                Unidade <span class="gestor-form-required">*</span>
                            </label>

                            <select
                                id="gestor-unidade"
                                name="unidade_id"
                                class="form-select hcp-form-control @error('unidade_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Selecione uma unidade</option>

                                @foreach ($unidades as $uni)
                                    <option
                                        value="{{ $uni->id }}"
                                        {{ (string) old('unidade_id') === (string) $uni->id ? 'selected' : '' }}
                                    >
                                        {{ $uni->nome }}
                                    </option>
                                @endforeach
                            </select>

                            @error('unidade_id')
                                <span class="gestor-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="gestor-form-field">
                            <label for="gestor-status" class="hcp-form-label">
                                Status <span class="gestor-form-required">*</span>
                            </label>

                            <select
                                id="gestor-status"
                                name="status"
                                class="form-select hcp-form-control @error('status') is-invalid @enderror"
                                required
                            >
                                <option
                                    value="Ativo"
                                    {{ old('status', 'Ativo') === 'Ativo' ? 'selected' : '' }}
                                >
                                    Ativo
                                </option>

                                <option
                                    value="Inativo"
                                    {{ old('status') === 'Inativo' ? 'selected' : '' }}
                                >
                                    Inativo
                                </option>
                            </select>

                            @error('status')
                                <span class="gestor-form-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <p class="gestor-form-legend">
                        <span class="gestor-form-required">*</span>
                        Campos obrigatórios
                    </p>

                    {{-- Ações --}}
                    <footer class="gestor-form-footer">
                        <a
                            href="{{ route('cadastroGestores') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button
                            type="submit"
                            id="Salvar"
                            name="Salvar"
                            class="hcp-btn hcp-btn-primary"
                        >
                            <i class="bi bi-check-circle"></i>
                            Cadastrar gestor
                        </button>
                    </footer>

                </form>
            </div>
        </section>

    </div>
@endsection
