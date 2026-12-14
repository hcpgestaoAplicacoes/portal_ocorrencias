<!DOCTYPE HTML>
<html>
	<head>
		<title>Portal de Ocorrências - Configurações</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
	</head>
	<script>
		$(function() {
			var staticBackdrop = document.getElementById('staticBackdrop');
			var myModal = new bootstrap.Modal(staticBackdrop);
			myModal.show();
		});
	</script>
	<body class="is-preload" style="background-color: #FFFCE0;">
    <div id="header">
				<div class="top">
					<div id="logo">
						<p><span class=""><a href="{{ url('/home') }}"><img src="{{ asset('imagens/gestao2.png') }}" alt="logo do HMR" /></a></span></p>
						<h1 id="title" style="font-size: 20px;">Portal de Ocorrências</h1>
						<p>HMR</p>
					</div>
				</div>
			</div>

			<div id="main">
				<section id="portfolio1" class="two" style="padding-bottom: 10px; background-color: #FFFCE0;">
					@if ($errors->any())
						<div class="alert alert-success">
							<ul>
								@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif
					<div class="container">
						<center><h3>Configurações do Sistema</h1></center>
                        <div class="d-flex justify-content-start">
                            <a href="{{ url('/home') }}" class="btn btn-warning"><i class="bi bi-reply"></i> Voltar</a>
                        </div>
						<form action="{{ route('storeConfig', Auth::user()->unidade_id) }}" method="POST">
                            @csrf
                            <table class="table mt-4 border-rounded">
                                <tr>
                                    <td>Período</td>
                                    <td>
                                        <select name="periodo" id="periodo" class="form form-select" disabled>
                                            <option value="30" <?php if(isset($config[0]) == true && $config[0]->periodo == 30){ echo 'selected';} ?>>30 Dias</option>
                                            <option value="60" <?php if(isset($config[0]) == true && $config[0]->periodo == 60){ echo 'selected';} ?>>60 Dias</option>
                                            <option value="90" <?php if(isset($config[0]) == true && $config[0]->periodo == 90){ echo 'selected';} ?>>90 Dias</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Quantidade</td>
                                    <td>
                                        <select name="quantidade" id="quantidade" class="form form-select" disabled>
                                            <?php for($a=1; $a <= 20; $a++){ ?>
                                                <option value="<?php echo $a; ?>" <?php if(isset($config[0]) == true && $config[0]->quantidade == $a){ echo 'selected';} ?>><?php echo $a; ?> Notificações</option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                            <div class="d-flex">
                                <div class="m-auto">
                                    <button class="btn btn-warning" id="alterarConfig" onclick="activeForm();">Alterar</button>
                                    <button type="submit" class="btn btn-success" id="submitForm" disabled>Salvar</button>
                                </div>
                            </div>
                        </form>
                        <script>
                            const btnAlterarConfig = document.getElementById('alterarConfig');
                            const btnSubmitForm = document.getElementById('submitForm');
                            const periodoInput = document.getElementById('periodo');
                            const quantidadeInput = document.getElementById('quantidade');

                            function activeForm(){
                                periodoInput.disabled = false;
                                quantidadeInput.disabled = false;
                                btnAlterarConfig.remove();
                                btnSubmitForm.disabled = false;
                            }
                        </script>
					</div>
				</section>
			</div>
	    
			<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
			<script src="{{ asset('assets/js/jquery.scrolly.min.js') }}"></script>
			<script src="{{ asset('assets/js/jquery.scrollex.min.js') }}"></script>
			<script src="{{ asset('assets/js/browser.min.js') }}"></script>
			<script src="{{ asset('assets/js/breakpoints.min.js') }}"></script>
			<script src="{{ asset('assets/js/util.js') }}"></script>
			<script src="{{ asset('assets/js/main.js') }}"></script>
	</body>
</html>