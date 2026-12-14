@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registronotificacao-form.css') }}">
    <script>
        function ocorrencia_ti() {
            var select = document.getElementById("origem_id");
            if (select && (select.value == 108 || select.value == 49)) {
                document.getElementById("chamado").hidden = false;
            } else if (select) {
                document.getElementById("chamado").hidden = true;
            }
        }

        function classificacao_ocorrencia_func() {
            var select = document.getElementById("classificacao_ocorrencia_id");
            var dados = <?php echo json_encode($classificacao_dano); ?>;
            var select_desc = document.getElementById("classificacao_dano_id");
            select_desc.innerHTML = "";
            var option1   = document.createElement("option");
            option1.text  = "Selecione a classificação de dano";
            option1.value = "";
            select_desc.appendChild(option1);
            dados.forEach(function(classificacao_dano) {
                if (select.value == 4) {
                    if(classificacao_dano.descricao == 'Sem Dano'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                        select_desc.disabled = false;
                    }
                } else if (select.value == 5){
                    if(classificacao_dano.descricao == 'Dano Leve' || classificacao_dano.descricao == 'Dano Moderado' || classificacao_dano.descricao == 'Dano Grave' || classificacao_dano.descricao == 'Óbito'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                        select_desc.disabled = false;
                    }
                } else if (select.value == 6) {
                    if(classificacao_dano.descricao == 'Dano Grave' || classificacao_dano.descricao == 'Óbito'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                        select_desc.disabled = false;
                    }
                } else {
                    select_desc.disabled = true;
                    select_desc.required = false;
                }
            });
            var dadosClassi = <?php echo json_encode($classificacao_ocorrencia); ?>;
            var divTip = document.getElementById("titleClasOcorr");
            dadosClassi.forEach(function(titleClassi) {
                if(select.value == titleClassi.id){
                    divTip.innerText = titleClassi.texto;
                    divTip.style.color = 'red';
                }
            });
        }

        function ocorrencia_itens() {
            var select = document.getElementById("ocorrencia_id");
            var dados = <?php echo json_encode($descricao_ocorrencia); ?>;
            var select_desc = document.getElementById("descricao_id");
            select_desc.innerHTML = "";
            var option   = document.createElement("option");
            option.text  = "Selecione a descricao da ocorrência";
            option.value = "";
            select_desc.appendChild(option);
            dados.forEach(function(ocorrencia) {
                if (ocorrencia.ocorrencia_id == select.value) {
                    var option = document.createElement("option");
                    option.text  = ocorrencia.descricao;
                    option.value = ocorrencia.id;
                    select_desc.appendChild(option);
                }
            });
        }
        
        function ocorrencia_processos() {
            var select = document.getElementById("processo_tipo_incidente_id");
            var dados = <?php echo json_encode($problema_tipo_incidentes); ?>;
            var dadosProcesso = <?php echo json_encode($processo_tipo_incidentes); ?>;
            var select_desc = document.getElementById("problema_tipo_incidente_id");
            select_desc.innerHTML = "";
            var option   = document.createElement("option");
            option.text  = "Selecione a descricao da ocorrência";
            option.value = "";
            select_desc.appendChild(option);
            dadosProcesso.forEach(function(process){
                dados.forEach(function(prob_ocorrencia) {
                    if(process.id == select.value){
                        if (prob_ocorrencia.problema_id == process.problema_id) {
                            var option = document.createElement("option");
                            option.text  = prob_ocorrencia.descricao;
                            option.value = prob_ocorrencia.id;
                            select_desc.appendChild(option);
                        }
                    }
                });
            });
        }
        function classificacaoDanoTitle(){
            var selectDano = document.getElementById("classificacao_dano_id");
            var dados = <?php echo json_encode($classificacao_dano); ?>;
            var divTitleDano = document.getElementById('titleClasDano');
            dados.forEach(function(dano) {
                if (selectDano.value == dano.id){
                    divTitleDano.innerText = dano.texto;
                    divTitleDano.style = 'max-width: 550px; color: red;';
                }
            });
        }
    </script>
@endpush

@section('content')
<main class="hcp-container notificacao-form-container">

    {{-- CABEÇALHO --}}
    <header class="notificacao-page-header">
        <div class="notificacao-page-icon">
            <i class="bi bi-clipboard2-pulse"></i>
        </div>

        <div class="notificacao-page-heading">
            <span class="notificacao-page-eyebrow">PORTAL DE OCORRÊNCIAS</span>
            <h1>Nova notificação de ocorrência</h1>
            <p>
                Preencha as informações abaixo para registrar uma nova ocorrência.
                Os campos com <span class="notificacao-required">*</span> são obrigatórios.
            </p>
        </div>
    </header>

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

    {{-- FORMULÁRIO --}}
    <form
        action="{{ route('storeOcorrenciaAnonima', $unidade[0]->id) }}"
        method="POST"
        id="formID"
        enctype="multipart/form-data">
        @csrf

    <section class="hcp-card notificacao-section">

            <header class="notificacao-section-header">
                <div class="notificacao-section-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div class="notificacao-section-heading">
                    <h2>Identificação da notificação</h2>
                    <p>Informe o tipo de notificação e os dados de identificação.</p>
                </div>

                <span class="notificacao-step">01</span>
            </header>

            <div class="hcp-card-body">

                <div>
                    <div class="notificacao-fields-grid">
                        <div class="notificacao-form-group">
                            <label for="nome_paciente" class="hcp-form-label">
                                Nome completo do paciente
                            </label>

                            <input
                                type="text"
                                class="hcp-form-control"
                                name="nome_paciente"
                                id="nome_paciente"
                                value="{{ old('nome_paciente') }}"
                                placeholder="Informe o nome completo do paciente">
                        </div>

                        <div class="notificacao-form-group">
                            <label for="data_nascimento" class="hcp-form-label">
                                Data de Nascimento
                            </label>

                            <input
                                type="date"
                                class="hcp-form-control"
                                name="data_nascimento"
                                id="data_nascimento"
                                value="{{ old('data_nascimento') }}"
                                placeholder="Informe a data de nascimento, se aplicável"
                            >
                        </div>
                    </div>

                    <div class="notificacao-form-group">
                        <label for="registro" class="hcp-form-label">
                            Registro
                        </label>

                        <input
                            type="text"
                            class="hcp-form-control"
                            name="registro"
                            id="registro"
                            value="{{ old('registro') }}"
                            placeholder="Informe o registro, se aplicável"
                        >
                    </div>
                </div>
            </div>
        </section>

        {{-- =================================================
             ETAPA 02 — DATA E LOCALIZAÇÃO
        ================================================== --}}
        <section class="hcp-card notificacao-section">

            <header class="notificacao-section-header">
                <div class="notificacao-section-icon">
                    <i class="bi bi-calendar2-week"></i>
                </div>

                <div class="notificacao-section-heading">
                    <h2>Data e localização</h2>
                    <p>Registre quando ocorreu o evento e os setores envolvidos.</p>
                </div>

                <span class="notificacao-step">02</span>
            </header>

            <div class="hcp-card-body">

                <div class="notificacao-fields-grid">

                    <div class="notificacao-form-group">
                        <label for="data_ocorrencia" class="hcp-form-label">
                            Data da Ocorrência
                            <span class="notificacao-required">*</span>
                        </label>

                        <input
                            type="date"
                            class="hcp-form-control"
                            name="data_ocorrencia"
                            id="data_ocorrencia"
                            max="{{ date('Y-m-d') }}"
                            value="{{ old('data_ocorrencia') }}"
                            required
                        >
                    </div>

                    <div class="notificacao-form-group">
                        <label for="data_relato" class="hcp-form-label">
                            Data do Relato
                            <span class="notificacao-required">*</span>
                        </label>

                        <input
                            type="date"
                            class="hcp-form-control"
                            name="data_relato"
                            id="data_relato"
                            value="{{ old('data_relato', date('Y-m-d')) }}"
                            readonly
                            required
                        >

                        <small class="notificacao-field-help">
                            Data e hora do registro da notificação.
                        </small>
                    </div>

                </div>

                <div class="notificacao-fields-grid">

                    <div class="notificacao-form-group">
                        <label for="origem_id" class="hcp-form-label">
                            Setor notificado
                            <span class="notificacao-required">*</span>
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="origem_id"
                            id="origem_id"
                            required
                            onchange="ocorrencia_ti()">

                            <option value="">Selecione o setor notificado</option>

                            @foreach ($origem as $origemItem)
                                <option
                                    value="{{ $origemItem->id }}"
                                    {{ $origemItem->id == old('origem_id') ? 'selected' : '' }}
                                >
                                    {{ $origemItem->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="notificacao-form-group">
                        <label for="processo_id" class="hcp-form-label">
                            Setor notificante
                            <span class="notificacao-required">*</span>
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="processo_id"
                            id="processo_id"
                            required
                        >
                            <option value="">Selecione o setor notificante</option>

                            @foreach ($processo as $procItem)
                                <option
                                    value="{{ $procItem->id }}"
                                    {{ $procItem->id == old('processo_id') ? 'selected' : '' }}
                                >
                                    {{ $procItem->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- Chamado de TI: exibição controlada pela função existente --}}
                <div id="chamado" class="notificacao-conditional-block" hidden>
                    <div class="notificacao-form-group">
                        <label for="chamado_id" class="hcp-form-label">
                            Chamado
                        </label>

                        <input
                            type="text"
                            class="hcp-form-control"
                            name="chamado"
                            id="chamado_id"
                            value="{{ old('chamado') }}"
                            placeholder="Informe o número do chamado"
                        >
                    </div>
                </div>

            </div>
        </section>

        {{-- =================================================
             ETAPA 03 — CLASSIFICAÇÃO
        ================================================== --}}
        <section class="hcp-card notificacao-section">

            <header class="notificacao-section-header">
                <div class="notificacao-section-icon">
                    <i class="bi bi-tags"></i>
                </div>

                <div class="notificacao-section-heading">
                    <h2>Classificação da ocorrência</h2>
                    <p>Selecione a categoria, a descrição e as classificações correspondentes.</p>
                </div>

                <span class="notificacao-step">03</span>
            </header>

            <div class="hcp-card-body">

                <div class="notificacao-fields-grid">

                    <div class="notificacao-form-group">
                        <label for="ocorrencia_id" class="hcp-form-label">
                            Ocorrência relacionada
                            <span class="notificacao-required">*</span>
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="ocorrencia_id"
                            id="ocorrencia_id"
                            required
                            onchange="ocorrencia_itens()"
                        >
                            <option value="">Selecione a ocorrência</option>

                            @foreach ($ocorrencia as $ocorrenciaItem)
                                <option
                                    value="{{ $ocorrenciaItem->id }}"
                                    {{ $ocorrenciaItem->id == old('ocorrencia_id') ? 'selected' : '' }}
                                >
                                    {{ $ocorrenciaItem->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="notificacao-form-group">
                        <label for="descricao_id" class="hcp-form-label">
                            Descrição da ocorrência
                            <span class="notificacao-required">*</span>
                        </label>

                        <select
                            class="hcp-form-control hcp-form-control-select"
                            name="descricao_id"
                            id="descricao_id"
                            required>
                            <option value="">Selecione a descrição</option>
                        </select>

                        <small class="notificacao-field-help">
                            As opções serão carregadas após selecionar a ocorrência relacionada.
                        </small>
                    </div>

                </div>

                <div class="notificacao-fields-grid">

                    <div class="notificacao-form-group">
                        <label for="tipo_incidente_id" class="hcp-form-label">
                            Classificar o Tipo de Incidente
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="tipo_incidente_id"
                            id="tipo_incidente_id"
                            onchange="ocorrencia_tipos()" 
                            required>

                            <option value="">Selecione a notificação</option>

                            @foreach ($tipo_incidentes as $tipo_incidente)
                                <option
                                    title="{{ $tipo_incidente->descricao }}"
                                    value="{{ $tipo_incidente->id }}"
                                    {{ $tipo_incidente->id == old('tipo_incidente_id') ? 'selected' : '' }}
                                >
                                    {{ $tipo_incidente->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="notificacao-form-group">
                        <label for="notificacao_id" class="hcp-form-label">
                            Esta Notificação é?
                            <span class="notificacao-required">*</span>
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="notificacao_id"
                            id="notificacao_id"
                            required>

                            <option value="">Selecione a notificação</option>

                            @foreach ($notificacao as $notificacao)
                                <option
                                    title="{{ $notificacao->descricao }}"
                                    value="{{ $notificacao->id }}"
                                    {{ $notificacao->id == old('notificacao') ? 'selected' : '' }}
                                >
                                    {{ $notificacao->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                </div>

                <div class="notificacao-fields-grid">

                    <div class="notificacao-form-group">
                        <label for="classificacao_ocorrencia_id" class="hcp-form-label">
                            Classificação da ocorrência
                            <span class="notificacao-required">*</span>
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="classificacao_ocorrencia_id"
                            id="classificacao_ocorrencia_id"
                            required
                            onchange="classificacao_ocorrencia_func()"
                        >
                            <option value="">Selecione a classificação</option>

                            @foreach ($classificacao_ocorrencia as $classifOcorrItem)
                                <option
                                    title="{{ $classifOcorrItem->texto }}"
                                    value="{{ $classifOcorrItem->id }}"
                                    {{ $classifOcorrItem->id == old('classificacao_ocorrencia_id') ? 'selected' : '' }}
                                >
                                    {{ $classifOcorrItem->descricao }}
                                </option>
                            @endforeach
                        </select>

                        <div
                            id="titleClasOcorr"
                            class="notificacao-classification-help"
                        ></div>
                    </div>

                    <div class="notificacao-form-group">
                        <label for="classificacao_dano_id" class="hcp-form-label">
                            Classificação do dano
                            <span class="notificacao-required">*</span>
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="classificacao_dano_id"
                            id="classificacao_dano_id"
                            required
                            onchange="classificacaoDanoTitle()"
                        >
                            <option value="">Selecione a classificação do dano</option>

                            @foreach ($classificacao_dano as $classifDanoItem)
                                <option
                                    title="{{ $classifDanoItem->texto }}"
                                    value="{{ $classifDanoItem->id }}"
                                    {{ $classifDanoItem->id == old('classificacao_dano_id') ? 'selected' : '' }}
                                >
                                    {{ $classifDanoItem->descricao }}
                                </option>
                            @endforeach
                        </select>

                        <div
                            id="titleClasDano"
                            class="notificacao-classification-help"
                        ></div>
                    </div> 
                </div>

                

                <!--div class="notificacao-fields-grid">
                    <div class="notificacao-form-group">
                        <label for="processo_tipo_incidente_id" class="hcp-form-label">
                            Processo (Tipo de Incidente)
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="processo_tipo_incidente_id"
                            id="processo_tipo_incidente_id"
                            required
                            onchange="ocorrencia_processos()">

                            <option value="">Selecione a notificação</option>

                            @foreach ($processo_tipo_incidentes as $processo_tipo_incidente)
                                <option
                                    title="{{ $processo_tipo_incidente->descricao }}"
                                    value="{{ $processo_tipo_incidente->id }}"
                                    {{ $processo_tipo_incidente->id == old('processo_tipo_incidente_id') ? 'selected' : '' }}
                                >
                                    {{ $processo_tipo_incidente->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="notificacao-form-group">
                        <label for="problema_tipo_incidente_id" class="hcp-form-label">
                            Problema (Tipo de Incidente)
                        </label>

                        <select
                            class="js-example-basic-single hcp-form-control"
                            name="problema_tipo_incidente_id"
                            id="problema_tipo_incidente_id"
                            required>

                            <option value="">Selecione a notificação</option>

                            @foreach ($problema_tipo_incidentes as $problema_tipo_incidente)
                                <option
                                    title="{{ $problema_tipo_incidente->descricao }}"
                                    value="{{ $problema_tipo_incidente->id }}"
                                    {{ $problema_tipo_incidente->id == old('problema_tipo_incidente_id') ? 'selected' : '' }}
                                >
                                    {{ $problema_tipo_incidente->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div-->
            </div>
        </section>

        {{-- =================================================
             ETAPA 04 — DESCRIÇÃO DO EVENTO
        ================================================== --}}
        <section class="hcp-card notificacao-section">

            <header class="notificacao-section-header">
                <div class="notificacao-section-icon">
                    <i class="bi bi-card-text"></i>
                </div>

                <div class="notificacao-section-heading">
                    <h2>Descrição do evento</h2>
                    <p>Descreva o ocorrido e as medidas corretivas adotadas.</p>
                </div>

                <span class="notificacao-step">04</span>
            </header>

            <div class="hcp-card-body">

              <div class="notificacao-fields-grid">

                <div class="notificacao-form-group">
                    <label for="descricao_evento" class="hcp-form-label">
                        Descrição do evento
                        <span class="notificacao-required">*</span>
                    </label>

                    <textarea
                        class="hcp-form-control notificacao-form-textarea"
                        name="descricao_evento"
                        id="descricao_evento"
                        rows="5"
                        required
                        placeholder="Descreva os fatos, o contexto e as circunstâncias da ocorrência..."
                    >{{ old('descricao_evento') }}</textarea>
                </div>

                <div class="notificacao-form-group">
                    <label for="acao_corretiva" class="hcp-form-label">
                        Ação corretiva imediata
                    </label>

                    <textarea
                        class="hcp-form-control notificacao-form-textarea"
                        name="acao_corretiva"
                        id="acao_corretiva"
                        rows="5"
                        placeholder="Informe as medidas tomadas imediatamente, se houver..."
                    >{{ old('acao_corretiva') }}</textarea>
                </div> 
              </div>

              <!--div class="notificacao-fields-grid">
                <div class="notificacao-form-group"> 
                    <label for="data_acao_corretiva" class="hcp-form-label">
                        Data da Ação Corretiva
                    </label>
                    <input
                            type="date"
                            class="hcp-form-control"
                            name="data_acao_corretiva"
                            id="data_acao_corretiva"
                            max="{{ date('Y-m-d') }}"
                            value="{{ old('data_acao_corretiva') }}">
                </div>

                <div class="notificacao-form-group">
                    <div class="notificacao-form-group">
                        <label for="responsavel_acao" class="hcp-form-label">
                            Responsável pela Ação
                        </label>

                        <input
                            type="text"
                            class="hcp-form-control"
                            name="responsavel_acao"
                            id="responsavel_acao"
                            value="{{ old('registro') }}"
                            placeholder="Informe o responsável pela ação">
                    </div>
                </div-->
              </div>
        </section>

        {{-- =================================================
             ETAPA 05 — ANEXOS
        ================================================== --}}
        <section class="hcp-card notificacao-section">

            <header class="notificacao-section-header">
                <div class="notificacao-section-icon">
                    <i class="bi bi-paperclip"></i>
                </div>

                <div class="notificacao-section-heading">
                    <h2>Documentos e anexos</h2>
                    <p>Adicione arquivos que ajudem a documentar a ocorrência.</p>
                </div>

                <span class="notificacao-step">05</span>
            </header>

            <div class="hcp-card-body">

                <div class="notificacao-upload-area">
                    <i class="bi bi-cloud-arrow-up"></i>

                    <div class="notificacao-upload-content">
                        <strong>Anexo principal</strong>
                        <p>Selecione um arquivo PDF, JPG ou PNG.</p>
                    </div>

                    <input
                        type="file"
                        name="anexo"
                        id="anexo"
                        class="notificacao-form-file"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >
                </div>

                <button
                    type="button"
                    class="hcp-btn hcp-btn-outline notificacao-add-attachment"
                    id="addAnexo2"
                    title="Adicionar anexo secundário"
                    onclick="addAnexo(event)"
                >
                    <i class="bi bi-plus-circle"></i>
                    Adicionar outro anexo
                </button>

                <div
                    id="trAnexoSecundario"
                    class="notificacao-secondary-attachment"
                ></div>

                <small class="notificacao-field-help">
                    Formatos aceitos: PDF, JPG e PNG.
                </small>

            </div>
        </section>

        {{-- DADOS COMPLEMENTARES --}}
        <input type="hidden" name="gestor" id="gestor" value="">

        {{-- AÇÕES --}}
        <div class="notificacao-form-actions">

            <a
                href="{{ url('/') }}"
                class="hcp-btn hcp-btn-outline"
            >
                <i class="bi bi-x-lg"></i>
                Cancelar
            </a>

            <button type="submit" class="hcp-btn hcp-btn-primary">
                <i class="bi bi-check2-circle"></i>
                Registrar ocorrência
            </button>

        </div>
    </form>
</main>

<script>
    function alternarTipoNotificacao() {
        const selecionado = document.querySelector(
            'input[name="tipo_notificacao_modo"]:checked'
        );

        const tipo = selecionado ? selecionado.value : '';

        const blocoPaciente = document.getElementById('divNomeCompleto');
        const nomePaciente = document.getElementById('nome_paciente');
        const dadosPacienteData = document.getElementById('dadosPacienteData');
        const registroField = document.getElementById('registro');

        const divNomeCompleto = document.getElementById('divNomeCompleto');

        if (!blocoPaciente || !nomePaciente || !dadosPacienteData || !registroField || !divNomeCompleto) {
            return;
        }

        const exibirPaciente = tipo === 'paciente';

        blocoPaciente.style.display = exibirPaciente ? 'block' : 'none';
        nomePaciente.required = exibirPaciente;

        dadosPacienteData.classList.toggle(
            'notificacao-patient-layout',
            exibirPaciente
        );
    }

    function ocorrencia_ti() {
        const select = document.getElementById('origem_id');
        const chamado = document.getElementById('chamado');

        if (!select || !chamado) {
            return;
        }

        const exibirChamado = ['108', '49'].includes(String(select.value));

        chamado.hidden = !exibirChamado;
    }

    function ocorrencia_tipos() {

        document.getElementById('processo_tipo_incidente_id').value = "";
        document.getElementById('problema_tipo_incidente_id').value = "";

        const select = document.getElementById('tipo_incidente_id');
        const selectDesc = document.getElementById('processo_tipo_incidente_id');
        const dados = @json($processo_tipo_incidentes);
        const tipos = @json($tipo_incidentes);

        if (!select || !selectDesc) {
            return;
        }

        selectDesc.replaceChildren(
            new Option('Selecione a descrição do processo (tipo de incidente)', '')
        );

        tipos.forEach(function (tipo) {
            dados.forEach(function (ocorrencia) {
                if (
                    tipo.tipo_incidente_id == ocorrencia.tipo_incidente_id &&
                    select.value == tipo.id
                ) {
                    selectDesc.add(
                        new Option(ocorrencia.descricao, ocorrencia.id)
                    );
                }
            });
        });
    }

    function ocorrencia_processos() {
        const select = document.getElementById('processo_tipo_incidente_id');
        const selectDesc = document.getElementById('problema_tipo_incidente_id');
        const dados = @json($problema_tipo_incidentes);
        const processos = @json($processo_tipo_incidentes);

        if (!select || !selectDesc) {
            return;
        }

        selectDesc.replaceChildren(
            new Option('Selecione a descrição da ocorrência', '')
        );

        processos.forEach(function (processo) {
            dados.forEach(function (problema) {
                if (
                    processo.id == select.value &&
                    problema.problema_id == processo.problema_id
                ) {
                    selectDesc.add(
                        new Option(problema.descricao, problema.id)
                    );
                }
            });
        });
    }

    function classificacaoDanoTitle() {
        const select = document.getElementById('classificacao_dano_id');
        const destino = document.getElementById('titleClasDano');
        const dados = @json($classificacao_dano);

        if (!select || !destino) {
            return;
        }

        const item = dados.find(dano => dano.id == select.value);
        destino.textContent = item ? item.texto : '';
    }

    function addAnexo(event) {
        if (event) {
            event.preventDefault();
        }

        const container = document.getElementById('trAnexoSecundario');

        if (!container || document.getElementById('anexoWrapper')) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.id = 'anexoWrapper';
        wrapper.className = 'notificacao-secondary-attachment-row';

        const label = document.createElement('label');
        label.className = 'hcp-form-label';
        label.htmlFor = 'anexoSecundario';
        label.textContent = 'Anexo secundário';

        const input = document.createElement('input');
        input.type = 'file';
        input.id = 'anexoSecundario';
        input.name = 'anexo_secundario';
        input.accept = '.pdf,.jpg,.jpeg,.png';
        input.className = 'notificacao-form-file';

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'hcp-btn hcp-btn-outline notificacao-remove-attachment';
        remove.innerHTML = '<i class="bi bi-trash"></i> Remover';

        remove.addEventListener('click', function () {
            wrapper.remove();
        });

        wrapper.append(label, input, remove);
        container.appendChild(wrapper);
    }

    document.addEventListener('DOMContentLoaded', function () {
        alternarTipoNotificacao();
        ocorrencia_ti();

        const ocorrenciaSelect = document.getElementById('ocorrencia_id');

        if (ocorrenciaSelect && ocorrenciaSelect.value) {
            ocorrencia_itens();
        }

        classificacaoDanoTitle();
        classificacaoOcorrenciaTitle();
    });
    
</script>
@endsection

<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>