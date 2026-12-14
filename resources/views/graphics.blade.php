<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Ocorrências</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{asset('assets/img/favico.png')}}" />
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script type="text/javascript">
      function alterarPesq(valor){
		  var x = document.getElementById('pesq2'); 
		  var y = x.options[x.selectedIndex].text;
		  if(y == "Data"){ 
			  document.getElementById('data').hidden = false;
              document.getElementById('pesq').hidden = true;
    	} else {
			  document.getElementById('data').hidden = true;
              document.getElementById('pesq').hidden = false;
		  }
		}
	
    </script>
    <script>
		window.onload = function() {
		var imprimir = document.querySelector("#imprimir");
		    imprimir.onclick = function() {
		    	
		    	imprimir.style.display = 'none';
		    	window.print();
                var time = window.setTimeout(function() {
		    		imprimir.style.display = 'block';
		    	}, 1000);
		    }
		}
	</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
</head>  
<body>
<br>
<div class="relatorio-container" style="max-width: 1000px; margin: auto; font-family: sans-serif;">

<header style="text-align: center; border-bottom: 3px solid #333; padding-bottom: 20px;">
    <h3>Ocorrências por Setor Notificante</h3>
    <form action="{{ route('pesq_graphics') }}" method="post">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <table class="table" id="table_pesq">
            <tr>
                <td>
                    <select id="mes" name="mes" class="form-control form-control-sm">
                        <option value="">Selecione...</option>
                        <option value="1">{{ 'Janeiro' }}</option> 
                        <option value="2">{{ 'Fevereiro' }}</option>
                        <option value="3">{{ 'Março' }}</option>
                        <option value="4">{{ 'Abril' }}</option>
                        <option value="5">{{ 'Maio' }}</option>
                        <option value="6">{{ 'Junho' }}</option>
                        <option value="7">{{ 'Julho' }}</option>
                        <option value="8">{{ 'Agosto' }}</option>
                        <option value="9">{{ 'Setembro' }}</option>
                        <option value="10">{{ 'Outubro' }}</option>
                        <option value="11">{{ 'Novembro' }}</option>
                        <option value="12">{{ 'Dezembro' }}</option>
                    </select>
                </td>
                <td>
                    <select id="ano" name="ano" class="form-control form-control-sm">
                        <option value="">Selecione...</option>
                            <?php 
                                for($a = 2025; $a <= 2026; $a++) { ?>   
                                    <option value="{{ $a }}">{{ $a }}</option> 
                                <?php }
                            ?>
                    </select>
                </td>
               </tr>
            <tr><td colspan="2"><input type="submit" id="btn" name="btn" class="btn btn-success btn-sm" value="Pesquisar" /></td></tr>
        </form>
    </table>
</header>
<br><br>


<div class="card" style="padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <h4>{{ $mes }}/{{ $ano }}</h4>
    <div style="width: 100%; height: 1100px;">
        <canvas id="chartSetorNotificante"></canvas>
    </div>
</div>

<script>

	// Gráfico de Status (Excelente, Ruim, etc)
    Chart.register(ChartDataLabels);
    const ctxSetor = document.getElementById('chartSetorNotificante').getContext('2d');
	const valores = {!! json_encode($chartSetorNotificante->pluck('total')) !!};
	const valoresOrdenados = [...valores].sort((a, b) => b - a);
	const limiteTop5 = valoresOrdenados[4] || 0; // O 5º maior valor (ou 0 se houver menos de 5)

	new Chart(ctxSetor, {
		type: 'bar', // Tipo de barras
		data: {
			labels: {!! json_encode($chartSetorNotificante->pluck('descricao')) !!},
			plugins: [ChartDataLabels],
			datasets: [{
				label: 'Total de Ocorrências',
				data: {!! json_encode($chartSetorNotificante->pluck('total')) !!},
				// Array de cores para deixar o padrão visual profissional
				backgroundColor: function(context) {
					const valor = context.dataset.data[context.dataIndex];
					return valor >= limiteTop5 && valor > 0
						? 'rgb(103, 252, 118)'  // Vermelho para o Top 5
						: 'rgba(39, 149, 212, 0.7)'; // Cinza para o restante
				},
				borderColor: '#fff',
				borderWidth: 2
			}]
		},
		options: {
			indexAxis: 'y', // Força o padrão vertical (colunas)
			responsive: true,
			maintainAspectRatio: false,
			plugins: {
				legend: {
					display: true // Esconde a legenda para não poluir
				},
				tooltip: {
					backgroundColor: 'rgba(0,0,0,0.8)',
					padding: 10
				},
			},
			scales: {
				y: {
					beginAtZero: true,
					grace: '10%',
					grid: {
						drawBorder: true,
						color: 'rgba(234, 236, 244, 1)',
						zeroLineColor: 'rgba(234, 236, 244, 1)'
					},
					ticks: {
						font: { size: 12, weight: 'bold' },
						stepSize: 1 // Valores inteiros apenas
					}
				},
				x: {
					grid: {
						display: true // Remove as linhas verticais de fundo
					},
					ticks: {
						font: { weight: 'bold' }
					}
				}
			}
		}
	});
</script>
<br><br><br>
<center>
  <table class="table table-bordered" style="width: 150px;" cellspacing="0">
   <tr>
    <td align="center"> 
 	  <a id="imprimir" name="imprimir" type="button" class="btn btn-info btn-sm" style="color: #FFFFFF;"> Imprimir <i class="fas fa-box"></i> </a>  
	</td>
	<td>&nbsp;</td>
    <td align="center"> 
 	  <a id="voltar" name="voltar" type="button" class="btn btn-warning btn-sm" style="color: #FFFFFF;" href="{{ ('index_graphics') }}"> Voltar <i class="fas fa-box"></i> </a>  
	</td> 
   </tr>
 </table>
</center>
</div>
</body>