<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALTERAR OCORRÊNCIA</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
                if (select.value == 4) {
                    if(classificacao_dano.descricao == 'Sem Dano') {
                        var option = document.createElement("option");
                        option.text  = classificacao_dano.descricao;
                        option.value = classificacao_dano.id;
                        select_desc.appendChild(option);
                        select_desc.required = true;
                        select_desc.disabled = true;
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
            if(select2 == 848 || select2 == 854 || select2 == 858 || select2 == 864 || select2 == 867 || select2 == 871 
            || select2 == 876 || select2 == 881 || select2 == 889 || select2 == 897 || select2 == 903 || select2 == 909 
            || select2 == 913 || select2 == 919 || select2 == 927 || select2 == 933 || select2 == 940) {
                document.getElementById('tipo_classificacao_descricao').disabled = false;
            } else {
                document.getElementById('tipo_classificacao_descricao').disabled = true;
            } 
        }
    </script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-ligth">
        <div class="container">
            <a class="navbar-brand text-dark" href="#"></a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
					<th><center><a class="btn btn-warning" href="{{ route('validar_ocorrencia', $ocorrencia[0]->id) }}">Voltar</a></center></th>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <header>
            <h1 style="font-size: 18px; font-weight: bold;"><center>ALTERAR NOTIFICAÇÃO DE HSS</center></h1>
        </header>
	  <form action="{{ route('update_registro_ocorrencia_hss', $ocorrencia[0]->id) }}" method="post" id="formID" enctype="multipart/form-data">
      <input type="hidden" name="_token" value="{{ csrf_token() }}" />
      <div class="row mt-4">  
        <div class="col">
            <b>Nome do Paciente:<span style="color: red;">*</span></b>
            <input type="text" class="form-control form-control-sm" style="width: 100%;" name="nome_paciente" id="nome_paciente" value="<?php echo $ocorrencia[0]->nome_paciente; ?>" />
        </div>
        <div class="col">
            <b>Atendimento do Paciente:<span style="color: red;">*</span></b>
            <input type="text" class="form-control form-control-sm" style="width: 100%;" name="registro" id="registro" value="<?php echo $ocorrencia[0]->registro; ?>" />
        </div>
      </div> <br>
      <div class="row mt-0">
        <div class="col">
            <b style="display: block;">Idade:<span style="color: red;">*</span></b>
            <select class="js-example-basic-single" style="width: 100%;" name="idade" id="idade">
                <option value="">Selecione...</option>
                <option value="De 12 a 17 anos" <?php if($ocorrencia[0]->idade == "De 12 a 17 anos") { echo 'selected'; } ?>>De 12 a 17 anos</option>
                <option value="De 18 a 25 anos" <?php if($ocorrencia[0]->idade == "De 18 a 25 anos") { echo 'selected'; } ?>>De 18 a 25 anos</option>
                <option value="De 26 a 35 anos" <?php if($ocorrencia[0]->idade == "De 26 a 35 anos") { echo 'selected'; } ?>>De 26 a 35 anos</option>
                <option value="De 36 a 45 anos" <?php if($ocorrencia[0]->idade == "De 36 a 45 anos") { echo 'selected'; } ?>>De 36 a 45 anos</option>
                <option value="De 46 a 55 anos" <?php if($ocorrencia[0]->idade == "De 46 a 55 anos") { echo 'selected'; } ?>>De 46 a 55 anos</option>
                <option value="De 56 a 65 anos" <?php if($ocorrencia[0]->idade == "De 56 a 65 anos") { echo 'selected'; } ?>>De 56 a 65 anos</option>
                <option value="De 66 a 75 anos" <?php if($ocorrencia[0]->idade == "De 66 a 75 anos") { echo 'selected'; } ?>>De 66 a 75 anos</option>
                <option value="De 76 a 85 anos" <?php if($ocorrencia[0]->idade == "De 76 a 85 anos") { echo 'selected'; } ?>>De 76 a 85 anos</option>
                <option value="De 86 a 95 anos" <?php if($ocorrencia[0]->idade == "De 86 a 95 anos") { echo 'selected'; } ?>>De 86 a 95 anos</option>
                <option value="Mais de 95 anos" <?php if($ocorrencia[0]->idade == "Mais de 95 anos") { echo 'selected'; } ?>>Mais de 95 anos</option>
            </select>
        </div>
        <div class="col">
            <b>Data de Internação:<span style="color: red;">*</span></b>
            <input type="date" class="form-control form-control-sm" style="width: 100%;" name="data_internacao" max="9999-12-31" id="data_internacao" value="<?php echo $ocorrencia[0]->data_internacao; ?>" />
        </div>
      </div>   <br>
      <div class="row mt-0">
        <div class="col">
            <b>Data do Evento:<span style="color: red;">*</span></b>
            <input type="date" class="form-control form-control-sm" style="width: 100%;" name="data_relato" max="9999-12-31" id="data_relato" value="<?php echo $ocorrencia[0]->data_relato; ?>" />
        </div>
         <div class="col">
            <b>Data da Notificação:<span style="color: red;">*</span></b>
            <input type="date" class="form-control form-control-sm" style="width: 100%;" name="data_ocorrencia" max="9999-12-31" id="data_ocorrencia" value="<?php echo $ocorrencia[0]->data_ocorrencia; ?>" />
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
            <b style="display: block;">Turno do Evento:<span style="color: red;">*</span></b>
            <select class="js-example-basic-single" style="width: 100%;" name="turno" id="turno">
                <option value="">Selecione...</option>
                <option value="Diurno (07:00 às 19:00)" <?php if($ocorrencia[0]->turno == "Diurno (07:00 às 19:00)") { echo 'selected'; } ?>>Diurno (07:00 às 19:00)</option>
                <option value="Noturno (19:00 às 07:00)" <?php if($ocorrencia[0]->turno == "Noturno (19:00 às 07:00)") { echo 'selected'; } ?>>Noturno (19:00 às 07:00)</option>
                <option value="Não sei informar" <?php if($ocorrencia[0]->turno == "Não sei informar") { echo 'selected'; } ?>>Não sei informar</option>
            </select>
        </div>
        <div class="col">
            <b style="display: block;">Setor:<span style="color: red;">*</span></b>
            <select class="js-example-basic-single" style="width: 100%;" name="processo_id" id="processo_id">
                <option value="">Selecione...</option>
                @foreach($origem as $origem)
                    <option value="<?php echo $origem->id; ?>" <?php if($origem->id == $ocorrencia[0]->processo_id) { echo 'selected'; } ?>>{{ $origem->descricao }}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
            <b>Tipo do Evento:<span style="color: red;">*</span></b>
            <select class="js-example-basic-single" style="width: 100%;" name="ocorrencia_id" id="ocorrencia_id" onchange="ocorrencia_itens()">
                <option value="">Selecione...</option>
                @foreach($ocorren as $oc)
                    <option value="<?php echo $oc->id; ?>" <?php if($oc->id == $ocorrencia[0]->ocorrencia_id) { echo 'selected'; } ?>>{{ $oc->descricao }}</option>
                @endforeach
            </select>
        </div>
        <div class="col">
            <b>Classificação do Tipo do Evento:</b>
            @foreach($descricao_ocorrencia as $doc)
              @if($doc->id == $ocorrencia[0]->descricao_id)
                   <input readonly type="text" class="form-control form-control-sm" style="width: 100%;" name="descricao_id_old" id="descricao_id_old" value="<?php echo $doc->descricao; ?>" />   
              @endif
            @endforeach
            <select class="js-example-basic-single" style="width: 100%;" name="descricao_id" id="descricao_id" onchange="ocorrencia_descricao()" >
                <option value="">Selecione...</option>
                @foreach($descricao_ocorrencia as $doc) 
                    <option value="<?php echo $doc->id; ?>" <?php if($doc->id == $ocorrencia[0]->descricao_id) { echo 'selected'; } ?>>{{ $doc->descricao }}</option>
                @endforeach
            </select>
            <input disabled type="text" class="form-control form-control-sm" style="width: 100%;" name="tipo_classificacao_descricao" id="tipo_classificacao_descricao" value="<?php echo $ocorrencia[0]->tipo_classificacao_descricao; ?>" />
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
            <b>Descrição do Evento:<span style="color: red;">*</span></b>
            <textarea class="form-control form-control-sm" style="width: 100%;" name="descricao_evento" id="descricao_evento" value=""><?php echo $ocorrencia[0]->descricao_evento; ?></textarea>
        </div>
        <div class="col">
            <b>Ações Imediatas Realizadas:<span style="color: red;">*</span></b>
            <textarea class="form-control form-control-sm" style="width: 100%;" name="acao_corretiva" id="acao_corretiva" value=""><?php echo $ocorrencia[0]->acao_corretiva; ?></textarea>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
            <b style="display: block;">Classificação do Evento:<span style="color: red;">*</span></b>
            <select class="js-example-basic-single" style="width: 100%;" name="classificacao_ocorrencia_id" id="classificacao_ocorrencia_id" onchange="classificacao_ocorrencia()">
                <option value="">Selecione...</option>
                @foreach($classificacao_ocorrencia as $classificacao_ocorrencia)
                    <option title="<?php echo $classificacao_ocorrencia->texto; ?>" value="<?php echo $classificacao_ocorrencia->id; ?>" <?php if($classificacao_ocorrencia->id == $ocorrencia[0]->classificacao_ocorrencia_id) { echo 'selected'; } ?>>{{ $classificacao_ocorrencia->descricao }}</option>
                @endforeach
            </select>
            <div id="titleClasOcorr" class="titleClasOcorr"></div>
        </div>
        <div class="col">
            <b style="display: block;">Classificação do Dano:<span style="color: red;">*</span></b>
            @foreach($classificacao_dano as $cd)
              @if($cd->id == $ocorrencia[0]->classificacao_dano_id)
                   <input readonly type="text" class="form-control form-control-sm" style="width: 100%;" name="classificacao_dano_id_" id="classificacao_dano_id_" value="<?php echo $cd->descricao; ?>" />   
              @endif
            @endforeach
            
            <select class="js-example-basic-single" style="width: 100%;" name="classificacao_dano_id" id="classificacao_dano_id" onchange="classificacaoDanoTitle();">
                <option value="">Selecione...</option>
                @foreach($classificacao_dano as $cd2)
                    <option title="<?php echo $cd2->texto; ?>" value="<?php echo $cd2->id; ?>" <?php if($cd2->id == $ocorrencia[0]->classificacao_dano_id) { echo 'selected'; } ?>>{{ $cd2->descricao }}</option>
                @endforeach
            </select>
            <div id="titleClasDano" class="titleClasDano"></div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
            <b style="display: block;">Nº da Notificação NOTIVISA:<span style="color: red;">*</span></b>
            <input type="text" class="form-control form-control-sm" style="width: 100%;" name="n_notivisa" id="n_notivisa" value="<?php echo $ocorrencia[0]->n_notivisa; ?>" />
        </div>
        <div class="col"> 

        </div>
      </div>
        <table class="table mt-4" id="tabela">
            <tbody>
                <tr>
                    <td colspan="2">
                        <b class="mr-2">Anexo:</b>
                        @if(isset($ocorrencia[0]->anexo))
                            <a href="{{ asset('storage/ocorrencias/anexos/') }}/{{ $ocorrencia[0]->anexo }}" target="_blank"><div class="card mr-2 p-2" style="width: 320px; display: inline;"><?php echo $ocorrencia[0]->anexo;?> <i class="bi bi-pdf"></i></div></a>
                        @endif
                        <input type="file" name="anexo" id="anexo" class="btn btn-secondary" accept=".pdf,.jpg,.png">
                    </td>
                    @if(isset($ocorrencia[0]->anexo_secundario))
                        <td>
                            <button class="btn btn-secundary" id="addAnexo2" title="Adicionar Anexo Secundário" onclick="addAnexo()"><i class="bi bi-plus"></i></button>
                        </td>
                    @endif
                </tr>
                @if(isset($ocorrencia[0]->anexo_secundario))
                    <tr>
                        <td colspan="2">
                            <b class="mr-2">Anexo Secundário:</b>
                            <a href="{{ asset('storage/ocorrencias/anexos/') }}/{{ $ocorrencia[0]->anexo_secundario }}" target="_blank"><div class="card mr-2 p-2" style="width: 320px; display: inline;"><?php echo $ocorrencia[0]->anexo_secundario;?></div></a>
                            <input type="file" name="anexo_secundario" id="anexo_secundario" class="btn btn-secondary">
                        </td>
                    </tr>
                @endif
                <tr id="trAnexoSecundario" style="display: none;"></tr>
                <script>
                    const addAnexo2 = document.getElementById('addAnexo2');
                    const trAnexoSecundario = document.getElementById('trAnexoSecundario');

                    let cond = 0;
                    function addAnexo(){
                        event.preventDefault();
                        if(cond == 0){
                            trAnexoSecundario.style.display = 'table-row';
                            const td1 = document.createElement('td');
                            td1.id = 'td1';
                            td1.colSpan = 3;
                            const b = document.createElement('b');
                            b.id = 'b1';
                            b.classList.add('mr-2');
                            b.textContent = 'Anexo Secundário: ';
                            const inputFile = document.createElement('input');
                            inputFile.type = 'file';
                            inputFile.classList.add('btn', 'btn-secondary');
                            inputFile.id = 'anexoSecundario';
                            inputFile.name = 'anexo_secundario';
                            inputFile.accept = ".pdf,.jpg,.png";
    
                            trAnexoSecundario.appendChild(td1);
                            td1.appendChild(b);
                            td1.appendChild(inputFile);
                            cond++;
                        }
                    }
                </script>
                <input type="hidden" name="gestor" id="gestor" value="">
			    <tr>
					<td colspan="3"><center><input class="btn btn-sm btn-success" type="submit" aria-label=".form-control-sm" name="submit" id="submit"></center></td>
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
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>
</body>
</html>