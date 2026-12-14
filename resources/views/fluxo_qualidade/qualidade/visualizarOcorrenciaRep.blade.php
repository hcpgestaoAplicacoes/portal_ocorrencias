<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISUALIZAR OCORRÊNCIA</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</head>
<body> 
    <nav class="navbar navbar-expand-lg navbar-dark bg-ligth">
        <div class="container">
            <a class="navbar-brand text-dark" href="#"></a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
					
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
        <div class="row justify-content-center">
            <div class="col col-md-8">
                <table class="table table-md border border-rounded" id="tabela">
                    <thead>
                        <tr>
                            <th colspan="2"><center>OCORRÊNCIA - {{ $ocorrencia[0]->numero }}</center></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($ocorrencia[0]->unidade_id != 7)
                        <tr>
                            <td>
                                <b>Data da Ocorrência: </b>
                                <?php
                                    $date = date_create($ocorrencia[0]->data_ocorrencia);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                
                        </tr>
                        <tr>
                            <td>
                                <b>Nome do Paciente: </b>{{ $ocorrencia[0]->nome_paciente }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Data do Relato: </b>
                                <?php
                                    $date = date_create($ocorrencia[0]->data_relato);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Registro: </b>{{ $ocorrencia[0]->registro }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Setor Notificante: </b>
                                @foreach($processo as $processo)
                                    @if($ocorrencia[0]->processo_id == $processo->id)
                                        {{ $processo->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Setor Notificado: </b>
                                @foreach($origem as $origem)
                                    @if($origem->id == $ocorrencia[0]->origem_id)
                                        {{ $origem->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        
                        @if($ocorrencia[0]->origem_id == 49 || $ocorrencia[0]->origem_id == 108)
                            <tr>
                                <td colspan="2">
                                    <b>Informe os chamados abertos no GLPI:<span style="color: red;">*</span></b>
                                    <input type="text" class="form-control form-control-sm" name="chamados" id="chamados" value="<?php echo $ocorrencia[0]->chamados; ?>"  readonly required />
                                </td>
                            </tr>
                        @endif
                        
                        <tr>
                            <td>
                                <b>Esta Notificação é? </b>
                                @foreach($notificacao as $notificacao)
                                    @if($notificacao->id == $ocorrencia[0]->notificacao_id)
                                        {{ $notificacao->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Data de Nascimento: </b>
                                <?php
                                    echo !empty($ocorrencia[0]->data_nascimento) ? date('d-m-Y', strtotime($ocorrencia[0]->data_nascimento)) : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Ocorrência Relacionada à: </b>
                                @foreach($ocorren as $ocorren)
                                    @if($ocorrencia[0]->ocorrencia_id == $ocorren->id)
                                        {{ $ocorren->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Descrição da Ocorrência: </b>
                                @foreach($descricao_ocorrencia as $descricao_ocorrencia)
                                    @if($ocorrencia[0]->descricao_id == $descricao_ocorrencia->id)
                                        {{ $descricao_ocorrencia->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Descrição do Evento: </b>
                                {{ $ocorrencia[0]->descricao_evento }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Ação Corretiva Imediata: </b>
                                {{ $ocorrencia[0]->acao_corretiva }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Data da Ação Corretiva: </b>
                                <?php
                                    $date = date_create($ocorrencia[0]->data_acao_corretiva);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Responsável pela Ação: </b>
                                {{ $ocorrencia[0]->responsavel_acao }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Classificação de Ocorrência:</b>
                                @foreach($classificacao_ocorrencia as $classificacao_ocorrencia)
                                    @if($ocorrencia[0]->classificacao_ocorrencia_id == $classificacao_ocorrencia->id)
                                        {{ $classificacao_ocorrencia->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Classificação do Dano:</b>
                                @foreach($classificacao_dano as $classificacao_dano)
                                    @if($classificacao_dano->id == $ocorrencia[0]->classificacao_dano_id)
                                        {{ $classificacao_dano->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <b>Classificar o Tipo de Incidente:</b>
                                @foreach($tipo_incidentes as $tipo_incidentes)
                                    @if($tipo_incidentes->id == $ocorrencia[0]->tipo_incidente_id)
                                        {{ $tipo_incidentes->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Processo (Tipo de Incidente):</b>
                                @foreach($processo_tipo_incidentes as $processo_tipo_incidentes)
                                    @if($processo_tipo_incidentes->id == $ocorrencia[0]->processo_tipo_incidente_id)
                                        {{ $processo_tipo_incidentes->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Problema (Tipo de Incidente):</b>
                                @foreach($problema_tipo_incidentes as $problema_tipo_incidentes)
                                    @if($problema_tipo_incidentes->id == $ocorrencia[0]->problema_tipo_incidente_id)
                                        {{ $problema_tipo_incidentes->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        @else
                        <tr>
                            <td>
                                <b>Nome do Paciente: </b>{{ $ocorrencia[0]->nome_paciente }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Atendimento do Paciente: </b>{{ $ocorrencia[0]->registro }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Idade: </b>{{ $ocorrencia[0]->idade }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Data da Internação: </b>
                                <?php
                                    $date = date_create($ocorrencia[0]->data_internacao);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Data do Evento: </b>
                                <?php
                                    $date = date_create($ocorrencia[0]->data_relato);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Data da Notificação: </b>
                                <?php
                                    $date = date_create($ocorrencia[0]->data_ocorrencia);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Turno do Evento: </b>{{ $ocorrencia[0]->turno }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Setor: </b>
                                @foreach($processo as $processo)
                                    @if($ocorrencia[0]->processo_id == $processo->id)
                                        {{ $processo->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Tipo do Evento: </b>
                                @foreach($ocorren as $oco)
                                    @if($oco->id == $ocorrencia[0]->ocorrencia_id)
                                        {{ $oco->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Classificação do Tipo do Evento: </b>
                                @foreach($descricao_ocorrencia as $dc)
                                    @if($dc->id == $ocorrencia[0]->descricao_id)
                                        {{ $dc->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        @if(isset($ocorrencia[0]->tipo_classificacao_descricao))
                        <tr>
                            <td>
                                <b>Classificação do Tipo do Evento: </b>{{ $ocorrencia[0]->tipo_classificacao_descricao }}
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td>
                                <b>Descrição do Evento: </b>
                                {{ $ocorrencia[0]->descricao_evento }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Ações Imediatas Realizadas: </b>
                                {{ $ocorrencia[0]->acao_corretiva }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Data da Ação Corretiva: </b>
                                <?php
                                    $date = date_create($ocorrencia[0]->data_acao_corretiva);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Classificação de Ocorrência:</b>
                                @foreach($classificacao_ocorrencia as $classificacao_ocorrencia)
                                    @if($ocorrencia[0]->classificacao_ocorrencia_id == $classificacao_ocorrencia->id)
                                        {{ $classificacao_ocorrencia->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <b>Classificação do Dano:</b>
                                @foreach($classificacao_dano as $classificacao_dano)
                                    @if($classificacao_dano->id == $ocorrencia[0]->classificacao_dano_id)
                                        {{ $classificacao_dano->descricao }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="2">
                                <br>
                                <b class="mr-2">Anexo:</b>
                                @if($ocorrencia[0]->anexo)
                                    <a href="{{ asset('storage/ocorrencias/anexos/') }}/{{ $ocorrencia[0]->anexo }}" style="text-decoration: none;" target="_blank"><div class="card mr-2 p-2" style="width: 320px; display: inline;"><?php echo $ocorrencia[0]->anexo;?> <i class="bi bi-pdf"></i></div></a>
                                @else
                                Sem Anexo
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <br>
                                <b class="mr-2">Justificativa:</b>
                                @if(isset($aprovacao[0]) && $aprovacao[0]->justificativa != null)
                                {{ $aprovacao[0]->justificativa }}
                                @endif
                                @if(isset($acompanhamentoM[0]))
                                    {{ $acompanhamentoM[0]->mensagem }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="justify">
                                <br>
                                <b class="mr-2">Justificativa - Análise Fatores Contribuintes:</b>
                                @if(isset($analiseFC[0]))
                                    {{ $analiseFC[0]->mensagem }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <br>
                                <b class="mr-2">Justificativa - Acompanhamento Mensal:</b>
                                @if(isset($validacaoGestor[0]) && $validacaoGestor[0]->justificativa != null)
                                    {{ $validacaoGestor[0]->justificativa }}
                                @endif
                            </td>
                        </tr>
                        <input type="hidden" name="gestor" id="gestor" value="">
                    </tbody>
                </table>
            </div>
            <div class="col">
                <table class="table border border-rounded">
                    <thead>
                        <tr>
                            <th colspan="2"><center>Fluxo da Ocorrência</center></th>
                        </tr> 
                    </thead>
                    <tbody>
                        <tr <?php if($ocorrencia[0]->deliberacao == 4){ ?> class="table-danger" <?php } else { ?> class="table-success" <?php } ?>>
                            <td>
                                <b>Abertura:</b> 
                                <?php
                                    $date = date_create($ocorrencia[0]->created_at);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                        @if($ocorrencia[0]->deliberacao != null)
                            <tr <?php if($ocorrencia[0]->deliberacao == 4){ ?> class="table-danger" <?php } else { ?> class="table-success" <?php } ?>>
                                <td>
                                    <b>Validação Qualidade: </b>
                                    <?php
                                        if($ocorrencia[0]->deliberacao == 1){
                                            echo 'Acompanhamento Mensal Pelo Processo';
                                        } elseif($ocorrencia[0]->deliberacao == 2){
                                            echo 'Análise dos Fatores Contribuintes';
                                        } elseif($ocorrencia[0]->deliberacao == 3){
                                            echo 'Reunião de Evento Adverso';
                                        } elseif($ocorrencia[0]->deliberacao == 4){
                                            echo 'Improcedente';
                                        }
                                    ?>
                                </td>
                            </tr>
                            <tr <?php if($ocorrencia[0]->deliberacao == 4){ ?> class="table-danger" <?php } else { ?> class="table-success" <?php } ?>>
                                <td>
                                    <b>Data de Validação Qualidade: </b>
                                    @if(isset($dataValidacao[0]))
                                        <?php
                                            $date = date_create($dataValidacao[0]->created_at);
                                            echo date_format($date,"d/m/Y");
                                        ?>
                                    @endif
                                </td>
                            </tr>
                        @endif
                        @if($ocorrencia[0]->deliberacao != 4)
                            <tr class="table-success">
                                <td>
                                    <b>Gestor Responsável: </b>
                                    @foreach($gestores as $gestor)
                                        @if($ocorrencia[0]->gestor == $gestor->id)
                                            {{ $gestor->nome }}
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                            @if($ocorrencia[0]->deliberacao == 1)
                                <tr class="table-success">
                                    <td>
                                        <b>Validação Gestor: </b>
                                        @if(isset($validacaoGestor))
                                            @foreach($validacaoGestor as $validacao)
                                                <?php
                                                    $date = date_create($validacao->created_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                                <br>
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>
                            @elseif($ocorrencia[0]->deliberacao == 2)
                                <tr class="table-success">
                                    <td>
                                        <b>Prazo: </b>
                                        @if(isset($analiseFatores[0]))
                                            <?php
                                                $date = date_create($analiseFatores[0]->prazo);
                                                echo date_format($date,"d/m/Y");
                                            ?>
                                        @endif
                                    </td>
                                </tr>
                                @if(isset($protocoloLondres[0]))
                                    <tr class="table-success">
                                        <td>
                                            <b>Cadastro Protocolo de Londres: </b>
                                            <?php
                                                $date = date_create($protocoloLondres[0]->created_at);
                                                echo date_format($date,"d/m/Y");
                                            ?>
                                        </td>
                                    </tr>
                                @endif
                                @if(isset($porques[0]))
                                    <tr class="table-success">
                                        <td>
                                            <b>Cadastro 5 Porques: </b>
                                            <?php
                                                $date = date_create($porques[0]->created_at);
                                                echo date_format($date,"d/m/Y");
                                            ?>
                                        </td>
                                    </tr>
                                    @if(isset($cincoW[0]))
                                        <tr class="table-success">
                                            <td>
                                                <b>Cadastro dos Cinco W dois H: </b>
                                                <?php
                                                    $date = date_create($cincoW[0]->created_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </td>
                                        </tr>
                                    @endif
                                @endif
                            @elseif($ocorrencia[0]->deliberacao == 3)
                                @if(isset($protocoloLondres[0]))
                                    <tr class="table-success">
                                        <td>
                                            <b>Cadastro Protocolo de Londres: </b>
                                            <?php
                                                $date = date_create($protocoloLondres[0]->created_at);
                                                echo date_format($date,"d/m/Y");
                                            ?>
                                        </td>
                                    </tr>
                                @endif
                                @if(isset($porques[0]))
                                    <tr class="table-success">
                                        <td>
                                            <b>Cadastro 5 Porques: </b>
                                            <?php
                                                $date = date_create($porques[0]->created_at);
                                                echo date_format($date,"d/m/Y");
                                            ?>
                                        </td>
                                    </tr>
                                    @if(isset($cincoW[0]))
                                        <tr class="table-success">
                                            <td>
                                                <b>Cadastro dos Cinco W dois H: </b>
                                                <?php
                                                    $date = date_create($cincoW[0]->created_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </td>
                                        </tr>
                                    @endif
                                @endif
                            @endif
                        @endif
                        <tr <?php if($ocorrencia[0]->deliberacao == 4){ ?> class="table-danger" <?php } else { ?> class="table-success" <?php } ?>>
                            <td>
                                <b>Status:</b> 
                                @if($ocorrencia[0]->status == 0)
                                    Não iniciada
                                @elseif($ocorrencia[0]->status == 1)
                                    Encerrada
                                @elseif($ocorrencia[0]->status == 2)
                                    Em Andamento
                                @elseif($ocorrencia[0]->status == 3)
                                    Atrasada
                                @elseif($ocorrencia[0]->status == 4)
                                    Improcedente
                                @elseif($ocorrencia[0]->status == 5)
                                    Encerrada Inconclusiva
                                @elseif($ocorrencia[0]->status == 6)
                                    Reprovada    
                                @endif
                            </td>
                        </tr>
                        <tr <?php if($ocorrencia[0]->deliberacao == 4){ ?> class="table-danger" <?php } else { ?> class="table-success" <?php } ?>>
                            <td>
                                <b>Última Atualização:</b>
                                <?php
                                    $date = date_create($ocorrencia[0]->updated_at);
                                    echo date_format($date,"d/m/Y");
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <a href="{{ route('tela_finalizar_ocorrencia_rep') }}" class="btn btn-warning">Voltar</a>
            </div>
        </div>
    </div>
</body>
</html>