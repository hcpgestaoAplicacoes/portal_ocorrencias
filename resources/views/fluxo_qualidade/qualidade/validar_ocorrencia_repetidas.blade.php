<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VALIDAR OCORRÊNCIA</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
    <style>
        .table.recolhida {
            display: none;
        }

        .div-exibicao {
            display: none;
        }

        .div-exibicao.exibida {
            display: block;
        }

        .btn-voltar {
            margin-bottom: 10px;
        }
    </style>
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
                if (select.value == 1 || select.value == 2 || select.value == 3 || select.value == 4) {
                    if(classificacao_dano.descricao == 'Sem Dano'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                    }
                } else if (select.value == 5){
                    if(classificacao_dano.descricao == 'Dano Leve' || classificacao_dano.descricao == 'Dano Moderado' || classificacao_dano.descricao == 'Dano Grave'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                    }
                } else {
                    if(classificacao_dano.descricao == 'Dano Grave' || classificacao_dano.descricao == 'Óbito'){
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                    }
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
    </script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-ligth">
        <div class="container">
            <a class="navbar-brand text-dark" href="#"></a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
					<th><center><a class="btn btn-warning" href="{{ route('listagemOcorrenciasQualidadeValidar') }}">Voltar</a></center></th>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        @if ($errors->any())
            <div class="alert alert-success">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
	  <form action="{{ route('valida_ocorrencia_qualidade', $ocorrencia[0]->id) }}" method="post" id="formID" enctype="multipart/form-data">
      <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <table class="table" id="tabela">
            <thead>
                <tr>
                    <th colspan="2"><center>VALIDAR NOTIFICAÇÃO DE OCORRÊNCIA</center></th>
                </tr>
            </thead>
            <tbody>
                @if($ocorrencia[0]->unidade_id != 7) 
                <tr>
                    <td>
                        <b>Data da Ocorrência:</b>
                        <input type="text" class="form-control form-control-sm" name="data_ocorrencia" id="data_ocorrencia" value="<?php
                                                $date=date_create($ocorrencia[0]->data_ocorrencia);
                                                echo date_format($date,"d/m/Y");
                                            ?>" readonly />
                    </td>
                    <td>
                        <b>Nome do Paciente:</b>
                        <input type="text" class="form-control form-control-sm" name="nome_paciente" id="nome_paciente" value="{{ $ocorrencia[0]->nome_paciente }}" readonly />
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Data do Relato:</b>
                        <input type="text" class="form-control form-control-sm" name="data_relato" id="data_relato" value="<?php
                                                $date=date_create($ocorrencia[0]->data_relato);
                                                echo date_format($date,"d/m/Y");
                                            ?>" readonly />
                    </td>
                    <td>
                        <b>Registro:</b>
                        <input type="text" class="form-control form-control-sm" name="registro" id="registro" value="{{ $ocorrencia[0]->registro }}" readonly />
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Setor Notificante:</b>
                        <select class="form-control form-control-sm" name="processo_id" id="processo_id" readonly>
                            @foreach($processo as $processo)
                                @if($processo->id == $ocorrencia[0]->processo_id)
                                    <option value="<?php echo $processo->id; ?>" selected>{{ $processo->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <b>Setor Notificado:</b>
                        <select class="form-control form-control-sm" name="origem_id" id="origem_id" readonly>
                            @foreach($origem as $origem)
                                @if($origem->id == $ocorrencia[0]->origem_id)
                                    <option value="<?php echo $origem->id; ?>" selected>{{ $origem->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
                
                @if($ocorrencia[0]->origem_id == 49 || $ocorrencia[0]->origem_id == 108)
                    <tr>
                        <td colspan="2">
                            <b>Informe os chamados abertos no GLPI:<span style="color: red;">*</span></b>
                            <input type="text" class="form-control form-control-sm" name="chamados" id="chamados" value="<?php echo $ocorrencia[0]->chamados; ?>"  readonly />
                        </td>
                    </tr>
                @endif
                
                <tr>
                    <td>
                        <b>Esta Notificação é?</b>
                        <select class="form-control form-control-sm" name="notificacao_id" id="notificacao_id" readonly >
                            @foreach($notificacao as $notificacao)
                                @if($notificacao->id == $ocorrencia[0]->notificacao_id)
                                    <option value="<?php echo $notificacao->id; ?>" selected>{{ $notificacao->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <b>Data de Nascimento:</b>
                        <input type="text" class="form-control form-control-sm" name="data_nascimento" id="data_nascimento" value="<?php
                                                if ($ocorrencia[0]->data_nascimento != null){$date=date_create($ocorrencia[0]->data_nascimento);
                                                echo date_format($date,"d/m/Y");}
                                            ?>"  readonly  />
                    </td>
                </tr>
                <tr><td colspan="2">&nbsp;</td></tr>
                <tr>
                    <td>
                        <b>Ocorrência Relacionada à:</b>
                        <select class="form-control form-control-sm" name="ocorrencia_id" id="ocorrencia_id"  readonly onchange="ocorrencia_itens()">
                            @foreach($ocorren as $ocorren)
                                @if($ocorren->id == $ocorrencia[0]->ocorrencia_id)
                                    <option value="<?php echo $ocorren->id; ?>" selected>{{ $ocorren->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <b>Descrição da Ocorrência:</b>
                        <select class="form-control form-control-sm" name="descricao_id" id="descricao_id" readonly>
                            <option value="">Selecione...</option>
                            @foreach($descricao_ocorrencia as $descricao_ocorrencia)
                                @if($descricao_ocorrencia->id == $ocorrencia[0]->descricao_id)
                                    <option value="<?php echo $descricao_ocorrencia->id; ?>" selected>{{ $descricao_ocorrencia->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Descrição do Evento:</b>
                        <textarea class="form-control form-control-sm" name="descricao_evento" id="descricao_evento" readonly >{{ $ocorrencia[0]->descricao_evento }}</textarea>
                    </td>
                    <td>
                        <b>Ação Corretiva Imediata:</b>
                        <textarea class="form-control form-control-sm" name="acao_corretiva" id="acao_corretiva" readonly >{{ $ocorrencia[0]->acao_corretiva }}</textarea>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Data da Ação Corretiva:</b>
                        <input type="text" class="form-control form-control-sm" name="data_acao_corretiva" id="data_acao_corretiva" value="<?php
                                                $date=date_create($ocorrencia[0]->data_acao_corretiva);
                                                echo date_format($date,"d/m/Y");
                                            ?>" readonly  />
                    </td>
                    <td>
                        <b>Responsável pela Ação:</b>
                        <input type="text" class="form-control form-control-sm" name="responsavel_acao" id="responsavel_acao" value="{{ $ocorrencia[0]->responsavel_acao }}" readonly  />
                    </td>
                </tr>
                <tr><td colspan="2">&nbsp;</td></tr>
                <tr>
                    <td>
                        <b>Classificação de Ocorrência pelo Notificante:</b>
                        <select class="form-control form-control-sm" name="classificacao_ocorrencia_id" id="classificacao_ocorrencia_id"  readonly onchange="classificacao_ocorrencia()">
                            @foreach($classificacao_ocorrencia as $classificacao_ocorrencia)
                                @if($classificacao_ocorrencia->id == $ocorrencia[0]->classificacao_ocorrencia_id)
                                    <option title="<?php echo $classificacao_ocorrencia->texto; ?>" value="<?php echo $classificacao_ocorrencia->id; ?>" selected>{{ $classificacao_ocorrencia->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <b>Classificação do Dano:</b>
                        <select class="form-control form-control-sm" name="classificacao_dano_id" id="classificacao_dano_id" readonly>
                            @foreach($classificacao_dano as $classificacao_dano)
                                @if($classificacao_dano->id == $ocorrencia[0]->classificacao_dano_id)
                                    <option title="<?php echo $classificacao_dano->texto; ?>" value="<?php echo $classificacao_dano->id; ?>" selected>{{ $classificacao_dano->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <b>Classificar o Tipo de Incidente:</b>
                        <select class="form-control form-control-sm" name="tipo_incidente_id" id="tipo_incidentes_id"  readonly onchange="ocorrencia_tipos()">
                            @foreach($tipo_incidentes as $tipo_incidentes)
                                @if($tipo_incidentes->id == $ocorrencia[0]->tipo_incidente_id)
                                    <option value="<?php echo $tipo_incidentes->id; ?>" selected>{{ $tipo_incidentes->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                     <td>
                        <b>Processo (Tipo de Incidente):</b>
                        <select class="form-control form-control-sm" name="processo_tipo_incidente_id" id="processo_tipo_incidentes_id" readonly onchange="ocorrencia_processos()">
                            @foreach($processo_tipo_incidentes as $process_tipo_incidentes)
                                @if($process_tipo_incidentes->id == $ocorrencia[0]->processo_tipo_incidente_id)
                                    <option value="<?php echo $process_tipo_incidentes->id; ?>" selected>{{ $process_tipo_incidentes->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <b>Problema (Tipo de Incidente):</b>
                        <select class="form-control form-control-sm" name="problema_tipo_incidente_id" id="problema_tipo_incidentes_id" readonly>
                            @foreach($problema_tipo_incidentes as $problema_tipo_incidentes)
                                @if($problema_tipo_incidentes->id == $ocorrencia[0]->problema_tipo_incidente_id)
                                    <option value="<?php echo $problema_tipo_incidentes->id; ?>">{{ $problema_tipo_incidentes->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
               @else
                <tr>
                    <td>
                        <b>Nome do Paciente:</b>
                        <input type="text" class="form-control form-control-sm" name="nome_paciente" id="nome_paciente" value="{{ $ocorrencia[0]->nome_paciente }}" readonly />
                    </td>
                    <td>
                        <b>Atendimento do Paciente:</b>
                        <input type="text" class="form-control form-control-sm" name="registro" id="registro" value="{{ $ocorrencia[0]->registro }}" readonly />
                    </td>
                </tr>
                <tr>
                    <td>
                        <b style="display: block;">Idade:<span style="color: red;">*</span></b>
                        <input type="text" class="form-control form-control-sm" name="idade" id="idade" value="{{ $ocorrencia[0]->idade }}" readonly />
                    </td>
                    <td>
                        <b>Data de Internação:<span style="color: red;">*</span></b>
                        <input type="text" class="form-control form-control-sm" name="data_internacao" id="data_internacao" value="<?php
                                                $date=date_create($ocorrencia[0]->data_internacao);
                                                echo date_format($date,"d/m/Y");
                                            ?>" readonly />
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Data do Evento:<span style="color: red;">*</span></b>
                        <input type="text" class="form-control form-control-sm" name="data_relato" id="data_relato" value="<?php
                                                $date=date_create($ocorrencia[0]->data_relato);
                                                echo date_format($date,"d/m/Y");
                                            ?>" readonly />
                    </td>
                    <td>
                        <b>Data da Notificação:<span style="color: red;">*</span></b>
                        <input type="text" class="form-control form-control-sm" name="data_ocorrencia" id="data_ocorrencia" value="<?php
                                                $date=date_create($ocorrencia[0]->data_ocorrencia);
                                                echo date_format($date,"d/m/Y");
                                            ?>" readonly />
                    </td>
                </tr>  
                <tr>
                    <td>
                        <b style="display: block;">Turno:<span style="color: red;">*</span></b>
                        <input type="text" class="form-control form-control-sm" name="turno" id="turno" value="{{ $ocorrencia[0]->turno }}" readonly />
                    </td>
                    <td>
                        <b>Setor:</b>
                        <select class="form-control form-control-sm" name="processo_id" id="processo_id" readonly>
                            @foreach($processo as $origem)
                                @if($origem->id == $ocorrencia[0]->processo_id)
                                    <option value="<?php echo $origem->id; ?>" selected>{{ $origem->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b style="display: block;">Tipo do Evento:<span style="color: red;">*</span></b>
                        <select class="form-control form-control-sm" name="ocorrencia_id" id="ocorrencia_id" required readonly onchange="ocorrencia_itens()">
                            @foreach($ocorren as $ocorren)
                                @if($ocorren->id == $ocorrencia[0]->ocorrencia_id)
                                    <option value="<?php echo $ocorren->id; ?>" selected>{{ $ocorren->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <b>Classificação do Tipo do Evento:</b>
                        <select class="form-control form-control-sm" name="descricao_id" id="descricao_id" readonly>
                            @foreach($descricao_ocorrencia as $origem)
                                @if($origem->id == $ocorrencia[0]->descricao_id)
                                    <option value="<?php echo $origem->id; ?>" selected>{{ $origem->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                        <input type="text" class="form-control form-control-sm" name="tipo_classificacao_descricao" id="tipo_classificacao_descricao" value="{{ $ocorrencia[0]->tipo_classificacao_descricao }}" readonly />
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Descrição do Evento:</b>
                        <textarea class="form-control form-control-sm" name="descricao_evento" id="descricao_evento" readonly>{{ $ocorrencia[0]->descricao_evento }}</textarea>
                    </td>
                    <td>
                        <b>Ação Corretiva Imediata:</b>
                        <textarea class="form-control form-control-sm" name="acao_corretiva" id="acao_corretiva" readonly>{{ $ocorrencia[0]->acao_corretiva }}</textarea>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Classificação de Ocorrência:</b>
                        <select class="form-control form-control-sm" name="classificacao_ocorrencia_id" id="classificacao_ocorrencia_id" readonly onchange="classificacao_ocorrencia()">
                            @foreach($classificacao_ocorrencia as $classificacao_ocorrencia)
                                @if($classificacao_ocorrencia->id == $ocorrencia[0]->classificacao_ocorrencia_id)
                                    <option title="<?php echo $classificacao_ocorrencia->texto; ?>" value="<?php echo $classificacao_ocorrencia->id; ?>" selected>{{ $classificacao_ocorrencia->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <b>Classificação do Dano:</b>
                        <select class="form-control form-control-sm" name="classificacao_dano_id" id="classificacao_dano_id" readonly>
                            @foreach($classificacao_dano as $classificacao_dano)
                                @if($classificacao_dano->id == $ocorrencia[0]->classificacao_dano_id)
                                    <option title="<?php echo $classificacao_dano->texto; ?>" value="<?php echo $classificacao_dano->id; ?>" selected>{{ $classificacao_dano->descricao }}</option>
                                @endif
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b style="display: block;">Nº da Notificação NOTIVISA:<span style="color: red;">*</span></b>
                        <input type="text" class="form-control form-control-sm" style="width: 100%;" name="n_notivisa" id="n_notivisa" value="<?php echo $ocorrencia[0]->n_notivisa; ?>" readonly />
                    </td>
                    <td></td>
                </tr>
               @endif
                <tr><td colspan="2">&nbsp;</td></tr>
                <tr>
                    <td colspan="2">
                        @if($ocorrencia[0]->unidade_id != 7)
                            <a href="{{ route('alterar_ocorrencia', $ocorrencia[0]->id) }}" class="btn btn-primary">Alterar</a>
                        @else
                            <a href="{{ route('alterar_ocorrencia_hss', $ocorrencia[0]->id) }}" class="btn btn-primary">Alterar</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <b class="mr-2">Anexo:</b>
                        @if($ocorrencia[0]->anexo)
                            <a href="{{ asset('storage/ocorrencias/anexos/') }}/{{ $ocorrencia[0]->anexo }}" target="_blank"><div class="card mr-2 p-2" style="width: 320px; display: inline;"><?php echo $ocorrencia[0]->anexo;?></div></a>
                        @endif
                        <input type="file" name="anexo" id="anexo" class="btn btn-secondary" disabled>
                    </td>
                </tr>
                @if($ocorrencia[0]->anexo_secundario)
                    <tr>
                        <td colspan="2">
                            <b class="mr-2">Anexo Secundário:</b>
                            <a href="{{ asset('storage/ocorrencias/anexos/') }}/{{ $ocorrencia[0]->anexo_secundario }}" target="_blank"><div class="card mr-2 p-2" style="width: 320px; display: inline;"><?php echo $ocorrencia[0]->anexo_secundario;?></div></a>
                            <input type="file" name="anexo" id="anexo" class="btn btn-secondary" disabled>
                        </td>
                    </tr>
                @endif
                <input type="hidden" name="gestor" id="gestor" value="">
                <tr><td colspan="2">&nbsp;</td></tr>
                <tr>
                    <td colspan="2">
                        <div class="row"><input type="radio" name="status" id="status" value="1" <?php if($ocorrencia[0]->classificacao_ocorrencia_id == 1 || $ocorrencia[0]->classificacao_ocorrencia_id == 2 || $ocorrencia[0]->classificacao_ocorrencia_id == 3) { echo 'checked'; } else { echo 'disabled';} ?> class="form form-control-sm mr-2">Acompanhamento Mensal pelo Processo</div>
                        <div class="row"><input type="radio" name="status" id="status" value="6"  class="form form-control-sm mr-2">Análise do Evento</div>
                        <div class="row"><input type="radio" name="status" id="status" value="2" <?php if(($ocorrencia[0]->classificacao_ocorrencia_id == 4 || $ocorrencia[0]->classificacao_ocorrencia_id == 5) && $ocorrencia[0]->classificacao_dano_id == 1 || $ocorrencia[0]->classificacao_dano_id == 2 || $ocorrencia[0]->classificacao_dano_id == 3) { echo 'checked'; } else { echo 'disabled';} ?> class="form form-control-sm mr-2">Análise dos Fatores Contribuintes</div>
                        <div class="row"><input type="radio" name="status" id="status" value="3" <?php if(($ocorrencia[0]->classificacao_ocorrencia_id == 5 || $ocorrencia[0]->classificacao_ocorrencia_id == 6) && ($ocorrencia[0]->classificacao_dano_id == 4 || $ocorrencia[0]->classificacao_dano_id == 5)) { echo 'checked'; } else { echo 'disabled';} ?> class="form form-control-sm mr-2">Reunião de Evento Adverso</div>
                        <div class="row"><input type="radio" name="status" id="status" value="4" class="form form-control-sm mr-2">Improcedente</div>
                        <div class="row"><input type="radio" name="status" id="status" value="5" class="form form-control-sm mr-2">Finalizar Ocorrência</div>
                    </td>
                </tr>
			    <tr>
					<td colspan="2"><center><input class="btn btn-sm btn-success" type="submit" aria-label=".form-control-sm" value="Validar" name="submit" id="submit"></center></td>
				</tr>
            </tbody>
        </table>
		</form>
        <div class="div-exibicao" id="divExibicao">
            <button class="btn btn-dark btn-voltar" onclick="voltar()">Voltar</button>
            <div id="Resultado">

            </div>
        </div>
    </div>
</body>
</html>
