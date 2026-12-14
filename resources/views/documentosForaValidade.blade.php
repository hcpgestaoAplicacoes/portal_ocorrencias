@extends('layouts.docs')

@section('content')
    <div class="row justify-content-center m-0">
        <div class="accordion" id="accordionExample" style="padding-top: 20px;">
        <div class="accordion-item">
            <h2 class="accordion-header">
            <button class="accordion-button collapsed" style="color: black !important" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseTwo">
                Documentos Fora de Validade
            </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
            <div class="accordion-body p-3">
                <div style="overflow-x: auto;">
                    <table class="table table-sm border border-rounded table-danger table-striped" style="table-layout: auto; width: 100%;">
                        <thead>
                            <tr>
                                <th scope="col" class="fw-bolder">Visualizar</th>
                                <th scope="col" class="fw-bolder">Código</th>
                                <th scope="col" class="fw-bolder">Título</th>
                                <th scope="col" class="fw-bolder">Processo</th>
                                <th scope="col" class="fw-bolder">Elaborador</th>
                                <th scope="col" class="fw-bolder">Aprovador</th>
                                <th scope="col" class="fw-bolder">Data de Emissão</th>
                                <th scope="col" class="fw-bolder">Versão</th>
                                <th scope="col" class="fw-bolder">Revisão</th>
                                <th scope="col" class="fw-bolder">Validade</th>
                                <th scope="col" class="fw-bolder">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documentos as $docInterno)
                                <tr>
                                    <td style="min-width: 150px;">
                                        <a href="{{ route('visualizarDocumento', $docInterno->id) }}" id="visualizarBtn" title="Visualizar" target="_blank" class="btn btn-info"><i class="bi bi-eye h4"></i></a>
                                    </td>
                                    <td style="min-width: 250px;">
                                        <b>{{ $docInterno->codigo }}</b>
                                    </td>
                                    <td style="min-width: 250px;">
                                        <b>{{ $docInterno->titulo }}</b>
                                    </td>
                                    <td style="min-width: 250px;">
                                        @foreach($processos as $processo)
                                            @if($processo->id == $docInterno->processo)
                                                <b>{{ $processo->descricao }}</b>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td style="min-width: 200px;">
                                        @foreach($gestores as $gestor)
                                            @if($gestor->id == $docInterno->elaborador_id)
                                                <b>{{ $gestor->nome }}</b>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td style="min-width: 200px;">
                                        @foreach($gestores as $gestor)
                                            @if($gestor->id == $docInterno->aprovador_id)
                                                <b>{{ $gestor->nome }}</b>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td style="min-width: 150px;">
                                        <b>
                                            <?php
                                                $date=date_create($docInterno->data_emissao);
                                                echo date_format($date,"d/m/Y");
                                            ?>
                                        </b>
                                    </td>
                                    <td style="min-width: 100px;">
                                        <b>{{ $docInterno->versao }}</b>
                                    </td>
                                    <td style="min-width: 150px;">
                                        <b>{{ $docInterno->revisao }}</b>
                                    </td>
                                    <td style="min-width: 150px;">
                                        <b>
                                        <?php
                                                $date=date_create($docInterno->validade);
                                                echo date_format($date,"d/m/Y");
                                            ?>
                                        </b>
                                    </td>
                                    <td>
                                        @if($docInterno->status == 1)
                                            <b>Publicado</b>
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
    </div>
@endsection