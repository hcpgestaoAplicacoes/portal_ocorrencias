@extends('layouts.app2')

@section('content')
    <div class="row justify-content-center m-0">
        <div class="col mr-4 ml-4">
            <h3 class="ms-4" style="margin-left:10px;color: rgb(103, 101, 103) !important"><b>{{ __('Listagem de Ocorrências - Validação')}}</b></h3>
            <div class="d-flex justify-content-between ms-4 me-4">
                <a href="{{ route('home') }}" class="btn btn-warning mt-2 mb-2">Voltar <i class="bi bi-reply"></i></a>
                <form class="d-flex" role="search" method="POST" action="{{ route('listagemOcorrenciasPesquisar') }}">
                    @csrf
                    <input class="form-control me-2" type="search" placeholder="Numero da Ocorrência" name="numero" aria-label="Search"/>
                    <button class="btn btn-outline-success d-flex" type="submit">Pesquisar <i class="bi bi-search ms-2"></i></button>
                </form>
                <div>
                    <div class="btn-group dropstart me-2">
                        <button type="button" class="btn btn-light dropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border-color: gray;">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkNumero" checked onclick="filtrarNumero()">Número</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkOcorrencia" checked onclick="filtrarOcorrencia()">Ocorrência</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkDescOcorrencia" onclick="filtrarDescricaoOcorrencia()">Descrição da Ocorrência</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkClassificacaoOcorrencia" onclick="filtrarClassificacaoOcorrencia()">Classificação da Ocorrência</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkClassificacaoDano" onclick="filtrarClassificacaoDano()">Classificação do Dano</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkSetorNotificante" onclick="filtrarSetorNotificante()">Setor Notificante</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkSetorNotificado" onclick="filtrarSetorNotificado()">Setor Notificado</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkLastUpdate" checked onclick="filtrarLastUpdate()">Última Atualização</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkNextUpdate" checked onclick="filtrarNextUpdate()">Próxima Atualização</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkPrazo" checked onclick="filtrarPrazo()">Prazo</span></li>
                            <li class=""><span class="dropdown-item d-flex"><input type="checkbox" class="me-2" id="checkStatus" checked onclick="filtrarStatus()">Status</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <style>
                table {
                    border-collapse: collapse;
                }
                thead {
                    position: sticky;
                    top: 0;
                    z-index: 1;
                    background-color: #ffffff;
                }
            </style>
            <?php $hoje = date("Y-m-d");?>
            <form action="{{ route('generateCSV') }}" method="post">
                <div class="row justify-content-center">
                    @csrf
                    <div class="col m-4">
                        <div class="d-flex justify-content-end">
                            <font size="4" color="green"><b>Quantidade Total de Notificações Por Setor: &nbsp;<?php echo $qtd; ?></b></font> &nbsp;&nbsp;&nbsp;
                            <button type="submit" class="btn btn-primary">Exportar CSV <i class="bi bi-filetype-csv"></i></button>
                        </div>
                        <input type="hidden" name="tipo" value="2">
                        <div class="mt-2" style="display: block; overflow-x: auto; overflow-y: auto; white-space: nowrap; max-height: 350px;">
                            <table class="table border border-rounded table-striped mt-2">
                                <thead>
                                    <th id="numero">Número</th>
                                    <th id="ocorrencia">Ocorrência</th>
                                    <th id="descricaoOcorrencia" style="display: none;">Descrição da Ocorrência</th>
                                    <th id="classificacaoOcorrencia" style="display: none;"><center>Classificação da Ocorrência</center></th>
                                    <th id="classificacaoDano" style="display: none;"><center>Classificação do Dano</center></th>
                                    <th id="setorNotificante" style="display: none;"><center>Setor Notificante</center></th>
                                    <th id="setorNotificado" style="display: none;"><center>Setor Notificado</center></th>
                                    <th id="lastUpdate"><center>Última Atualização</center></th>
                                    <th id="nextUpdate"><center>Próxima Atualização</center></th>
                                    <th id="prazo"><center>Prazo</center></th>
                                    <th id="status"><center>Status</center></th>
                                </thead>
                                <tbody>
                                    <input type="hidden" name="numeroFilter" id="numeroFilter" value="1">
                                    <input type="hidden" name="ocorrenciaFilter" id="ocorrenciaFilter" value="1">
                                    <input type="hidden" name="descricaoOcorrenciaFilter" id="descricaoOcorrenciaFilter" value="0">
                                    <input type="hidden" name="classificacaoOcorrenciaFilter" id="classificacaoOcorrenciaFilter" value="0">
                                    <input type="hidden" name="classificacaoDanoFilter" id="classificacaoDanoFilter" value="0">
                                    <input type="hidden" name="setorNotificanteFilter" id="setorNotificanteFilter" value="0">
                                    <input type="hidden" name="setorNotificadoFilter" id="setorNotificadoFilter" value="0">
                                    <input type="hidden" name="lastUpdateFilter" id="lastUpdateFilter" value="1">
                                    <input type="hidden" name="nextUpdateFilter" id="nextUpdateFilter" value="1">
                                    <input type="hidden" name="prazoFilter" id="prazoFilter" value="1">
                                    <input type="hidden" name="statusFilter" id="statusFilter" value="1">
                                    <script>
                                        const numeroFilter = document.getElementById('numeroFilter');
                                        const ocorrenciaFilter = document.getElementById('ocorrenciaFilter');
                                        const descricaoOcorrenciaFilter = document.getElementById('descricaoOcorrenciaFilter');
                                        const classificacaoOcorrenciaFilter = document.getElementById('classificacaoOcorrenciaFilter');
                                        const classificacaoDanoFilter = document.getElementById('classificacaoDanoFilter');
                                        const setorNotificanteFilter = document.getElementById('setorNotificanteFilter');
                                        const setorNotificadoFilter = document.getElementById('setorNotificadoFilter');
                                        const lastUpdateFilter = document.getElementById('lastUpdateFilter');
                                        const nextUpdateFilter = document.getElementById('nextUpdateFilter');
                                        const prazoFilter = document.getElementById('prazoFilter');
                                        const statusFilter = document.getElementById('statusFilter');
                                    </script>
                                    <?php $a=0; ?> 
                                    @foreach($ocorrenciasProt as $ocorrencia)
                                        <tr>
                                            <td id="numero<?php echo $a; ?>">
                                                <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank"><i class="bi bi-search"></i></a><b><font size="2">{{ $ocorrencia->numero }}</font></b>
                                                <input type="hidden" name="ocorrenciaId[]" value="<?php echo $ocorrencia->id; ?>">
                                            </td>
                                            <td id="ocorrencia<?php echo $a; ?>">
                                                <font size="2">{{ $ocorrencia->ocorrencia_desc }}</font>
                                            </td>
                                            <td id="descricaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->descricao_ocorren }}
                                            </td>
                                            <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_ocorrencia_desc }}
                                            </td>
                                            <td id="classificacaoDano<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_dano_desc }}
                                            </td>
                                            <td id="setorNotificante<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->processo_desc }}
                                            </td>
                                            <td id="setorNotificado<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->origem_desc }}
                                            </td>
                                            <td id="lastUpdate<?php echo $a; ?>">
                                            <center>
                                            <font size="2">
                                                <?php
                                                    $date=date_create($ocorrencia->updated_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </font>
                                            </center>
                                            </td>
                                            <td id="nextUpdate<?php echo $a; ?>">
                                            </td>
                                            <td id="prazo<?php echo $a; ?>">
                                            <center>
                                            <font size="2">
                                            </font>
                                            </center>
                                            </td>
                                            <td id="status<?php echo $a; ?>">
                                                <center>
                                                    <font size="2">
                                                        <a href="{{ route('protocolo_londres', $ocorrencia->id) }}" class="btn btn-danger btn-sm">
                                                            Protocolo de Londres
                                                        </a>
                                                    </font>
                                                </center>
                                            </td>
                                        </tr>
                                        <?php $a++; ?>
                                    @endforeach 
                                    @foreach($ocorrenciasProt2 as $ocorrencia)
                                        <tr>
                                            <td id="numero<?php echo $a; ?>">
                                                <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank"><i class="bi bi-search"></i></a><b><font size="2">{{ $ocorrencia->numero }}</font></b>
                                                <input type="hidden" name="ocorrenciaId[]" value="<?php echo $ocorrencia->id; ?>">
                                            </td>
                                            <td id="ocorrencia<?php echo $a; ?>">
                                                {{ $ocorrencia->ocorrencia_desc }}
                                            </td>
                                            <td id="descricaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->descricao_ocorren }}
                                            </td>
                                            <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_ocorrencia_desc }}
                                            </td>
                                            <td id="classificacaoDano<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_dano_desc }}
                                            </td>
                                            <td id="setorNotificante<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->processo_desc }}
                                            </td>
                                            <td id="setorNotificado<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->origem_desc }}
                                            </td>
                                            <td id="lastUpdate<?php echo $a; ?>">
                                            <center>
                                            <font size="2">
                                                <?php
                                                    $date=date_create($ocorrencia->updated_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </font>
                                            </center>
                                            </td>
                                            <td id="nextUpdate<?php echo $a; ?>">
                                            </td>
                                            <td id="prazo<?php echo $a; ?>">
                                                <center> <font size="2"> </font> </center>
                                            </td>
                                            @if($ocorrencia->fa == 2 && $ocorrencia->status == 1)
                                            <td id="status<?php echo $a; ?>">
                                                <center>
                                                    <font size="2">
                                                        <a href="{{ route('protocolo_londres', $ocorrencia->id) }}" class="btn btn-danger btn-sm">
                                                            Protocolo de Londres
                                                        </a>
                                                    </font>
                                                </center>
                                            </td>
                                            @endif
                                            @if($ocorrencia->fa == 3 && $ocorrencia->status == 1)
                                            <td id="status<?php echo $a; ?>">
                                                <center>
                                                    <font size="2">
                                                        <a href="{{ route('analise_eventoGest', $ocorrencia->id) }}" class="btn btn-danger btn-sm">
                                                            Análise de Evento
                                                        </a>
                                                    </font>
                                                </center>
                                            </td>
                                            @endif
                                        </tr>
                                        <?php $a++; ?>
                                    @endforeach  
                                    @foreach($ocorrenciasVal2 as $ocorrencia)
                                        <tr>
                                            <td id="numero<?php echo $a; ?>">
                                                <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank"><i class="bi bi-search"></i></a><b><font size="2">{{ $ocorrencia->numero }}</font></b>
                                                <input type="hidden" name="ocorrenciaId[]" value="<?php echo $ocorrencia->id; ?>">
                                            </td>
                                            <td id="ocorrencia<?php echo $a; ?>">
                                                {{ $ocorrencia->ocorrencia_desc }}
                                            </td>
                                            <td id="descricaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->descricao_ocorren }}
                                            </td>
                                            <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_ocorrencia_desc }}
                                            </td>
                                            <td id="classificacaoDano<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_dano_desc }}
                                            </td>
                                            <td id="setorNotificante<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->processo_desc }}
                                            </td>
                                            <td id="setorNotificado<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->origem_desc }}
                                            </td>
                                            <td id="lastUpdate<?php echo $a; ?>">
                                            <center>
                                            <font size="2">
                                                <?php
                                                    $date=date_create($ocorrencia->updated_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </font>
                                            </center>
                                            </td>
                                            <td id="nextUpdate<?php echo $a; ?>">
                                            </td>
                                            <td id="prazo<?php echo $a; ?>">
                                            <center>
                                            <font size="2">
                                                @foreach($analises2 as $analise)
                                                    @if($analise->ocorrencia_id == $ocorrencia->id)
                                                        <?php
                                                            $date=date_create($analise->prazo);
                                                            echo date_format($date,"d/m/Y");
                                                        ?>
                                                    @endif
                                                @endforeach
                                            </font>
                                            </center>
                                            </td>
                                            <td id="status<?php echo $a; ?>">
                                                <center>
                                                    <font size="2">
                                                        @foreach($analises2 as $analise)
                                                            @if($analise->ocorrencia_id == $ocorrencia->id)
                                                                @if($analise->ferramenta_analise == 1)
                                                                    <a href="{{ route('cinco_porques', $ocorrencia->id) }}" class="btn btn-primary btn-sm">
                                                                        @if($ocorrencia->status == 0)
                                                                            Não Iniciada
                                                                        @elseif($ocorrencia->status == 1)
                                                                            Encerrada
                                                                        @elseif($ocorrencia->status == 2)
                                                                            Em Andamento
                                                                        @elseif($ocorrencia->status == 3)
                                                                            Atrasada
                                                                        @elseif($ocorrencia->status == 4)
                                                                            Improcedente
                                                                        @elseif($ocorrencia->status == 6)
                                                                            Reprovada    
                                                                        @endif
                                                                    </a>
                                                                @else
                                                                    <a href="{{ route('protocolo_londres', $ocorrencia->id) }}" class="btn btn-primary btn-sm">
                                                                        @if($ocorrencia->status == 0)
                                                                            Não Iniciada
                                                                        @elseif($ocorrencia->status == 1)
                                                                            Encerrada
                                                                        @elseif($ocorrencia->status == 2)
                                                                            Em Andamento
                                                                        @elseif($ocorrencia->status == 3)
                                                                            Atrasada
                                                                        @elseif($ocorrencia->status == 4)
                                                                            Improcedente
                                                                        @elseif($ocorrencia->status == 6)
                                                                            Reprovada    
                                                                        @endif
                                                                    </a>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                    </font>
                                                </center>
                                            </td>
                                        </tr>
                                        <?php $a++; ?>
                                    @endforeach  
                                    @foreach($ocorrenciasVal as $ocorrencia)
                                        <tr>
                                            <td id="numero<?php echo $a; ?>">
                                                <a href="{{ route('visualizarOcorrencia', $ocorrencia->id) }}" target="_blank"><i class="bi bi-search"></i></a><b><font size="2">{{ $ocorrencia->numero }}</font></b>
                                                <input type="hidden" name="ocorrenciaId[]" value="{{ $ocorrencia->id }}">
                                            </td>
                                            <td id="ocorrencia<?php echo $a; ?>">
                                                {{ $ocorrencia->ocorrencia_desc }}
                                            </td>
                                            <td id="descricaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->descricao_ocorren }}
                                            </td>
                                            <td id="classificacaoOcorrencia<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_ocorrencia_desc }}
                                            </td>
                                            <td id="classificacaoDano<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->classificacao_ocorrencia_desc }}
                                            </td>
                                            <td id="setorNotificante<?php echo $a; ?>" style="display: none">
                                                {{ $ocorrencia->processo_desc }}
                                            </td>
                                            <td id="setorNotificado<?php echo $a; ?>" style="display: none;">
                                                {{ $ocorrencia->origem_desc }}
                                            </td>
                                            <td id="lastUpdate<?php echo $a; ?>">
                                            <center>
                                            <font size="2">
                                                <?php
                                                    $date=date_create($ocorrencia->updated_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </font>
                                            </center>
                                            </td>
                                            <td id="nextUpdate<?php echo $a; ?>">
                                            <center>
                                            <font size="2">
                                                @foreach($acompanhamentosMensais as $acompanhamento) 
                                                    @if($ocorrencia->id == $acompanhamento->ocorrencia_id)
                                                        <?php
                                                            $date=date_create($acompanhamento->data_revisao);
                                                            echo date_format($date,"d/m/Y");
                                                        ?>
                                                    @endif
                                                @endforeach
                                            </font>
                                            </center>
                                            </td>
                                            <td id="prazo<?php echo $a; ?>">
                                            </td>
                                            <td id="status<?php echo $a; ?>">
                                            <center> 
                                            <font size="2">
                                                @foreach($acompanhamentosMensais as $acompanhamento_)
                                                    @if($acompanhamento_->ocorrencia_id == $ocorrencia->id)
                                                        @if($acompanhamento_->data_revisao <= $hoje)
                                                            <a href="{{ route('validarOcorrenciaGestor', $ocorrencia->id) }}" class="btn btn-primary btn-sm">
                                                                @if($ocorrencia->status == 0)
                                                                    Não Iniciada
                                                                @elseif($ocorrencia->status == 1)
                                                                    Encerrada
                                                                @elseif($ocorrencia->status == 2)
                                                                    Em Andamento
                                                                @elseif($ocorrencia->status == 3)
                                                                    Atrasada
                                                                @elseif($ocorrencia->status == 4)
                                                                    Improcedente
                                                                @elseif($ocorrencia->status == 6)
                                                                    Reprovada    
                                                                @endif
                                                            </a>
                                                        @else
                                                            <a href="{{ route('validarOcorrenciaGestor', $ocorrencia->id) }}" class="btn btn-primary btn-sm disabled">
                                                                @if($ocorrencia->status == 0)
                                                                    Não Iniciada
                                                                @elseif($ocorrencia->status == 1)
                                                                    Encerrada
                                                                @elseif($ocorrencia->status == 2)
                                                                    Em Andamento
                                                                @elseif($ocorrencia->status == 3)
                                                                    Atrasada
                                                                @elseif($ocorrencia->status == 4)
                                                                    Improcedente
                                                                @elseif($ocorrencia->status == 6)
                                                                    Reprovada    
                                                                @endif
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </font>
                                            </center>
                                            </td>
                                            <?php $a++; ?>
                                        </tr>
                                    @endforeach  
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Checkbox
        const checkNumero = document.getElementById('checkNumero');
        const checkOcorrencia = document.getElementById('checkOcorrencia');
        const checkDescOcorrencia = document.getElementById('checkDescOcorrencia');
        const checkClassificacaoOcorrencia = document.getElementById('checkClassificacaoOcorrencia');
        const checkClassificacaoDano = document.getElementById('checkClassificacaoDano');
        const checkSetorNotificante = document.getElementById('checkSetorNotificante');
        const checkSetorNotificado= document.getElementById('checkSetorNotificado');
        const checkLastUpdate = document.getElementById('checkLastUpdate');
        const checkNextUpdate = document.getElementById('checkNextUpdate');
        const checkPrazo = document.getElementById('checkPrazo');
        const checkStatus = document.getElementById('checkStatus');

        // Colunas
        const numero = document.getElementById('numero');
        const ocorrencia = document.getElementById('ocorrencia');
        const descricaoOcorrencia = document.getElementById('descricaoOcorrencia');
        const classificacaoOcorrencia = document.getElementById('classificacaoOcorrencia');
        const classificacaoDano = document.getElementById('classificacaoDano');
        const setorNotificante = document.getElementById('setorNotificante');
        const setorNotificado = document.getElementById('setorNotificado');
        const lastUpdate = document.getElementById('lastUpdate');
        const nextUpdate = document.getElementById('nextUpdate');
        const prazo = document.getElementById('prazo');
        const status = document.getElementById('status');

        const maxCol = <?php echo $a; ?>;

        function filtrarNumero(){
            // Coluna Número
            localStorage.setItem('numeroGVal', checkNumero.checked);
            if(checkNumero.checked){
                numero.style.display = 'table-cell';
                numeroFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`numero${i}`).style.display = 'table-cell';
                }
            } else {
                numero.style.display = 'none';
                numeroFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`numero${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const numero = localStorage.getItem('numeroGVal');
            if(!numero){
                localStorage.setItem('numeroGVal', checkNumero.checked);
            }
            const savedNumber = localStorage.getItem('numeroGVal') === 'true';
            checkNumero.checked = savedNumber;
            filtrarNumero();
        });

        function filtrarOcorrencia(){
            // Coluna Ocorrência
            localStorage.setItem('ocorrenciaGVal', checkOcorrencia.checked);
            if(checkOcorrencia.checked){
                ocorrencia.style.display = 'table-cell';
                ocorrenciaFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`ocorrencia${i}`).style.display = 'table-cell';
                }
            } else {
                ocorrencia.style.display = 'none';
                ocorrenciaFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`ocorrencia${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const ocorrencia = localStorage.getItem('ocorrenciaGVal');
            if(!ocorrencia){
                localStorage.setItem('ocorrenciaGVal', checkOcorrencia.checked);
            }
            const savedOcorrencia = localStorage.getItem('ocorrenciaGVal') === 'true';
            checkOcorrencia.checked = savedOcorrencia;
            filtrarOcorrencia();
        });

        function filtrarLastUpdate(){
            // Coluna Data
            localStorage.setItem('lastUpdateGVal', checkLastUpdate.checked);
            if(checkLastUpdate.checked){
                lastUpdate.style.display = 'table-cell';
                lastUpdate.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`lastUpdate${i}`).style.display = 'table-cell';
                }
            } else {
                lastUpdate.style.display = 'none';
                lastUpdate.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`lastUpdate${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const lastUpdate = localStorage.getItem('lastUpdateGVal');
            if(!lastUpdate){
                localStorage.setItem('lastUpdateGVal', checkLastUpdate.checked);
            }
            const savedLastUpdate = localStorage.getItem('lastUpdateGVal') === 'true';
            checkLastUpdate.checked = savedLastUpdate;
            filtrarLastUpdate();
        });

        function filtrarNextUpdate(){
            // Coluna Validação
            localStorage.setItem('nextUpdateGVal', checkNextUpdate.checked);
            if(checkNextUpdate.checked){
                nextUpdate.style.display = 'table-cell';
                nextUpdateFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`nextUpdate${i}`).style.display = 'table-cell';
                }
            } else {
                nextUpdate.style.display = 'none';
                nextUpdateFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`nextUpdate${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const nextUpdate = localStorage.getItem('nextUpdateGVal');
            if(!nextUpdate){
                localStorage.setItem('nextUpdateGVal', checkNextUpdate.checked);
            }
            const savedNextUpdate = localStorage.getItem('nextUpdateGVal') === 'true';
            checkNextUpdate.checked = savedNextUpdate;
            filtrarNextUpdate();
        });

        function filtrarPrazo(){
            // Coluna Gestor
            localStorage.setItem('prazoGVal', checkPrazo.checked);
            if(checkPrazo.checked){
                prazo.style.display = 'table-cell';
                prazoFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`prazo${i}`).style.display = 'table-cell';
                }
            } else {
                prazo.style.display = 'none';
                prazoFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`prazo${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const prazo = localStorage.getItem('prazoGVal');
            if(!prazo){
                localStorage.setItem('prazoGVal', checkPrazo.checked);
            }
            const savedPrazo = localStorage.getItem('prazoGVal') === 'true';
            checkPrazo.checked = savedPrazo;
            filtrarPrazo();
        });

        function filtrarStatus(){
            // Coluna Status
            localStorage.setItem('statusGVal', checkPrazo.checked);
            if(checkStatus.checked){
                status.style.display = 'table-cell';
                statusFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`status${i}`).style.display = 'table-cell';
                }
            } else {
                status.style.display = 'none';
                statusFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`status${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const status = localStorage.getItem('statusGVal');
            if(!status){
                localStorage.setItem('statusGVal', checkStatus.checked);
            }
            const savedStatus = localStorage.getItem('statusGVal') === 'true';
            checkStatus.checked = savedStatus;
            filtrarStatus();
        });

        function filtrarSetorNotificante(){
            localStorage.setItem('setorNotificanteGVal', checkSetorNotificante.checked);
            if(checkSetorNotificante.checked){
                setorNotificante.style.display = 'table-cell';
                setorNotificanteFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`setorNotificante${i}`).style.display = 'table-cell';
                }
            } else {
                setorNotificante.style.display = 'none';
                setorNotificanteFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`setorNotificante${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const savedSetorNotificante = localStorage.getItem('setorNotificanteGVal') === 'true';
            checkSetorNotificante.checked = savedSetorNotificante;
            filtrarSetorNotificante();
        });

        function filtrarSetorNotificado(){
            localStorage.setItem('setorNotificadoGVal', checkSetorNotificado.checked);
            if(checkSetorNotificado.checked){
                setorNotificado.style.display = 'table-cell';
                setorNotificadoFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`setorNotificado${i}`).style.display = 'table-cell';
                }
            } else {
                setorNotificado.style.display = 'none';
                setorNotificadoFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`setorNotificado${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const savedSetorNotificado = localStorage.getItem('setorNotificadoGVal') === 'true';
            checkSetorNotificado.checked = savedSetorNotificado;
            filtrarSetorNotificado();
        });

        function filtrarDescricaoOcorrencia(){
            // Coluna Ocorrência
            localStorage.setItem('descricaoOcorrenciaGVal', checkDescOcorrencia.checked);
            if(checkDescOcorrencia.checked){
                descricaoOcorrencia.style.display = 'table-cell';
                descricaoOcorrenciaFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`descricaoOcorrencia${i}`).style.display = 'table-cell';
                }
            } else {
                descricaoOcorrencia.style.display = 'none';
                descricaoOcorrenciaFilter.value = 0;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`descricaoOcorrencia${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const savedDescricaoOcorrencia = localStorage.getItem('descricaoOcorrenciaGVal') === 'true';
            checkDescOcorrencia.checked = savedDescricaoOcorrencia;
            filtrarDescricaoOcorrencia();
        });


        function filtrarClassificacaoOcorrencia(){
            localStorage.setItem('classificacaoOcorrenciaGVal', checkClassificacaoOcorrencia.checked);
            if(checkClassificacaoOcorrencia.checked){
                classificacaoOcorrencia.style.display = 'table-cell';
                classificacaoOcorrenciaFilter.value = 1;
                for(let i= 0; i <= maxCol; i++){
                    document.getElementById(`classificacaoOcorrencia${i}`).style.display = 'table-cell';
                }
            } else {
                classificacaoOcorrencia.style.display = 'none';
                classificacaoOcorrenciaFilter.value = 0;
                for(let i= 0; i <= maxCol; i++){
                    document.getElementById(`classificacaoOcorrencia${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const savedClassificacaoOcorrencia = localStorage.getItem('classificacaoOcorrenciaGVal') === 'true';
            checkClassificacaoOcorrencia.checked = savedClassificacaoOcorrencia;
            filtrarClassificacaoOcorrencia();
        });

        function filtrarClassificacaoDano(){
            localStorage.setItem('classificacaoDanoGVal', checkClassificacaoDano.checked);
            if(checkClassificacaoDano.checked){
                classificacaoDano.style.display = 'table-cell';
                classificacaoDanoFilter.value = 1;
                for(let i = 0; i <= maxCol; i++){
                    document.getElementById(`classificacaoDano${i}`).style.display = 'table-cell';
                }
            } else {
                classificacaoDano.style.display = 'none';
                classificacaoDanoFilter.value = 0;
                for(let i=0; i <= maxCol; i++){
                    document.getElementById(`classificacaoDano${i}`).style.display = 'none';
                }
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const savedClassificacaoDano = localStorage.getItem('classificacaoDanoGVal') === 'true';
            checkClassificacaoDano.checked = savedClassificacaoDano;
            filtrarClassificacaoDano();
        });
    </script>
@endsection