<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Portal da Qualidade</title>
</head>
<body>
	<div class="container" style="width:90%; background-color: rgb(233, 230, 230); padding-bottom: 30px;"> <br> <br>
		<table style="margin: 30px;" align="center" border="0" width="1000">
			<thead>
				<h1 style="text-align: center;">HCP GESTÃO</h1>
			</thead>
			<tr>
				<td align="justify" colspan="2">
					<h5 class="card-title">Olá <b><?php echo $gestor[0]->nome; ?></b></h5>
					<h5 class="card-title">A Elaboração do Documento foi Iniciada:</b></h5>
				</td>
			</tr>
		</table>
		<div style="border: 1px solid gray; background-color: white; padding: 20px;margin: 30px;">
			<div style="margin-right: 30px;">
				<p><b>Documento:</b> <?php echo $tituloDoc; ?></p>
				<p><b>Fase:</b> Elaboração</p>
			</div>
		</div>
	</div>			
</body>
</html>