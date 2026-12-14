document.addEventListener('DOMContentLoaded', () => {
    const page = document.getElementById('graphicsPage');
    if (!page) return;

    const form = document.getElementById('graphicsFilters');
    const buttons = [...page.querySelectorAll('[data-graph]')];
    const feedback = document.getElementById('graphicsFeedback');
    const chartWrap = document.getElementById('graphicsChartWrap');
    const totalCard = document.getElementById('graphicsTotal');
    const report = document.getElementById('graphicsReport');
    const reportFilters = document.getElementById('graphicsReportFilters');
    const dateFilters = document.getElementById('graphicsDateFilters');
    const riskFilter = document.getElementById('graphicsRiskFilter');
    const riskReport = document.getElementById('graphicsRiskReport');
    const pharmacyFilterNote = document.getElementById('graphicsPharmacyFilterNote');
    const pharmacyReports = document.getElementById('graphicsPharmacyReports');
    const periodLabel = document.getElementById('graphicsPeriodLabel');
    const rankingPanel = document.getElementById('graphicsRankingPanel');
    const rankingContent = document.getElementById('graphicsRankingContent');
    const rankingEmpty = document.getElementById('graphicsRankingEmpty');
    const rankingPodium = document.getElementById('graphicsPodium');
    const rankingRemainder = document.getElementById('graphicsRankingRemainder');
    const printRankButton = document.getElementById('graphicsPrintRank');
    const printButton = document.getElementById('graphicsPrint');
    let graph = page.dataset.initial;
    let currentPage = 1;
    let chart = null;
    let pendingRequest = null;
    let rankingPrintUrl = null;

    function selectGraph(name) {
        graph = name;
        currentPage = 1;
        const isReport = graph === 'relatorio';
        const isRisk = graph === 'gestao_risco';
        const isPharmacy = graph === 'relatorios_farmacia';
        reportFilters.hidden = !isReport;
        dateFilters.hidden = isReport;
        riskFilter.hidden = !isRisk;
        pharmacyFilterNote.hidden = !isPharmacy;
        if (isRisk || isPharmacy) {
            form.elements.namedItem('mes').value ||= page.dataset.currentMonth;
            form.elements.namedItem('ano').value ||= page.dataset.currentYear;
        }
        printButton.hidden = graph === 'setor_notificante' || isPharmacy;
        printButton.querySelector('span').textContent = isReport || isRisk ? 'Imprimir relatório' : 'Imprimir gráfico';
        buttons.forEach(button => {
            const active = button.dataset.graph === graph;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', String(active));
            if (active) document.getElementById('graphics-result-title').textContent = button.querySelector('span').textContent;
        });
        loadData();
    }

    function getParameters() {
        const parameters = new URLSearchParams({ grafico: graph });
        const names = graph === 'relatorio'
            ? ['periodo', 'referencia', 'origem_id', 'processo_id', 'ocorrencia_id', 'descricao_id', 'classificacao_ocorrencia_id']
            : ['mes', 'ano'];
        names.forEach(name => {
            const value = form.elements.namedItem(name)?.value?.trim();
            if (value) parameters.set(name, value);
        });
        if (graph === 'gestao_risco') {
            const setor = form.elements.namedItem('setor_risco_id').value;
            if (setor) parameters.set('origem_id', setor);
        }
        if (graph === 'relatorio' && currentPage > 1) parameters.set('page', String(currentPage));
        return parameters;
    }

    function setPeriodText() {
        if (graph === 'relatorio') {
            const period = form.elements.namedItem('periodo').value;
            const reference = form.elements.namedItem('referencia').value;
            periodLabel.textContent = period && reference ? `${period.charAt(0).toUpperCase() + period.slice(1)} · ${reference.slice(5, 7)}/${reference.slice(0, 4)}` : 'Todos os períodos';
            return;
        }
        const month = form.elements.namedItem('mes');
        const year = form.elements.namedItem('ano').value;
        const monthName = month.value ? month.selectedOptions[0]?.textContent : '';
        periodLabel.textContent = monthName && year ? `${monthName} de ${year}` : (monthName ? `${monthName} (todos os anos)` : (year ? `Ano de ${year}` : 'Todos os períodos'));
    }

    function updatePharmacyLinks() {
        pharmacyReports.querySelectorAll('[data-pharmacy-report]').forEach(link => {
            const reportUrl = new URL(link.href, location.href);
            ['mes', 'ano'].forEach(name => {
                const value = form.elements.namedItem(name).value.trim();
                if (value) reportUrl.searchParams.set(name, value);
                else reportUrl.searchParams.delete(name);
            });
            link.href = reportUrl.toString();
        });
    }

    function clearResult() {
        chart?.destroy();
        chart = null;
        chartWrap.hidden = true;
        totalCard.hidden = true;
        report.hidden = true;
        riskReport.hidden = true;
        pharmacyReports.hidden = true;
        rankingPanel.hidden = true;
        rankingPrintUrl = null;
    }

    function renderRanking(items) {
        rankingPanel.hidden = false;
        rankingPodium.replaceChildren();
        rankingRemainder.replaceChildren();
        rankingEmpty.hidden = items.length > 0;
        rankingContent.hidden = items.length === 0;
        printRankButton.disabled = items.length === 0;
        document.getElementById('graphicsRankingPeriod').textContent = periodLabel.textContent.toLowerCase();

        [2, 1, 3].forEach(position => {
            const item = items[position - 1];
            if (!item) return;
            const entry = document.createElement('article');
            entry.className = `graphics-podium-item graphics-podium-item-${position}`;
            const medal = document.createElement('div');
            medal.className = 'graphics-podium-medal';
            medal.textContent = `${position}º`;
            const name = document.createElement('h4');
            name.textContent = item.setor;
            const count = document.createElement('p');
            const number = document.createElement('strong');
            number.textContent = Number(item.total).toLocaleString('pt-BR');
            count.append(number, ` ${Number(item.total) === 1 ? 'ocorrência' : 'ocorrências'}`);
            const pedestal = document.createElement('div');
            pedestal.className = 'graphics-podium-pedestal';
            pedestal.textContent = `${position}º lugar`;
            entry.append(medal, name, count, pedestal);
            rankingPodium.append(entry);
        });

        items.slice(3, 5).forEach((item, index) => {
            const entry = document.createElement('div');
            entry.className = 'graphics-ranking-next-item';
            const position = document.createElement('span');
            position.className = 'graphics-ranking-next-position';
            position.textContent = `${index + 4}º`;
            const name = document.createElement('strong');
            name.textContent = item.setor;
            const count = document.createElement('span');
            count.textContent = `${Number(item.total).toLocaleString('pt-BR')} ${Number(item.total) === 1 ? 'ocorrência' : 'ocorrências'}`;
            entry.append(position, name, count);
            rankingRemainder.append(entry);
        });
    }

    function showFeedback(message, kind = '') {
        feedback.textContent = message;
        feedback.dataset.kind = kind;
        feedback.hidden = !message;
    }

    function drawChart(labels, values, kind) {
        if (typeof Chart === 'undefined') {
            showFeedback('Não foi possível carregar a biblioteca de gráficos. Atualize a página e tente novamente.', 'error');
            return;
        }
        if (!values.length || values.every(value => Number(value) === 0)) {
            showFeedback('Nenhum registro encontrado para os filtros selecionados.');
            return;
        }

        const isPareto = graph === 'tipo_incidente';
        const isHorizontal = !isPareto && kind !== 'total' && graph !== 'status';
        const canvas = document.getElementById('graphicsChart');
        chartWrap.style.height = `${isHorizontal ? Math.min(1100, Math.max(340, labels.length * 38 + 80)) : 390}px`;
        chartWrap.hidden = false;
        const colors = values.map((_, index) => index % 2 === 0 ? '#65b345' : '#80c52e');
        const datasets = [{ label: 'Ocorrências', data: values, backgroundColor: colors, borderRadius: 5, maxBarThickness: 32 }];
        if (isPareto) {
            const total = values.reduce((sum, value) => sum + Number(value), 0);
            let accumulated = 0;
            datasets.push({
                type: 'line', label: '% acumulado',
                data: values.map(value => { accumulated += Number(value); return Math.round(accumulated * 1000 / total) / 10; }),
                borderColor: '#2b638d', backgroundColor: '#2b638d', pointRadius: 3,
                tension: .25, yAxisID: 'percentual',
            });
        }
        chart = new Chart(canvas, {
            type: 'bar',
            data: { labels, datasets },
            options: {
                responsive: true, maintainAspectRatio: false,
                indexAxis: isHorizontal ? 'y' : 'x',
                interaction: {
                    mode: 'index',
                    axis: isHorizontal ? 'y' : 'x',
                    intersect: false,
                },
                plugins: {
                    legend: { display: isPareto },
                    tooltip: {
                        callbacks: {
                            title: items => labels[items[0]?.dataIndex] || '',
                            label: context => {
                                const value = Number(context.raw);
                                if (context.dataset.type === 'line') {
                                    return `% acumulado: ${value.toLocaleString('pt-BR')}%`;
                                }
                                return `Ocorrências: ${value.toLocaleString('pt-BR')}`;
                            },
                        },
                    },
                },
                scales: {
                    x: { beginAtZero: isHorizontal, ticks: { precision: 0 } },
                    y: { beginAtZero: !isHorizontal, ticks: { precision: 0 } },
                    ...(isPareto ? { percentual: { position: 'right', min: 0, max: 100, grid: { drawOnChartArea: false }, ticks: { callback: value => `${value}%` } } } : {}),
                },
            },
        });
    }

    function renderReport(data) {
        report.hidden = false;
        document.getElementById('graphicsReportTotal').textContent = Number(data.total).toLocaleString('pt-BR');
        const body = document.getElementById('graphicsReportRows');
        body.replaceChildren();
        if (!data.registros.length) {
            const row = body.insertRow();
            const cell = row.insertCell();
            cell.colSpan = 7;
            cell.className = 'graphics-empty-cell';
            cell.textContent = 'Nenhuma ocorrência encontrada para os filtros selecionados.';
        } else {
            data.registros.forEach(item => {
                const row = body.insertRow();
                const date = item.data_ocorrencia ? String(item.data_ocorrencia).slice(0, 10).split('-').reverse().join('/') : '—';
                [item.numero, date, item.origem, item.processo, item.ocorrencia, item.descricao, item.classificacao]
                    .forEach(value => { row.insertCell().textContent = value || '—'; });
            });
        }
        document.getElementById('graphicsPageLabel').textContent = `Página ${data.pagina} de ${data.paginas}`;
        document.getElementById('graphicsPrev').disabled = data.pagina <= 1;
        document.getElementById('graphicsNext').disabled = data.pagina >= data.paginas;
    }

    function renderRiskReport(data) {
        riskReport.replaceChildren();
        riskReport.hidden = false;
        const summary = document.createElement('p');
        summary.className = 'graphics-risk-intro';
        summary.textContent = `${data.setores.length} ${data.setores.length === 1 ? 'setor' : 'setores'} · ${periodLabel.textContent}. Contagens por data da ocorrência e setor notificado.`;
        riskReport.append(summary);

        data.setores.forEach(sector => {
            const card = document.createElement('article');
            card.className = 'graphics-risk-card';
            const header = document.createElement('header');
            header.className = 'graphics-risk-card-header';
            const heading = document.createElement('div');
            const eyebrow = document.createElement('span');
            eyebrow.className = 'graphics-eyebrow';
            eyebrow.textContent = 'GERENCIAMENTO DE RISCO · PANORAMA MENSAL';
            const title = document.createElement('h3');
            title.textContent = sector.titulo;
            heading.append(eyebrow, title);
            const total = document.createElement('div');
            total.className = 'graphics-risk-total';
            const amount = document.createElement('strong');
            amount.textContent = sector.disponivel ? Number(sector.total).toLocaleString('pt-BR') : '—';
            const caption = document.createElement('span');
            caption.textContent = 'notificações no mês';
            total.append(amount, caption);
            header.append(heading, total);
            card.append(header);

            if (!sector.disponivel) {
                const pending = document.createElement('p');
                pending.className = 'graphics-risk-pending';
                pending.textContent = sector.origem_id === null
                    ? 'ID do setor notificado pendente em config/gestao_risco.php.'
                    : 'O ID configurado não pertence à unidade atual.';
                card.append(pending);
                riskReport.append(card);
                return;
            }

            const content = document.createElement('div');
            content.className = 'graphics-risk-card-grid';
            const classification = document.createElement('section');
            const classificationTitle = document.createElement('h4');
            classificationTitle.textContent = 'Notificações por classificação';
            classification.append(classificationTitle);
            const classList = document.createElement('div');
            classList.className = 'graphics-risk-bars';
            sector.classificacoes.forEach(item => {
                const row = document.createElement('div');
                row.className = 'graphics-risk-bar-row';
                const label = document.createElement('span');
                label.textContent = item.nome;
                const track = document.createElement('div');
                track.className = 'graphics-risk-bar-track';
                const fill = document.createElement('span');
                fill.style.width = `${sector.total ? (Number(item.total) / Number(sector.total)) * 100 : 0}%`;
                track.append(fill);
                const value = document.createElement('strong');
                value.textContent = Number(item.total).toLocaleString('pt-BR');
                row.append(label, track, value);
                classList.append(row);
            });
            classification.append(classList);

            const indicators = document.createElement('section');
            const indicatorTitle = document.createElement('h4');
            indicatorTitle.textContent = 'Resultados de indicadores';
            indicators.append(indicatorTitle);
            if (sector.indicadores.length) {
                const list = document.createElement('ul');
                list.className = 'graphics-risk-indicators';
                sector.indicadores.forEach(item => {
                    const row = document.createElement('li');
                    const label = document.createElement('span');
                    label.textContent = item.nome;
                    const value = document.createElement('strong');
                    value.textContent = Number(item.total).toLocaleString('pt-BR');
                    row.append(label, value);
                    list.append(row);
                });
                indicators.append(list);
            } else {
                const empty = document.createElement('p');
                empty.className = 'graphics-risk-empty';
                empty.textContent = 'Sem notificações no período.';
                indicators.append(empty);
            }
            content.append(classification, indicators);
            card.append(content);

            if (sector.total > 0) {
                const insight = document.createElement('p');
                insight.className = 'graphics-risk-insight';
                insight.textContent = `Destaque do mês: ${sector.indicadores[0].nome} (${Number(sector.indicadores[0].total).toLocaleString('pt-BR')}).`;
                card.append(insight);
            }
            riskReport.append(card);
        });
    }

    async function loadData() {
        pendingRequest?.abort();
        const controller = new AbortController();
        pendingRequest = controller;
        clearResult();
        showFeedback('Carregando dados...');
        setPeriodText();
        const parameters = getParameters();
        const url = `${page.dataset.url}?${parameters.toString()}`;
        history.replaceState(null, '', `${location.pathname}?${parameters.toString()}`);

        if (graph === 'relatorios_farmacia') {
            pendingRequest = null;
            showFeedback('');
            pharmacyReports.hidden = false;
            updatePharmacyLinks();
            return;
        }

        try {
            const response = await fetch(url, { signal: controller.signal, headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error(response.status === 422 ? 'Confira os filtros informados.' : 'Não foi possível carregar os dados. Tente novamente.');
            const data = await response.json();
            if (pendingRequest !== controller) return;
            if (data.tipo === 'relatorio') {
                showFeedback('');
                renderReport(data);
            } else if (data.tipo === 'gestao_risco') {
                showFeedback('');
                renderRiskReport(data);
            } else if (data.tipo === 'total') {
                showFeedback('');
                totalCard.hidden = false;
                document.getElementById('graphicsTotalValue').textContent = Number(data.total).toLocaleString('pt-BR');
                drawChart([document.getElementById('graphics-result-title').textContent], [data.total], data.tipo);
            } else {
                showFeedback('');
                drawChart(data.rotulos, data.valores, data.tipo);
                if (graph === 'setor_notificante') {
                    const printUrl = new URL(printRankButton.dataset.baseUrl, location.href);
                    ['mes', 'ano'].forEach(name => {
                        if (parameters.has(name)) printUrl.searchParams.set(name, parameters.get(name));
                    });
                    rankingPrintUrl = printUrl.toString();
                    renderRanking(data.ranking || []);
                }
            }
        } catch (error) {
            if (error.name !== 'AbortError') showFeedback(error.message, 'error');
        } finally {
            if (pendingRequest === controller) pendingRequest = null;
        }
    }

    buttons.forEach(button => button.addEventListener('click', () => selectGraph(button.dataset.graph)));
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        if (graph === 'relatorio') {
            const period = form.elements.namedItem('periodo').value;
            const reference = form.elements.namedItem('referencia').value;
            if (Boolean(period) !== Boolean(reference)) {
                showFeedback('Informe o tipo de período e o mês/ano de referência juntos.', 'error');
                return;
            }
        }
        if (['gestao_risco', 'relatorios_farmacia'].includes(graph) && (!form.elements.namedItem('mes').value || !form.elements.namedItem('ano').value)) {
            showFeedback('Selecione mês e ano para gerar o panorama mensal.', 'error');
            return;
        }
        currentPage = 1;
        loadData();
    });
    ['input', 'change'].forEach(eventName => form.addEventListener(eventName, event => {
        if (graph === 'setor_notificante' && ['mes', 'ano'].includes(event.target.name)) {
            rankingPanel.hidden = true;
        }
        if (graph === 'relatorios_farmacia' && ['mes', 'ano'].includes(event.target.name)) {
            setPeriodText();
            updatePharmacyLinks();
        }
    }));
    pharmacyReports.addEventListener('click', event => {
        if (!event.target.closest('[data-pharmacy-report]')) return;
        if (!form.reportValidity() || !form.elements.namedItem('mes').value || !form.elements.namedItem('ano').value) {
            event.preventDefault();
            showFeedback('Selecione mês e ano válidos para gerar o relatório.', 'error');
        }
    });
    document.getElementById('graphicsClear').addEventListener('click', () => {
        [...form.elements].forEach(element => {
            if ('value' in element) element.value = '';
        });
        if (graph === 'gestao_risco' || graph === 'relatorios_farmacia') {
            form.elements.namedItem('mes').value = page.dataset.currentMonth;
            form.elements.namedItem('ano').value = page.dataset.currentYear;
        }
        currentPage = 1;
        loadData();
    });
    document.getElementById('graphicsPrev').addEventListener('click', () => { currentPage -= 1; loadData(); });
    document.getElementById('graphicsNext').addEventListener('click', () => { currentPage += 1; loadData(); });
    printButton.addEventListener('click', () => {
        if (graph === 'gestao_risco') {
            const url = new URL(page.dataset.riskPrintUrl, location.href);
            const parameters = getParameters();
            ['mes', 'ano', 'origem_id'].forEach(name => {
                if (parameters.has(name)) url.searchParams.set(name, parameters.get(name));
            });
            window.open(url.toString(), '_blank', 'noopener');
            return;
        }
        window.print();
    });
    printRankButton.addEventListener('click', () => {
        if (!rankingPrintUrl) return;
        const frame = document.createElement('iframe');
        frame.title = 'Modelo de impressão do ranking';
        frame.setAttribute('aria-hidden', 'true');
        frame.style.cssText = 'position:fixed;width:1px;height:1px;left:-9999px;border:0';
        frame.addEventListener('load', () => {
            frame.contentWindow.addEventListener('afterprint', () => frame.remove(), { once: true });
            frame.contentWindow.focus();
            frame.contentWindow.print();
        }, { once: true });
        frame.src = rankingPrintUrl;
        document.body.append(frame);
    });
    selectGraph(graph);
});
