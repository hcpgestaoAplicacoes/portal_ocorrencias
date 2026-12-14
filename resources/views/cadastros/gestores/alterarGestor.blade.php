@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gestor-editar-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir gestor?'])

@section('content')
    @php
        $registro = $gestor[0];
    @endphp

    <div class="hcp-container gestor-editar-form-container">

        {{-- Cabeçalho --}}
        <header class="gestor-editar-heading">
            <div class="gestor-editar-heading-content">
                <div class="gestor-editar-heading-icon">
                    <i class="bi bi-person-gear"></i>
                </div>

                <div>
                    <span class="gestor-editar-eyebrow">CADASTROS OPERACIONAIS</span>
                    <h1>Alterar gestor</h1>
                    <p>Atualize os dados cadastrais e as configurações do gestor.</p>
                </div>
            </div>
        </header>

        {{-- Formulário --}}
        <section class="hcp-card gestor-editar-card">

            <div class="gestor-editar-card-header">
                <div class="gestor-editar-card-header-icon">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <h2>Dados do gestor</h2>
                    <p>Confira e edite as informações necessárias.</p>
                </div>
            </div>

            <div class="gestor-editar-card-body">
                <form
                    action="{{ route('updateGestor', $registro->id) }}"
                    method="POST"
                    class="gestor-editar-form"
                    novalidate
                >
                    @csrf

                    <div class="gestor-editar-fields">

                        {{-- Nome --}}
                        <div class="gestor-editar-field">
                            <label for="gestor-editar-nome" class="hcp-form-label">
                                Nome <span class="gestor-editar-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="gestor-editar-nome"
                                name="nome"
                                class="form-control hcp-form-control @error('nome') is-invalid @enderror"
                                value="{{ old('nome', $registro->nome) }}"
                                placeholder="Digite o nome completo"
                                maxlength="255"
                                autocomplete="name"
                                required
                            >

                            @error('nome')
                                <span class="gestor-editar-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- E-mail --}}
                        <div class="gestor-editar-field">
                            <label for="gestor-editar-email" class="hcp-form-label">
                                E-mail <span class="gestor-editar-required">*</span>
                            </label>

                            <input
                                type="email"
                                id="gestor-editar-email"
                                name="email"
                                class="form-control hcp-form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $registro->email) }}"
                                placeholder="email@example.com"
                                maxlength="255"
                                autocomplete="email"
                                required
                            >

                            @error('email')
                                <span class="gestor-editar-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Nível --}}
                        <div class="gestor-editar-field">
                            <label for="gestor-editar-nivel" class="hcp-form-label">
                                Nível <span class="gestor-editar-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="gestor-editar-nivel"
                                name="nivel"
                                class="form-control hcp-form-control @error('nivel') is-invalid @enderror"
                                value="{{ old('nivel', $registro->nivel) }}"
                                placeholder="Informe o nível do gestor"
                                maxlength="255"
                                required
                            >

                            @error('nivel')
                                <span class="gestor-editar-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Unidade --}}
                        <div class="gestor-editar-field">
                            <label for="gestor-editar-unidade" class="hcp-form-label">
                                Unidade <span class="gestor-editar-required">*</span>
                            </label>

                            <select
                                id="gestor-editar-unidade"
                                name="unidade_id"
                                class="form-select hcp-form-control @error('unidade_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Selecione uma unidade</option>

                                @foreach ($unidades as $uni)
                                    <option
                                        value="{{ $uni->id }}"
                                        {{ (string) old('unidade_id', $registro->unidade_id) === (string) $uni->id ? 'selected' : '' }}
                                    >
                                        {{ $uni->nome }}
                                    </option>
                                @endforeach
                            </select>

                            @error('unidade_id')
                                <span class="gestor-editar-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="gestor-editar-field">
                            <label for="gestor-editar-status" class="hcp-form-label">
                                Status <span class="gestor-editar-required">*</span>
                            </label>

                            <select
                                id="gestor-editar-status"
                                name="status"
                                class="form-select hcp-form-control @error('status') is-invalid @enderror"
                                required
                            >
                                <option
                                    value="Ativo"
                                    {{ old('status', $registro->status) === 'Ativo' ? 'selected' : '' }}
                                >
                                    Ativo
                                </option>

                                <option
                                    value="Inativo"
                                    {{ old('status', $registro->status) === 'Inativo' ? 'selected' : '' }}
                                >
                                    Inativo
                                </option>
                            </select>

                            @error('status')
                                <span class="gestor-editar-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <p class="gestor-editar-legend">
                        <span class="gestor-editar-required">*</span>
                        Campos obrigatórios
                    </p>

                    {{-- Ações --}}
                    <footer class="gestor-editar-footer">
                        <a
                            href="{{ route('cadastroGestores') }}"
                            id="Voltar"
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
                            Salvar alterações
                        </button>
                    </footer>

                </form>
            </div>
        </section>

    </div>
@endsection
