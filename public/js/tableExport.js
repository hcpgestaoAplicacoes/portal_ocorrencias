
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalExportacao');

    if (!modal) {
        console.error('Modal de exportação não encontrado.');
        return;
    }

    const checkboxes = modal.querySelectorAll(
        'input[name="campos_exportacao[]"]'
    );

    const btnSelecionarTodos = document.getElementById('ovExportSelectAll');
    const contador = document.getElementById('ovExportSelectedCount');
    const resumo = document.getElementById('ovExportSummaryCount');
    const btnExportar = document.getElementById('btnConfirmarExportacao');
    const feedback = document.getElementById('ovExportFeedback');

    const exportUrl = modal.dataset.exportUrl;
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!checkboxes.length || !btnExportar || !exportUrl) {
        console.error('Configuração da exportação incompleta.', {
            checkboxes: checkboxes.length,
            btnExportar: !!btnExportar,
            exportUrl
        });

        return;
    }

    function atualizarSelecao() {
        const selecionados = Array.from(checkboxes)
            .filter(checkbox => checkbox.checked).length;

        if (contador) {
            contador.textContent = `${selecionados} campos selecionados`;
        }

        if (resumo) {
            resumo.textContent = selecionados;
        }

        if (btnSelecionarTodos) {
            btnSelecionarTodos.textContent =
                selecionados === checkboxes.length
                    ? 'Desmarcar todos'
                    : 'Selecionar todos';
        }

        btnExportar.disabled = selecionados === 0;
    }

    function exibirFeedback(mensagem, tipo = '') {
        if (!feedback) return;

        feedback.textContent = mensagem;
        feedback.dataset.type = tipo;
    }

    function obterNomeArquivo(disposition) {
        if (!disposition) {
            return 'ocorrencias.csv';
        }

        const utf8Match = disposition.match(/filename\*=UTF-8''([^;]+)/i);

        if (utf8Match) {
            return decodeURIComponent(utf8Match[1]);
        }

        const match = disposition.match(/filename="?([^";]+)"?/i);

        return match ? match[1] : 'ocorrencias.csv';
    }

    // Selecionar ou desmarcar todos
    btnSelecionarTodos?.addEventListener('click', function () {
        const todosMarcados = Array.from(checkboxes)
            .every(checkbox => checkbox.checked);

        checkboxes.forEach(checkbox => {
            checkbox.checked = !todosMarcados;
        });

        atualizarSelecao();
    });

    // Atualizar contador
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', atualizarSelecao);
    });

    // Exportar CSV
    btnExportar.addEventListener('click', async function () {
        const camposSelecionados = Array.from(checkboxes)
            .filter(checkbox => checkbox.checked);

        if (!camposSelecionados.length) {
            exibirFeedback(
                'Selecione pelo menos um campo para exportar.',
                'error'
            );
            return;
        }

        // Coletar IDs únicos das ocorrências exibidas
        const ids = [
            ...new Set(
                Array.from(
                    document.querySelectorAll(
                        // Linhas escondidas por um filtro da tela ficam de fora
                        // do CSV, para exportar só o que está listado.
                        '.ov-table tbody tr[data-ocorrencia-id]:not(.ov-row-hidden)'
                    )
                )
                .map(linha => linha.dataset.ocorrenciaId)
                .filter(Boolean)
            )
        ];

        if (!ids.length) {
            exibirFeedback(
                'Não há ocorrências disponíveis para exportação.',
                'error'
            );
            return;
        }

        // Preparar dados da requisição
        const dados = new URLSearchParams();

        camposSelecionados.forEach(checkbox => {
            const chave = checkbox.dataset.filter;

            if (chave) {
                dados.append(chave, '1');
            }
        });

        dados.append('exportacaoPersonalizada', '1');

        ids.forEach(id => {
            dados.append('ocorrenciaId[]', id);
        });

        const textoOriginal = btnExportar.innerHTML;

        btnExportar.disabled = true;
        btnExportar.innerHTML = `
            <span class="spinner-border spinner-border-sm"
                aria-hidden="true"></span>
            Gerando CSV...
        `;

        exibirFeedback('Preparando arquivo para download...', 'info');

        try {
            const response = await fetch(exportUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                    'Accept': 'text/csv, application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                },
                body: dados.toString()
            });

            if (!response.ok) {
                const resposta = await response.text();

                let mensagem = 'Não foi possível gerar o CSV.';

                try {
                    const json = JSON.parse(resposta);
                    mensagem = json.message || mensagem;
                } catch (_) {
                    if (resposta) {
                        console.error('Resposta do servidor:', resposta);
                    }
                }

                throw new Error(mensagem);
            }

            const arquivo = await response.blob();

            if (!arquivo.size) {
                throw new Error('O arquivo CSV foi gerado vazio.');
            }

            const nome = obterNomeArquivo(
                response.headers.get('Content-Disposition')
            );

            const url = URL.createObjectURL(arquivo);
            const link = document.createElement('a');

            link.href = url;
            link.download = nome;

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1000);

            exibirFeedback(
                'Arquivo CSV baixado com sucesso.',
                'success'
            );

        } catch (error) {
            console.error('Erro na exportação:', error);

            exibirFeedback(
                error.message || 'Erro ao realizar a exportação.',
                'error'
            );

        } finally {
            btnExportar.disabled = false;
            btnExportar.innerHTML = textoOriginal;

            atualizarSelecao();
        }
    });

    atualizarSelecao();
});
