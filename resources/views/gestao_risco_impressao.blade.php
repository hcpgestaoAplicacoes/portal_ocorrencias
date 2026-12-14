<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestão de risco · {{ str_pad($mes, 2, '0', STR_PAD_LEFT) }}/{{ $ano }}</title>
    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
    <link rel="stylesheet" href="{{ asset('css/gestao-risco-impressao.css') }}?v={{ filemtime(public_path('css/gestao-risco-impressao.css')) }}">
</head>
<body>
@php
    $meses = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    $periodo = $meses[$mes] . '/' . substr((string) $ano, -2);
    $voltar = array_filter(['grafico' => 'gestao_risco', 'mes' => $mes, 'ano' => $ano, 'origem_id' => request('origem_id')], fn ($valor) => $valor !== null && $valor !== '');
@endphp

<header class="risk-toolbar">
    <div class="risk-toolbar-title">
        <span class="risk-eyebrow">Gestão de risco <span aria-hidden="true">/</span> Relatório mensal</span>
        <strong>{{ $meses[$mes] }} de {{ $ano }}</strong>
        <span>{{ count($setores) }} {{ count($setores) === 1 ? 'setor' : 'setores' }} · uma folha A4 por setor</span>
    </div>
    <div class="risk-toolbar-actions">
        <span id="riskSaveStatus" class="risk-save-status" role="status" aria-live="polite">{{ session('status') ? 'Alterações salvas' : 'Pronto para editar' }}</span>
        <a class="risk-toolbar-back" href="{{ route('index_graphics', $voltar) }}">Voltar aos gráficos</a>
        <button type="submit" form="riskAnalysisForm" class="risk-toolbar-save">Salvar alterações</button>
        <button type="button" id="riskPrintButton" class="risk-toolbar-print">Imprimir relatório</button>
    </div>
</header>

@if (session('status'))
    <p class="risk-notice" role="status">{{ session('status') }}</p>
@endif
@if ($errors->any())
    <div class="risk-errors" role="alert">
        @foreach ($errors->all() as $erro)<p>{{ $erro }}</p>@endforeach
    </div>
@endif

<div class="risk-workspace">
<aside class="risk-navigation" aria-label="Navegação do relatório">
    <div class="risk-navigation-heading">
        <span class="risk-eyebrow">Páginas do relatório</span>
        <strong>Setores</strong>
        <p>Selecione um setor para revisar sua análise.</p>
    </div>
    <nav class="risk-sector-list" aria-label="Ir para o setor">
        @foreach ($setores as $indice => $setor)
            <a href="#setor-{{ $setor['chave'] }}" data-sector-link="{{ $setor['chave'] }}" @if ($loop->first) aria-current="location" @endif>
                <span class="risk-sector-number">{{ str_pad($indice + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="risk-sector-name">{{ $setor['titulo'] }}</span>
                <strong>{{ $setor['disponivel'] ? $setor['total'] : '—' }}</strong>
            </a>
        @endforeach
    </nav>
    <p class="risk-navigation-help">Edite o texto verde em cada folha. A prévia impressa usa o texto exibido na tela.</p>
</aside>

<main class="risk-pages">
<p class="risk-mobile-hint">Deslize a folha para os lados para visualizar todo o relatório.</p>
<form id="riskAnalysisForm" method="post" action="{{ route('index_graphics.gestao_risco.salvar') }}">
    @csrf
    <input type="hidden" name="mes" value="{{ $mes }}">
    <input type="hidden" name="ano" value="{{ $ano }}">
    @if (request('origem_id'))<input type="hidden" name="origem_id" value="{{ request('origem_id') }}">@endif

    @foreach ($setores as $setor)
        @php
            $indicadoresVisiveis = array_slice($setor['indicadores'], 0, 9);
            $indicadoresRestantes = array_slice($setor['indicadores'], 9);
            $totalRestante = array_sum(array_column($indicadoresRestantes, 'total'));
            $maiorClassificacao = max(array_merge([1], array_column($setor['classificacoes'], 'total')));
            $textoAnalise = old('analises.' . $setor['chave'], $setor['analise']);
        @endphp
        <div class="risk-page" id="setor-{{ $setor['chave'] }}">
        <div class="risk-page-heading">
            <span>Folha {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} de {{ str_pad(count($setores), 2, '0', STR_PAD_LEFT) }}</span>
            <strong>{{ $setor['titulo'] }}</strong>
            <a href="#riskAnalysisForm" aria-label="Voltar ao início do relatório">↑ Início</a>
        </div>
        <article class="risk-sheet" aria-label="Panorama de {{ $setor['titulo'] }}">
            <header class="risk-sheet-header">
                <h1>Gerenciamento de Risco</h1>
                <h2>PANORAMA {{ mb_strtoupper($setor['titulo'], 'UTF-8') }} - GESTÃO DE RISCO</h2>
                <p>Notificação por Classificação MENSAL</p>
            </header>

            <div class="risk-overview">
                <div class="risk-side-logo"><img src="{{ asset('imagens/gestao2.png') }}" alt="HCP - Hospital de Câncer de Pernambuco"></div>
                <section class="risk-classification" aria-label="Notificações por classificação">
                    <div class="risk-axis"><span>0</span><span>{{ $maiorClassificacao }}</span></div>
                    @if ($setor['disponivel'])
                        @foreach ($setor['classificacoes'] as $classe)
                            <div class="risk-class-row">
                                <span class="risk-class-label">{{ mb_strtoupper($classe['nome'], 'UTF-8') }}</span>
                                <div class="risk-class-track"><span style="width: {{ $classe['total'] ? max(2, round($classe['total'] / $maiorClassificacao * 100)) : 0 }}%"></span></div>
                                <strong>{{ $classe['total'] }}</strong>
                            </div>
                        @endforeach
                    @else
                        <p class="risk-unconfigured">{{ $setor['origem_id'] === null ? 'ID do setor notificado pendente em config/gestao_risco.php.' : 'Setor indisponível para a unidade atual.' }}</p>
                    @endif
                </section>
            </div>

            <div class="risk-results">
                <section class="risk-indicators" aria-label="Resultados de indicadores">
                    <h3>Resultados de Indicadores</h3>
                    @forelse ($indicadoresVisiveis as $indicador)
                        <div class="risk-indicator"><span>{{ $indicador['nome'] }}</span><strong>{{ $indicador['total'] }}</strong></div>
                    @empty
                        <p class="risk-no-data">{{ $setor['disponivel'] ? 'Sem notificações no mês.' : 'Dados indisponíveis para este setor.' }}</p>
                    @endforelse
                    @if ($indicadoresRestantes)
                        <div class="risk-indicator"><span>Demais indicadores ({{ count($indicadoresRestantes) }})</span><strong>{{ $totalRestante }}</strong></div>
                    @endif
                </section>
                <div class="risk-total-circle">
                    <strong>{{ $setor['disponivel'] ? $setor['total'] : '—' }}</strong>
                    <span>Notificações no Mês<br>{{ $periodo }}</span>
                </div>
            </div>

            <section class="risk-analysis" aria-label="Análise e desafios">
                <h3>Análise e desafios:</h3>
                <div class="risk-analysis-box">
                    <div class="risk-edit-heading">
                        <label class="risk-edit-label" for="analise-{{ $setor['chave'] }}">Análise do setor</label>
                        <span class="risk-character-count" aria-hidden="true">{{ mb_strlen($textoAnalise) }}/600</span>
                    </div>
                    <textarea id="analise-{{ $setor['chave'] }}" name="analises[{{ $setor['chave'] }}]" maxlength="600" placeholder="Registre aqui a análise e os desafios deste setor.">{{ $textoAnalise }}</textarea>
                    <div class="risk-analysis-print">{{ $textoAnalise }}</div>
                </div>
            </section>

            <footer class="risk-sheet-footer"><img src="{{ asset('imagens/gestao2.png') }}" alt="HCP - Hospital de Câncer de Pernambuco"></footer>
        </article>
        </div>
    @endforeach
</form>
</main>
</div>

<script>
    document.getElementById('riskPrintButton').addEventListener('click', () => window.print());
    const saveStatus = document.getElementById('riskSaveStatus');
    document.querySelectorAll('.risk-analysis-box').forEach(box => {
        const input = box.querySelector('textarea');
        const printed = box.querySelector('.risk-analysis-print');
        const counter = box.querySelector('.risk-character-count');
        input.addEventListener('input', () => {
            printed.textContent = input.value;
            counter.textContent = `${input.value.length}/600`;
            saveStatus.textContent = 'Alterações não salvas';
            saveStatus.classList.add('is-dirty');
        });
    });
    document.getElementById('riskAnalysisForm').addEventListener('submit', () => {
        saveStatus.textContent = 'Salvando alterações…';
    });

    const sectorLinks = document.querySelectorAll('[data-sector-link]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                sectorLinks.forEach(link => link.removeAttribute('aria-current'));
                document.querySelector(`[data-sector-link="${entry.target.id.replace('setor-', '')}"]`)?.setAttribute('aria-current', 'location');
            });
        }, { rootMargin: '-110px 0px -65% 0px' });
        document.querySelectorAll('.risk-page').forEach(page => observer.observe(page));
    }
</script>
</body>
</html>
