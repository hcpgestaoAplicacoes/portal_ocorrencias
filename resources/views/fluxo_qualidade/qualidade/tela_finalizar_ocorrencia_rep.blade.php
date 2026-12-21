@extends('layouts.app2')
@section('content')
    <div class="row justify-content-center m-0">
        <div class="col col-md-8">
           @if ($errors->any())
                <div class="alert alert-success">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card border border-rounded mt-4">
                <div class="card-header">    
                    {{ __('Ocorrências') }}
                </div>
                <form action="{{ route('finalizar_ocorrencia_rep') }}" method="POST">
                @csrf
                <div class="row justify-content-center">
                    <div class="col m-4 mt-2">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ocorrência</th>
                                    <th><center>Situação no agrupamento</center></th>
                                    <th><center>Detalhes</center></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($grupo as $indice => $ocorrenciaGrupo)
                                <tr>
                                    <td><b>{{ $ocorrenciaGrupo->numero }}</b></td>
                                    <td><center>
                                        @if($indice === 0)
                                            <span class="badge bg-success">Permanece aberta</span>
                                        @else
                                            <span class="badge bg-secondary">Será encerrada como duplicada</span>
                                        @endif
                                    </center></td>
                                    <td><center><b><a href="{{ route('visualizarOcorrenciaRep', $ocorrenciaGrupo->id) }}">Visualizar</a></b></center></td>
                                </tr>
                                @endforeach
                            </tbody>
                            {{-- Ids do grupo selecionado na tela inicial. --}}
                            <input hidden type="text" id="ids" name="ids" value="{{ $grupo->pluck('id')->implode(',') }}" />
                        </table>
                        <p class="text-center text-danger">DESEJA AGRUPAR ESTAS OCORRÊNCIAS NA {{ $grupo->first()->numero }}?</p>
                        <div class="d-flex">
                            <div class="m-auto">
                                <a href="{{ route('home') }}" class="btn btn-warning"><i class="bi bi-reply"></i> VOLTAR</a>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#aprovar">AGRUPAR</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="aprovar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Agrupar ocorrências semelhantes:</h1><br>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                                <div class="modal-body">
                                    <table>
                                        <tr><b>Justificativa:</b> <textarea name="justificativa" id="justificativa" class="form form-control" required rows=5>{{ old('justificativa') }}</textarea>
                                        <tr><td align="justify"><br><font >* A primeira ocorrência do grupo continua aberta e segue para o gestor; as demais são encerradas como duplicadas.</font></td></tr>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                    <button type="submit" class="btn btn-success">AGRUPAR</button>
                                </div>
                            
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection