document.addEventListener('DOMContentLoaded', function () {
    const tabela = document.querySelector('.ov-table');

    if (!tabela) {
        console.error('Tabela de ocorrências não encontrada.');
        return;
    }

    const filtrosColunas = {
        checkNumero: 'numero',
        checkOcorrencia: 'ocorrencia',
        checkDataOcorrencia: 'data_ocorrencia',
        checkDescOcorrencia: 'descricaoOcorrencia',
        checkData: 'data',
        checkValidacao: 'validacao',
        checkGestor: 'gestor',
        checkClassificacaoOcorrencia: 'classificacaoOcorrencia',
        checkClassificacaoDano: 'classificacaoDano',
        checkSetorNotificante: 'setorNotificante',
        checkSetorNotificado: 'setorNotificado',
        checkDeliberacaoOcorrencia: 'deliberacaoOcorrencia'
    };

    tabela.closest('.ocorrencias-validacao-page')?.querySelectorAll('input[data-column]').forEach(checkbox => {
        filtrosColunas[checkbox.id] = checkbox.dataset.column;
    });

    Object.entries(filtrosColunas).forEach(([checkboxId, colunaId]) => {
        const checkbox = document.getElementById(checkboxId);

        if (!checkbox) {
            return;
        }

        function atualizarColuna() {
            const exibir = checkbox.checked;

            // Localiza o cabeçalho
            const cabecalho = tabela.querySelector(
                `thead th[id="${colunaId}"]`
            );

            if (cabecalho) {
                cabecalho.style.display = exibir ? '' : 'none';
            }

            // Localiza as células correspondentes
            tabela.querySelectorAll('tbody tr').forEach(linha => {
                Array.from(linha.cells).forEach(celula => {
                    const pertenceAColuna = new RegExp(`^${colunaId}\\d+$`).test(celula.id);

                    if (celula.id === colunaId || pertenceAColuna) {
                        celula.style.display = exibir ? '' : 'none';
                    }
                });
            });
        }

        checkbox.addEventListener('change', atualizarColuna);

        // Aplica o estado inicial do checkbox
        atualizarColuna();
    });
});
