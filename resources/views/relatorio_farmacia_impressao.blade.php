<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $configuracao['titulo'] }} · {{ str_pad($mes, 2, '0', STR_PAD_LEFT) }}/{{ $ano }}</title>
    <link rel="stylesheet" href="{{ asset('css/relatorio-farmacia-impressao.css') }}?v={{ filemtime(public_path('css/relatorio-farmacia-impressao.css')) }}">
    <link rel="shortcut icon" href="{{ asset('img/favico.png') }}">
</head>
<body>
@php
    $meses = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    $abreviacoes = [1 => 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    $periodo = $meses[$mes] . ' de ' . $ano;
    $maiorTotal = max(1, ...array_values($totaisMes));
@endphp

<header class="pharmacy-toolbar">
    <div><span>Relatório mensal</span><strong>{{ $configuracao['titulo'] }}</strong><small>{{ $periodo }}</small></div>
    <a href="{{ route('index_graphics', ['grafico' => 'relatorios_farmacia', 'mes' => $mes, 'ano' => $ano]) }}">Voltar aos gráficos</a>
    <button type="button" onclick="window.print()">Imprimir relatório</button>
</header>

<main>
    <section class="pharmacy-page pharmacy-cover" aria-label="Capa do relatório">
        <img src="{{ asset('imagens/gestao2.png') }}" alt="HCP - Hospital de Câncer de Pernambuco" class="pharmacy-cover-logo">
        <div class="pharmacy-cover-title">
            <span>Gerenciamento de risco · Relatório mensal</span>
            <h1>{{ $configuracao['titulo'] }}</h1>
            <p>{{ mb_strtoupper($meses[$mes], 'UTF-8') }}/{{ $ano }}</p>
        </div>
        <footer>HCP · Qualidade e Segurança do Paciente</footer>
    </section>

    <section class="pharmacy-page pharmacy-details {{ $tipo === 'farmacovigilancia_oncologica' ? 'pharmacy-oncology-details' : '' }}" aria-labelledby="pharmacy-details-title">
        <div class="pharmacy-page-heading">
            <img src="{{ asset('imagens/gestao2.png') }}" alt="" aria-hidden="true">
            <div><span>Relatório mensal · {{ $periodo }}</span><h2 id="pharmacy-details-title">Ocorrências registradas</h2></div>
            <strong>{{ $registros->count() }} {{ $registros->count() === 1 ? 'registro' : 'registros' }}</strong>
        </div>
        <p class="pharmacy-section-description">Tabela 1 · Ocorrências relacionadas a {{ mb_strtolower($configuracao['titulo'], 'UTF-8') }} no mês selecionado.</p>
        <table class="pharmacy-records-table {{ $tipo === 'medicamentos_nao_localizados' ? 'has-action' : '' }}">
            <thead><tr><th>Paciente</th><th>Setor notificado</th><th>Data</th><th>{{ $tipo === 'farmacovigilancia_oncologica' ? 'Categoria' : 'Evento' }}</th><th>Causa / justificativa</th>@if ($tipo === 'medicamentos_nao_localizados')<th>Plano de ação / ação corretiva</th>@endif</tr></thead>
            <tbody>
                @forelse ($registros as $registro)
                    <tr>
                        <td>{{ $registro->nome_paciente ?: 'Não informado' }}</td>
                        <td>{{ $registro->setor ?: 'Não informado' }}</td>
                        <td>{{ \Carbon\Carbon::parse($registro->data_ocorrencia)->format('d/m/Y') }}</td>
                        <td>{{ $tipo === 'farmacovigilancia_oncologica' ? ($registro->tipo_classificacao_descricao ?: $registro->evento ?: 'Não informado') : ($registro->evento ?: 'Não informado') }}</td>
                        <td>{{ $registro->descricao_evento ?: 'Não informada' }}</td>
                        @if ($tipo === 'medicamentos_nao_localizados')<td>{{ $registro->acao_corretiva ?: 'Não informado' }}</td>@endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $tipo === 'medicamentos_nao_localizados' ? 6 : 5 }}" class="pharmacy-empty">Nenhuma ocorrência encontrada para este relatório em {{ $periodo }}.</td></tr>
                @endforelse
            </tbody>
        </table>
        <p class="pharmacy-source">Fonte: Gerenciamento de Risco · Ocorrências registradas em {{ $periodo }}.</p>
    @if ($tipo !== 'farmacovigilancia_oncologica')</section>@endif

    @if ($tipo === 'medicamentos_nao_localizados')
    <section class="pharmacy-page pharmacy-nursing-summary" aria-labelledby="pharmacy-summary-title">
        <div class="pharmacy-page-heading">
            <img src="{{ asset('imagens/gestao2.png') }}" alt="" aria-hidden="true">
            <div><span>Indicadores de enfermagem · {{ $periodo }}</span><h2 id="pharmacy-summary-title">Medicamentos não localizados</h2></div>
            <strong>{{ $registros->count() }} no mês</strong>
        </div>
        <p class="pharmacy-section-description">Tabela 2 · Comparação mensal de notificações entre {{ $ano - 1 }} e {{ $ano }}.</p>
        <div class="pharmacy-table-scroll"><table class="pharmacy-summary-table pharmacy-year-table">
            <thead><tr><th>Ano</th>@foreach ($abreviacoes as $abreviacao)<th>{{ $abreviacao }}</th>@endforeach<th>Total</th></tr></thead>
            <tbody>
                <tr><th scope="row">{{ $ano - 1 }}</th>@foreach (range(1, 12) as $numeroMes)<td>{{ $totaisAnoAnterior[$numeroMes] }}</td>@endforeach<td class="pharmacy-row-total">{{ array_sum($totaisAnoAnterior) }}</td></tr>
                <tr><th scope="row">{{ $ano }}</th>@foreach (range(1, 12) as $numeroMes)<td @class(['is-selected' => $numeroMes === $mes])>{{ $totaisMes[$numeroMes] }}</td>@endforeach<td class="pharmacy-row-total">{{ array_sum($totaisMes) }}</td></tr>
            </tbody>
        </table></div>
        <p class="pharmacy-source">Fonte: Gerenciamento de Risco · {{ $ano - 1 }} e {{ $ano }}.</p>

        <div class="pharmacy-chart-heading"><span>Gráfico 1</span><h3>Evolução mensal das notificações</h3></div>
        @php
            $maiorComparacao = max(1, ...array_values($totaisMes), ...array_values($totaisAnoAnterior));
            $pontosAnoAnterior = [];
            $pontosAnoAtual = [];
            foreach (range(1, 12) as $numeroMes) {
                $x = 35 + ($numeroMes - 1) * 58;
                $pontosAnoAnterior[] = $x . ',' . round(156 - $totaisAnoAnterior[$numeroMes] / $maiorComparacao * 125);
                $pontosAnoAtual[] = $x . ',' . round(156 - $totaisMes[$numeroMes] / $maiorComparacao * 125);
            }
        @endphp
        <div class="pharmacy-line-chart">
            <svg viewBox="0 0 710 204" role="img" aria-label="Comparação mensal entre {{ $ano - 1 }} e {{ $ano }}; valores indicados em cada ponto">
                <line x1="35" y1="156" x2="673" y2="156" class="chart-axis" />
                <polyline points="{{ implode(' ', $pontosAnoAnterior) }}" class="chart-line previous" />
                <polyline points="{{ implode(' ', $pontosAnoAtual) }}" class="chart-line current" />
                @foreach (range(1, 12) as $numeroMes)
                    @php
                        $x = 35 + ($numeroMes - 1) * 58;
                        $yAnterior = round(156 - $totaisAnoAnterior[$numeroMes] / $maiorComparacao * 125);
                        $yAtual = round(156 - $totaisMes[$numeroMes] / $maiorComparacao * 125);
                        $pontosProximos = abs($yAnterior - $yAtual) < 18;
                    @endphp
                    <circle cx="{{ $x }}" cy="{{ $yAnterior }}" r="3" class="chart-point previous" />
                    <circle cx="{{ $x }}" cy="{{ $yAtual }}" r="3" class="chart-point current" />
                    <text x="{{ $x }}" y="{{ $pontosProximos ? $yAnterior + 17 : $yAnterior - 9 }}" text-anchor="middle" class="chart-value previous">{{ $totaisAnoAnterior[$numeroMes] }}</text>
                    <text x="{{ $x }}" y="{{ $yAtual - 9 }}" text-anchor="middle" class="chart-value current">{{ $totaisMes[$numeroMes] }}</text>
                    <text x="{{ $x }}" y="194" text-anchor="middle" class="chart-month">{{ $abreviacoes[$numeroMes] }}</text>
                @endforeach
            </svg>
            <div class="pharmacy-chart-legend"><span class="previous">{{ $ano - 1 }}</span><span class="current">{{ $ano }}</span></div>
        </div>
        <p class="pharmacy-source">Fonte: Gerenciamento de Risco · Contagem por data da ocorrência.</p>
    </section>

    <section class="pharmacy-page pharmacy-sector-summary" aria-labelledby="pharmacy-sector-title">
        <div class="pharmacy-page-heading">
            <img src="{{ asset('imagens/gestao2.png') }}" alt="" aria-hidden="true">
            <div><span>Distribuição por setor · {{ $ano }}</span><h2 id="pharmacy-sector-title">Notificações por setor notificado</h2></div>
        </div>
        <p class="pharmacy-section-description">Tabela 3 · Total mensal de medicamentos não localizados em cada setor.</p>
        <div class="pharmacy-table-scroll"><table class="pharmacy-summary-table">
            <thead><tr><th>Setor</th>@foreach ($abreviacoes as $abreviacao)<th>{{ $abreviacao }}</th>@endforeach<th>Total</th></tr></thead>
            <tbody>
                @forelse ($totaisPorSetor as $setor => $contagens)
                    <tr><th scope="row">{{ $setor }}</th>@foreach (range(1, 12) as $numeroMes)<td @class(['is-selected' => $numeroMes === $mes])>{{ $contagens[$numeroMes] }}</td>@endforeach<td class="pharmacy-row-total">{{ array_sum($contagens) }}</td></tr>
                @empty
                    <tr><td colspan="14" class="pharmacy-empty">Sem notificações neste ano.</td></tr>
                @endforelse
            </tbody>
            <tfoot><tr><th>Total</th>@foreach (range(1, 12) as $numeroMes)<td @class(['is-selected' => $numeroMes === $mes])>{{ $totaisMes[$numeroMes] }}</td>@endforeach<td>{{ array_sum($totaisMes) }}</td></tr></tfoot>
        </table></div>
        <p class="pharmacy-source">Fonte: Gerenciamento de Risco · {{ $ano }}.</p>
    </section>
    @else
    @if ($tipo !== 'farmacovigilancia_oncologica')<section class="pharmacy-page pharmacy-summary" aria-labelledby="pharmacy-summary-title">@endif
        <div class="pharmacy-page-heading">
            <img src="{{ asset('imagens/gestao2.png') }}" alt="" aria-hidden="true">
            <div><span>Resumo anual · {{ $ano }}</span><h2 id="pharmacy-summary-title">{{ $tipo === 'farmacovigilancia_oncologica' ? 'Notificações por categoria' : 'Evolução das notificações' }}</h2></div>
            <strong>{{ array_sum($totaisMes) }} no ano</strong>
        </div>
        <p class="pharmacy-section-description">Tabela 2 · Notificações relacionadas a {{ mb_strtolower($configuracao['titulo'], 'UTF-8') }} por {{ $tipo === 'farmacovigilancia_oncologica' ? 'categoria' : 'evento' }} e mês em {{ $ano }}.</p>
        <div class="pharmacy-table-scroll">
            <table class="pharmacy-summary-table">
                <thead><tr><th>{{ $tipo === 'farmacovigilancia_oncologica' ? 'Categoria' : 'Evento' }}</th>@foreach ($abreviacoes as $abreviacao)<th>{{ $abreviacao }}</th>@endforeach<th>Total</th></tr></thead>
                <tbody>
                    @forelse ($eventosPrincipais as $evento => $contagens)
                        <tr><th scope="row">{{ $evento }}</th>@foreach (range(1, 12) as $numeroMes)<td @class(['is-selected' => $numeroMes === $mes])>{{ $contagens[$numeroMes] }}</td>@endforeach<td class="pharmacy-row-total">{{ array_sum($contagens) }}</td></tr>
                    @empty
                        <tr><td colspan="14" class="pharmacy-empty">Sem notificações neste ano.</td></tr>
                    @endforelse
                </tbody>
                <tfoot><tr><th>Total</th>@foreach (range(1, 12) as $numeroMes)<td @class(['is-selected' => $numeroMes === $mes])>{{ $totaisMes[$numeroMes] }}</td>@endforeach<td>{{ array_sum($totaisMes) }}</td></tr></tfoot>
            </table>
        </div>
        <p class="pharmacy-source">Fonte: Gerenciamento de Risco · {{ $ano }}.</p>

        @if ($tipo !== 'farmacovigilancia_oncologica')
        <div class="pharmacy-chart-heading"><span>Gráfico 1</span><h3>Total de notificações por mês</h3></div>
        <div class="pharmacy-month-chart" role="img" aria-label="Notificações por mês em {{ $ano }}">
            @foreach (range(1, 12) as $numeroMes)
                <div class="pharmacy-month{{ $numeroMes === $mes ? ' is-selected' : '' }}" style="--bar-height: {{ round($totaisMes[$numeroMes] / $maiorTotal * 100) }}%">
                    <div class="pharmacy-bar-plot"><strong>{{ $totaisMes[$numeroMes] }}</strong><span></span></div>
                    <small>{{ $abreviacoes[$numeroMes] }}</small>
                </div>
            @endforeach
        </div>
        <p class="pharmacy-chart-caption">O mês selecionado está destacado em verde escuro. As contagens consideram a data da ocorrência.</p>
        <p class="pharmacy-source">Fonte: Gerenciamento de Risco · {{ $ano }}.</p>
        @endif
    </section>
    @endif
</main>
</body>
</html>
