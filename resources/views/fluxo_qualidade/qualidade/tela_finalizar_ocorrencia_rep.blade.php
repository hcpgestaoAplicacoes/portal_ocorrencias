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
                            <tr>
                                @foreach($repetidas as $rep)
                                <?php $arrayNumeros = explode(',', $rep->ids_ocorrencias); 
                                      $arrayIds = explode(',', $rep->id_ocorrencias); ?>
                                  @foreach($arrayNumeros as $num)
                                    <td><b>Ocorrência: </b>{{ trim($num) }}</a></td> 
                                  @endforeach
                            </tr>
                            <tr>
                                  @foreach($arrayIds as $ids)
                                    <td><center><b><a href="{{ route('visualizarOcorrenciaRep', $ids) }}">Visualizar</a></b></center></td>
                                  @endforeach
                                <br>
                                @endforeach
                            </tr>
                            <input hidden type="text" id="ids" name="ids" value="<?php echo $repetidas[0]->ids_ocorrencias; ?>" />
                        </table>
                        <p class="text-center text-danger">DESEJA FINALIZAR ESTAS OCORRÊNCIAS?</p>
                        <div class="d-flex">
                            <div class="m-auto">
                                <a href="{{ route('home') }}" class="btn btn-warning"><i class="bi bi-reply"></i> VOLTAR</a>
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#aprovar">FINALIZAR</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="aprovar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Finalizar Ocorrência:</h1><br>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                                <div class="modal-body">
                                    <table>
                                        <tr><b>Justificativa:</b> <textarea name="justificativa" id="justificativa" class="form form-control" required rows=5>{{ old('justificativa') }}</textarea>
                                        <tr><td align="justify"><br><font >* Lembrando que a 1 ocorrência não será reprovada, só as demais.</font></td></tr>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                    <button type="submit" class="btn btn-success">FINALIZAR</button>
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