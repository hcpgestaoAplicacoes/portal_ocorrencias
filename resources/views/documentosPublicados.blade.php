@extends('layouts.docs')

@section('content')
    <div class="row justify-content-center m-0">
        <div class="row ms-4">
            <div class="card pt-0" style="max-width: 280px; display: block; padding-left: 10px;">
                <b>Documentos Disponíveis: <?php echo sizeof($documentoInterno); ?></b>
            </div>
        </div>
        <div class="row">
            @foreach($documentoInterno as $docInterno)
                <div class="col" style="max-width: 320px;">
                    <div class="card">
                        <img src="{{ asset('img/doc.png') }}" alt="{{ $docInterno->titulo }}" class="card-img-top" style="max-width: 200px; margin:auto;">
                        <div class="card-body">
                            <div class="card-title text-center">
                                <h5><b>{{ $docInterno->titulo }}</b></h5>
                                <div class="d-flex justify-content-between ps-4 pe-4">
                                    <a href="{{ route('visualizarDocumento', $docInterno->id) }}" title="Visualizar Documento" target="_blank">
                                        <i class="bi bi-box-arrow-up-right h3"></i>
                                    </a>
                                    <a href="" title="Informações" data-bs-toggle="modal" data-bs-target="#infoDoc<?php echo $docInterno->id; ?>"><i class="bi bi-info-square h3"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    @foreach($documentoInterno as $docInterno)
        <div class="modal fade" id="infoDoc<?php echo $docInterno->id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">{{ $docInterno->titulo }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h3 class="text-center">INFORMAÇÕES</h3>
                    <div class="row">
                        <div class="col-3"><b>Código</b></div>
                        <div class="col">{{ $docInterno->codigo }}</div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Processo</b></div>
                        <div class="col">
                            @foreach($processos as $processo)
                                @if($processo->id == $docInterno->processo)
                                    <b>{{ $processo->descricao }}</b>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Gestor</b></div>
                        <div class="col">
                            @foreach($gestores as $gestor)
                                @if($gestor->id == $docInterno->elaborador_id)
                                    <b>{{ $gestor->nome }}</b>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Aprovador</b></div>
                        <div class="col">
                            @foreach($gestores as $gestor)
                                @if($gestor->id == $docInterno->aprovador_id)
                                    <b>{{ $gestor->nome }}</b>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Data de Emissão</b></div>
                        <div class="col">
                            <?php
                                $date=date_create($docInterno->data_emissao);
                                echo date_format($date,"d/m/Y");
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Versão</b></div>
                        <div class="col">
                            {{ $docInterno->versao }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Revisão</b></div>
                        <div class="col">
                            {{ $docInterno->revisao }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Validade</b></div>
                        <div class="col">
                            <?php
                                $date=date_create($docInterno->validade);
                                echo date_format($date,"d/m/Y");
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Status</b></div>
                        <div class="col">
                            @if($docInterno->status == 1)
                                <b>Publicado</b>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection