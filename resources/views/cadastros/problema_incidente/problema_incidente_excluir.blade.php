@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/problema-tipo-incidente-form.css') }}">
@endpush

@include('cadastros.classificacao_dano.alertas', ['tituloExclusao' => 'Excluir problema por tipo de incidente?'])

@section('content')
<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>

<div class="hcp-container problema-tipo-incidente-form-container">

    <header class="problema-tipo-incidente-form-heading">
        <div class="problema-tipo-incidente-form-heading-content">
            <div class="problema-tipo-incidente-form-heading-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <div class="problema-tipo-incidente-form-heading-text">
                <span class="problema-tipo-incidente-form-eyebrow">
                    CADASTROS OPERACIONAIS
                </span>

                <h1>Excluir Problema por Tipo de Incidente</h1>

                <p>
                    Confira os dados antes de confirmar a exclusão do cadastro.
                </p>
            </div>
        </div>
    </header>

    <section class="hcp-card problema-tipo-incidente-form-card">

        <div class="problema-tipo-incidente-form-card-header problema-tipo-incidente-delete-card-header">
            <div class="problema-tipo-incidente-form-card-header-icon problema-tipo-incidente-delete-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div>
                <h2>Confirmar exclusão</h2>
                <p>Revise o registro selecionado antes de continuar.</p>
            </div>
        </div>

        <div class="hcp-card-body problema-tipo-incidente-form-card-body">

            <div class="problema-tipo-incidente-delete-warning" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>

                <div>
                    <strong>Deseja realmente excluir este problema?</strong>
                    <p>
                        Esta ação poderá afetar os processos que utilizam este cadastro.
                        Confirme somente se tiver certeza.
                    </p>
                </div>
            </div>

            <form
                action="{{ route('destroy_problema_tipo_incidente', $problema_incidentes[0]->id) }}"
                method="POST"
                data-confirmar-exclusao
                data-descricao="{{ $problema_incidentes[0]->descricao }}"
            >
                @csrf

                <div class="problema-tipo-incidente-form-fields">
                    <div class="problema-tipo-incidente-form-group">
                        <label
                            for="descricao"
                            class="hcp-form-label problema-tipo-incidente-form-label"
                        >
                            Descrição
                        </label>

                        <input
                            class="form-control hcp-form-control problema-tipo-incidente-delete-readonly"
                            type="text"
                            id="descricao"
                            value="{{ $problema_incidentes[0]->descricao }}"
                            readonly
                        >

                        <small class="problema-tipo-incidente-form-help">
                            Este campo está bloqueado para edição nesta tela.
                        </small>
                    </div>
                </div>

                <footer class="problema-tipo-incidente-form-footer">
                    <div class="problema-tipo-incidente-form-legend">
                        <i class="bi bi-info-circle"></i>
                        A exclusão deve ser confirmada antes do envio.
                    </div>

                    <div class="problema-tipo-incidente-form-actions">
                        <a
                            href="{{ route('tela_problema_tipo_incidente_cadastro') }}"
                            class="hcp-btn hcp-btn-outline"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <button type="submit" class="hcp-btn hcp-btn-danger">
                            <i class="bi bi-trash3"></i>
                            Confirmar exclusão
                        </button>
                    </div>
                </footer>
            </form>

        </div>
    </section>
</div>
@endsection
