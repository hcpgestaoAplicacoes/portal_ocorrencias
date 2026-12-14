@extends('layouts.app2')

@section('content')
    <div class="row justify-content-center">
        <div class="col col-md-8">
            <div class="d-flex justify-content-end">
                <a href="{{ url('/') }}" class="btn btn-warning mt-2 mb-4">Voltar <i class="bi bi-reply"></i></a>
            </div>
            @if ($errors->any())
			    <div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
					    	<li>{{ $error }}</li>
						@endforeach
				    </ul>
				</div>
			@endif
            <div class="card border border-rounded">
                <div class="card-header">
                    Ocorrência - Finalizar Sem Devolutiva
                </div>

                <div class="row justify-content-center">
                    <div class="col m-4">
                        <form action="{{ route('storeFinalizaOcorrenciaAtrasada', $ocorrencia[0]->id) }}" method="post">
                            @csrf
                            
                            <div class="row mt-2">
                                <div class="col-4"><b>Número:</b></div>
                                <div class="col">{{ $ocorrencia[0]->numero }}</div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-4"><b>Descrição da Ocorrência:</b></div>
                                <div class="col">
                                    @foreach($descricaoOcorrencia as $desc)
                                        @if($ocorrencia[0]->descricao_id == $desc->id)
                                            {{ $desc->descricao }}
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-4"><b>Classificação da Ocorrência:</b></div>
                                <div class="col">
                                    @foreach($classificacaoOcorrencia as $classificacao)
                                        @if($ocorrencia[0]->classificacao_ocorrencia_id == $classificacao->id)
                                            {{ $classificacao->descricao }}
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-4"><b>Classificação do Dano:</b></div>
                                <div class="col">
                                    @foreach($classificacaoDano as $classificacaoD)
                                        @if($ocorrencia[0]->classificacao_ocorrencia_id == $classificacaoD->id)
                                            {{ $classificacaoD->descricao }}
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            <p class="text-center mt-4"><b>DESEJA FINALIZAR ESTÁ OCORRÊNCIA COMO INCONCLUSIVA?</b></p>
                            <center><button class="btn btn-danger" type="submit">Finalizar</button></center>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection