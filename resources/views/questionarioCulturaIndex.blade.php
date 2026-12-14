@extends('layouts.app4') 
@section('content')
<style>
/* Estilo para o Container do Questionário */
.survey-container {
    max-width: 850px;
    margin: 40px auto;
}

/* Header com degradê suave */
.survey-header {
    background: linear-gradient(135deg, #0056b3, #00a8cc);
    color: white;
    border-radius: 15px 15px 0 0;
    padding: 30px;
}

/* Cards de conteúdo */
.survey-card {
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border-radius: 15px;
    margin-bottom: 25px;
}

/* Destaque para conceitos */
.concept-box {
    border-left: 5px solid #00a8cc;
    background-color: #f8f9fa;
    padding: 15px;
    margin-bottom: 15px;
}

/* Estilização da barra de progresso */
.progress {
    height: 10px;
    border-radius: 5px;
}

/* Ajustes nos rótulos de escala (Likert) */
.likert-label {
    font-size: 0.9rem;
    color: #6c757d;
}

.li {
	font-size: 0.9rem;
}
</style>	
<div class="container-fluid">
	<div class="row">
		<div class="col-md-9 text-center">
			<li class="nav-item" align="right">
				<img src="{{ asset('storage/pesquisaCultura/logoQualidade.png') }}" alt="logo HCP GESTÃO" width="250px" />
			</li>
		</div>
	</div>	
	<div class="container survey-container">
	<br><br>	
    <header class="survey-header text-center mb-4">
        <h1 class="h3 fw-bold">Instruções para o Questionário de Cultura de Segurança do Paciente</h1>
    </header>
	<br>
	<section class="card survey-card p-4">
		<h5 class="fw-bold mb-3 text-primary">Bem-vindo(a)!</h5>
		<h6 class="fw-bold text-dark">Sua participação é essencial para fortalecer a segurança em nossa instituição. Este questionário busca entender sua percepção sobre as práticas de cuidado, a comunicação interna e como aprendemos com as falhas.</h6>
	</section>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card survey-card h-100 text-center p-3">
                <i class="bi bi-clock-history h2 text-primary"></i>
                <h6 class="fw-bold">Tempo Estimado</h6>
                <p class="small text-muted" style="font-size: 0.8rem">10 a 15 minutos</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card survey-card h-100 text-center p-3">
                <i class="bi bi-shield-lock h2 text-success"></i>
                <h6 class="fw-bold">Confidencialidade</h6>
                <p class="small text-muted" style="font-size: 0.8rem">Suas respostas são estritamente confidenciais e anônimas. Os resultados serão analisados de forma agregada para melhoria dos processos institucionais.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card survey-card h-100 text-center p-3">
                <i class="bi bi-chat-heart h2 text-info"></i>
                <h6 class="fw-bold">Sinceridade</h6>
                <p class="small text-muted" style="font-size: 0.8rem">Não existem respostas certas ou erradas. O objetivo é captar a realidade do dia a dia.</p>
            </div>
        </div>
    </div>

    <section class="card survey-card p-4">
        <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-book me-2"></i>Conceitos Importantes:</h5>
        
        <div class="concept-box">
			<h6 class="fw-bold text-dark">Para responder às questões, considere as seguintes definições:</h6><br>
            <h6 class="fw-bold text-dark">Segurança do Paciente:</h6>
            <p class="small mb-0 text-muted"style="font-size: 0.8rem">Conjunto de medidas para evitar, prevenir e reduzir a ocorrência de danos ou eventos adversos resultantes da assistência à saúde.</p>
        </div>
		<br>
		<div class="concept-box">
			<h6 class="fw-bold text-dark">Incidente de Segurança do Paciente:</h6>
            <p class="small mb-0 text-muted"style="font-size: 0.8rem">Qualquer evento, erro ou falha associada ao cuidado, <b>independentemente de ter causado dano ou não</b>. Isso inclui:</p>
        </div>
		<br>
        <div class="concept-box border-info">
            <h6 class="fw-bold text-dark">Tipos de Incidentes:</h6>
            <ul class="small text-muted mb-0">
                <li style="font-size: 0.8rem"><strong>Near miss:</strong> Quase erro que foi barrado antes de atingir o paciente.</li>
                <li style="font-size: 0.8rem"><strong>Incidente sem dano:</strong> Incidentes sem dano.</li>
                <li style="font-size: 0.8rem"><strong>Evento adverso:</strong> Incidentes que resultaram em dano.</li>
            </ul>
        </div>
		<br>
		<h5 class="fw-bold mb-3 text-primary"><i class="bi bi-book me-2"></i>Como responder:</h5>
        
        <div class="concept-box">
			<p class="small mb-0 text-muted" style="font-size: 0.8rem"><b>Escala de Opinião:</b> Leia cada afirmação e marque a opção que mais se aproxima da sua realidade.</p>
        </div>
		<br>
		<h5 class="fw-bold mb-3 text-primary"><i class="bi bi-book me-2"></i>Guia de Respostas:</h5>
		<div class="concept-box">
			<p class="small mb-0 text-muted" style="font-size: 0.8rem">Leia atentamente cada afirmação e selecione a opção que melhor reflete a rotina do hospital sob o seu ponto de vista:</p>
        </div>
		<br>
        <div class="concept-box border-info">
            <ul class="small text-muted mb-0">
                <li style="font-size: 0.8rem"><strong>Neutralidade:</strong> Utilize a opção <strong>"Nem concordo, Nem discordo"</strong> quando você conhece o processo, mas sua percepção é intermediária (nem positiva, nem negativa), ou quando a situação descrita ocorre de forma inconsistente no dia a dia.</li>
                <li style="font-size: 0.8rem"><strong>Falta de Conhecimento ou Não Pertencimento:</strong> Utilize a opção " Nem concordo, Nem discordo " caso você:</li>
                <li style="font-size: 0.8rem">Não tenha conhecimento sobre o processo mencionado;</li>
				<li style="font-size: 0.8rem">Nunca tenha recebido treinamento ou orientações sobre o assunto;</li>
				<li style="font-size: 0.8rem">Atue em uma área onde aquela rotina específica não existe (ex: uma pergunta sobre centro cirúrgico aplicada a um setor administrativo).</li>
            </ul>
        </div>
    </section>

    <div class="alert alert-light border-start border-warning border-4 shadow-sm" role="alert">
        <div class="d-flex">
            <i class="bi bi-lightbulb-fill text-warning me-3 h4"></i>
            <div>
                <p class="mb-0 small text-dark" style="font-size: 0.8rem"><strong>Lembrete:</strong><br><br> Responda pensando especificamente na unidade ou setor onde você passa a maior parte do seu tempo de trabalho. Ao final, certifique-se de que todas as questões foram respondidas antes de enviar.
				<br><br>Sua contribuição ajuda a salvar vidas e a construir um ambiente de trabalho mais seguro para todos.</p>
            </div>
        </div>
    </div>

	<div class="alert alert-light border-start border-success border-4 shadow-sm" role="alert">
		<center>
		<a class="btn btn-success btn-voltar" href="{{ route('questionarioCultura1') }}">Começar</a>
		</center>
	</div>

	</div>
	</div> 
  </div>
 </div>
</div>
@endsection