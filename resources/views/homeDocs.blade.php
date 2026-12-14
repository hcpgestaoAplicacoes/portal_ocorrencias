@extends('layouts.docs')

@section('content')
    <div class="row justify-content-center m-0">
        <div class="accordion" id="accordionExample" style="padding-top: 20px;">
        @if(isset($documentosHomologacao))
            @if(sizeof($documentosHomologacao) > 0)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                    <button class="accordion-button" style="color: black !important" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Homologar Documentos
                    </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <table class="table table-sm border border-rounded table-warning table-striped">
                            <thead>
                                <tr style="font-size: 15px;">
                                    <th scope="col" class="fw-bolder">Título</th>
                                    <th scope="col" class="fw-bolder">Código</th>
                                    <th scope="col" class="fw-bolder">Elaborador</th>
                                    <th scope="col" class="fw-bolder">Processo</th>
                                    <th scope="col" class="fw-bolder">Status</th>
                                    <th scope="col" class="fw-bolder">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $idModalSol = 0; ?>
                                @foreach($documentosHomologacao as $docHomol)
                                    <tr style="font-size: 15px;">
                                        <td>
                                            <a href="#"><i class="bi bi-box-arrow-up-left"></i> {{ $docHomol->titulo_documento }}</a>
                                        </td>
                                        <td>
                                            {{ $docHomol->codigo }}
                                        </td>
                                        <td>
                                            @foreach($gestores as $gestor)
                                                @if($docHomol->elaborador_id == $gestor->id)
                                                    {{ $gestor->nome }}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($processos as $processo)
                                                @if($processo->id == $docHomol->processo_id)
                                                    {{ $processo->descricao }}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($docHomol->status == 0)
                                                No Fluxo
                                            @elseif($docHomol->status == 1)
                                                Aprovado
                                            @elseif($docHomol->status == 2)
                                                Reprovado
                                            @elseif($docHomol->status == 3)
                                                Elaborando
                                            @elseif($docHomol->status == 4)
                                                Avaliação Qualidade
                                            @endif
                                        </td>
                                        <td>
                                            <a style="cursor: pointer;" class="btn btn-info" data-bs-toggle="modal" title="Avaliação Qualidade" data-bs-target="#homologacaoQualidade<?php echo $docHomol->id; ?>">Ações</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
            @endif
        @endif
        @if(isset($documentosAprovacaoGestor))
            @if(sizeof($documentosAprovacaoGestor) > 0)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                    <button class="accordion-button" style="color: black !important" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Aprovar Documentos
                    </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <table class="table table-sm border border-rounded table-warning table-striped">
                            <thead>
                                <tr style="font-size: 15px;">
                                    <th scope="col" class="fw-bolder">Título</th>
                                    <th scope="col" class="fw-bolder">Código</th>
                                    <th scope="col" class="fw-bolder">Elaborador</th>
                                    <th scope="col" class="fw-bolder">Processo</th>
                                    <th scope="col" class="fw-bolder">Status</th>
                                    <th scope="col" class="fw-bolder">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $idModalSol = 0; ?>
                                @foreach($documentosAprovacaoGestor as $doc)
                                    <tr style="font-size: 15px;">
                                        <td>
                                            <a href="#"><i class="bi bi-box-arrow-up-left"></i> {{ $doc->titulo_documento }}</a>
                                        </td>
                                        <td>
                                            {{ $doc->codigo }}
                                        </td>
                                        <td>
                                            @foreach($gestores as $gestor)
                                                @if($doc->elaborador_id == $gestor->id)
                                                    {{ $gestor->nome }}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($processos as $processo)
                                                @if($processo->id == $doc->processo_id)
                                                    {{ $processo->descricao }}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($doc->status == 0)
                                                No Fluxo
                                            @elseif($doc->status == 1)
                                                Aprovado
                                            @elseif($doc->status == 2)
                                                Reprovado
                                            @elseif($doc->status == 3)
                                                Elaborando
                                            @elseif($doc->status == 4)
                                                Avaliação Qualidade
                                            @elseif($doc->status == 5)
                                                Avaliação Gestor Imediato
                                            @endif
                                        </td>
                                        <td>
                                            <a style="cursor: pointer;" class="btn btn-info" data-bs-toggle="modal" title="Aprovação Gestor" data-bs-target="#aprovacaoDocGestor<?php echo $doc->id; ?>">Ações</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
            @endif
        @endif
        <div class="accordion-item">
            <h2 class="accordion-header">
            <button <?php if(isset($documentosHomologacao) && sizeof($documentosHomologacao) > 0) { ?> class="accordion-button collapsed" <?php } else { ?> class="accordion-button" <?php } ?> style="color: black !important" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" <?php if(isset($documentosHomologacao) && sizeof($documentosHomologacao) > 0) { ?> aria-expanded="false" <?php } else { ?> aria-expanded="true" <?php } ?> aria-controls="collapseOne">
                Documentos Solicitados
            </button>
            </h2>
            <div id="collapseTwo" <?php if((isset($documentosHomologacao) && sizeof($documentosHomologacao) > 0) || (isset($documentosAprovacaoGestor) && sizeof($documentosAprovacaoGestor) > 0)) { ?> class="accordion-collapse collapse" <?php } else { ?> class="accordion-collapse collapse show" <?php } ?> data-bs-parent="#accordionExample">
            <div class="accordion-body">
                <table class="table table-sm border border-rounded table-warning table-striped">
                    <thead>
                        <tr style="font-size: 15px;">
                            <th scope="col" class="fw-bolder">Título</th>
                            <th scope="col" class="fw-bolder">Código</th>
                            <th scope="col" class="fw-bolder">Elaborador</th>
                            <th scope="col" class="fw-bolder">Gestor Imediato</th>
                            <th scope="col" class="fw-bolder">Processo</th>
                            <th scope="col" class="fw-bolder">Status</th>
                            <th scope="col" class="fw-bolder">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $idModalSol = 0; ?>
                        @foreach($solicitacoesDocumentosInternos as $solicitacoes)
                            <tr style="font-size: 15px;">
                                <td>
                                    <a <?php if(Auth::user()->funcao_id == 3 || Auth::user()->funcao_id == 1){ ?> style="cursor: pointer;" title="Ações" data-bs-toggle="modal" data-bs-target="#modalSolDoc<?php echo $solicitacoes->id; ?>" <?php } else {?> href="#" <?php } ?>><i class="bi bi-box-arrow-up-left"></i> {{ $solicitacoes->titulo_documento }}</a>
                                </td>
                                <td>
                                    {{ $solicitacoes->codigo }}
                                </td>
                                <td>
                                    @foreach($gestores as $gestor)
                                        @if($solicitacoes->elaborador_id == $gestor->id)
                                            {{ $gestor->nome }}
                                        @endif
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($gestores as $gestor)
                                        @if($solicitacoes->gestor_imediato == $gestor->id)
                                            {{ $gestor->nome }}
                                        @endif
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($processos as $processo)
                                        @if($processo->id == $solicitacoes->processo_id)
                                            {{ $processo->descricao }}
                                        @endif
                                    @endforeach
                                </td>
                                <td>
                                    @if($solicitacoes->status == 0)
                                        No Fluxo
                                    @elseif($solicitacoes->status == 1)
                                        Aprovado
                                    @elseif($solicitacoes->status == 2)
                                        Reprovado
                                    @elseif($solicitacoes->status == 3)
                                        Elaborando
                                    @elseif($solicitacoes->status == 4)
                                        Avaliação Qualidade
                                    @elseif($solicitacoes->status == 5)
                                        Avaliação Gestor Imediato
                                    @endif
                                </td>
                                <td>
                                    @if(Auth::user()->funcao_id == 1 || Auth::user()->funcao_id == 2)
                                        @if($solicitacoes->status == 0)
                                            <a style="cursor: pointer;" class="btn btn-info" data-bs-toggle="modal" title="Iniciar Elaboração Documento" data-bs-target="#inicioElabDoc<?php echo $solicitacoes->id; ?>">Ações</a>
                                        @elseif($solicitacoes->status == 2)
                                            <a style="cursor: pointer;" class="btn btn-info" data-bs-toggle="modal" title="Ajuste de Documento" data-bs-target="#modalAjustDoc<?php echo $solicitacoes->id; ?>">Ações</a>
                                        @elseif($solicitacoes->status == 3)
                                            <a style="cursor: pointer;" class="btn btn-info" data-bs-toggle="modal" title="Cadastro de Documento" data-bs-target="#modalCadDoc<?php echo $solicitacoes->id; ?>">Ações</a>
                                        @endif
                                    @endif
                                    @if(Auth::user()->funcao_id == 1 || Auth::user()->funcao_id == 3)
                                        @if($solicitacoes->status == 4)
                                            <a style="cursor: pointer;" class="btn btn-info" data-bs-toggle="modal" title="Avaliação Qualidade" data-bs-target="#avaliacaoQualidade<?php echo $solicitacoes->id; ?>">Ações</a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
        </div>
    </div>
    @if(Auth::user()->funcao_id == 1 || Auth::user()->funcao_id == 3)
        @foreach($solicitacoesDocumentosInternos as $solicitacoes)
            <div class="modal fade" id="modalSolDoc<?php echo $solicitacoes->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable" style="max-width: 1200px;">
                    <div class="modal-content">
                        <div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Alterar Documento Interno</b></h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('updateSolicitacaoDocumentoInterno', $solicitacoes->id) }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="d-flex justify-content-between" style="max-height: 500px;">
                                    <div class="contentModal" style="width: 85%;">
                                        <table style="margin-bottom: 20px;">
                                            <tr style="background-color: #f4f4f4;">
                                                <td>
                                                    <label for="">
                                                        Categoria de Documento<span style="color: red;">* </span><a href="{{ route('categoriasDocumentoInterno') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus"></i> Novo</a>
                                                        <select id="categoria_documento_id<?php echo $solicitacoes->id; ?>" name="categoria_documento_id" class="selectpicker" data-style="btn-info" data-live-search="true" disabled required onchange="codigoDocsAlt();">
                                                            <option value="">Selecione</option>
                                                            @foreach($categorias as $categoria)
                                                                <option value="{{ $categoria->id }}" <?php if($solicitacoes->categoria_documento_id == $categoria->id){ echo 'selected';} ?>>{{ $categoria->sigla }} - {{ $categoria->descricao }}</option>
                                                            @endforeach
                                                        </select>
                                                    </label>
                                                </td>
                                                <script>
                                                    function codigoDocsAlt(){
                                                        const categoria = document.getElementById('categoria_documento_id<?php echo $solicitacoes->id; ?>');
                                                        const codigo = document.getElementById('codigo<?php echo $solicitacoes->id; ?>');
                                                        const dataDocPublic = <?php echo json_encode($solD); ?>;
                                                        const dataCategoria = <?php echo json_encode($categorias); ?>;
                                                        let codigoIni = '';
                                                        let code = 001;
                                                        dataDocPublic.forEach(function(sol) {
                                                            if(categoria.value == sol.categoria_documento_id){
                                                                code++;
                                                            }
                                                        });

                                                        dataCategoria.forEach(function(categ){
                                                            if(categ.id == categoria.value){
                                                                codigoIni = `HMR.${categ.sigla}.${categ.descricao}`;
                                                            }
                                                        });
                                                        code = code.toString();
                                                        code = code.padStart(3, '0');
                                                        const finalCode = `${codigoIni} - ${code}`;
                                                        codigo.value = finalCode;
                                                    }
                                                </script>
                                                <td>
                                                    <label for="">
                                                        Código<span style="color: red;">*</span>
                                                        <input type="text" name="codigo" id="codigo<?php echo $solicitacoes->id; ?>" class="form form-control" disabled value="<?php echo $solicitacoes->codigo; ?>" required>
                                                    </label>
                                                </td>
                                                <td>
                                                    <label for="">
                                                        Título<span style="color: red;">*</span>
                                                        <input type="text" name="titulo_documento" id="titulo_documento<?php echo $solicitacoes->id; ?>" disabled value="<?php echo $solicitacoes->titulo_documento; ?>" class="form form-control" required>
                                                    </label>
                                                </td>
                                            </tr>
                                            <tr style="background-color: white;">
                                                <td colspan="3">
                                                    <div class="d-flex">
                                                        <div class="row">
                                                            <div class="col d-flex">
                                                                <div class="row">
                                                                    <div class="col">Processo<span style="color: red;">*</span></div>
                                                                    <div class="col" style="padding-left: 0px;"><a href="{{ route('tela_processo_cadastro') }}" class="btn btn-outline-secondary btn-sm ms-2"><i class="bi bi-plus"></i> Novo</a></div>
                                                                </div>
                                                                <div style="display: inline-block; margin-left: 20px;">
                                                                    <select class="selectpicker" data-style="btn-info" data-live-search="true" name="processo_id" id="processo_id<?php echo $solicitacoes->id; ?>" disabled style="width: 400px;" required>
                                                                        <option value="">Selecione</option>
                                                                        @foreach($processos as $processo)
                                                                            <option value="{{ $processo->id }}" <?php if($solicitacoes->processo_id == $processo->id){ echo 'selected';} ?>>{{ $processo->descricao }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                        <fieldset>
                                            <legend>Responsáveis</legend>
                                            <table>
                                                <tr style="background-color: white;">
                                                    <td>
                                                        <div class="d-flex">
                                                            Elaborador<span style="color: red;">*</span>
                                                            <select id="elaborador_id<?php echo $solicitacoes->id; ?>" name="elaborador_id" class="selectpicker" data-style="btn-info" data-live-search="true" disabled required>
                                                                <option value="">Selecione</option>
                                                                @foreach($gestores as $gestor)
                                                                    <option value="{{ $gestor->id }}" <?php if($solicitacoes->elaborador_id == $gestor->id){ echo 'selected';} ?>>{{ $gestor->nome }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex">Prazo <span style="color: red;">*</span> <input type="number" name="prazo" id="prazo<?php echo $solicitacoes->id; ?>" disabled class="form form-control me-1" style="width: 70px;" value="7" required> dia(s) <i class="bi bi-calendar-fill ms-1"></i></div>
                                                    </td>
                                                </tr>
                                                <tr style="background-color: white;">
													<td colspan="2">
														<div class="d-flex">
															Gestor Imediato<span style="color: red;">*</span>
															<select id="gestor_imediato<?php echo $solicitacoes->id; ?>" name="gestor_imediato" class="selectpicker" data-style="btn-info" data-live-search="true" style="width: 500px;" required disabled>
																<option value="">Selecione</option>
																@foreach($gestores as $gestor)
																	<option value="{{ $gestor->id }}" <?php if($solicitacoes->gestor_imediato == $gestor->id){ echo 'selected';} ?>>{{ $gestor->nome }}</option>
																@endforeach
															</select>
														</div>
													</td>
												</tr>
                                            </table>
                                        </fieldset>
                                    </div>
                                    <div class="progress" style="width: 200px; right:0; height: 280px;">
                                        <ul style="list-style-type: none;">
                                            <li class="mt-2"><i class="bi bi-1-circle-fill h4"></i> <b>Cadastro Inicial</b></li>
                                            <li class="mt-2"><i class="bi bi-2-circle-fill h4" style="color: #1FA5D4;"></i> <b>Elaboração</b></li>
                                            <li class="mt-2"><i class="bi bi-3-circle-fill h4"></i> <b>Aprovação</b></li>
                                            <li class="mt-2"><i class="bi bi-4-circle-fill h4"></i> <b>Homologação</b></li>
                                            <center><button class="btn btn-primary btn-sm mt-4 ms-4" id="btnEnableEdit" onclick="enableEdit()">Habilitar Edição</button></center>
                                        </ul>
                                    </div>
                                    <script>
                                        const categoria = document.getElementById('categoria_documento_id<?php echo $solicitacoes->id; ?>');
                                        const codigo = document.getElementById('codigo<?php echo $solicitacoes->id; ?>');
                                        const titulo = document.getElementById('titulo_documento<?php echo $solicitacoes->id; ?>');
                                        const processo = document.getElementById('processo_id<?php echo $solicitacoes->id; ?>');
                                        const elaborador = document.getElementById('elaborador_id<?php echo $solicitacoes->id; ?>');
                                        const prazo = document.getElementById('prazo<?php echo $solicitacoes->id; ?>');
                                        const gestorImediato = document.getElementById('gestor_imediato<?php echo $solicitacoes->id; ?>');
                                        function enableEdit(){
                                            event.preventDefault();
                                            $(categoria).removeAttr("disabled").selectpicker("refresh");
                                            codigo.disabled = false;
                                            titulo.disabled = false;
                                            $(processo).removeAttr("disabled").selectpicker("refresh");
                                            $(elaborador).removeAttr("disabled").selectpicker("refresh");
                                            prazo.disabled = false;
                                            $(gestorImediato).removeAttr("disabled").selectpicker("refresh");
                                            document.getElementById('alterarBtn').disabled = false;
                                        }
                                    </script>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-start">
                                <button type="submit" class="btn btn-warning" id="alterarBtn" disabled>Alterar</button>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#excluirSolDoc<?php echo $solicitacoes->id; ?>" data-bs-target="#excluirSolDoc<?php echo $solicitacoes->id; ?>">Excluir</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @if($solicitacoes->status == 4)
                <div class="modal fade" id="avaliacaoQualidade<?php echo $solicitacoes->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable" style="max-width: 1200px;">
                        <div class="modal-content">
                            <div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Avaliar Documento Interno</b></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-flex justify-content-between" style="max-height: 500px;">
                                    <div class="contentModal" style="width: 85%;">
                                        <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                            @foreach($documentosFluxo as $doc)
                                                @if($doc->solicitacao_documento_interno_id == $solicitacoes->id)
                                                    <a href="{{ asset('storage/documentos_internos/fluxo/pdf/') }}/{{ $doc->documento_interno_pdf }}" class="btn-btn secondary" target="_blank"><i style="font-size: 100px;" class="bi bi-filetype-pdf h1"></i></a>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="progress" style="width: 200px; right:0; height: 280px;">
                                        <ul style="list-style-type: none;">
                                            <li class="mt-2"><i class="bi bi-1-circle-fill h4"></i> <b>Cadastro Inicial</b></li>
                                            <li class="mt-2"><i class="bi bi-2-circle-fill h4"></i> <b>Elaboração</b></li>
                                            <li class="mt-2"><i class="bi bi-3-circle-fill h4" style="color: #1FA5D4;"></i> <b>Aprovação</b></li>
                                            <li class="mt-2"><i class="bi bi-4-circle-fill h4"></i> <b>Homologação</b></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-start">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#aprovacaoDoc<?php echo $solicitacoes->id; ?>">Aprovar</button>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#reprovacaoDoc<?php echo $solicitacoes->id; ?>">Reprovar</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="reprovacaoDoc<?php echo $solicitacoes->id; ?>" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1060;">
                    <div class="modal-dialog modal-dialog-centered modal-lg" style="z-index: 1060;">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Reprovar Documento - {{ $solicitacoes->titulo_documento }}</h1>
                            <button type="button" class="btn-close"  aria-label="Close" data-bs-dismiss="modal" onclick="openFirstModalRep()"></button>
                        </div>
                        <form action="{{ route('reprovacaoDocumentoInterno', $solicitacoes->id) }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <h4 style="color: red;">Deseja Reprovar o Documento?</h4>
                                <table class="table">
                                    <tr>
                                        <td>
                                            <label for="justificativa">Justificativa <span style="color: red;">*</span></label>
                                            <textarea name="justificativa" id="justificativa" class="form form-control" style="min-height: 220px;"></textarea>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-danger">Reprovar</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="openFirstModalRep()">Cancelar</button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="aprovacaoDoc<?php echo $solicitacoes->id; ?>" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1060;">
                    <div class="modal-dialog modal-dialog-centered modal-lg" style="z-index: 1060;">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Aprovar Documento - {{ $solicitacoes->titulo_documento }}</h1>
                            <button type="button" class="btn-close"  aria-label="Close" data-bs-dismiss="modal" onclick="openFirstModalAprov()"></button>
                        </div>
                        <form action="{{ route('aprovacaoDocumentoInterno', $solicitacoes->id) }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <h4 style="color: green;">Deseja Aprovar o Documento?</h4>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Aprovar</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="openFirstModalAprov()">Cancelar</button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
                <script>
                    function openFirstModalRep() {
                        var firstModal = new bootstrap.Modal(document.getElementById('avaliacaoQualidade<?php echo $solicitacoes->id; ?>'));
                        firstModal.show();
                    }
                    function openFirstModalAprov() {
                        var firstModal = new bootstrap.Modal(document.getElementById('avaliacaoQualidade<?php echo $solicitacoes->id; ?>'));
                        firstModal.show();
                    }
                </script>
            @endif

            <div class="modal fade" id="excluirSolDoc<?php echo $solicitacoes->id; ?>" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1060;">
                <div class="modal-dialog modal-dialog-centered modal-lg" style="z-index: 1060;">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Deletar Documento - {{ $solicitacoes->titulo_documento }}</h1>
                        <button type="button" class="btn-close"  aria-label="Close" data-bs-dismiss="modal" onclick="openFirstModal()"></button>
                    </div>
                    <form action="{{ route('destroySolicitacaoDocumento', $solicitacoes->id) }}" method="post">
                        @csrf
                        <div class="modal-body">
                            <h4 style="color: red;">Deseja Deletar a Solicitação de Documento?</h4>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-danger">Deletar</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="openFirstModal()">Cancelar</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        @endforeach

        @if(isset($documentosHomologacao))
            @if(sizeof($documentosHomologacao) > 0)
                @foreach($documentosHomologacao as $docHomol)
                    <div class="modal fade" id="homologacaoQualidade<?php echo $docHomol->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable" style="max-width: 1200px;">
                            <div class="modal-content">
                                <div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Homologação Documento Interno</b></h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('homologacaoDocumentoInterno', $docHomol->id) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="d-flex justify-content-between" style="max-height: 500px;">
                                            <div class="contentModal" style="width: 85%;">
                                                <table style="margin-bottom: 20px;">
                                                    <tr style="background-color: #f4f4f4;">
                                                        <td>
                                                            <label for="">
                                                                DOCUMENTO INTERNO<span style="color: red;">*</span>
                                                                <input type="file" name="documento_interno" id="documento_interno" accept=".rtf, .docx" class="form form-control" required>
                                                            </label>
                                                        </td>
                                                    </tr>
                                                    <tr style="background-color: white;">
                                                        <td colspan="3">
                                                            <div class="d-flex">
                                                                <div class="row">
                                                                    <div class="col d-flex">
                                                                        <div class="row">
                                                                            <div class="col">
                                                                                <label for="">
                                                                                    VERSÃO<span style="color: red;">*</span>
                                                                                    <input type="text" name="versao" id="versao<?php echo $docHomol->id; ?>" class="form form-control" required>
                                                                                </label>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <label for="">
                                                                                    DATA DE PUBLICAÇÃO<span style="color: red;">*</span>
                                                                                    <input type="date" name="data_publicacao" id="data_publicacao" class="form form-control" required>
                                                                                </label>
                                                                            </div>
                                                                            <div class="col">
                                                                                <label for="">
                                                                                    VALIDADE<span style="color: red;">*</span>
                                                                                    <input type="date" name="validade" id="validade" class="form form-control" required>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <p style="color: red; text-align: center; font-weight: bolder;">Lembrete: Fazer as Devidas Alterações no Documento Antes de Publicar</p>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="progress" style="width: 200px; right:0; height: 280px;">
                                                <ul style="list-style-type: none;">
                                                    <li class="mt-2"><i class="bi bi-1-circle-fill h4"></i> <b>Cadastro Inicial</b></li>
                                                    <li class="mt-2"><i class="bi bi-2-circle-fill h4"></i> <b>Elaboração</b></li>
                                                    <li class="mt-2"><i class="bi bi-3-circle-fill h4"></i> <b>Aprovação</b></li>
                                                    <li class="mt-2"><i class="bi bi-4-circle-fill h4" style="color: #1FA5D4;"></i> <b>Homologação</b></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-start">
                                        <button type="submit" class="btn btn-success">Publicar</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        function codigoDocs(){
                            const versao = document.getElementById('versao<?php echo $docHomol->id; ?>');
                            const data = <?php echo json_encode($documentosHomologacao); ?>;
                            const dataCategoria = <?php echo json_encode($categorias); ?>;
                            let codigoIni = '';
                            let code = 001;
                            data.forEach(function(solicitacoes) {
                                if(categoria.value == solicitacoes.categoria_documento_id){
                                    code++;
                                }
                            });
                            code = code.toString();
                            code = code.padStart(3, '0');
                            const finalCode = `${codigoIni} - ${code}`;
                            codigo.value = finalCode;
                        }
                    </script>
                @endforeach
            @endif
        @endif
    @endif

    @if(Auth::user()->funcao_id == 2 || Auth::user()->funcao_id == 1)
        @foreach($solicitacoesDocumentosInternos as $solicitacoes)
            @if($solicitacoes->status == 0)
                <div class="modal fade" id="inicioElabDoc<?php echo $solicitacoes->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable" style="max-width: 1200px;">
                        <div class="modal-content">
                            <div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Iniciar Elaboração de Documento Interno</b></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('inicioElabDocInterno', $solicitacoes->id) }}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="d-flex justify-content-between" style="max-height: 500px;">
                                        <div class="contentModal" style="width: 85%;">
                                            <table style="margin-bottom: 20px;">
                                                <tr style="background-color: #f4f4f4;">
                                                    <td>
                                                        <h4>Deseja Inciar a Elaboração do Documento?</h4>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer justify-content-start">
                                    <button type="submit" class="btn btn-primary">Iniciar Elaboração <i class="bi bi-power"></i></button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
            @if($solicitacoes->status == 3)
                <div class="modal fade" id="modalCadDoc<?php echo $solicitacoes->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable" style="max-width: 1200px;">
                        <div class="modal-content">
                            <div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Cadastro de Documento Interno</b></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('storeDocumentoInternoGestor', $solicitacoes->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <div class="d-flex justify-content-between" style="max-height: 500px;">
                                        <div class="contentModal" style="width: 85%;">
                                            <table style="margin-bottom: 20px;">
                                                <tr style="background-color: #f4f4f4;">
                                                    <td>
                                                        <label for="">
                                                            Cadastro de Documento<span style="color: red;">* </span>
                                                            <input type="file" name="documento_interno" id="documento_interno" class="form form-control" accept=".docx, .rtf" required>
                                                        </label>
                                                    </td>
                                                </tr>
                                            </table>
                                            
                                        </div>
                                        <div class="progress" style="width: 200px; right:0; height: 280px;">
                                            <ul style="list-style-type: none;">
                                                <li class="mt-2"><i class="bi bi-1-circle-fill h4"></i> <b>Cadastro Inicial</b></li>
                                                <li class="mt-2"><i class="bi bi-2-circle-fill h4" style="color: #1FA5D4;"></i> <b>Elaboração</b></li>
                                                <li class="mt-2"><i class="bi bi-3-circle-fill h4"></i> <b>Aprovação</b></li>
                                                <li class="mt-2"><i class="bi bi-4-circle-fill h4"></i> <b>Homologação</b></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer justify-content-start">
                                    <button type="submit" class="btn btn-primary">Enviar <i class="bi bi-send"></i></button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
            @if($solicitacoes->status == 2)
                <div class="modal fade" id="modalAjustDoc<?php echo $solicitacoes->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable" style="max-width: 1200px;">
                        <div class="modal-content">
                            <div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Ajuste de Documento Interno</b></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('updateDocumentoInterno', $solicitacoes->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <div class="d-flex justify-content-between" style="max-height: 500px;">
                                        <div class="contentModal" style="width: 85%;">
                                            @if($solicitacoes->aprovacao_gestor != 1)
                                                <h4>Reprovado pelo Gestor</h4>
                                            @else
                                                <h4>Reprovado pelo Setor da Qualidade</h4>
                                            @endif
                                            <table class="table">
                                                @if($solicitacoes->aprovacao_gestor != 1)
                                                <?php $a = 1; ?>
                                                    @foreach($reprovacoesGestor as $reprovacao)
                                                        @if($reprovacao->solicitacao_documento_id == $solicitacoes->id)
                                                            <tr style="background-color: #f4f4f4;">
                                                                <td>
                                                                    <b><?php echo $a; ?> - Justificativa de Reprovação:</b>
                                                                    <span style="color: red;">{{ $reprovacao->justificativa }}</span>
                                                                </td>
                                                            </tr>
                                                            <?php $a++; ?>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    @foreach($reprovacoes as $reprovacao)
                                                        @if($reprovacao->solicitacao_documento_interno_id == $solicitacoes->id)
                                                            <tr style="background-color: #f4f4f4;">
                                                                <td>
                                                                    <b>Justificativa de Reprovação:</b>
                                                                    <span style="color: red;">{{ $reprovacao->justificativa }}</span>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </table>
                                            <table style="margin-bottom: 20px;">
                                                <tr style="background-color: #f4f4f4;">
                                                    <td>
                                                        <label for="">
                                                            Cadastro de Documento<span style="color: red;">* </span>
                                                            <input type="file" name="documento_interno" id="documento_interno" class="form form-control" accept=".docx, .rtf" required>
                                                        </label>
                                                    </td>
                                                </tr>
                                            </table>
                                            
                                        </div>
                                        <div class="progress" style="width: 200px; right:0; height: 280px;">
                                            <ul style="list-style-type: none;">
                                                <li class="mt-2"><i class="bi bi-1-circle-fill h4"></i> <b>Cadastro Inicial</b></li>
                                                <li class="mt-2"><i class="bi bi-2-circle-fill h4" style="color: #1FA5D4;"></i> <b>Elaboração</b></li>
                                                <li class="mt-2"><i class="bi bi-3-circle-fill h4"></i> <b>Aprovação</b></li>
                                                <li class="mt-2"><i class="bi bi-4-circle-fill h4"></i> <b>Homologação</b></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer justify-content-start">
                                    <button type="submit" class="btn btn-primary">Enviar <i class="bi bi-send"></i></button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        @if(isset($documentosAprovacaoGestor))
            @if(sizeof($documentosAprovacaoGestor) > 0)
                @foreach($documentosAprovacaoGestor as $solicitacoes)
                    <div class="modal fade" id="aprovacaoDocGestor<?php echo $solicitacoes->id; ?>" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1060;">
                        <div class="modal-dialog modal-dialog-centered modal-lg" style="z-index: 1060;">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Aprovar Documento - {{ $solicitacoes->titulo_documento }}</h1>
                                <button type="button" class="btn-close"  aria-label="Close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('aprovacaoDocumentoGestor', $solicitacoes->id) }}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <h4 style="color: green;">Deseja Aprovar o Documento?</h4>
                                    <div style="text-align: center;"><a href="{{ asset('storage/documentos_internos/fluxo/pdf/') }}/{{ $solicitacoes->documento_interno_pdf }}" style="color: red; justify-content: center;" title="Visualizar Documento" target="_blank"><i class="bi bi-filetype-pdf h1" style="font-size: 100px;"></i></a></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">Aprovar</button>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" title="Reprovar" data-bs-target="#reprovacaoDocGestor<?php echo $solicitacoes->id; ?>">Reprovar</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        function openFirstModalRepGest() {
                            var firstModal = new bootstrap.Modal(document.getElementById('aprovacaoDocGestor<?php echo $solicitacoes->id; ?>'));
                            firstModal.show();
                        }
                    </script>

                    <div class="modal fade" id="reprovacaoDocGestor<?php echo $solicitacoes->id; ?>" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1060;">
                        <div class="modal-dialog modal-dialog-centered modal-lg" style="z-index: 1060;">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Reprovar Documento - {{ $solicitacoes->titulo_documento }}</h1>
                                <button type="button" class="btn-close"  aria-label="Close" data-bs-dismiss="modal" onclick="openFirstModalRepGest()"></button>
                            </div>
                            <form action="{{ route('reprovacaoDocumentoGestor', $solicitacoes->id) }}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <h4 style="color: red;">Deseja Reprovar o Documento?</h4>
                                    <table class="table">
                                        <tr>
                                            <td>
                                                <label for="justificativa">Justificativa <span style="color: red;">*</span></label>
                                                <textarea name="justificativa" id="justificativa" class="form form-control" style="min-height: 220px;" required></textarea>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-danger">Reprovar</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="openFirstModalRepGest()">Cancelar</button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        @endif
    @endif
@endsection