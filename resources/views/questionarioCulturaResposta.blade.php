@extends('layouts.app4') 
@section('content')
<div class="container-fluid">
	<div class="row" style="margin-bottom: 25px; margin-top: 25px;">
		<div class="col-md-12 text-center">
			<h5  style="font-size: 18px;"><b>Questionário de Cultura de Segurança:</b></h5>
		</div>
	</div>	
	@if ($errors->any())
		<div class="alert alert-success">
		  <ul>
		    @foreach ($errors->all() as $error)
		      <li>{{ $error }}</li>
			@endforeach
		  </ul>
		</div>
	@endif
	<div class="row" style="margin-top: 25px;">
		<div class="col-md-12">
			<center>
				Agradecemos por sua contribuição com a resposta do Questionário de Cultura de segurança
				do Hospital da Mulher do Recife.
				<br><br><br><br>
				<li class="nav-item">
					<img src="{{ asset('storage/pesquisaCultura/logoQualidade.png') }}" alt="logo HCP GESTÃO" width="250px" />
				</li>
			</center>
		</div>
	</div> 
  </div>
 </div>
</div>
@endsection