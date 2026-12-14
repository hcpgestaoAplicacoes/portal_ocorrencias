<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOVA OCORRÊNCIA</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js" type="text/javascript"></script>	
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('js/validacao.js') }}"> </script>
    <style>
        .table.recolhida { display: none; }
        .div-exibicao { display: none; }
        .div-exibicao.exibida { display: block; }
        .btn-voltar { margin-bottom: 10px; }

        /* Estilo das Abas (Tabs) */
        .nav-pills .nav-link {
            border-radius: 8px;
            font-weight: 600;
            color: #6c757d;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        .nav-pills .nav-link.active {
            background-color: #2563eb !important; /* Azul Moderno */
            color: #fff !important;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }

        /* ========================================================
           NOVO: Alinhamento perfeito e Imagens sem fundo (Likert) 
           ======================================================== */
        .option-card {
            transition: all 0.2s ease;
            cursor: pointer;
            border: 2px solid transparent !important;
            /* Flexbox garante alinhamento 100% no centro */
            display: flex !important;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .option-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.08);
            border-color: #10b981 !important; /* Verde Moderno */
            background-color: #f8fafc !important;
        }
        
        /* TRUQUE PARA REMOVER O FUNDO BRANCO DAS CARINHAS */
        .option-card img {
            mix-blend-mode: multiply; 
            margin-bottom: 8px;
        }

        /* Centralizar o rádio e remover a margem do Bootstrap */
        .option-card input[type="radio"] {
            transform: scale(1.3);
            margin: 0 !important; /* Reseta as margens puxadas pro lado */
            position: static !important; 
            cursor: pointer;
        }

        /* ========================================================
           NOVO: Diminuindo o tamanho do texto dos Dropdowns
           ======================================================== */
        .form-control, .form-select {
            border-radius: 8px;
            font-size: 0.9rem !important; /* Tamanho da fonte menor */
        }
        /* Ajustes específicos para o componente Select2 */
        .select2-container--default .select2-selection--single {
            border-radius: 8px;
            border: 1px solid #ced4da;
            height: calc(2.25rem + 2px) !important; 
            padding: 0.375rem 0.75rem;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.9rem !important; /* Fonte menor aqui também */
            line-height: 1.5 !important;
        }

        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .btn-success-modern {
            background-color: #10b981 !important;
            border-color: #10b981 !important;
            color: #fff;
            border-radius: 8px;
            font-weight: bold;
        }
        .btn-success-modern:hover {
            background-color: #059669 !important;
        }
    </style>

    <script>
        // Variável global de controle
        var aguardandoSubmit = false;

        window.addEventListener('beforeunload', function (e) {
            // Se o formulário foi enviado, não mostra o alerta
            if (aguardandoSubmit) return undefined;

            // Caso contrário (F5 ou fechar aba), mostra o alerta
            e.preventDefault();
            e.returnValue = '';
        });
        
        function ocorrencia_macroareas() 
        {
            var select = document.getElementById("macroarea_id");  
            var dados = <?php echo json_encode($setores); ?>; 
            var select_desc = document.getElementById("setor_id"); 
            select_desc.innerHTML = ""; 
            var option   = document.createElement("option"); 
            option.text  = "Selecione um Setor Específico...";
            option.value = "";
            select_desc.appendChild(option);
            dados.forEach(function(setor) { 
                if (setor.macroarea_id == select.value) {
                    var option = document.createElement("option"); 
                    option.text  = setor.nome;
                    option.value = setor.id;
                    select_desc.appendChild(option);
                }
            });
            if(select.value == 7) {
                document.getElementById('setor_id').disabled = true;
                document.getElementById('setor_ot').disabled = false;
            } else {
                document.getElementById('setor_id').disabled = false;
                document.getElementById('setor_ot').disabled = true;
            }
        }

        function ocorrencia_grupo_profissional() 
        {
            var select2 = document.getElementById("grupo_id");  
            var dados2 = <?php echo json_encode($cargos); ?>; 
            var select_desc2 = document.getElementById("cargo_id"); 
            select_desc2.innerHTML = ""; 
            var option2   = document.createElement("option"); 
            option2.text  = "Selecione um Cargo/Função...";
            option2.value = "";
            select_desc2.appendChild(option2);
            dados2.forEach(function(cargo) { 
                if (cargo.grupo_id == select2.value) {
                    var option2 = document.createElement("option"); 
                    option2.text  = cargo.nome;
                    option2.value = cargo.id;
                    select_desc2.appendChild(option2);
                }
            }); 
            if(select2.value == 7) {
                document.getElementById('cargo_id').disabled = true;
                document.getElementById('cargo_ot').disabled = false;
            } else {
                document.getElementById('cargo_id').disabled = false;
                document.getElementById('cargo_ot').disabled = true;
            }
        }

        document.addEventListener('DOMContentLoaded', (event) => {
            // Captura os valores antigos vindos do Blade (se houverem)
            var oldMacroarea = "{{ old('macroarea_id') }}";
            var oldSetor = "{{ old('setor_id') }}";
            var oldGrupo = "{{ old('grupo_id') }}";
            var oldCargo = "{{ old('cargo_id') }}";
            
            // 1. Tratamento para Setor / Macroárea
            if (oldMacroarea != "") {
                // Força o select pai a ter o valor antigo (garantia)
                document.getElementById("macroarea_id").value = oldMacroarea;
                
                // Popula o select filho (Setor Específico) com base na macroárea selecionada
                ocorrencia_macroareas(); 
                
                // Se a macroárea não for a '7' (Outros), define o valor antigo do setor
                if (oldMacroarea != "7" && oldSetor != "") {
                    document.getElementById('setor_id').value = oldSetor;
                }
            }
        
            // 2. Tratamento para Grupo Profissional / Cargo
            if (oldGrupo != "") {
                // Força o select pai a ter o valor antigo
                document.getElementById("grupo_id").value = oldGrupo;
                
                // Popula o select filho (Cargo) com base no grupo profissional
                ocorrencia_grupo_profissional();
                
                // Se o grupo não for o '7' (Outros), define o valor antigo do cargo
                if (oldGrupo != "7" && oldCargo != "") {
                    document.getElementById('cargo_id').value = oldCargo;
                }
            }
        });
        
        function irParaProximaEtapa2() {
            const proximaAbaEl = document.querySelector('#tab2');
            const tab = new bootstrap.Tab(proximaAbaEl);
            tab.show();
        }

        function irParaProximaEtapa3() {
            const proximaAbaEl = document.querySelector('#tab3');
            const tab = new bootstrap.Tab(proximaAbaEl);
            tab.show();
        }

        function irParaProximaEtapa4() {
            const proximaAbaEl = document.querySelector('#tab4');
            const tab = new bootstrap.Tab(proximaAbaEl);
            tab.show();
        }

        function irParaProximaEtapa5() {
            const proximaAbaEl = document.querySelector('#tab5');
            const tab = new bootstrap.Tab(proximaAbaEl);
            tab.show();
        }

    </script>
</head>
<body class="bg-light">
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-ligth">
        <div class="container">
            <a class="navbar-brand text-dark" href="#"></a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <img src="{{ asset('imagens/gestaoOLD.png') }}" width="100" class="me-3" alt="Logo Gestão">
                    <img src="{{ asset('imagens/Imagem1.png') }}" alt="logo HCP GESTÃO" width="250px" />
                </li>
            </ul>
        </div>
    </nav>
    <br><br>
    <div class="container mt-4 mb-5">
        @if ($errors->any())
            <div class="alert alert-danger rounded">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <header class="mb-4">
            <h3 class="text-center" style="font-weight: bold; color: #2563eb;">QUESTIONÁRIO DE CULTURA DE SEGURANÇA</h3>
        </header>
        <br><br>
        <form action="{{ route('storeQuestionarioCultura1') }}" method="post" id="formID" onsubmit="aguardandoSubmit = true;">
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
            
            <div id="tabs">
                <ul class="nav nav-pills nav-fill gap-2 mb-4" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab1" data-toggle="pill" href="#tabs1" role="tab" aria-selected="true">ETAPA 1</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab2" data-toggle="pill" href="#tabs2" role="tab" aria-selected="false">ETAPA 2</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab3" data-toggle="pill" href="#tabs3" role="tab" aria-selected="false">ETAPA 3</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab4" data-toggle="pill" href="#tabs4" role="tab" aria-selected="false">ETAPA 4</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab5" data-toggle="pill" href="#tabs5" role="tab" aria-selected="false">ETAPA 5</a>
                    </li>
                </ul> 

                <div class="tab-content mb-4 card card-custom p-4 bg-white" id="pills-tabContent"> 
                    
                    <div class="tab-pane fade show active" id="tabs1">
                        <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 1: (SETOR / GRUPO PROFISSIONAL)</b></h5>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="fw-bold mb-2">1. Setor de Atuação: <span class="text-danger">*</span></label>
                                <select class="form-control js-example-basic-single" name="macroarea_id" id="macroarea_id" required onchange="ocorrencia_macroareas()">
                                    <option value="">Selecione...</option> 
                                    @foreach($macroareas as $mc) 
                                     @if($mc->id == old('macroarea_id'))
                                        <option value="<?php echo $mc->id ?>" selected>{{ $mc->nome }}</option> 
                                     @else
                                        <option value="<?php echo $mc->id ?>">{{ $mc->nome }}</option> 
                                     @endif
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="fw-bold mb-2">1. Setor Específico: <span class="text-danger">*</span></label>
                                <select disabled class="form-control js-example-basic-single" name="setor_id" id="setor_id"> 
                                    <option value="">Selecione...</option>
                                    @foreach($setores as $st) 
                                     @if($st->id == old('setor_id'))
                                        <option value="<?php echo $st->id; ?>" selected>{{ $st->descricao }}</option> 
                                     @else
                                        <option value="<?php echo $st->id; ?>">{{ $st->descricao }}</option> 
                                     @endif
                                    @endforeach
                                </select>
                                <input disabled type="text" id="setor_ot" name="setor_ot" class="form-control mt-2" value="{{ old('setor_ot') }}" placeholder="Especifique o setor..." />
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold mb-2">2. Selecione o Grupo Profissional: <span class="text-danger">*</span></label>
                                <select class="form-control js-example-basic-single" name="grupo_id" id="grupo_id" required onchange="ocorrencia_grupo_profissional()">
                                    <option value="">Selecione...</option> 
                                    @foreach($grupos as $gp) 
                                      @if($gp->id == old('grupo_id'))
                                        <option value="<?php echo $gp->id; ?>" selected>{{ $gp->nome }}</option>
                                      @else
                                        <option value="<?php echo $gp->id; ?>">{{ $gp->nome }}</option>
                                      @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold mb-2">2. Selecione seu Cargo/Função: <span class="text-danger">*</span></label>
                                <select disabled class="form-control js-example-basic-single" name="cargo_id" id="cargo_id">
                                    <option value="">Selecione...</option>
                                    @foreach($cargos as $cg) 
                                      @if($cg->id == old('cargo_id'))
                                        <option value="<?php echo $cg->id; ?>" selected>{{ $cg->nome }}</option> 
                                      @else
                                        <option value="<?php echo $cg->id; ?>">{{ $cg->nome }}</option>
                                      @endif
                                    @endforeach
                                </select>
                                <input disabled type="text" id="cargo_ot" name="cargo_ot" class="form-control mt-2" value="{{ old('cargo_ot') }}" placeholder="Especifique o cargo..." />
                            </div>
                            <p align="right">
                              <button type="button" class="btn btn-success" onclick="irParaProximaEtapa2(this)">Próximo Passo</button>
                            </p>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tabs2">
                        <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 2: (PERGUNTAS MÚLTIPLA ESCOLHA)</b></h5>
                        
                        <div class="mb-4">
                            <label class="fw-bold mb-2 d-block">3. Quanto tempo você trabalha nesse hospital? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_3" name="etapa2_3" value="A" <?php if(old('etapa2_3') == "A") { echo 'checked'; } ?>><label class="form-check-label" for="etapa2_3">Menos de 1 ano</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_3" name="etapa2_3" value="B" <?php if(old('etapa2_3') == "B") { echo 'checked'; } ?>><label class="form-check-label" for="etapa2_3">De 01 a 05 anos</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_3" name="etapa2_3" value="C" <?php if(old('etapa2_3') == "C") { echo 'checked'; } ?>><label class="form-check-label" for="etapa2_3">Acima de 6 anos</label></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 d-block">4. Há quanto tempo você trabalha nesta área/setor de trabalho hospitalar? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_4" name="etapa2_4" value="A" <?php if(old('etapa2_4') == "A") { echo 'checked'; } ?>><label class="form-check-label" for="etapa2_4">Menos de 1 ano</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_4" name="etapa2_4" value="B" <?php if(old('etapa2_4') == "B") { echo 'checked'; } ?>><label class="form-check-label" for="etapa2_4">De 01 a 15 anos</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_4" name="etapa2_4" value="C" <?php if(old('etapa2_4') == "C") { echo 'checked'; } ?>><label class="form-check-label" for="etapa2_4">Acima de 15 anos</label></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 d-block">5. Quantas horas por semana você trabalha nesse hospital? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_5" name="etapa2_5" value="A" <?php if(old('etapa2_5') == "A") { echo 'checked'; } ?>><label class="form-check-label">20h</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_5" name="etapa2_5" value="B" <?php if(old('etapa2_5') == "B") { echo 'checked'; } ?>><label class="form-check-label">30h</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_5" name="etapa2_5" value="C" <?php if(old('etapa2_5') == "C") { echo 'checked'; } ?>><label class="form-check-label">40h</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_5" name="etapa2_5" value="D" <?php if(old('etapa2_5') == "D") { echo 'checked'; } ?>><label class="form-check-label">> 40h</label></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 d-block">6. Quanto tempo você trabalha em sua profissão atual? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_6" name="etapa2_6" value="A" <?php if(old('etapa2_6') == "A") { echo 'checked'; } ?>><label class="form-check-label">Menos de 1 ano</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_6" name="etapa2_6" value="B" <?php if(old('etapa2_6') == "B") { echo 'checked'; } ?>><label class="form-check-label">De 01 a 15 anos</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_6" name="etapa2_6" value="C" <?php if(old('etapa2_6') == "C") { echo 'checked'; } ?>><label class="form-check-label">Acima de 15 anos</label></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 d-block">7. Em sua função você tem contato direto com os pacientes? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_7" name="etapa2_7" value="A" <?php if(old('etapa2_7') == "A") { echo 'checked'; } ?>><label class="form-check-label">Sim</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_7" name="etapa2_7" value="B" <?php if(old('etapa2_7') == "B") { echo 'checked'; } ?>><label class="form-check-label">Não</label></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 d-block">8. Recebeu treinamento em segurança do paciente nos últimos 12 meses? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_8" name="etapa2_8" value="A" <?php if(old('etapa2_8') == "A") { echo 'checked'; } ?>><label class="form-check-label">Sim</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_8" name="etapa2_8" value="B" <?php if(old('etapa2_8') == "B") { echo 'checked'; } ?>><label class="form-check-label">Não</label></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 d-block">9. Já realizou notificação de incidente? <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_9" name="etapa2_9" value="A" <?php if(old('etapa2_9') == "A") { echo 'checked'; } ?>><label class="form-check-label">Sim</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" id="etapa2_9" name="etapa2_9" value="B" <?php if(old('etapa2_9') == "B") { echo 'checked'; } ?>><label class="form-check-label">Não</label></div>
                            </div>
                        </div>
                        <p align="right">
                            <button type="button" class="btn btn-success" onclick="irParaProximaEtapa3(this)">Próximo Passo</button>
                        </p>
                    </div>

                    <div class="tab-pane fade" id="tabs3">
                        <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 3: (DIMENSÕES)</b></h5>
                        
                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 1 — TRABALHO EM EQUIPE NO SETOR:</b></h6>
                        
                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">1. As pessoas se ajudam neste setor quando há muito trabalho.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_1" name="etapa3_1" value="A" <?php if(old('etapa3_1') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_1" name="etapa3_1" value="B" <?php if(old('etapa3_1') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_1" name="etapa3_1" value="C" <?php if(old('etapa3_1') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_1" name="etapa3_1" value="D" <?php if(old('etapa3_1') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_1" name="etapa3_1" value="E" <?php if(old('etapa3_1') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">2. Neste setor, trabalhamos juntos como uma equipe.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_2" name="etapa3_2" value="A" <?php if(old('etapa3_2') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_2" name="etapa3_2" value="B" <?php if(old('etapa3_2') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_2" name="etapa3_2" value="C" <?php if(old('etapa3_2') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_2" name="etapa3_2" value="D" <?php if(old('etapa3_2') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_2" name="etapa3_2" value="E" <?php if(old('etapa3_2') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">3. Neste setor, as pessoas tratam umas às outras com respeito.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_3" name="etapa3_3" value="A" <?php if(old('etapa3_3') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_3" name="etapa3_3" value="B" <?php if(old('etapa3_3') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_3" name="etapa3_3" value="C" <?php if(old('etapa3_3') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_3" name="etapa3_3" value="D" <?php if(old('etapa3_3') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_3" name="etapa3_3" value="E" <?php if(old('etapa3_3') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">4. Quando há muito trabalho, colaboramos para dar conta de tudo.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_4" name="etapa3_4" value="A" <?php if(old('etapa3_4') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_4" name="etapa3_4" value="B" <?php if(old('etapa3_4') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_4" name="etapa3_4" value="C" <?php if(old('etapa3_4') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_4" name="etapa3_4" value="D" <?php if(old('etapa3_4') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_4" name="etapa3_4" value="E" <?php if(old('etapa3_4') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 2 — EXPECTATIVAS E AÇÕES DA LIDERANÇA:</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">5. Minha liderança valoriza a segurança do paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_5" name="etapa3_5" value="A" <?php if(old('etapa3_5') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_5" name="etapa3_5" value="B" <?php if(old('etapa3_5') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_5" name="etapa3_5" value="C" <?php if(old('etapa3_5') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_5" name="etapa3_5" value="D" <?php if(old('etapa3_5') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_5" name="etapa3_5" value="E" <?php if(old('etapa3_5') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">6. Minha liderança considera sugestões para melhorar a segurança do paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="A" <?php if(old('etapa3_6') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="B" <?php if(old('etapa3_6') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="C" <?php if(old('etapa3_6') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="D" <?php if(old('etapa3_6') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="E" <?php if(old('etapa3_6') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">7. Minha liderança ignora problemas de segurança que acontecem repetidamente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_7" name="etapa3_7" value="A" <?php if(old('etapa3_7') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_7" name="etapa3_7" value="B" <?php if(old('etapa3_7') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_7" name="etapa3_7" value="C" <?php if(old('etapa3_7') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_7" name="etapa3_7" value="D" <?php if(old('etapa3_7') == "D") { echo 'checked'; } ?>V>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_7" name="etapa3_7" value="E" <?php if(old('etapa3_7') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">8. Minha liderança age quando percebe riscos à segurança do paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_8" name="etapa3_8" value="A" <?php if(old('etapa3_8') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_8" name="etapa3_8" value="B" <?php if(old('etapa3_8') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_8" name="etapa3_8" value="C" <?php if(old('etapa3_8') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_8" name="etapa3_8" value="D" <?php if(old('etapa3_8') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_8" name="etapa3_8" value="E" <?php if(old('etapa3_8') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 3 — PRESSÃO E RITMO DE TRABALHO (RITMO DE TRABALHO E PESSOAL):</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">9. Temos pessoal suficiente para dar conta do trabalho.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_9" name="etapa3_9" value="A" <?php if(old('etapa3_9') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_9" name="etapa3_9" value="B" <?php if(old('etapa3_9') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_9" name="etapa3_9" value="C" <?php if(old('etapa3_9') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_9" name="etapa3_9" value="D" <?php if(old('etapa3_9') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_9" name="etapa3_9" value="E" <?php if(old('etapa3_9') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">10. Trabalhamos sob pressão que compromete a segurança do paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_10" name="etapa3_10" value="A" <?php if(old('etapa3_10') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_10" name="etapa3_10" value="B" <?php if(old('etapa3_10') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_10" name="etapa3_10" value="C" <?php if(old('etapa3_10') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_10" name="etapa3_10" value="D" <?php if(old('etapa3_10') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_10" name="etapa3_10" value="E" <?php if(old('etapa3_10') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">11. A carga de trabalho é excessiva.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_11" name="etapa3_11" value="A" <?php if(old('etapa3_11') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_11" name="etapa3_11" value="B" <?php if(old('etapa3_11') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_11" name="etapa3_11" value="C" <?php if(old('etapa3_11') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_11" name="etapa3_11" value="D" <?php if(old('etapa3_11') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_11" name="etapa3_11" value="E" <?php if(old('etapa3_11') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">12. Temos tempo suficiente para realizar o trabalho com segurança.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_12" name="etapa3_12" value="A" <?php if(old('etapa3_12') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_12" name="etapa3_12" value="B" <?php if(old('etapa3_12') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_12" name="etapa3_12" value="C" <?php if(old('etapa3_12') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_12" name="etapa3_12" value="D" <?php if(old('etapa3_12') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_12" name="etapa3_12" value="E" <?php if(old('etapa3_12') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 4 — APRENDIZADO ORGANIZACIONAL (APRENDENDO COM OS ERROS):</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">13. Quando ocorre um erro, buscamos entender o que aconteceu.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_13" name="etapa3_13" value="A" <?php if(old('etapa3_13') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_13" name="etapa3_13" value="B" <?php if(old('etapa3_13') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_13" name="etapa3_13" value="C" <?php if(old('etapa3_13') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_13" name="etapa3_13" value="D" <?php if(old('etapa3_13') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_13" name="etapa3_13" value="E" <?php if(old('etapa3_13') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">14. Mudanças são feitas para evitar que o erro aconteça novamente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_14" name="etapa3_14" value="A" <?php if(old('etapa3_14') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_14" name="etapa3_14" value="B" <?php if(old('etapa3_14') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_14" name="etapa3_14" value="C" <?php if(old('etapa3_14') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_14" name="etapa3_14" value="D" <?php if(old('etapa3_14') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_14" name="etapa3_14" value="E" <?php if(old('etapa3_14') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">15. A instituição aprende com os erros.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_15" name="etapa3_15" value="A" <?php if(old('etapa3_15') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_15" name="etapa3_15" value="B" <?php if(old('etapa3_15') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_15" name="etapa3_15" value="C" <?php if(old('etapa3_15') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_15" name="etapa3_15" value="D" <?php if(old('etapa3_15') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_15" name="etapa3_15" value="E" <?php if(old('etapa3_15') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 5 — RESPOSTA NÃO PUNITIVA AO ERRO (MEDO E PUNIÇÃO):</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">16. Os erros são usados contra os profissionais.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_16" name="etapa3_16" value="A" <?php if(old('etapa3_16') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_16" name="etapa3_16" value="B" <?php if(old('etapa3_16') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_16" name="etapa3_16" value="C" <?php if(old('etapa3_16') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_16" name="etapa3_16" value="D" <?php if(old('etapa3_16') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_16" name="etapa3_16" value="E" <?php if(old('etapa3_16') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">17. Os profissionais têm medo de punição ao relatar erros.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_17" name="etapa3_17" value="A" <?php if(old('etapa3_17') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_17" name="etapa3_17" value="B" <?php if(old('etapa3_17') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_17" name="etapa3_17" value="C" <?php if(old('etapa3_17') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_17" name="etapa3_17" value="D" <?php if(old('etapa3_17') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_17" name="etapa3_17" value="E" <?php if(old('etapa3_17') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">18. Os erros são registrados no prontuário do profissional.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_18" name="etapa3_18" value="A" <?php if(old('etapa3_18') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_18" name="etapa3_18" value="B" <?php if(old('etapa3_18') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_18" name="etapa3_18" value="C" <?php if(old('etapa3_18') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_18" name="etapa3_18" value="D" <?php if(old('etapa3_18') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_18" name="etapa3_18" value="E" <?php if(old('etapa3_18') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>   

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 6 — COMUNICAÇÃO ABERTA LIBERDADE PARA FALAR (COMUNICAÇÃO):</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">19. Eu me sinto à vontade para falar se vejo algo que pode prejudicar o paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_19" name="etapa3_19" value="A" <?php if(old('etapa3_19') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_19" name="etapa3_19" value="B" <?php if(old('etapa3_19') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_19" name="etapa3_19" value="C" <?php if(old('etapa3_19') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_19" name="etapa3_19" value="D" <?php if(old('etapa3_19') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_19" name="etapa3_19" value="E" <?php if(old('etapa3_19') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">20. Posso questionar decisões de profissionais com maior autoridade.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_20" name="etapa3_20" value="A" <?php if(old('etapa3_20') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_20" name="etapa3_20" value="B" <?php if(old('etapa3_20') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_20" name="etapa3_20" value="C" <?php if(old('etapa3_20') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_20" name="etapa3_20" value="D" <?php if(old('etapa3_20') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_20" name="etapa3_20" value="E" <?php if(old('etapa3_20') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">21. Os profissionais sentem-se à vontade para falar sobre erros.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_21" name="etapa3_21" value="A" <?php if(old('etapa3_21') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_21" name="etapa3_21" value="B" <?php if(old('etapa3_21') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_21" name="etapa3_21" value="C" <?php if(old('etapa3_21') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_21" name="etapa3_21" value="D" <?php if(old('etapa3_21') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_21" name="etapa3_21" value="E" <?php if(old('etapa3_21') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 7 — FEEDBACK E COMUNICAÇÃO SOBRE ERROS:</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">22. Recebo retorno quando notifico um incidente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_22" name="etapa3_22" value="A" <?php if(old('etapa3_22') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_22" name="etapa3_22" value="B" <?php if(old('etapa3_22') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_22" name="etapa3_22" value="C" <?php if(old('etapa3_22') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_22" name="etapa3_22" value="D" <?php if(old('etapa3_22') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_22" name="etapa3_22" value="E" <?php if(old('etapa3_22') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">23. Sou informado sobre erros que ocorrem no meu setor.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_23" name="etapa3_23" value="A" <?php if(old('etapa3_23') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_23" name="etapa3_23" value="B" <?php if(old('etapa3_23') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_23" name="etapa3_23" value="C" <?php if(old('etapa3_23') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_23" name="etapa3_23" value="D" <?php if(old('etapa3_23') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_23" name="etapa3_23" value="E" <?php if(old('etapa3_23') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">24. Discutimos formas sobre como evitar que os erros aconteçam de novo.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_24" name="etapa3_24" value="A" <?php if(old('etapa3_24') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_24" name="etapa3_24" value="B" <?php if(old('etapa3_24') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_24" name="etapa3_24" value="C" <?php if(old('etapa3_24') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_24" name="etapa3_24" value="D" <?php if(old('etapa3_24') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_24" name="etapa3_24" value="E" <?php if(old('etapa3_24') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 8 — NOTIFICAÇÃO DE EVENTOS:</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">25. Os erros são reportados quando não causam dano ao paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_25" name="etapa3_25" value="A" <?php if(old('etapa3_25') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_25" name="etapa3_25" value="B" <?php if(old('etapa3_25') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_25" name="etapa3_25" value="C" <?php if(old('etapa3_25') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_25" name="etapa3_25" value="D" <?php if(old('etapa3_25') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_25" name="etapa3_25" value="E" <?php if(old('etapa3_25') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">26. Os erros são reportados quando poderiam ter causado dano ao paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_26" name="etapa3_26" value="A" <?php if(old('etapa3_26') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_26" name="etapa3_26" value="B" <?php if(old('etapa3_26') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_26" name="etapa3_26" value="C" <?php if(old('etapa3_26') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_26" name="etapa3_26" value="D" <?php if(old('etapa3_26') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_26" name="etapa3_26" value="E" <?php if(old('etapa3_26') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">27. Os erros são reportados quando causam dano ao paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_27" name="etapa3_27" value="A" <?php if(old('etapa3_27') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_27" name="etapa3_27" value="B" <?php if(old('etapa3_27') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_27" name="etapa3_27" value="C" <?php if(old('etapa3_27') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_27" name="etapa3_27" value="D" <?php if(old('etapa3_27') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_27" name="etapa3_27" value="E" <?php if(old('etapa3_27') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 9 — APOIO DA GESTÃO:</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">28. A gestão hospitalar demonstra que a segurança do paciente é prioridade.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_28" name="etapa3_28" value="A" <?php if(old('etapa3_28') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_28" name="etapa3_28" value="B" <?php if(old('etapa3_28') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_28" name="etapa3_28" value="C" <?php if(old('etapa3_28') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_28" name="etapa3_28" value="D" <?php if(old('etapa3_28') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_28" name="etapa3_28" value="E" <?php if(old('etapa3_28') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">29. A gestão fornece recursos para melhorar a segurança do paciente.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_29" name="etapa3_29" value="A" <?php if(old('etapa3_29') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_29" name="etapa3_29" value="B" <?php if(old('etapa3_29') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_29" name="etapa3_29" value="C" <?php if(old('etapa3_29') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_29" name="etapa3_29" value="D" <?php if(old('etapa3_29') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_29" name="etapa3_29" value="E" <?php if(old('etapa3_29') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">30. A gestão só se preocupa com segurança após eventos graves.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_30" name="etapa3_30" value="A" <?php if(old('etapa3_30') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_30" name="etapa3_30" value="B" <?php if(old('etapa3_30') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_30" name="etapa3_30" value="C" <?php if(old('etapa3_30') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_30" name="etapa3_30" value="D" <?php if(old('etapa3_30') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_30" name="etapa3_30" value="E" <?php if(old('etapa3_30') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 10 — TRABALHO EM EQUIPE ENTRE SETORES:</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">31. Há cooperação entre os setores do hospital.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_31" name="etapa3_31" value="A" <?php if(old('etapa3_31') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_31" name="etapa3_31" value="B" <?php if(old('etapa3_31') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_31" name="etapa3_31" value="C" <?php if(old('etapa3_31') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_31" name="etapa3_31" value="D" <?php if(old('etapa3_31') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_31" name="etapa3_31" value="E" <?php if(old('etapa3_31') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">32. Os setores trabalham bem juntos.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_32" name="etapa3_32" value="A" <?php if(old('etapa3_32') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_32" name="etapa3_32" value="B" <?php if(old('etapa3_32') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_32" name="etapa3_32" value="C" <?php if(old('etapa3_32') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_32" name="etapa3_32" value="D" <?php if(old('etapa3_32') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_32" name="etapa3_32" value="E" <?php if(old('etapa3_32') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">33. Há problemas na comunicação entre setores.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_33" name="etapa3_33" value="A" <?php if(old('etapa3_33') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_33" name="etapa3_33" value="B" <?php if(old('etapa3_33') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_33" name="etapa3_33" value="C" <?php if(old('etapa3_33') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_33" name="etapa3_33" value="D" <?php if(old('etapa3_33') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_33" name="etapa3_33" value="E" <?php if(old('etapa3_33') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 11 — TRANSIÇÕES E PASSAGENS DE PLANTÃO:</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">34. Informações importantes se perdem na hora de passar o plantão.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_34" name="etapa3_34" value="A" <?php if(old('etapa3_34') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_34" name="etapa3_34" value="B" <?php if(old('etapa3_34') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_34" name="etapa3_34" value="C" <?php if(old('etapa3_34') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_34" name="etapa3_34" value="D" <?php if(old('etapa3_34') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_34" name="etapa3_34" value="E" <?php if(old('etapa3_34') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">35. Há problemas na transferência de pacientes entre setores.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_35" name="etapa3_35" value="A" <?php if(old('etapa3_35') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_35" name="etapa3_35" value="B" <?php if(old('etapa3_35') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_35" name="etapa3_35" value="C" <?php if(old('etapa3_35') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_35" name="etapa3_35" value="D" <?php if(old('etapa3_35') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_35" name="etapa3_35" value="E" <?php if(old('etapa3_35') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">36. As transferências são feitas de forma segura.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_36" name="etapa3_36" value="A" <?php if(old('etapa3_36') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_36" name="etapa3_36" value="B" <?php if(old('etapa3_36') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_36" name="etapa3_36" value="C" <?php if(old('etapa3_36') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_36" name="etapa3_36" value="D" <?php if(old('etapa3_36') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_36" name="etapa3_36" value="E" <?php if(old('etapa3_36') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 12 — PERCEPÇÃO GLOBAL DA SEGURANÇA:</b></h6>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">37. A segurança do paciente no meu setor é boa.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_37" name="etapa3_37" value="A" <?php if(old('etapa3_37') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_37" name="etapa3_37" value="B" <?php if(old('etapa3_37') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_37" name="etapa3_37" value="C" <?php if(old('etapa3_37') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_37" name="etapa3_37" value="D" <?php if(old('etapa3_37') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_37" name="etapa3_37" value="E" <?php if(old('etapa3_37') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">38. Erros graves são evitados neste setor.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_38" name="etapa3_38" value="A" <?php if(old('etapa3_38') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_38" name="etapa3_38" value="B" <?php if(old('etapa3_38') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_38" name="etapa3_38" value="C" <?php if(old('etapa3_38') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_38" name="etapa3_38" value="D" <?php if(old('etapa3_38') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_38" name="etapa3_38" value="E" <?php if(old('etapa3_38') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">39. Existem problemas de segurança neste setor.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_39" name="etapa3_39" value="A" <?php if(old('etapa3_39') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_39" name="etapa3_39" value="B" <?php if(old('etapa3_39') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_39" name="etapa3_39" value="C" <?php if(old('etapa3_39') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_39" name="etapa3_39" value="D" <?php if(old('etapa3_39') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_39" name="etapa3_39" value="E" <?php if(old('etapa3_39') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">40. A qualidade do cuidado prestado é alta.</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_40" name="etapa3_40" value="A" <?php if(old('etapa3_40') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_40" name="etapa3_40" value="B" <?php if(old('etapa3_40') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                        <input class="form-check-input" type="radio" id="etapa3_40" name="etapa3_40" value="C" <?php if(old('etapa3_40') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_40" name="etapa3_40" value="D" <?php if(old('etapa3_40') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                        <input class="form-check-input" type="radio" id="etapa3_40" name="etapa3_40" value="E" <?php if(old('etapa3_40') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                            <br><br>
                            <p align="right">
                                <button type="button" class="btn btn-success" onclick="irParaProximaEtapa4(this)">Próximo Passo</button>
                            </p>
                        </div>

                    </div>

                    <div class="tab-pane fade" id="tabs4">
                        <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 4: (FREQUÊNCIA DE EVENTOS NOTIFICADOS)</b></h5>
                        
                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">41. Com que frequência eventos são notificados quando não causam dano?</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nunca.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nunca</span>
                                        <input class="form-check-input" type="radio" id="etapa4_41" name="etapa4_41" value="A" <?php if(old('etapa4_41') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/raramente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Raramente</span>
                                        <input class="form-check-input" type="radio" id="etapa4_41" name="etapa4_41" value="B" <?php if(old('etapa4_41') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/asVezes.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Às vezes</span>
                                        <input class="form-check-input" type="radio" id="etapa4_41" name="etapa4_41" value="C" <?php if(old('etapa4_41') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/frequentemente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Frequentemente</span>
                                        <input class="form-check-input" type="radio" id="etapa4_41" name="etapa4_41" value="D" <?php if(old('etapa4_41') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/sempre.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Sempre</span>
                                        <input class="form-check-input" type="radio" id="etapa4_41" name="etapa4_41" value="E" <?php if(old('etapa4_41') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">42. Com que frequência eventos são notificados quando poderiam causar dano?</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nunca.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nunca</span>
                                        <input class="form-check-input" type="radio" id="etapa4_42" name="etapa4_42" value="A" <?php if(old('etapa4_42') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/raramente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Raramente</span>
                                        <input class="form-check-input" type="radio" id="etapa4_42" name="etapa4_42" value="B" <?php if(old('etapa4_42') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/asVezes.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Às vezes</span>
                                        <input class="form-check-input" type="radio" id="etapa4_42" name="etapa4_42" value="C" <?php if(old('etapa4_42') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/frequentemente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Frequentemente</span>
                                        <input class="form-check-input" type="radio" id="etapa4_42" name="etapa4_42" value="D" <?php if(old('etapa4_42') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/sempre.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Sempre</span>
                                        <input class="form-check-input" type="radio" id="etapa4_42" name="etapa4_42" value="E" <?php if(old('etapa4_42') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <p class="fw-bold mb-3 text-dark">43. Com que frequência eventos são notificados quando causam dano?</p>
                            <div class="row row-cols-2 row-cols-md-5 g-3">
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/nunca.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Nunca</span>
                                        <input class="form-check-input" type="radio" id="etapa4_43" name="etapa4_43" value="A" <?php if(old('etapa4_43') == "A") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/raramente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Raramente</span>
                                        <input class="form-check-input" type="radio" id="etapa4_43" name="etapa4_43" value="B" <?php if(old('etapa4_43') == "B") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/asVezes.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Às vezes</span>
                                        <input class="form-check-input" type="radio" id="etapa4_43" name="etapa4_43" value="C" <?php if(old('etapa4_43') == "C") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/frequentemente.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Frequentemente</span>
                                        <input class="form-check-input" type="radio" id="etapa4_43" name="etapa4_43" value="D" <?php if(old('etapa4_43') == "D") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                                <div class="col">
                                    <label class="option-card p-3 border rounded bg-light h-100">
                                        <img src="{{ asset('storage/pesquisaCultura/sempre.png') }}" width="50"/>
                                        <span class="d-block small fw-bold mb-2">Sempre</span>
                                        <input class="form-check-input" type="radio" id="etapa4_43" name="etapa4_43" value="E" <?php if(old('etapa4_43') == "E") { echo 'checked'; } ?>>
                                    </label>
                                </div>
                            </div>
                            <br>
                            <p align="right">
                                <button type="button" class="btn btn-success" onclick="irParaProximaEtapa5(this)">Próximo Passo</button>
                            </p>
                        </div>

                        </div>

                    <div class="tab-pane fade" id="tabs5">
                        <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 5: (PERGUNTAS ABERTAS)</b></h5>
                        
                        <div class="mb-4">
                            <label class="fw-bold mb-2 text-dark">1. Na sua experiência, por quais motivos profissionais deixam de notificar incidentes?</label>
                            <textarea id="etapa5_1" name="etapa5_1" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta...">{{ old('etapa5_1') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 text-dark">2. Como você se sente ao precisar registrar um erro ou evento adverso?</label>
                            <textarea id="etapa5_2" name="etapa5_2" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta...">{{ old('etapa5_2') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 text-dark">3. O que a liderança não compreende sobre a dificuldade de notificar?</label>
                            <textarea id="etapa5_3" name="etapa5_3" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta...">{{ old('etapa5_3') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 text-dark">4. O que precisaria mudar para que você se sentisse mais seguro(a) para notificar?</label>
                            <textarea id="etapa5_4" name="etapa5_4" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta..." >{{ old('etapa5_4') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2 text-dark">5. Se desejar, descreva uma situação relacionada à não notificação</label>
                            <textarea id="etapa5_5" name="etapa5_5" class="form-control bg-light" rows="3" placeholder="Opcional...">{{ old('etapa5_5') }}</textarea>
                        </div>

                        <div class="text-end border-top pt-4 mt-4">
                            <input type="submit" class="btn btn-success btn-sm"  value="ENVIAR" id="Salvar" name="Salvar" />
                        </div>
                    </div>

                </div>
            </div>
        </form>

        <div class="div-exibicao" id="divExibicao">
            <button class="btn btn-dark btn-voltar" onclick="voltar()">Voltar</button>
            <div id="Resultado"></div>
        </div>
    </div>
</body>
</html>