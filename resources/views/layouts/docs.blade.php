<!DOCTYPE HTML>
<html>
	<head>
		<title>Portal de Ocorrências - Qualidade - HCPGESTÃO</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
		<link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

		<!-- Bootstrap Select CSS -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/css/bootstrap-select.min.css" />

		<!-- jQuery -->
		<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

		<!-- Bootstrap JS -->
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

		<!-- Bootstrap Select JS -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/js/bootstrap-select.min.js"></script>

	</head>
	<body class="is-preload">
			<div id="header">
				<div class="top">
						<div id="logo">
							<p><span class=""><a href="#"><img src="{{ asset('imagens/gestaoOLD.png') }}" alt="logo HCP GESTÃO" style="max-width: 130px;"/></a></span></p>
							<div class="dropdown">
								<h1 id="title" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 20px; cursor: pointer;">Portal de Documentos</h1>
								<ul class="dropdown-menu">
									<li class="dropdown-item"><a class="dropdown-item" href="{{ route('home') }}">Portal de Ocorrências</a></li>
									<li class="dropdown-item active"><a class="dropdown-item active">Portal de Documentos</a></li>
								</ul>
							</div>
							<p>{{ $unidade[0]->sigla }}</p>
						</div>
						
						<nav id="nav">
							<ul>
								@if(Auth::user()->funcao_id == 1)
									<li><a href="{{ route('home_cadastros') }}" id="about-link"><span class="icon solid fa-book-open">Cadastros</span></a></li>
								@endif
								<li><a href="{{ route('documentosPublicados') }}" id="about-link"><span class="icon solid fa-book-open">Documentos Publicados</span></a></li>
						        <li>
									<a href="{{ route('logout') }}" onclick="event.preventDefault(); 
													localStorage.clear();
                                                     document.getElementById('logout-form2').submit();">
                                        {{ __('Sair') }}
                                    </a>
                                    <form id="logout-form2" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
								</li>
							</ul>
						</nav>
				</div>
			</div>

			<header id="main" style="margin-bottom: 10px;">
				<div class="bg-info">
					<container class="container" style="padding-left: 0px;">
						<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
							<button type="button" class="btn btn-info" onclick="homeRedi()" style="border-right: none;" href="{{ route('homeDocs') }}">Início</button>
								<script>
									function homeRedi(){
										window.location.href = 'http://10.0.0.12:8080/portal_qualidade/public/documentos/';
									}
								</script>
							@if(isset($documentoInterno))
								@if(Auth::user()->id == 2)
									<div class="btn-group" role="group">
										<button id="btnGroupDrop1" type="button" style="border-left: none;" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
											Consulta
										</button>
										<ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
											<li><a class="dropdown-item" href="{{ route('consultaDocInternos') }}">Documentos Internos</a></li>
											<li><a class="dropdown-item" href="{{ route('consultaDocExterno') }}">Documentos Externos</a></li>
											<li><a class="dropdown-item" href="#">Registros</a></li>
										</ul>
									</div>
								@endif
							@endif
							@if(Auth::user()->funcao_id == 3 || Auth::user()->funcao_id == 1)
								<div class="btn-group" role="group">
									<button id="btnGroupDrop2" type="button" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
									<i class="bi bi-plus"></i> Novo
									</button>
									<ul class="dropdown-menu" aria-labelledby="btnGroupDrop2">
									<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#novoDocumentoInterno">Documento Interno</a></li>
									@if(Auth::user()->id == 1)
										<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#novoRegistro">Registro</a></li>
									@endif
									</ul>
								</div>
								<button type="button" class="btn btn-info" onclick="rediImpreSol();" style="border-right: none;">Solicitações Impressão <i class="bi bi-bell-fill"></i><?php if($solicitacaoImpressao != 0){ ?><i class="bi bi-<?php echo $solicitacaoImpressao; ?>-circle-fill" style="color: #1FA5D4;"></i><?php } ?></button>

								<script>
									function rediImpreSol(){
										window.location.href = 'http://10.0.0.12:8080/portal_qualidade/public/documentos/solicitacoesImpressao/';
									}
								</script>
							@endif
						</div>
					</container>
				</div>
			</header>

			<!-- Modal Novo Documento Interno -->
			<div class="modal fade" id="novoDocumentoInterno" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-scrollable" style="max-width: 1200px;">
					<div class="modal-content">
						<div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
							<h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Solicitar Documento Interno</b></h1>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<form action="{{ route('solicitacaoDocumentoInterno') }}" method="post">
							@csrf
							<div class="modal-body">
								<div class="d-flex justify-content-between" style="max-height: 500px;">
									<div class="contentModal" style="width: 85%;">
										<table style="margin-bottom: 20px;">
											<tr style="background-color: #f4f4f4;">
												<td style="max-width: 300px;">
													<label for="">
														Categoria de Documento<span style="color: red;">* </span><a href="{{ route('categoriasDocumentoInterno') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus"></i> Novo</a>
														<select id="categoria_documento_id" name="categoria_documento_id" class="selectpicker" data-style="btn-info" data-live-search="true" required onchange="codigoDocs();">
															<option value="">Selecione</option>
															@foreach($categorias as $categoria)
																<option value="{{ $categoria->id }}">{{ $categoria->sigla }} - {{ $categoria->descricao }}</option>
															@endforeach
														</select>
													</label>
												</td>
												<script>
													function codigoDocs(){
														const categoria = document.getElementById('categoria_documento_id');
														const codigo = document.getElementById('codigo');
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
														<input type="text" name="codigo" id="codigo" class="form form-control" required>
													</label>
												</td>
												<td>
													<label for="">
														Título<span style="color: red;">*</span>
														<input type="text" name="titulo_documento" id="titulo_documento" class="form form-control" required>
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
																	<select name="processo_id" id="processo_id" class="selectpicker" data-style="btn-info" data-live-search="true" required>
																		<option value="">Selecione</option>
																		@foreach($processos as $processo)
																			<option value="{{ $processo->id }}">{{ $processo->descricao }}</option>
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
															<select id="elaborador_id" name="elaborador_id" class="selectpicker" data-style="btn-info" data-live-search="true" required>
																<option value="">Selecione</option>
																@foreach($gestores as $gestor)
																	<option value="{{ $gestor->id }}">{{ $gestor->nome }}</option>
																@endforeach
															</select>
														</div>
													</td>
													<td>
														<div class="d-flex">Prazo <span style="color: red;">*</span> <input type="number" name="prazo" id="prazo" class="form form-control me-1" style="width: 70px;" value="7" required> dia(s) <i class="bi bi-calendar-fill ms-1"></i></div>
													</td>
												</tr>
												<tr style="background-color: white;">
													<td colspan="2">
														<div class="d-flex">
															Gestor Imediato<span style="color: red;">*</span>
															<select id="gestor_imediato" name="gestor_imediato" class="selectpicker" data-style="btn-info" data-live-search="true" style="width: 500px;" required>
																<option value="">Selecione</option>
																@foreach($gestores as $gestor)
																	<option value="{{ $gestor->id }}">{{ $gestor->nome }}</option>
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
											<li class="mt-2"><i class="bi bi-1-circle-fill h4" style="color: #1FA5D4;"></i> <b>Cadastro Inicial</b></li>
											<li class="mt-2"><i class="bi bi-2-circle-fill h4"></i> <b>Elaboração</b></li>
											<li class="mt-2"><i class="bi bi-3-circle-fill h4"></i> <b>Aprovação</b></li>
											<li class="mt-2"><i class="bi bi-4-circle-fill h4"></i> <b>Homologação</b></li>
										</ul>
									</div>
								</div>
							</div>
							<div class="modal-footer justify-content-start">
								<button type="submit" class="btn btn-primary">Solicitar</button>
								<button type="button" class="btn btn-danger" disabled>Excluir</button>
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
							</div>
							
						</form>
					</div>
				</div>
			</div>

			<!-- Modal Cadastro de Registro -->
			<div class="modal fade" id="novoRegistro" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-scrollable" style="max-width: 1100px;">
					<div class="modal-content">
						<div class="modal-header" style="background: linear-gradient(to right, #008cbc 0%,#09998e 100%);">
							<h1 class="modal-title fs-5" id="staticBackdropLabel"><b style="color: white; font-weight: bolder;">Cadastro de Registro</b></h1>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<form action="" method="post">
							@csrf
							<div class="modal-body">
								<div class="d-flex justify-content-between" style="max-height: 500px;">
									<div class="contentModal" style="width: 85%;">
											<table style="margin-bottom: 20px;">
												<tr style="background-color: #f4f4f4;">
													Categoria de Registro <span style="color: red;">*</span> <a href="" class="btn btn-outline-secondary"><i class="bi bi-plus"></i> Novo</a>
													<select name="categoriaReg" id="categoriaReg" class="selectpicker" data-style="btn-info" data-live-search="true" style="width: 500px;">
														<option value="">Selecione</option>
													</select>
												</tr>
											</table>
										</fieldset>
									</div>
								</div>
							</div>
							<div class="modal-footer justify-content-start">
								<button type="button" class="btn btn-primary">Gravar</button>
								<button type="button" class="btn btn-danger" disabled>Excluir</button>
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			<main id="main" style="margin-right: 30px;">
				@if ($errors->any())
					<div class="alert alert-success">
						<ul>
							@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
				@yield('content')
			</main>

			</div>
			
	</body>
</html>