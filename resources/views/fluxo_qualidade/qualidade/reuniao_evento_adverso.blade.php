@extends('layouts.app2')

@section('content')
    <div class="row justify-content-center m-0">
        <div class="col col-md-8">
            <div class="d-flex justify-content-end">
                <a href="{{ route('validar_ocorrencia', $ocorrencia[0]->id) }}" class="btn btn-warning mt-2 mb-4">Voltar <i class="bi bi-reply"></i></a>
            </div>
            <div class="card border border-rounded">
                <div class="card-header">
                    REUNIÃO DE EVENTO ADVERSO
                </div>

                <div class="row justify-content-center">
                    <div class="col m-4">
                        <button type="button" title="Visualizar Ocorrência" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <i class="bi bi-search"></i>
                        </button>
                        
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">OCORRÊNCIA - {{  $ocorrencia[0]->numero }}</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                    <table class="table" id="tabela">
                                        <tbody>
                                            @if($unidade[0]->id != 7)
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
                                            <tr>
                                                <td>
                                                    <b>Esta Notificação é?</b>
                                                    <select class="form-control form-control-sm" name="notificacao_id" id="notificacao_id" readonly>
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
                                                                            $date=date_create($ocorrencia[0]->data_nascimento);
                                                                            echo date_format($date,"d/m/Y");
                                                                        ?>"  readonly />
                                                </td>
                                            </tr>
                                            <tr><td colspan="2">&nbsp;</td></tr>
                                            <tr>
                                                <td>
                                                    <b>Ocorrência Relacionada à:</b>
                                                    <select class="form-control form-control-sm" name="ocorrencia_id" id="ocorrencia_id" readonly onchange="ocorrencia_itens()">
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
                                                    <textarea class="form-control form-control-sm" name="descricao_evento" id="descricao_evento" readonly>{{ $ocorrencia[0]->descricao_evento }}</textarea>
                                                </td>
                                                <td>
                                                    <b>Ação Corretiva Imediata:</b>
                                                    <textarea class="form-control form-control-sm" name="acao_corretiva" id="acao_corretiva" readonly>{{ $ocorrencia[0]->acao_corretiva }}</textarea>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <b>Data da Ação Corretiva:</b>
                                                    <input type="text" class="form-control form-control-sm" name="data_acao_corretiva" id="data_acao_corretiva" value="<?php
                                                                            $date=date_create($ocorrencia[0]->data_acao_corretiva);
                                                                            echo date_format($date,"d/m/Y");
                                                                        ?>" readonly />
                                                </td>
                                                <td>
                                                    <b>Responsável pela Ação:</b>
                                                    <input type="text" class="form-control form-control-sm" name="responsavel_acao" id="responsavel_acao" value="{{ $ocorrencia[0]->responsavel_acao }}" readonly />
                                                </td>
                                            </tr>
                                            <tr><td colspan="2">&nbsp;</td></tr>
                                            <tr>
                                                <td>
                                                    <b>Classificação de Ocorrência pelo Notificante:</b>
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
                                                <td colspan="2">
                                                    <b>Classificar o Tipo de Incidente:</b>
                                                    <select class="form-control form-control-sm" name="tipo_incidente_id" id="tipo_incidentes_id" readonly onchange="ocorrencia_tipos()">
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
                                                        @foreach($processo_tipo_incidentes as $processo_tipo_incidentes)
                                                            @if($processo_tipo_incidentes->id == $ocorrencia[0]->processo_tipo_incidente_id)
                                                                <option value="<?php echo $processo_tipo_incidentes->id; ?>" selected>{{ $processo_tipo_incidentes->descricao }}</option>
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
                                                    <select class="form-control form-control-sm" name="ocorrencia_id" id="ocorrencia_id" readonly onchange="ocorrencia_itens()">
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
                                            @endif
                                        </tbody>
                                    </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('storeReuniaoEventoAdverso', $ocorrencia[0]->id) }}" method="post">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                            <table class="table">
                                <tbody>

                                    <tr>
                                        <td>Responsável:</td>
                                        <td>
                                            <select name="responsavel" id="responsavel" class="selectpicker" title="Responsável" data-live-search="true" required>
                                                @foreach($gestores as $gestor)
                                                    <option value="{{ $gestor->id }}">{{ $gestor->nome }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>Sinalizar Responsáveis:</td>
                                        <td>
                                            <select name="responsaveis_sinalizar[]" id="responsaveis_sinalizar" class="selectpicker" multiple data-selected-text-format="count > 2" title="Notificar" data-live-search="true">
                                                @foreach($gestores as $gestor)
                                                    <option value="{{ $gestor->id }}">{{ $gestor->nome }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4">
                                            <b>Mensagem:</b>
                                            <textarea class="form form-control" style="min-height: 300px;" name="mensagem" id="mensagem"><?php if($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 4){ echo 'A notificação '.$ocorrencia[0]->numero.' foi classificada como dano grave e requer análise prioritária. O prazo para resposta é de até 3 dias. Solicitamos avaliação urgente e retorno com as medidas adotadas. Atenciosamente, Gerenciamento de Risco.';}elseif($ocorrencia[0]->classificacao_ocorrencia_id == 5 && $ocorrencia[0]->classificacao_dano_id == 5){ echo 'A notificação '.$ocorrencia[0]->numero." foi analisada e classificada como evento com dano – óbito.\nEncaminhamos para avaliação imediata da gestão da área envolvida, solicitando o retorno no prazo de até 3 dias úteis, com as seguintes informações:\n- Análise detalhada do evento (rastreabilidade);\n- Identificação de fragilidades no processo;\n- Propostas de ações corretivas/preventivas como oportunidades de melhoria.\nContamos com o comprometimento e colaboração na condução desta análise, fundamental para o fortalecimento da segurança do paciente e a prevenção de recorrências.\n \n Atenciosamente,\n Gerenciamento de Risco";}?></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <center><input class="btn btn-sm btn-success" type="submit" aria-label=".form-control-sm" value="Salvar" name="submit" id="submit"></center>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection