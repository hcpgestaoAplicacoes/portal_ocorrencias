@extends('layouts.app4')

@section('content')
<style>
    /* Estilização Geral Modernizada */
    .main-container {
        padding: 20px;
        background-color: #f8f9fa;
        min-height: 100vh;
    }

    .custom-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        background: white;
        overflow: hidden;
    }

    .table thead {
        background-color: #198754;
        color: white;
    }

    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 15px;
        border: none;
    }

    .btn-resp {
        border-radius: 8px;
        padding: 6px 16px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-resp:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* MÁGICA DO RESPONSIVO (MOBILE) */
    @media (max-width: 767.98px) {
        /* Esconde o cabeçalho original */
        .responsive-table thead {
            display: none;
        }

        .responsive-table, 
        .responsive-table tbody, 
        .responsive-table tr, 
        .responsive-table td {
            display: block;
            width: 100%;
        }

        .responsive-table tr {
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 10px;
            background: #fff;
        }

        .responsive-table td {
            text-align: right;
            padding-left: 50%;
            position: relative;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .responsive-table td:last-child {
            border-bottom: none;
            text-align: center;
            padding-left: 0;
            margin-top: 10px;
        }

        /* Insere o título da coluna antes do valor */
        .responsive-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 10px;
            width: 45%;
            font-weight: bold;
            text-align: left;
            color: #495057;
        }
    }
</style>

<div class="main-container">
    <div class="container-fluid">
        
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h4 class="fw-bold mt-2">Questionários Cadastrados</h4>
                <p class="text-muted small">Gerencie as respostas e pontuações abaixo</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-success border-0 shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="custom-card p-2">
            <div class="table-responsive-md">
                
                <table class="table table-hover align-middle responsive-table table-bordeared" id="my_table">
                    <thead>
                        <tr>
                            <th class="text-center">MACROÁREA</th>
                            <th class="text-center">SETOR</th>
                            <th class="text-center">GRUPO</th>
                            <th class="text-center">CARGO</th>
                            <th class="text-center">PONTOS</th>
                            <th class="text-center">AÇÕES</th>
                            <th class="text-center">DETALHES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($questionarios as $qtn)
                        <tr>
                            <td data-label="Macroárea" class="text-center">{{ $qtn->nomeM }}</td>
                            
                            <td data-label="Setor" class="text-center">
                                {{ $qtn->setor_id != "" ? $qtn->nomeS : $qtn->setor_ot }}
                            </td>
                            
                            <td data-label="Grupo" class="text-center">{{ $qtn->nomeG }}</td>
                            
                            <td data-label="Cargo" class="text-center">
                                {{ $qtn->cargo_id != "" ? $qtn->nomeC : $qtn->cargo_ot }}
                            </td>
                            
                            <td data-label="Pontos" class="text-center">
                                <span class="badge bg-secondary rounded-pill">{{ $qtn->pontuacao }}</span>
                            </td>
                            
                            <td data-label="Ação" class="text-center">
                                <a href="{{ route('questionarioRespondido', $qtn->id) }}" class="btn btn-primary btn-sm btn-resp shadow-sm">
                                     Resposta
                                </a>
                            </td>
                            <td>
                                <button title="Detalhes" type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#staticBackdrop_<?php echo $qtn->id; ?>">
                                 Detalhes
                                </button>
                                <div class="modal fade bd-example-modal-lg" id="staticBackdrop_<?php echo $qtn->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-lg" width="1000px;">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="staticBackdropLabel">**</h5>
                                      <button type="button" class="btn-close"  data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                      <div id="tabs">
                                            <ul class="nav nav-pills nav-fill gap-2 mb-4" id="pills-tab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" id="tab1" data-toggle="pill" href="#tabs1_<?php echo $qtn->id; ?>" role="tab" aria-selected="true">ETAPA 1</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="tab2" data-toggle="pill" href="#tabs2_<?php echo $qtn->id; ?>" role="tab" aria-selected="false">ETAPA 2</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="tab3" data-toggle="pill" href="#tabs3_<?php echo $qtn->id; ?>" role="tab" aria-selected="false">ETAPA 3</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="tab4" data-toggle="pill" href="#tabs4_<?php echo $qtn->id; ?>" role="tab" aria-selected="false">ETAPA 4</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="tab5" data-toggle="pill" href="#tabs5_<?php echo $qtn->id; ?>" role="tab" aria-selected="false">ETAPA 5</a>
                                                </li>
                                            </ul> 
                            
                                            <div class="tab-content mb-4 card card-custom p-4 bg-white" id="pills-tabContent"> 
                                                
                                                <div class="tab-pane fade show active" id="tabs1_<?php echo $qtn->id; ?>">
                                                    <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 1: (SETOR / GRUPO PROFISSIONAL)</b></h5>
                                                    
                                                    <div class="row g-4">
                                                        <div class="col-md-6">
                                                            <label class="fw-bold mb-2">1. Setor de Atuação: <span class="text-danger">*</span></label> <br>
                                                            {{ $qtn->nomeM }}
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <label class="fw-bold mb-2">1. Setor Específico: <span class="text-danger">*</span></label> <br>
                                                            {{ $qtn->setor_id != "" ? $qtn->nomeS : $qtn->setor_ot }}
                                                        </div>
                            
                                                        <div class="col-md-6">
                                                            <label class="fw-bold mb-2">2. Selecione o Grupo Profissional: <span class="text-danger">*</span></label> <br>
                                                            {{ $qtn->nomeG }}
                                                        </div>
                            
                                                        <div class="col-md-6">
                                                            <label class="fw-bold mb-2">2. Selecione seu Cargo/Função: <span class="text-danger">*</span></label> <br>
                                                            {{ $qtn->cargo_id != "" ? $qtn->nomeC : $qtn->cargo_ot }}
                                                        </div>
                                                    </div>
                                                </div>
                            
                                                <div class="tab-pane fade" id="tabs2_<?php echo $qtn->id; ?>">
                                                    <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 2: (PERGUNTAS MÚLTIPLA ESCOLHA)</b></h5>
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 d-block">3. Quanto tempo você trabalha nesse hospital? <span class="text-danger">*</span></label>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php if($qtn->etapa2_3 == "A") { ?> <label class="form-check-label" for="etapa2_3">Menos de 1 ano</label>
                                                            <?php } elseif($qtn->etapa2_3 == "B") { ?> <label class="form-check-label" for="etapa2_3">De 01 a 05 anos</label>
                                                            <?php } elseif($qtn->etapa2_3 == "C") { ?> <label class="form-check-label" for="etapa2_3">Acima de 6 anos</label>  <?php } ?>
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 d-block">4. Há quanto tempo você trabalha nesta área/setor de trabalho hospitalar? <span class="text-danger">*</span></label>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php if($qtn->etapa2_4 == "A") { ?><label class="form-check-label" for="etapa2_4">Menos de 1 ano</label>
                                                            <?php } elseif($qtn->etapa2_4 == "B") { ?><label class="form-check-label" for="etapa2_4">De 01 a 15 anos</label>
                                                            <?php } elseif($qtn->etapa2_4 == "C") { ?><label class="form-check-label" for="etapa2_4">Acima de 15 anos</label><?php } ?>
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 d-block">5. Quantas horas por semana você trabalha nesse hospital? <span class="text-danger">*</span></label>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php if($qtn->etapa2_5 == "A") { ?><label class="form-check-label">20h</label>
                                                            <?php } elseif($qtn->etapa2_5 == "B") { ?><label class="form-check-label">30h</label>
                                                            <?php } elseif($qtn->etapa2_5 == "C") { ?><label class="form-check-label">40h</label>
                                                            <?php } elseif($qtn->etapa2_5 == "D") { ?><label class="form-check-label">> 40h</label> <?php } ?>
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 d-block">6. Quanto tempo você trabalha em sua profissão atual? <span class="text-danger">*</span></label>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php if($qtn->etapa2_6 == "A") { ?><label class="form-check-label">Menos de 1 ano</label>
                                                            <?php } elseif($qtn->etapa2_6 == "B") { ?><label class="form-check-label">De 01 a 15 anos</label>
                                                            <?php } elseif($qtn->etapa2_6 == "C") { ?><label class="form-check-label">Acima de 15 anos</label> <?php } ?>
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 d-block">7. Em sua função você tem contato direto com os pacientes? <span class="text-danger">*</span></label>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php if($qtn->etapa2_7 == "A") { ?><label class="form-check-label">Sim</label>
                                                            <?php } elseif($qtn->etapa2_7 == "B") { ?><label class="form-check-label">Não</label> <?php } ?>
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 d-block">8. Recebeu treinamento em segurança do paciente nos últimos 12 meses? <span class="text-danger">*</span></label>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php if($qtn->etapa2_8 == "A") { ?><label class="form-check-label">Sim</label>
                                                            <?php } elseif($qtn->etapa2_8 == "B") { ?><label class="form-check-label">Não</label> <?php } ?>
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 d-block">9. Já realizou notificação de incidente? <span class="text-danger">*</span></label>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php if($qtn->etapa2_9 == "A") { ?><label class="form-check-label">Sim</label>
                                                            <?php } elseif($qtn->etapa2_9 == "B") { ?><label class="form-check-label">Não</label> <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                            
                                                <div class="tab-pane fade" id="tabs3_<?php echo $qtn->id; ?>">
                                                    <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 3: (DIMENSÕES)</b></h5>
                                                    
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 1 — TRABALHO EM EQUIPE NO SETOR:</b></h6>
                                                    
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">1. As pessoas se ajudam neste setor quando há muito trabalho.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_1 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_1 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_1 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_1 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_1 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">2. Neste setor, trabalhamos juntos como uma equipe.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_2 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_2 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_2 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_2 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_2 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">3. Neste setor, as pessoas tratam umas às outras com respeito.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_3 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_3 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_3 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_3 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_3 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">4. Quando há muito trabalho, colaboramos para dar conta de tudo.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_4 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_4 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_4 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_4 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_4 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 2 — EXPECTATIVAS E AÇÕES DA LIDERANÇA:</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">5. Minha liderança valoriza a segurança do paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_5 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_5 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_5 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_5 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_5 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">6. Minha liderança considera sugestões para melhorar a segurança do paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_6 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                    <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="A">
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_6 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                    <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="B">
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_6 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                    <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="C">
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_6 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                    <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="D">
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_6 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                    <input class="form-check-input" type="radio" id="etapa3_6" name="etapa3_6" value="E">
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">7. Minha liderança ignora problemas de segurança que acontecem repetidamente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_7 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_7 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_7 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_7 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_7 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">8. Minha liderança age quando percebe riscos à segurança do paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_8 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_8 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_8 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_8 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_8 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 3 — PRESSÃO E RITMO DE TRABALHO (RITMO DE TRABALHO E PESSOAL):</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">9. Temos pessoal suficiente para dar conta do trabalho.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_9 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_9 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_9 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_9 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_9 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">10. Trabalhamos sob pressão que compromete a segurança do paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_10 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_10 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_10 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_10 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_10 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">11. A carga de trabalho é excessiva.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_11 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_11 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_11 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_11 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_11 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">12. Temos tempo suficiente para realizar o trabalho com segurança.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_12 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_12 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_12 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_12 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_12 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 4 — APRENDIZADO ORGANIZACIONAL (APRENDENDO COM OS ERROS):</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">13. Quando ocorre um erro, buscamos entender o que aconteceu.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_13 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                    <input class="form-check-input" type="radio" id="etapa3_13" name="etapa3_13" value="A">
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_13 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_13 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_13 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_13 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">14. Mudanças são feitas para evitar que o erro aconteça novamente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_14 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_14 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_14 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_14 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_14 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">15. A instituição aprende com os erros.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_15 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_15 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_15 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_15 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_15 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 5 — RESPOSTA NÃO PUNITIVA AO ERRO (MEDO E PUNIÇÃO):</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">16. Os erros são usados contra os profissionais.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_16 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_16 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_16 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_16 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_16 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">17. Os profissionais têm medo de punição ao relatar erros.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_17 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_17 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_17 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_17 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_17 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">18. Os erros são registrados no prontuário do profissional.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_18 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_18 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_18 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_18 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_18 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>   
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 6 — COMUNICAÇÃO ABERTA LIBERDADE PARA FALAR (COMUNICAÇÃO):</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">19. Eu me sinto à vontade para falar se vejo algo que pode prejudicar o paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_19 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_19 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_19 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_19 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_19 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">20. Posso questionar decisões de profissionais com maior autoridade.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_20 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_20 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_20 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_20 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_20 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">21. Os profissionais sentem-se à vontade para falar sobre erros.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_21 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_21 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_21 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_21 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_21 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 7 — FEEDBACK E COMUNICAÇÃO SOBRE ERROS:</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">22. Recebo retorno quando notifico um incidente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_22 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_22 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_22 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_22 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_22 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">23. Sou informado sobre erros que ocorrem no meu setor.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_23 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_23 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>=
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_23 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>=
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_23 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>=
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_23 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">24. Discutimos formas sobre como evitar que os erros aconteçam de novo.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_24 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_24 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_24 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_24 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_24 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 8 — NOTIFICAÇÃO DE EVENTOS:</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">25. Os erros são reportados quando não causam dano ao paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_25 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_25 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_25 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_25 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_25 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">26. Os erros são reportados quando poderiam ter causado dano ao paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_26 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_26 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_26 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_26 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_26 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">27. Os erros são reportados quando causam dano ao paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_27 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_27 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_27 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_27 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_27 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 9 — APOIO DA GESTÃO:</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">28. A gestão hospitalar demonstra que a segurança do paciente é prioridade.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_28 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_28 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_28 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_28 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_28 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">29. A gestão fornece recursos para melhorar a segurança do paciente.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_29 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_29 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_29 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_29 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_29 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">30. A gestão só se preocupa com segurança após eventos graves.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_30 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_30 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_30 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_30 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_30 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 10 — TRABALHO EM EQUIPE ENTRE SETORES:</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">31. Há cooperação entre os setores do hospital.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_31 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_31 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_31 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_31 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_31 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">32. Os setores trabalham bem juntos.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_32 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_32 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_32 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_32 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_32 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">33. Há problemas na comunicação entre setores.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_33 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_33 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_33 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_33 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_33 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 11 — TRANSIÇÕES E PASSAGENS DE PLANTÃO:</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">34. Informações importantes se perdem na hora de passar o plantão.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_34 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_34 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_34 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_34 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_34 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">35. Há problemas na transferência de pacientes entre setores.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_35 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_35 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_35 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_35 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_35 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">36. As transferências são feitas de forma segura.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_36 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_36 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_36 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_36 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_36 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <h6 class="bg-light p-2 rounded mb-4"><b>DIMENSÃO 12 — PERCEPÇÃO GLOBAL DA SEGURANÇA:</b></h6>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">37. A segurança do paciente no meu setor é boa.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_37 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_37 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_37 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_37 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_37 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">38. Erros graves são evitados neste setor.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_38 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_38 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_38 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_38 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_38 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">39. Existem problemas de segurança nesta unidade.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_39 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_39 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_39 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_39 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_39 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">40. A qualidade do cuidado prestado é alta.</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa3_40 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_40 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/discordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Discordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_40 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nemConcordoNemDiscordo.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nem Concordo<br>Nem Discordo</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_40 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoParcialmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Parcialmente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa3_40 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/concordoTotalmente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Concordo<br>Totalmente</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                </div>
                            
                                                <div class="tab-pane fade" id="tabs4_<?php echo $qtn->id; ?>">
                                                    <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 4: (FREQUÊNCIA DE EVENTOS NOTIFICADOS)</b></h5>
                                                    
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">41. Com que frequência eventos são notificados quando não causam dano?</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa4_41 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nunca.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nunca</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_41 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/raramente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Raramente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_41 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/asVezes.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Às vezes</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_41 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/frequentemente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Frequentemente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_41 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/sempre.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Sempre</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">42. Com que frequência eventos são notificados quando poderiam causar dano?</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa4_42 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nunca.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nunca</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_42 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/raramente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Raramente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_42 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/asVezes.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Às vezes</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_42 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/frequentemente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Frequentemente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_42 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/sempre.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Sempre</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    <div class="mb-5">
                                                        <p class="fw-bold mb-3 text-dark">43. Com que frequência eventos são notificados quando causam dano?</p>
                                                        <div class="row row-cols-2 row-cols-md-5 g-3">
                                                            @if($qtn->etapa4_43 == "A")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/nunca.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Nunca</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_43 == "B")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/raramente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Raramente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_43 == "C")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/asVezes.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Às vezes</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_43 == "D")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/frequentemente.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Frequentemente</span>
                                                                </label>
                                                            </div>
                                                            @elseif($qtn->etapa4_43 == "E")
                                                            <div class="col">
                                                                <label class="option-card p-3 border rounded bg-light h-100">
                                                                    <img src="{{ asset('storage/pesquisaCultura/sempre.png') }}" width="50"/>
                                                                    <span class="d-block small fw-bold mb-2">Sempre</span>
                                                                </label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                            
                                                    </div>
                            
                                                <div class="tab-pane fade" id="tabs5_<?php echo $qtn->id; ?>">
                                                    <h5 class="border-bottom pb-2 mb-4 text-secondary"><b>ETAPA 5: (PERGUNTAS ABERTAS)</b></h5>
                                                    
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 text-dark">1. Na sua experiência, por quais motivos profissionais deixam de notificar incidentes?</label>
                                                        <textarea id="etapa5_1" name="etapa5_1" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta...">{{ $qtn->etapa5_1 }} </textarea>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 text-dark">2. Como você se sente ao precisar registrar um erro ou evento adverso?</label>
                                                        <textarea id="etapa5_2" name="etapa5_2" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta...">{{ $qtn->etapa5_2 }}</textarea>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 text-dark">3. O que a liderança não compreende sobre a dificuldade de notificar?</label>
                                                        <textarea id="etapa5_3" name="etapa5_3" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta...">{{ $qtn->etapa5_3 }}</textarea>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 text-dark">4. O que precisaria mudar para que você se sentisse mais seguro(a) para notificar?</label>
                                                        <textarea id="etapa5_4" name="etapa5_4" class="form-control bg-light" rows="3" placeholder="Escreva sua resposta..." >{{ $qtn->etapa5_4 }}</textarea>
                                                    </div>
                            
                                                    <div class="mb-4">
                                                        <label class="fw-bold mb-2 text-dark">5. Se desejar, descreva uma situação relacionada à não notificação</label>
                                                        <textarea id="etapa5_5" name="etapa5_5" class="form-control bg-light" rows="3" placeholder="Opcional...">{{ $qtn->etapa5_5 }}</textarea>
                                                    </div>
                                                </div>
                            
                                            </div>
                                        </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        <tr>
							<th style="font-size:20px;">
								<p style="margin-left: -400px;"> {{ $questionarios->appends(['pesq' => isset($pesq) ? $pesq : ''])->links() }} </p>
							</th>
						</tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection