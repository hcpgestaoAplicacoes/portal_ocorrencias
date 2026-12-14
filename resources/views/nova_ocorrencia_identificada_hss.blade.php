@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registronotificacao-form.css') }}">
    <script>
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
                    if(classificacao_dano.descricao == 'Sem Dano') {
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                        select_desc.disabled = false;
                        // Seleciona automaticamente o valor do "Sem Dano"
                        select_desc.value = classificacao_dano.id;
                    }
                } else if (select.value == 5) {
                    if(classificacao_dano.descricao == 'Dano Leve' || classificacao_dano.descricao == 'Dano Moderado' || classificacao_dano.descricao == 'Dano Grave'){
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
            // Limpa a descrição caso a opção principal seja desmarcada
            divTip.innerText = "";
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
            if(select.value == 34 || select.value == 39 || select.value == 40 || select.value == 41 || select.value == 42 || select.value == 47
            || select.value == 48 || select.value == 53 || select.value == 55 || select.value == 57 || select.value == 58 || select.value == 59
            || select.value == 64 || select.value == 65 || select.value == 66 || select.value == 67 || select.value == 68) {
                document.getElementById('tipo_classificacao_descricao').disabled = false;
                document.getElementById('tipo_classificacao_descricao').required = true;
            } else {
                document.getElementById('tipo_classificacao_descricao').disabled = true;
            }
        }

        function classificacaoDanoTitle() {
            var selectDano = document.getElementById("classificacao_dano_id");
            var dados = <?php echo json_encode($classificacao_dano); ?>;
            var divTitleDano = document.getElementById('titleClasDano');
            dados.forEach(function(dano) {
                if (selectDano.value == dano.id) {
                    divTitleDano.innerText = dano.texto;
                    divTitleDano.style = 'max-width: 550px; color: red;';
                }
            });
        }

        function ocorrencia_descricao() {
            var select2 = document.getElementById("descricao_id").value;
            if(select2 == 862 || select2 == 868 || select2 == 872 || select2 == 878 || select2 == 881 || select2 == 890
            || select2 == 895 || select2 == 903 || select2 == 911 || select2 == 917 || select2 == 923 || select2 == 927
            || select2 == 933 || select2 == 941 || select2 == 947 || select2 == 954 || select2 == 885 || select2 == 965) {
                document.getElementById('tipo_classificacao_descricao').disabled = false;
            } else {
                document.getElementById('tipo_classificacao_descricao').disabled = true;
            }
        }
    </script>
@endpush

@section('content')
<main class="hcp-container notificacao-form-container">
<body>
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
        action="{{ route('storeOcorrenciaIdentificadaHss', array($funcionario, $unidade[0]->id)) }}"
        method="POST"
        id="formID"
        enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="funcionario_id" value="{{ $funcionario }}">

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
                                Nome do Paciente
                                <span class="notificacao-required">*</span>
                            </label>

                            <input
                                type="text"
                                class="hcp-form-control"
                                name="nome_paciente"
                                id="nome_paciente"
                                value="{{ old('nome_paciente') }}"
                                required
                                placeholder="Informe o nome completo do paciente">
                        </div>    

                        <div class="notificacao-form-group">
                            <label for="data_nascimento" class="hcp-form-label">
                                Atendimento do Paciente
                                <span class="notificacao-required">*</span>
                            </label>

                            <input
                                type="text"
                                class="hcp-form-control"
                                name="registro"
                                id="registro"
                                value="{{ old('registro') }}"
                                required
                                placeholder="Informe o atendimento do paciente">
                        </div>

                        <div class="notificacao-form-group">
                            <label for="idade" class="hcp-form-label">
                                Idade
                                <span class="notificacao-required">*</span>
                            </label>

                            <select
                                class="js-example-basic-single hcp-form-control"
                                name="idade"
                                id="idade"
                                required
                                onchange="ocorrencia_ti()">

                                <option value="">Selecione a idade do paciente</option>
                                <option
                                    value="De 12 a 17 anos"
                                    {{ old('origem_id') == 'De 12 a 17 anos' ? 'De 12 a 17 anos' : '' }}>
                                    {{ 'De 12 a 17 anos' }}
                                </option>
                                <option
                                    value="De 18 a 25 anos"
                                    {{ old('origem_id') == 'De 18 a 25 anos' ? 'De 18 a 25 anos' : '' }}>
                                    {{ 'De 18 a 25 anos' }}
                                </option>
                                <option
                                    value="De 26 a 35 anos"
                                    {{ old('origem_id') == 'De 26 a 35 anos' ? 'De 26 a 35 anos' : '' }}>
                                    {{ 'De 26 a 35 anos' }}
                                </option>
                                <option
                                    value="De 36 a 45 anos"
                                    {{ old('origem_id') == 'De 36 a 45 anos' ? 'De 36 a 45 anos' : '' }}>
                                    {{ 'De 36 a 45 anos' }}
                                </option>
                                <option
                                    value="De 46 a 55 anos"
                                    {{ old('origem_id') == 'De 46 a 55 anos' ? 'De 46 a 55 anos' : '' }}>
                                    {{ 'De 46 a 55 anos' }}
                                </option>
                                <option
                                    value="De 56 a 65 anos"
                                    {{ old('origem_id') == 'De 56 a 65 anos' ? 'De 56 a 65 anos' : '' }}>
                                    {{ 'De 56 a 65 anos' }}
                                </option>
                                <option
                                    value="De 66 a 75 anos"
                                    {{ old('origem_id') == 'De 66 a 75 anos' ? 'De 66 a 75 anos' : '' }}>
                                    {{ 'De 66 a 75 anos' }}
                                </option>
                                <option
                                    value="De 86 a 95 anos"
                                    {{ old('origem_id') == 'De 86 a 95 anos' ? 'De 86 a 95 anos' : '' }}>
                                    {{ 'De 86 a 95 anos' }}
                                </option>
                                <option
                                    value="Mais de 95 anos"
                                    {{ old('origem_id') == 'Mais de 95 anos' ? 'Mais de 95 anos' : '' }}>
                                    {{ 'Mais de 95 anos' }}
                                </option>
                            </select>
                        </div>

                        <div class="notificacao-form-group">
                            <label for="data_internacao" class="hcp-form-label">
                                Data de Internação
                                <span class="notificacao-required">*</span>
                            </label>

                            <input
                                type="date"
                                class="hcp-form-control"
                                name="data_internacao"
                                id="data_internacao"
                                max="{{ date('Y-m-d') }}"
                                value="{{ old('data_internacao') }}"
                                required>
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
                            <p>Registre quando ocorreu o evento, o setor envolvido, a categoria e 
                               as classificações correspondentes.</p>
                        </div>

                        <span class="notificacao-step">02</span>
                    </header>

                    <div class="hcp-card-body">

                        <div class="notificacao-fields-grid">

                            <div class="notificacao-form-group">
                                <label for="data_ocorrencia" class="hcp-form-label">
                                    Data da Notificação
                                    <span class="notificacao-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    class="hcp-form-control"
                                    name="data_ocorrencia"
                                    id="data_ocorrencia"
                                    max="{{ date('Y-m-d') }}"
                                    value="{{ old('data_ocorrencia') }}"
                                    required>
                            </div>

                            <div class="notificacao-form-group">
                                <label for="data_relato" class="hcp-form-label">
                                    Data do Evento
                                    <span class="notificacao-required">*</span>
                                </label>

                                <input
                                    type="datetime-local"
                                    class="hcp-form-control"
                                    name="data_relato"
                                    id="data_relato"
                                    value="{{ old('data_relato') }}"
                                    required>

                                <small class="notificacao-field-help">
                                    Data e hora do registro do evento.
                                </small>
                            </div>
                        </div>

                        <div class="notificacao-fields-grid">

                            <div class="notificacao-form-group">
                                <label for="origem_id" class="hcp-form-label">
                                    Setor
                                    <span class="notificacao-required">*</span>
                                </label>

                                <select
                                    class="js-example-basic-single hcp-form-control"
                                    name="origem_id"
                                    id="origem_id"
                                    required>

                                    <option value="">Selecione o setor notificado</option>
                                    @foreach ($origem as $origemItem)
                                        <option
                                            value="{{ $origemItem->id }}"
                                            {{ $origemItem->id == old('origem_id') ? 'selected' : '' }}>
                                                {{ $origemItem->descricao }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="notificacao-form-group">
                                <label for="turno" class="hcp-form-label">
                                    Turno
                                    <span class="notificacao-required">*</span>
                                </label>

                                <select
                                    class="js-example-basic-single hcp-form-control"
                                    name="turno"
                                    id="turno"
                                    required>

                                    <option value="">Selecione a idade do paciente</option>
                                    <option
                                        value="Diurno (07:00 às 19:00)"
                                        {{ old('origem_id') == 'Diurno (07:00 às 19:00)' ? 'Diurno (07:00 às 19:00)' : '' }}>
                                        {{ 'Diurno (07:00 às 19:00)' }}
                                    </option>
                                    <option
                                        value="Noturno (19:00 às 07:00)"
                                        {{ old('origem_id') == 'Noturno (19:00 às 07:00)' ? 'Noturno (19:00 às 07:00)' : '' }}>
                                        {{ 'Noturno (19:00 às 07:00)' }}
                                    </option>
                                    <option
                                        value="Não sei informar"
                                        {{ old('origem_id') == 'Não sei informar' ? 'Não sei informar' : '' }}>
                                        {{ 'Não sei informar' }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="notificacao-fields-grid">

                            <div class="notificacao-form-group"> 
                                <label for="ocorrencia_id" class="hcp-form-label">
                                    Tipo do Evento
                                    <span class="notificacao-required">*</span>
                                </label>
                                
                                <select
                                    class="js-example-basic-single hcp-form-control"
                                    name="ocorrencia_id"
                                    id="ocorrencia_id"
                                    onchange="ocorrencia_itens()"
                                    required>

                                    <option value="">Selecione o setor notificado</option>
                                    @foreach ($ocorrencia as $ocorrencia)
                                        <option
                                            value="{{ $ocorrencia->id }}"
                                            {{ $ocorrencia->id == old('ocorrencia_id') ? 'selected' : '' }}>
                                                {{ $ocorrencia->descricao }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="notificacao-form-group"> 
                                <label for="descricao_id" class="hcp-form-label">
                                    Classificação do Tipo do Evento
                                </label>

                                <select
                                    class="js-example-basic-single hcp-form-control"
                                    name="descricao_id"
                                    id="descricao_id"
                                    onchange="ocorrencia_descricao()">

                                    <option value="">Selecione a classificação do tipo do evento</option>
                                    @foreach ($descricao_ocorrencia as $descricao_ocorrencia)
                                        <option
                                            value="{{ $descricao_ocorrencia->id }}"
                                            {{ $descricao_ocorrencia->id == old('descricao_id') ? 'selected' : '' }}>
                                                {{ $descricao_ocorrencia->descricao }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="notificacao-fields-grid">
                            <div class="notificacao-form-group"> 
                                <label for="descricao_id" class="hcp-form-label">
                                    Classificação do Tipo do Evento (descrição)
                                </label>
                                <input
                                    type="text"
                                    class="hcp-form-control"
                                    name="tipo_classificacao_descricao"
                                    id="tipo_classificacao_descricao"
                                    value="{{ old('tipo_classificacao_descricao') }}"
                                    disabled
                                    placeholder="Informe a Classificação do Tipo do Evento (descrição)">
                            </div>
                        </div> <br>

                        <div class="notificacao-fields-grid">
                            <div class="notificacao-form-group"> 
                                <label for="classificacao_ocorrencia_id" class="hcp-form-label">
                                    Classificação do Evento
                                    <span class="notificacao-required">*</span>
                                </label>
                                <select
                                    class="js-example-basic-single hcp-form-control"
                                    name="classificacao_ocorrencia_id"
                                    id="classificacao_ocorrencia_id"
                                    onchange="classificacao_ocorrencia_func()"
                                    required>

                                    <option value="">Selecione a classificação do tipo do evento</option>

                                    @foreach ($classificacao_ocorrencia as $classificacao_ocorrencia)
                                        <option
                                            value="{{ $classificacao_ocorrencia->id }}"
                                            {{ $classificacao_ocorrencia->id == old('classificacao_ocorrencia_id') ? 'selected' : '' }}>
                                                {{ $classificacao_ocorrencia->descricao }}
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
                                    Classificação do Dano
                                    <span class="notificacao-required">*</span>
                                </label>
                               <select
                                    class="js-example-basic-single hcp-form-control"
                                    name="classificacao_dano_id"
                                    id="classificacao_dano_id"
                                    required>

                                    <option value="">Selecione a classificação do tipo do evento</option>
                                    @foreach ($classificacao_dano as $classificacao_dano)
                                        <option
                                            value="{{ $classificacao_dano->id }}"
                                            {{ $classificacao_dano->id == old('classificacao_dano_id') ? 'selected' : '' }}>
                                                {{ $classificacao_dano->descricao }}
                                        </option>
                                    @endforeach
                                </select> 
                            </div>
                        </div>
                    </div>
                </section>

                {{-- =================================================
                    ETAPA 03 — DESCRIÇÃO DO EVENTO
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

                        <span class="notificacao-step">03</span>
                    </header>

                    <div class="hcp-card-body">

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
                                placeholder="Descreva os fatos, o contexto e as circunstâncias da ocorrência...">
                                    {{ old('descricao_evento') }}</textarea>
                        </div>

                        <div class="notificacao-form-group">
                            <label for="acao_corretiva" class="hcp-form-label">
                                Ação corretiva imediata
                                <span class="notificacao-required">*</span>
                            </label>

                            <textarea
                                class="hcp-form-control notificacao-form-textarea"
                                name="acao_corretiva"
                                id="acao_corretiva"
                                rows="5"
                                placeholder="Informe as medidas tomadas imediatamente, se houver..."
                                required>
                                    {{ old('acao_corretiva') }}</textarea>
                        </div>

                    </div>
                </section>            

                {{--  =================================================
                    ETAPA 04 — ANEXOS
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

                        <span class="notificacao-step">04</span>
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
                                accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <button
                            type="button"
                            class="hcp-btn hcp-btn-outline notificacao-add-attachment"
                            id="addAnexo2"
                            title="Adicionar anexo secundário"
                            onclick="addAnexo(event)">
                                <i class="bi bi-plus-circle"></i>
                                Adicionar outro anexo
                        </button>

                        <div
                            id="trAnexoSecundario"
                            class="notificacao-secondary-attachment">
                        </div>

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
                        class="hcp-btn hcp-btn-outline">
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

</script>
@endsection

<style>
    #main-content {
        padding-top: 0;
        padding-bottom: 0;
    }
</style>