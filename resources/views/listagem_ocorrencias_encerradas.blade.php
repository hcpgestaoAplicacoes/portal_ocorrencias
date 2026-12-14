@extends('layouts.app2')

@section('content')
    <div class="row justify-content-center">
        <div class="col col-md-10">
            <div class="d-flex justify-content-end">
                <a href="{{ route('home') }}" class="btn btn-warning mt-2 mb-4">Voltar <i class="bi bi-reply"></i></a>
            </div>
            <div class="card border border-rounded">
                <div class="card-header">
                    {{ __('Listagem de Ocorrências Encerradas') }}
                </div>

                <div class="row justify-content-center">
                    <div class="col m-4">
                        <table class="table border border-rounded">
                            <thead>
                                <th>Número</th>
                                <th>Ocorrência</th>
                                <th>Ultima Atualização</th>
                                <th>Gestor</th>
                                <th>Concluída</th>
                            </thead>
                            <tbody>
                                @foreach($ocorrenciasFinalizadas as $ocorrencia)
                                    @if($ocorrencia->concluido == 1)
                                        <tr>
                                            <td><b>{{ $ocorrencia->numero }}</b></td>
                                            @foreach($ocorrencias as $ocorr)
                                                @if($ocorrencia->ocorrencia_id == $ocorr->id)
                                                    <td>{{ $ocorr->descricao }}</td>
                                                @endif
                                            @endforeach
                                            <td>
                                                <?php
                                                    $date=date_create($ocorrencia->updated_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </td>
                                            <td>
                                                @foreach($gestores as $gestor)
                                                    @if($gestor->id == $ocorrencia->gestor)
                                                        {{ $gestor->nome }}
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @if($ocorrencia->status == 1)
                                                    <a href="" class="btn btn-primary disabled">Acompanhamento Mensal <i class="bi bi-clipboard2-check"></i></a>
                                                @elseif($ocorrencia->status == 2)
                                                    <a href="" class="btn btn-secondary disabled">Fatores Contribuintes <i class="bi bi-clipboard2-check"></i></a>
                                                @elseif($ocorrencia->status == 3)
                                                    <a href="" class="btn btn-warning disabled">Reunião Evento Adverso <i class="bi bi-clipboard2-check"></i></a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card border border-rounded mt-4">
                <div class="card-header">
                    {{ __('Listagem de Ocorrências Improcedentes') }}
                </div>

                <div class="row justify-content-center">
                    <div class="col m-4">
                        <table class="table border border-rounded table-danger">
                            <thead>
                                <th>Número</th>
                                <th>Ocorrência</th>
                                <th>Ultima Atualização</th>
                                <th>Gestor</th>
                            </thead>
                            <tbody>
                                @foreach($ocorrenciasImprocedentes as $ocorrencia)
                                    @if($ocorrencia->status == 4)
                                        <tr>
                                            <td><b>{{ $ocorrencia->numero }}</b></td>
                                            @foreach($ocorrencias as $ocorr)
                                                @if($ocorrencia->ocorrencia_id == $ocorr->id)
                                                    <td>{{ $ocorr->descricao }}</td>
                                                @endif
                                            @endforeach
                                            <td>
                                                <?php
                                                    $date=date_create($ocorrencia->updated_at);
                                                    echo date_format($date,"d/m/Y");
                                                ?>
                                            </td>
                                            <td>
                                                @foreach($gestores as $gestor)
                                                    @if($gestor->id == $ocorrencia->gestor)
                                                        {{ $gestor->nome }}
                                                    @endif
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection