<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOVA OCORRÊNCIA</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/design-system-hcp.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function classificacao_ocorrencia() {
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
                    select_desc.disabled = false;
                    if(classificacao_dano.descricao == 'Sem Dano'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                    }
                } else if (select.value == 5){
                    select_desc.disabled = false;
                    if(classificacao_dano.descricao == 'Dano Leve' || classificacao_dano.descricao == 'Dano Moderado'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                    }
                } else if (select.value == 6) {
                    select_desc.disabled = false;
                    if(classificacao_dano.descricao == 'Dano Grave' || classificacao_dano.descricao == 'Óbito'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                    }
                } else {
                    select_desc.disabled = true;
                    select_desc.required = false;
                }
            });
            var dadosClassi = <?php echo json_encode($classificacao_ocorrencia); ?>;
            var divTip = document.getElementById("titleClasOcorr");
            dados.forEach(function(titleClassi) {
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
        function ocorrencia_tipos() {
            var select = document.getElementById("tipo_incidentes_id");
            var dados = <?php echo json_encode($processo_tipo_incidentes); ?>;
            var select_desc = document.getElementById("processo_tipo_incidentes_id");
            select_desc.innerHTML = "";
            var option   = document.createElement("option");
            option.text  = "Selecione a descricao do processo (tipo de incidente)";
            option.value = "";
            select_desc.appendChild(option);
            dados.forEach(function(ocorrencia) {
                if (ocorrencia.tipo_incidente_id == select.value) {
                    var option = document.createElement("option");
                    option.text  = ocorrencia.descricao;
                    option.value = ocorrencia.problema_id;
                    select_desc.appendChild(option);
                }
            });
        }
        function ocorrencia_processos() {
            var select = document.getElementById("processo_tipo_incidentes_id");
            var dados = <?php echo json_encode($problema_tipo_incidentes); ?>;
            var select_desc = document.getElementById("problema_tipo_incidentes_id");
            select_desc.innerHTML = "";
            var option   = document.createElement("option");
            option.text  = "Selecione a descricao da ocorrência";
            option.value = "";
            select_desc.appendChild(option);
            dados.forEach(function(prob_ocorrencia) {
                if (prob_ocorrencia.problema_id == select.value) {
                    var option = document.createElement("option");
                    option.text  = prob_ocorrencia.descricao;
                    option.value = prob_ocorrencia.id;
                    select_desc.appendChild(option);
                }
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
</head>
<body>
    <nav class="hcp-navbar">
        <a class="hcp-navbar-brand" href="{{ route('listagemOcorrencias') }}">
            <img src="{{ asset('imagens/gestao2.png') }}" alt="HCP Gestão">
            <span>Portal de Ocorrências</span>
        </a>
        <a class="hcp-btn hcp-btn-outline hcp-btn-sm" href="{{ route('listagemOcorrencias') }}">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </nav>

    <div class="hcp-container" style="padding-top: 2rem; padding-bottom: 3rem;">
        @if ($errors->any())
            <div class="hcp-alert hcp-alert-error">
                <ul style="margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="hcp-section-title">
            <h2>NOVA NOTIFICAÇÃO DE OCORRÊNCIA</h2>
            <div class="hcp-section-divider"></div>
        </div>

        <div class="hcp-card">
            <div class="hcp-card-body">
                <form action="{{ route('store_ocorrencia_novo') }}" method="post" id="formID" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Data da Ocorrência <span style="color: var(--hcp-danger);">*</span></label>
                                <input type="date" class="hcp-form-control" name="data_ocorrencia" id="data_ocorrencia" value="{{ old('data_ocorrencia') }}" required />
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Nome do Paciente</label>
                                <input type="text" class="hcp-form-control" name="nome_paciente" id="nome_paciente" value="{{ old('nome_paciente') }}" />
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Data do Relato <span style="color: var(--hcp-danger);">*</span></label>
                                <input type="date" class="hcp-form-control" name="data_relato" id="data_relato" value="{{ old('data_relato') }}" required />
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Data de Nascimento</label>
                                <input type="date" class="hcp-form-control" name="data_nascimento" id="data_nascimento" value="{{ old('data_nascimento') }}" />
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Setor Notificante <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="processo_id" id="processo_id" required>
                                    <option value="">Selecione...</option>
                                    @foreach($processo as $processo)
                                        <option value="<?php echo $processo->id; ?>" <?php if($processo->id == old('processo_id')) { echo 'selected'; } ?>>{{ $processo->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Registro</label>
                                <input type="text" class="hcp-form-control" name="registro" id="registro" value="{{ old('registro') }}" />
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Setor Notificado <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="origem_id" id="origem_id" required>
                                    <option value="">Selecione...</option>
                                    @foreach($origem as $origem)
                                        <option value="<?php echo $origem->id; ?>" <?php if($origem->id == old('origem_id')) { echo 'selected'; } ?>>{{ $origem->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Esta Notificação é? <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="notificacao_id" id="notificacao_id" required>
                                    <option value="">Selecione...</option>
                                    @foreach($notificacao as $notificacao)
                                        <option value="<?php echo $notificacao->id; ?>" <?php if($notificacao->id == old('notificacao_id')) { echo 'selected'; } ?>>{{ $notificacao->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Ocorrência Relacionada à <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="ocorrencia_id" id="ocorrencia_id" required onchange="ocorrencia_itens()">
                                    <option value="">Selecione...</option>
                                    @foreach($ocorrencia as $ocorrencia)
                                        <option value="<?php echo $ocorrencia->id; ?>" <?php if($ocorrencia->id == old('ocorrencia_id')) { echo 'selected'; } ?>>{{ $ocorrencia->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Descrição da Ocorrência <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="descricao_id" id="descricao_id" required>
                                    <option value="">Selecione...</option>
                                    @foreach($descricao_ocorrencia as $descricao_ocorrencia)
                                        <option value="<?php echo $descricao_ocorrencia->id; ?>" <?php if($descricao_ocorrencia->id == old('descricao_id')) { echo 'selected'; } ?>>{{ $descricao_ocorrencia->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Descrição do Evento <span style="color: var(--hcp-danger);">*</span></label>
                                <textarea class="hcp-form-control" name="descricao_evento" id="descricao_evento" required>{{ old('descricao_evento') }}</textarea>
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Ação Corretiva Imediata <span style="color: var(--hcp-danger);">*</span></label>
                                <textarea class="hcp-form-control" name="acao_corretiva" id="acao_corretiva" required>{{ old('acao_corretiva') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Data da Ação Corretiva <span style="color: var(--hcp-danger);">*</span></label>
                                <input type="date" class="hcp-form-control" name="data_acao_corretiva" id="data_acao_corretiva" value="{{ old('data_acao_corretiva') }}" required />
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Responsável pela Ação</label>
                                <input type="text" class="hcp-form-control" name="responsavel_acao" id="responsavel_acao" value="{{ old('responsavel_acao') }}" />
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Classificação de Ocorrência <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="classificacao_ocorrencia_id" id="classificacao_ocorrencia_id" required onchange="classificacao_ocorrencia()">
                                    <option value="">Selecione...</option>
                                    @foreach($classificacao_ocorrencia as $classificacao_ocorrencia)
                                        <option title="<?php echo $classificacao_ocorrencia->texto; ?>" value="<?php echo $classificacao_ocorrencia->id; ?>">{{ $classificacao_ocorrencia->descricao }}</option>
                                    @endforeach
                                </select>
                                <div id="titleClasOcorr" class="hcp-form-label" style="color: var(--hcp-danger); margin-top: 0.25rem;"></div>
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Classificação do Dano <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="classificacao_dano_id" id="classificacao_dano_id" onchange="classificacaoDanoTitle();" required disabled>
                                    <option value="">Selecione...</option>
                                    @foreach($classificacao_dano as $classificacao_dano)
                                        <option title="<?php echo $classificacao_dano->texto; ?>" value="<?php echo $classificacao_dano->id; ?>">{{ $classificacao_dano->descricao }}</option>
                                    @endforeach
                                </select>
                                <div id="titleClasDano" class="hcp-form-label" style="color: var(--hcp-danger); margin-top: 0.25rem;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Classificar o Tipo de Incidente <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="tipo_incidente_id" id="tipo_incidentes_id" required onchange="ocorrencia_tipos()">
                                    <option value="">Selecione...</option>
                                    @foreach($tipo_incidentes as $tipo_incidentes)
                                        <option value="<?php echo $tipo_incidentes->id; ?>">{{ $tipo_incidentes->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row">
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Processo (Tipo de Incidente) <span style="color: var(--hcp-danger);">*</span></label>
                                <select class="js-example-basic-single hcp-form-control" name="processo_tipo_incidente_id" id="processo_tipo_incidentes_id" required onchange="ocorrencia_processos()">
                                    <option value="">Selecione...</option>
                                    @foreach($processo_tipo_incidentes as $processo_tipo_incidentes)
                                        <option value="<?php echo $processo_tipo_incidentes->id; ?>">{{ $processo_tipo_incidentes->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="hcp-col-12 hcp-col-md-6">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Problema (Tipo de Incidente)</label>
                                <select class="js-example-basic-single hcp-form-control" name="problema_tipo_incidente_id" id="problema_tipo_incidentes_id">
                                    <option value="">Selecione...</option>
                                    @foreach($problema_tipo_incidentes as $problema_tipo_incidentes)
                                        <option value="<?php echo $problema_tipo_incidentes->id; ?>">{{ $problema_tipo_incidentes->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="hcp-row" style="margin-top: 0.5rem;">
                        <div class="hcp-col-12">
                            <div class="hcp-form-group">
                                <label class="hcp-form-label">Anexo</label>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                                    <input type="file" name="anexo" id="anexo" class="hcp-btn hcp-btn-ghost" style="border: 1px dashed var(--hcp-border); padding: 0.5rem; border-radius: var(--radius-md); width: auto;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="gestor" id="gestor" value="">

                    <div class="hcp-row" style="margin-top: 1.5rem;">
                        <div class="hcp-col-12" style="display: flex; gap: 0.75rem; flex-wrap: wrap; justify-content: center;">
                            <button type="submit" class="hcp-btn hcp-btn-primary" style="min-width: 200px;">
                                <i class="bi bi-check-lg"></i> Registrar Ocorrência
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>
</body>
</html>