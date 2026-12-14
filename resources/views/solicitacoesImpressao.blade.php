@extends('layouts.docs')

@section('content')
    <div class="row justify-content-center m-0">
        <div class="accordion" id="accordionExample" style="padding-top: 20px;">
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button" style="color: black !important" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseOne">
                    Solicitações Impressão de Documentos
                </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse show"  data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    <table class="table table-sm border border-rounded table-warning table-striped" style="font-size: 15px;">
                        <thead>
                            <tr>
                                <th scope="col" class="fw-bolder">Documento</th>
                                <th scope="col" class="fw-bolder">Solicitante</th>
                                <th scope="col" class="fw-bolder">Hora Solicitada</th>
                                <th scope="col" class="fw-bolder">Impresso</th>
                                <th scope="col" class="fw-bolder">Entregue</th>
                                <th scope="col" class="fw-bolder">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($solicitacoesImpressao as $solicitacao)
                                <tr>
                                    <td>
                                        <a href="{{ route('visualizarDocumento', $solicitacao->documento_interno_id) }}" target="_blank"><b>{{ $solicitacao->titulo_documento }}</b></a>
                                    </td>
                                    <td>
                                        <b style="cursor: pointer;"><span title="{{ $solicitacao->email }}">{{ $solicitacao->name }}</span></b>
                                    </td>
                                    <td>
                                        <?php
                                            $date=date_create($solicitacao->created_at);
                                            echo date_format($date,"d/m/Y");
                                        ?>
                                    </td>
                                    <td>
                                        @if($solicitacao->impresso == 1)
                                            <b>Sim</b>
                                        @else
                                            <b>Não</b>
                                        @endif
                                    </td>
                                    <td>
                                        @if($solicitacao->entregue == 1)
                                            <b>Sim</b>
                                        @else
                                            <b>Não</b>
                                        @endif
                                    </td>
                                    <td>
                                        @if($solicitacao->status == 0)
                                            <a href="" class="btn btn-info" title="Aprovar" data-bs-toggle="modal" data-bs-target="#aprovacao<?php echo $solicitacao->id; ?>">Ação</a>
                                        @elseif($solicitacao->status == 1 && $solicitacao->impresso == 0)
                                            <a href="" class="btn btn-info" title="Imprimir Cópia Controlada" data-bs-toggle="modal" data-bs-target="#imprimir<?php echo $solicitacao->id; ?>">Ação</a>
                                        @elseif($solicitacao->status == 1 && $solicitacao->entregue == 0)
                                            <a href="" class="btn btn-info" title="Entrega de Cópia Controlada" data-bs-toggle="modal" data-bs-target="#confirmEntrega<?php echo $solicitacao->id; ?>">Ação</a>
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

    @foreach($solicitacoesImpressao as $solicitacao)
        <!-- Modal Aprovação Impressão-->
        <div class="modal fade" id="aprovacao<?php echo $solicitacao->id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Aprovação Solicitação</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="color: green;">Deseja Aprovar Solicitação?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#reprovacao<?php echo $solicitacao->id; ?>">Reprovar</button>
                    <form action="{{ route('aprovarSolicitacaoImpressao', $solicitacao->id) }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-success mb-1">Aprovar</button>
                    </form>
                </div>
                </div>
            </div>
        </div>

        <!-- Modal Reprovação Impressão -->
        <div class="modal fade" id="reprovacao<?php echo $solicitacao->id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Reprovação Solicitação</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="openFirstModalAprov();"></button>
                </div>
                <div class="modal-body">
                    <p style="color: red; margin-bottom: 10px;">Deseja Reprovar Solicitação?</p>
                    <form action="{{ route('reprovarSolicitacaoImpressao', $solicitacao->id) }}" method="post">
                        @csrf
                        <b>Justificativa <span style="color: red;">*</span></b>
                        <textarea name="justificativa" id="justificativa" class="form form-control" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Reprovar</button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="openFirstModalAprov();">Close</button>
                </div>
                </div>
            </div>
        </div>

        <!-- Modal Imprimir Cópia Controlada -->
        <div class="modal fade" id="imprimir<?php echo $solicitacao->id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Imprimir Cópia Controlada</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="color: green; margin-bottom: 10px;">Deseja Imprimir Uma cópia controlada deste Documento?</p>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('imprimirCopiaControlada', $solicitacao->id) }}" method="post" target="_blank">
                        @csrf
                        <button type="submit" class="btn btn-primary mb-1">Imprimir <i class="bi bi-printer"></i></button>
                    </form>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmImpressao<?php echo $solicitacao->id; ?>">Confirmar Impressão</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>

        <!-- Modal para Confirmar Impressão -->
        <div class="modal fade" id="confirmImpressao<?php echo $solicitacao->id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmar Impressão de Cópia Controlada</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="openFirstImpressao();"></button>
                </div>
                <div class="modal-body">
                    <p style="color: green; margin-bottom: 10px;">Deseja Confirmar a Impressão de uma cópia controlada deste Documento?</p>
                    <form action="{{ route('confirmarImpressao', $solicitacao->id) }}" method="post">
                        @csrf
                    <b>Código de Rastreio <span style="color: red;">*</span></b>
                    <input type="text" class="form form-control-sm" name="codigo_rastreio" id="codigo_rastreio" required>
                </div>
                <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Confirmar Impressão <i class="bi bi-like"></i></button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="openFirstImpressao();">Close</button>
                </div>
                </div>
            </div>
        </div>

        <!-- Modal para Confirmar Entrega -->
        <div class="modal fade" id="confirmEntrega<?php echo $solicitacao->id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmar Entrega de Cópia Controlada</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="openFirstImpressao();"></button>
                </div>
                <div class="modal-body">
                    <p style="color: green; margin-bottom: 10px;">Deseja Confirmar a Entrega de uma cópia controlada deste Documento?</p>
                    <form action="{{ route('confirmarEntrega', $solicitacao->id) }}" method="post">
                        @csrf
                    <b>Código de Rastreio <span style="color: red;">*</span></b>
                    <input type="text" class="form form-control-sm" name="codigo_rastreio" id="codigo_rastreio" required>
                </div>
                <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Confirmar Entrega <i class="bi bi-box-seam"></i></button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>

        <script>
            function openFirstModalAprov() {
                var firstModal = new bootstrap.Modal(document.getElementById('aprovacao<?php echo $solicitacao->id; ?>'));
                firstModal.show();
            }

            function openFirstImpressao() {
                var firstModal = new bootstrap.Modal(document.getElementById('imprimir<?php echo $solicitacao->id; ?>'));
                firstModal.show();
            }
        </script>
    @endforeach
@endsection