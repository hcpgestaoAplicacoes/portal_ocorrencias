@extends('layouts.app2')

@section('content')
    <div class="row justify-content-center">
        <div class="col col-md-8">
            <div class="d-flex justify-content-end">
                <a href="{{ route('listagemOcorrenciasQualidadeValidar') }}" class="btn btn-warning mt-2 mb-4">Voltar <i class="bi bi-reply"></i></a>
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
                    PAINEL DE REUNIÃO
                </div>

                <div class="row justify-content-center">
                    <div class="col m-4">
                    <form action="{{ route('storePainelReuniao', $ocorrencia[0]->id) }}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td>Descrição Evento:</td>
                                    <td><input type="text" name="descricao_evento" id="descricao_evento" class="form form-control form-control-sm"></td>
                                </tr>

                                <tr>
                                    <td>Fatores Contribuintes:</td>
                                    <td>
                                        <input type="text" name="fatores_contribuintes" id="fatores_contribuintes" class="form form-control">
                                    </td>
                                </tr>

                                <tr>
                                    <td>Ata/Descrição:</td>
                                    <td><input type="text" class="form form-control" name="ata_descricao" id="ata_descricao"></td>
                                </tr>

                                <tr>
                                    <td>Upload:</td>
                                    <td>
                                        <input type="file" name="upload" id="upload" class="form form-control pt-1 pb-3">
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