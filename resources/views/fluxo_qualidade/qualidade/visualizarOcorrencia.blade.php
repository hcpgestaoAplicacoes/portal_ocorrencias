@extends('layouts.app3')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visualizar-ocorrencia.css') }}?v={{ filemtime(public_path('css/visualizar-ocorrencia.css')) }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@section('content')
@php
    $registro = $ocorrencia[0];
    $deliberacaoTexto = [1 => 'Acompanhamento mensal', 2 => 'Fatores contribuintes', 4 => 'Improcedente'][$registro->deliberacao] ?? 'Aguardando deliberação';
    $statusTexto = [0 => 'Não iniciada', 1 => 'Encerrada', 2 => 'Em andamento', 3 => 'Atrasada', 4 => 'Improcedente', 5 => 'Encerrada inconclusiva', 6 => 'Reprovada'][$registro->status] ?? 'Não informado';
@endphp
<div class="vo-page">
    <header class="vo-page-header">
        <div class="vo-page-title">
            <span class="vo-page-icon"><i class="bi bi-clipboard2-pulse"></i></span>
            <div>
                <span class="vo-eyebrow">QUALIDADE · HISTÓRICO DA OCORRÊNCIA</span>
                <h1>Ocorrência {{ $registro->numero }}</h1>
                <p>Acompanhe os dados registrados e cada etapa executada no fluxo.</p>
            </div>
        </div>
        <a class="hcp-btn hcp-btn-outline" href="{{ url()->previous() }}"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    <div class="vo-overview" aria-label="Resumo da ocorrência">
        <div><span>Aberta em</span><strong>{{ $registro->created_at ? date('d/m/Y', strtotime($registro->created_at)) : '—' }}</strong></div>
        <div><span>Deliberação</span><strong>{{ $deliberacaoTexto }}</strong></div>
        <div><span>Status atual</span><strong class="vo-status vo-status-{{ (int) $registro->status }}">{{ $statusTexto }}</strong></div>
        <div><span>Última atualização</span><strong>{{ $registro->updated_at ? date('d/m/Y', strtotime($registro->updated_at)) : '—' }}</strong></div>
    </div>

    <nav class="vo-section-nav" aria-label="Seções da ocorrência">
        <a href="#vo-registro"><i class="bi bi-file-text"></i> Dados registrados</a>
        <a href="#vo-fluxo"><i class="bi bi-diagram-3"></i> Etapas do fluxo</a>
        <a href="#vo-documentos"><i class="bi bi-folder2-open"></i> Análises e documentos</a>
    </nav>
    <div class="vo-main">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row g-4 vo-layout">
            <section class="col-12 col-xl-7" id="vo-registro" aria-labelledby="vo-registro-titulo">
                <div class="vo-panel">
                    <div class="vo-panel-head"><span class="vo-panel-icon"><i class="bi bi-file-text"></i></span><div><span class="vo-panel-eyebrow">01 · REGISTRO</span><h2 id="vo-registro-titulo">Dados da ocorrência</h2><p>Informações registradas na notificação.</p></div></div>
                <table class="table vo-details" id="tabela-registro">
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
                                    $date = date_create($ocorrencia[0]->data_nascimento);
                                    echo date_format($date,"d/m/Y");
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
                        <tr class="vo-full">
                            <td>
                                <b>Descrição do Evento: </b>
                                {{ $ocorrencia[0]->descricao_evento }}
                            </td>
                        </tr>
                        <tr class="vo-full">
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
                        <tr class="vo-full">
                            <td>
                                <b>Descrição do Evento: </b>
                                {{ $ocorrencia[0]->descricao_evento }}
                            </td>
                        </tr>
                        <tr class="vo-full">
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
                        <tr class="vo-full">
                            <td colspan="2">
                                <br>
                                <b class="mr-2">Anexo:</b>
                                @if($ocorrencia[0]->anexo)
                                    <a href="{{ asset('storage/ocorrencias/anexos/') }}/{{ $ocorrencia[0]->anexo }}" style="text-decoration: none;" target="_blank" rel="noopener"><span class="card mr-2 p-2">{{ $ocorrencia[0]->anexo }} <i class="bi bi-file-earmark-pdf"></i></span></a>
                                @else
                                Sem Anexo
                                @endif
                            </td>
                        </tr>
                        <tr class="vo-full">
                            <td colspan="2">
                                <br>
                                <b class="mr-2">Justificativa:</b>
                                @if(isset($aprovacao[0]) && $aprovacao[0]->justificativa != null)
                                {{ $aprovacao[0]->justificativa }}
                                @endif
                            </td>
                        </tr>
                        <tr class="vo-full">
                            <td colspan="2">
                                <br>
                                <b class="mr-2">Justificativa Acompanhamento Mensal:</b>
                                @if(isset($validacaoGestor[0]) && $validacaoGestor[0]->justificativa != null)
                                    {{ $validacaoGestor[0]->justificativa }}
                                @endif
                            </td>
                        </tr>
                        <input type="hidden" name="gestor" id="gestor" value="">
                    </tbody>
                </table>
                </div>
            </section>
            <section class="col-12 col-xl-5" id="vo-fluxo" aria-labelledby="vo-fluxo-titulo">
                <div class="vo-panel">
                    <div class="vo-panel-head"><span class="vo-panel-icon"><i class="bi bi-diagram-3"></i></span><div><span class="vo-panel-eyebrow">02 · ACOMPANHAMENTO</span><h2 id="vo-fluxo-titulo">Fluxo da ocorrência</h2><p>Etapas e atualizações do processo.</p></div></div>
                <table class="table vo-timeline">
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
                @if($ocorrencia[0]->status != 1 && (Auth::user()->funcao_id == 3 || Auth::user()->funcao_id == 1))
                <div class="vo-edit-action">
                        @if($ocorrencia[0]->unidade_id != 7)
                            <a href="{{ route('alterar_ocorrencia', $ocorrencia[0]->id) }}" class="hcp-btn hcp-btn-primary vo-edit-button"><i class="bi bi-pencil-square" aria-hidden="true"></i> Alterar ocorrência</a>
                        @else
                            <a href="{{ route('alterar_ocorrencia_hss', $ocorrencia[0]->id) }}" class="hcp-btn hcp-btn-primary vo-edit-button"><i class="bi bi-pencil-square" aria-hidden="true"></i> Alterar ocorrência</a>
                        @endif

                        {{-- Troca do responsável enquanto a ocorrência ainda está no fluxo. --}}
                        @if($ocorrencia[0]->concluido != 1)
                        <button type="button" class="hcp-btn hcp-btn-outline vo-edit-button" data-bs-toggle="modal" data-bs-target="#reencaminharGestor"><i class="bi bi-person-gear" aria-hidden="true"></i> Reencaminhar ao gestor</button>
                        @endif
                </div>

                @if($ocorrencia[0]->concluido != 1)
                <div class="modal fade vo-modal" id="reencaminharGestor" tabindex="-1" aria-labelledby="reencaminharGestorTitulo" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form action="{{ route('reencaminhar_gestor', $ocorrencia[0]->id) }}" method="post">
                                @csrf
                                <div class="modal-header">
                                    <div>
                                        <span class="vo-panel-eyebrow">OCORRÊNCIA {{ $ocorrencia[0]->numero }}</span>
                                        <h3 class="modal-title fs-5" id="reencaminharGestorTitulo">Reencaminhar ao gestor</h3>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>
                                <div class="modal-body">
                                    <p>A deliberação e as análises já registradas são mantidas. Apenas o responsável muda, e ele recebe o aviso por e-mail.</p>
                                    <label class="form-label" for="reencaminharGestorSelect">Novo gestor responsável</label>
                                    <select class="form-select" name="gestor" id="reencaminharGestorSelect" required>
                                        <option value="">Selecione o gestor</option>
                                        @foreach($gestores as $gestorDisponivel)
                                            <option value="{{ $gestorDisponivel->id }}" @selected($ocorrencia[0]->gestor == $gestorDisponivel->id)>{{ $gestorDisponivel->nome }}</option>
                                        @endforeach
                                    </select>
                                    <label class="form-label mt-3" for="reencaminharGestorMensagem">Mensagem (opcional)</label>
                                    <textarea class="form-control" name="mensagem" id="reencaminharGestorMensagem" rows="4" placeholder="Orientações para o novo responsável."></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                    <button type="submit" class="btn btn-sm btn-success">Reencaminhar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @endif

                <div class="vo-documents" id="vo-documentos" aria-labelledby="vo-documentos-titulo">
                    <div class="vo-documents-head"><span class="vo-panel-eyebrow">03 · DETALHES</span><h2 id="vo-documentos-titulo">Análises e documentos</h2><p>Abra os registros concluídos para ver as informações completas.</p></div>
                    <div class="vo-document-actions">
                    @if(empty($analise_evento[0]) && empty($validacaoGestor[0]) && empty($protocoloLondres[0]) && empty($porques[0]) && !(Auth::user()->funcao_id == 3 && $ocorrencia[0]->status == 1))
                        <p class="vo-documents-empty">Ainda não há análises ou documentos disponíveis para esta ocorrência.</p>
                    @endif
                    @if(!empty($analise_evento[0]))
                        <button type="button" title="Visualizar Analise de Evento" class="btn btn-danger ms-2 mb-2" data-bs-toggle="modal" data-bs-target="#analise_evento">
                            <i class="bi bi-clipboard"></i> <span>Análise de evento</span>
                        </button>
                        <div class="modal fade vo-modal" id="analise_evento" tabindex="-1" aria-labelledby="analise_eventoTitulo" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h3 class="modal-title fs-5" id="analise_eventoTitulo">Análise de Evento:</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        {{ $analise_evento[0]->mensagem }}
                                    </div>
                                </div>
                             </div>
                            </div>
                          </div>
                        </div> 
                    @endif
                    @if($ocorrencia[0]->deliberacao == 1 && (isset($validacaoGestor[0]->validacao) || isset($validacaoGestor[0]->justificativa)))
                        <button type="button" title="Visualizar Acompanhamento" class="btn btn-secondary ms-2 mb-2" data-bs-toggle="modal" data-bs-target="#acompanhamentoMensal">
                            <i class="bi bi-calendar-event-fill"></i> <span>Acompanhamento mensal</span>
                        </button>
                        
                        <div class="modal fade vo-modal" id="acompanhamentoMensal" tabindex="-1" aria-labelledby="acompanhamentoMensalTitulo" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h3 class="modal-title fs-5" id="acompanhamentoMensalTitulo">Acompanhamento Mensal</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                              </div>
                              <div class="modal-body">
                                <div class="vo-modal-field">
                                    <span class="vo-modal-label">Justificativa</span>
                                    <div class="vo-modal-value">{{ $validacaoGestor[0]->justificativa ?? 'Não informada.' }}</div>
                                </div>
                                @if(isset($validacaoGestor[0]->evidencias) && $validacaoGestor[0]->evidencias != '')
                                    <div class="vo-modal-field">
                                        <span class="vo-modal-label">Evidências</span>
                                        <a class="vo-modal-file" href="{{ asset('storage/ocorrencias/acompanhamento_mensal/evidencias/') }}/{{ $validacaoGestor[0]->evidencias }}" target="_blank" rel="noopener noreferrer">
                                            <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Visualizar evidência <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                @endif
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Voltar</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    @endif
                    @if(($ocorrencia[0]->deliberacao == 3 || $ocorrencia[0]->deliberacao == 2) && isset($protocoloLondres[0]) == true)
                        <button type="button" title="Visualizar Protocolo de Londres" class="btn btn-danger ms-2 mb-2" data-bs-toggle="modal" data-bs-target="#protocolo">
                            <i class="bi bi-clipboard-x"></i> <span>Protocolo de Londres</span>
                        </button>
                        <div class="modal fade vo-modal" id="protocolo" tabindex="-1" aria-labelledby="protocoloTitulo" aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 class="modal-title fs-5" id="protocoloTitulo">PROTOCOLO DE LONDRES</h3>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if(sizeof($protocoloLondres) > 0)
                                            <table class="table mt-3" id="tabela-protocolo">
                                                <thead>
                                                    <th>Tipos Fatores</th>
                                                    <th>Fatores Contribuintes</th>
                                                    <th>Contextualizar a Ocorrência</th>
                                                </thead>
                                                <tbody>
                                                    @foreach($protocoloLondres as $protocolo)
                                                        <tr>
                                                            <td>
                                                                <?php 
                                                                    switch($protocolo->tipos_fatores){
                                                                        case 1:
                                                                            echo 'Fatores do Paciente';
                                                                            break;
                                                                        case 2:
                                                                            echo 'Fatores Tecnológicos e Individuais';
                                                                            break;
                                                                        case 3:
                                                                            echo 'Fatores Profissionais';
                                                                            break;
                                                                        case 4:
                                                                            echo 'Fatores da Equipe';
                                                                            break;
                                                                        case 5:
                                                                            echo 'Fatores do Ambiente de Trabalho';
                                                                            break;
                                                                        case 6:
                                                                            echo 'Fatores Organizacionais e Administrativos';
                                                                            break;
                                                                        case 7:
                                                                            echo 'Fatores do Contexto Institucional';
                                                                            break;
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                    $fatContribuintes = explode(',', $protocolo->fatores_contribuintes);
                                                                    foreach($fatContribuintes as $fat){
                                                                        switch($fat){
                                                                            case 1:
                                                                                echo 'Condições Clínicas (complexidade e gravidade)';
                                                                                break;
                                                                            case 2:
                                                                                echo 'Linguagem de Comunicação';
                                                                                break;
                                                                            case 3:
                                                                                echo 'Fatores Sociais';
                                                                                break;
                                                                            case 4:
                                                                                echo 'Estrutura da Tarefa e sua Transparência';
                                                                                break;
                                                                            case 5:
                                                                                echo 'Disponibilidade e uso de Protocolos';
                                                                                break;
                                                                            case 6:
                                                                                echo 'Disponibilidade e Precisão dos Resultados e dos Testes';
                                                                                break;
                                                                            case 7:
                                                                                echo 'Auxilio e Tomada de Decisão';
                                                                                break;
                                                                            case 8;
                                                                                echo 'Conhecimentos e Habilidades';
                                                                                break;
                                                                            case 9:
                                                                                echo 'Competências';
                                                                                break;
                                                                            case 10:
                                                                                echo 'Saúde Física e Mental';
                                                                                break;
                                                                            case 11:
                                                                                echo 'Comunicação Verbal';
                                                                                break;
                                                                            case 12:
                                                                                echo 'Comunicação Escrita';
                                                                                break;
                                                                            case 13:
                                                                                echo 'Supervisão ou Solicitação de Ajuda';
                                                                                break;
                                                                            case 14:
                                                                                echo 'Liderança de Equipe';
                                                                                break;
                                                                            case 15:
                                                                                echo 'Disponibilidade de Profissionais Qualificados';
                                                                                break;
                                                                            case 16:
                                                                                echo 'Carga de Trabalho e Caracteristicas de Equipamentos';
                                                                                break;
                                                                            case 17:
                                                                                echo 'Disponibilidade e Manutenção de Equipamentos';
                                                                                break;
                                                                            case 18:
                                                                                echo 'Apoio Administrativo e Gerencial';
                                                                                break;
                                                                            case 19:
                                                                                echo 'Ambiente Físico';
                                                                                break;
                                                                            case 20:
                                                                                echo 'Recursos e Restrições Financeiras';
                                                                                break;
                                                                            case 21:
                                                                                echo 'Estrutura Organizacional';
                                                                                break;
                                                                            case 22:
                                                                                echo 'Políticas, Padrões e Objetivos';
                                                                                break;
                                                                            case 23:
                                                                                echo 'Prioridade e Cultura de Segurança';
                                                                                break;
                                                                            case 24:
                                                                                echo 'Contexto Regulatório Econômico';
                                                                                break;
                                                                            case 25:
                                                                                echo 'Sistema do Serviço de Saúde';
                                                                                break;
                                                                            case 26:
                                                                                echo 'Ligações com Organizações Externas';
                                                                                break;
                                                                        }
                                                                        echo '<br>';
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                {{ $protocolo->descricao }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
    
                                        @if(sizeof($recomendacoesProt) > 0)
                                            <table class="table mt-3">
                                                <thead>
                                                    <th>FATOR CONTRIBUINTE / MELHORIA</th>
                                                    <th>AÇÃO CORRETIVA</th>
                                                    <th>RESPONSÁVEL</th>
                                                    <th>QUANDO</th>
                                                    <th>ONDE</th>
                                                </thead>
                                                <tbody>
                                                    @foreach($recomendacoesProt as $recomendacoes)
                                                        <tr>
                                                            <td>{{ $recomendacoes->fator_contribuinte_melhoria }}</td>
                                                            <td>{{ $recomendacoes->acao_corretiva }}</td>
                                                            <td>{{ $recomendacoes->responsavel }}</td>
                                                            <td>{{ $recomendacoes->quando }}</td>
                                                            <td>{{ $recomendacoes->onde }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
    
                                        @if(sizeof($complementoProt) > 0)
                                            <table class="table border border-rounded mt-4">
                                                
                                                <tbody>
                                                    <tr>
                                                        <td><b>Matriz de Tolerabilidade</b></td>
                                                        <td>
                                                            @if($complementoProt[0]->matriz_tolerabilidade == 1)
                                                            Inaceitável
                                                            @elseif($complementoProt[0]->matriz_tolerabilidade == 2)
                                                            Tolerável
                                                            @elseif($complementoProt[0]->matriz_tolerabilidade == 3)
                                                            Não Evitável
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Data de Verificação</b></td>
                                                        <td>
                                                            <?php
                                                                $data = date_create($complementoProt[0]->data_verificacao);
                                                                echo date_format($data,"d/m/Y");
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Ação Proposta Implantada</b></td>
                                                        <td>
                                                            @if($complementoProt[0]->acao_proposta_implantada == 1)
                                                            Sim
                                                            @else
                                                            Não
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @if($complementoProt[0]->acao_proposta_implantada == 0)
                                                        <tr>
                                                            <td><b>Novo Prazo para Verificação</b></td>
                                                            <td>
                                                                <?php
                                                                    $data = date_create($complementoProt[0]->novo_prazo_verificacao);
                                                                    echo date_format($data,"d/m/Y");
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    <tr>
                                                        <td><b>Conclusão de Verificação</b></td>
                                                        <td>
                                                            @if($complementoProt[0]->conclusao_verificacao == 1)
                                                            Encerrado
                                                            @else
                                                            Mantido
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Responsavel pela Verificação</b></td>
                                                        <td>
                                                            @foreach($gestores as $gestor)
                                                                @if($gestor->id == $complementoProt[0]->responsavel_verificacao)
                                                                    {{ $gestor->nome }}
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(($ocorrencia[0]->deliberacao == 2 || $ocorrencia[0]->deliberacao == 3) && isset($porques[0]))
                        <button type="button" title="Visualizar Cinco Por quês" class="btn btn-primary ms-2 mb-2" data-bs-toggle="modal" data-bs-target="#porques">
                            <i class="bi bi-card-list"></i> <span>Cinco porquês</span>
                        </button>

                        <div class="modal fade vo-modal" id="porques" tabindex="-1" aria-labelledby="porquesTitulo" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 class="modal-title fs-5" id="porquesTitulo">Cinco porquês</h3>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table">
                                            <thead>
                                                <th><b>Por Quê?</b></th>
                                                <th><b>Por que</b></th>
                                                <th><b>Causa Raiz</b></th>
                                            </thead>
                                            <tbody>
                                                @foreach($porques as $cinco)
                                                    <tr>
                                                        <td>{{ $cinco->pergunta }}</td>
                                                        <td>{{ $cinco->resposta }}</td>
                                                        <td>
                                                            <input type="checkbox" name="causa_raiz" id="causa_raiz" <?php if($cinco->causa_raiz == 1){ echo 'checked';} ?> disabled>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if(isset($cincoW[0]))
                            <button type="button" title="Visualizar Cinco W dois H" class="btn btn-warning ms-2 mb-2" data-bs-toggle="modal" data-bs-target="#cincoW">
                                <i class="bi bi-card-list"></i> <span>Plano 5W2H</span>
                            </button>

                            <div class="modal fade vo-modal" id="cincoW" tabindex="-1" aria-labelledby="cincoWTitulo" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3 class="modal-title fs-5" id="cincoWTitulo">5W2H</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-sm border border-rounded">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 50%;"><b style="margin-left: 70px;">Causa(s) Raiz</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $a = 1; ?>
                                                    @foreach($porques as $cc)
                                                        @if($cc->causa_raiz == 1)
                                                            <tr>
                                                                <td>
                                                                    <i class="bi bi-<?php echo $a;?>-circle-fill h4" style="color: #1FA5D4; margin-right: 10px;"></i><b>{{ $cc->resposta }}</b>
                                                                </td>
                                                            </tr>
                                                            <?php $a++; ?>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <?php $a= 0; ?>
                                            <table class="table mt-2">
                                                <thead>
                                                    <tr>
                                                        <th colspan="3"><b>Elementos 5W2H</b></th>
                                                    </tr>
                                                </thead>
                                                <?php $b = $cincoW[0]->cinco_porques_id; ?>
                                                @foreach($cincoW as $cc)
                                                    @if($cc->cinco_porques_id == $b)
                                                        <tbody id="tbody<?php echo $a; ?>">
                                                            <tr hidden>
                                                                <td>
                                                                    <input type="text" name="cinco_porques_<?php echo $a; ?>" id="cinco_porques_<?php echo $a; ?>" class="form form-control" value="<?php echo $cc->id; ?>" disabled>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="3">
                                                                    <input type="text" name="what_<?php echo $a; ?>" id="what_<?php echo $a; ?>" value="<?php echo $cc->what; ?>" class="form form-control" placeholder="WHAT? (O quê?)" disabled>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="why_<?php echo $a; ?>" id="why_<?php echo $a; ?>" value="<?php echo $cc->why; ?>" class="form form-control" placeholder="WHY? (Por quê?)" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="where_<?php echo $a; ?>" id="where_<?php echo $a; ?>" value="<?php echo $cc->where; ?>" class="form form-control" placeholder="WHERE? (Onde?)" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="when_<?php echo $a; ?>" id="when_<?php echo $a; ?>" value="<?php echo $cc->when; ?>" class="form form-control" placeholder="WHEN? (Quando?)" disabled>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="who_<?php echo $a; ?>" id="who_<?php echo $a; ?>" value="<?php echo $cc->who; ?>" class="form form-control" placeholder="WHO? (Quem?)" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="how_<?php echo $a; ?>" id="how_<?php echo $a; ?>" value="<?php echo $cc->how; ?>" class="form form-control" placeholder="HOW? (Como?)" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="how_much_<?php echo $a; ?>" id="how_much_<?php echo $a; ?>" value="<?php echo $cc->how_much; ?>" class="form form-control" placeholder="HOW MUCH? (Quanto Custa?)" disabled>
                                                                </td>
                                                            </tr>
                                                            <input type="hidden" name="size" value="<?php echo $a; ?>">
                                                            <?php $a += 1; ?>
                                                        </tbody>
                                                    @endif
                                                @endforeach
                                            </table>
                                            @if(isset($arquivo))
                                                @if(sizeof($arquivo) > 0)
                                                    <center><a href="{{ asset('storage/ocorrencias/plano_acao/') }}/{{ $arquivo[0]->arquivo }}" title="Arquivo" class="btn btn-info mt-3" target="_blank"><i class="bi bi-filetype-pdf h3"></i></a></center>
                                                @endif
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                    @if(Auth::user()->funcao_id == 3 || Auth::user()->funcao_id == 1)
                    @php
                        // Regra de encaminhamento: a classificação da ocorrência indica a
                        // deliberação esperada. Evento adverso grave ou dano grave/óbito vão
                        // para a análise do evento; incidentes com dano leve ou moderado para
                        // a análise dos fatores; os demais seguem em acompanhamento mensal.
                        $classOcorrencia = (int) $ocorrencia[0]->classificacao_ocorrencia_id;
                        $classDano       = (int) $ocorrencia[0]->classificacao_dano_id;

                        if($classOcorrencia === 6 || in_array($classDano, [4, 5], true)){
                            $deliberacaoIndicada = 6;
                        } elseif(in_array($classOcorrencia, [4, 5], true) && in_array($classDano, [1, 2, 3], true)){
                            $deliberacaoIndicada = 2;
                        } elseif(in_array($classOcorrencia, [1, 2, 3], true)){
                            $deliberacaoIndicada = 1;
                        } else {
                            $deliberacaoIndicada = null;
                        }

                        $opcoesStatus = [
                            1 => ['rotulo' => 'Acompanhamento Mensal pelo Processo', 'icone' => 'bi-calendar-check', 'ajuda' => 'Não conformidade, circunstância de risco ou quase erro.'],
                            6 => ['rotulo' => 'Análise do Evento',                   'icone' => 'bi-clipboard-pulse', 'ajuda' => 'Evento adverso grave, dano grave ou óbito.'],
                            2 => ['rotulo' => 'Análise dos Fatores Contribuintes',   'icone' => 'bi-diagram-3',       'ajuda' => 'Incidente sem dano ou com dano leve/moderado.'],
                            4 => ['rotulo' => 'Improcedente',                        'icone' => 'bi-x-octagon',       'ajuda' => 'A notificação não procede e é encerrada.'],
                            5 => ['rotulo' => 'Finalizar Ocorrência',                'icone' => 'bi-check2-circle',   'ajuda' => 'Encerramento direto, sem tratativa do gestor.'],
                        ];
                    @endphp
                    <form action="{{ route('valida_ocorrencia_qualidade', $ocorrencia[0]->id) }}" method="post" id="formID" enctype="multipart/form-data">
                    @csrf

                        <button type="button" title="Alterar Status" class="btn btn-warning ms-2 mb-2" data-bs-toggle="modal" data-bs-target="#alteraStatus">
                            <i class="bi bi-pencil-square"></i> <span>Alterar status</span>
                        </button>

                        <div class="modal fade vo-modal" id="alteraStatus" tabindex="-1" aria-labelledby="alteraStatusTitulo" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <div>
                                            <span class="vo-panel-eyebrow">OCORRÊNCIA {{ $ocorrencia[0]->numero }}</span>
                                            <h3 class="modal-title fs-5" id="alteraStatusTitulo">Alterar status</h3>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Escolha o encaminhamento desta ocorrência. A tela da deliberação escolhida abre em seguida para o registro das informações.</p>
                                        @if($deliberacaoIndicada)
                                            <p class="small text-muted"><i class="bi bi-info-circle"></i> A classificação informada indica <b>{{ $opcoesStatus[$deliberacaoIndicada]['rotulo'] }}</b>, já marcada abaixo. A qualidade pode escolher outra deliberação.</p>
                                        @endif
                                        <div class="vo-status-list">
                                            @foreach($opcoesStatus as $codigoStatus => $opcao)
                                            <label class="vo-status-option @if($codigoStatus === $deliberacaoIndicada) is-indicada @endif">
                                                <input type="radio" name="status" value="{{ $codigoStatus }}" required @checked($codigoStatus === $deliberacaoIndicada)>
                                                <span class="vo-status-texto">
                                                    <span class="vo-status-rotulo"><i class="bi {{ $opcao['icone'] }}"></i> {{ $opcao['rotulo'] }}
                                                        @if($codigoStatus === $deliberacaoIndicada)<span class="vo-status-badge">Indicada pela classificação</span>@endif
                                                    </span>
                                                    <span class="vo-status-ajuda">{{ $opcao['ajuda'] }}</span>
                                                </span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                        <input class="btn btn-sm btn-success" type="submit" aria-label=".form-control-sm" value="Validar" name="submit" id="submit">
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </form>
                    @endif
                    </div>
                </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
