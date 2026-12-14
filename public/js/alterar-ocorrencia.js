
document.addEventListener('DOMContentLoaded', function () {
    const data = window.alterarOcorrenciaDados;

    if (!data) {
        console.error('Dados da ocorrência não encontrados.');
        return;
    }

    const byId = id => document.getElementById(id);

    const classificacoesDano = data.classificacaoDano || [];
    const classificacoesOcorrencia = data.classificacaoOcorrencia || [];
    const processosIncidente = data.processosTipo || [];
    const problemasIncidente = data.problemasTipo || [];
    let requisicaoDescricao = null;

    /**
     * Atualiza as opções de um select nativo.
     */
    const setOptions = (select, items, placeholder, selected = '') => {
        if (!select) return;

        select.replaceChildren(new Option(placeholder, ''));

        items.forEach(item => {
            const option = new Option(
                item.descricao,
                item.id,
                false,
                String(item.id) === String(selected)
            );

            option.title = item.descricao || '';
            select.add(option);
        });

        select.disabled = items.length === 0;

        select.classList.toggle(
            'hcp-form-control-select-disabled',
            select.disabled
        );

        if (window.jQuery && window.jQuery(select).hasClass('select2-hidden-accessible')) {
            window.jQuery(select).trigger('change.select2');
        }
    };

    /**
     * Atualiza as descrições da ocorrência.
     */
    const updateDescription = async () => {
        const occurrence = byId('ocorrencia_id');
        const select = byId('descricao_id');

        if (!occurrence || !select) return;

        const ocorrenciaId = occurrence.value;
        const selecionado = select.dataset.selected || '';

        if (requisicaoDescricao) {
            requisicaoDescricao.abort();
        }

        setOptions(select, [], ocorrenciaId ? 'Carregando descrições...' : 'Selecione a descrição');

        if (!ocorrenciaId) return;

        const request = window.jQuery.ajax({
            url: '/getDescOcorrenciaById/' + encodeURIComponent(ocorrenciaId),
            method: 'GET',
            dataType: 'json'
        });
        requisicaoDescricao = request;

        try {
            const descricoes = await request;

            if (occurrence.value !== ocorrenciaId) return;

            setOptions(select, descricoes, 'Selecione a descrição', selecionado);
            select.disabled = false;
            select.classList.remove('hcp-form-control-select-disabled');

            if (window.jQuery(select).hasClass('select2-hidden-accessible')) {
                window.jQuery(select).trigger('change.select2');
            }
        } catch (error) {
            if (error?.statusText === 'abort' || occurrence.value !== ocorrenciaId) return;

            setOptions(select, [], 'Erro ao carregar descrições');
        } finally {
            if (requisicaoDescricao === request) {
                requisicaoDescricao = null;
            }
        }
    };

    /**
     * Atualiza o texto da classificação do dano.
     */
    const updateDamageTitle = () => {
        const select = byId('classificacao_dano_id');
        const destination = byId('titleClasDano');

        if (!select || !destination) return;

        const item = classificacoesDano.find(dano =>
            String(dano.id) === String(select.value)
        );

        destination.textContent = item?.texto || '';
    };

    /**
     * Atualiza a classificação do dano.
     */
    const updateDamage = () => {
        const classification = byId('classificacao_ocorrencia_id');
        const select = byId('classificacao_dano_id');
        const destination = byId('titleClasOcorr');

        if (!classification || !select) return;

        const value = String(classification.value);

        const allowed = classificacoesDano.filter(item => {
            if (value === '4') {
                return item.descricao === 'Sem Dano';
            }

            if (value === '5') {
                return [
                    'Dano Leve',
                    'Dano Moderado',
                    'Dano Grave',
                    'Óbito'
                ].includes(item.descricao);
            }

            return false;
        });

        setOptions(
            select,
            allowed,
            'Selecione a classificação do dano',
            select.dataset.selected || ''
        );

        if (destination) {
            const current = classificacoesOcorrencia.find(item =>
                String(item.id) === value
            );

            destination.textContent = current?.texto || '';
        }

        updateDamageTitle();
    };

    /**
     * Atualiza os processos do tipo de incidente.
     */
    const updateProcess = () => {
        const type = byId('tipo_incidentes_id');
        const select = byId('processo_tipo_incidentes_id');

        if (!type || !select) return;

        const filtered = processosIncidente.filter(item =>
            String(item.tipo_incidente_id) === String(type.value)
        );

        setOptions(
            select,
            filtered,
            'Selecione o processo',
            select.dataset.selected || ''
        );

        updateProblem();
    };

    /**
     * Atualiza os problemas relacionados ao processo.
     */
    const updateProblem = () => {
        const processSelect = byId('processo_tipo_incidentes_id');
        const select = byId('problema_tipo_incidente_id');

        if (!processSelect || !select) return;

        const process = processosIncidente.find(item =>
            String(item.id) === String(processSelect.value)
        );

        const filtered = problemasIncidente.filter(item =>
            process &&
            String(item.problema_id) === String(process.problema_id)
        );

        setOptions(
            select,
            filtered,
            'Selecione o problema',
            select.dataset.selected || ''
        );
    };

    /**
     * Recupera os valores já cadastrados.
     */
    const initializeSelectedValues = () => {
        const fields = [
            'descricao_id',
            'classificacao_dano_id',
            'processo_tipo_incidentes_id',
            'problema_tipo_incidente_id'
        ];

        fields.forEach(id => {
            const select = byId(id);

            if (!select) return;

            if (!select.dataset.selected) {
                select.dataset.selected = data.selecionados?.[id] || select.value || '';
            }
        });
    };

    /**
     * Eventos dos campos dependentes.
     */
    const initializeEvents = () => {
        byId('ocorrencia_id')?.addEventListener('change', () => {
            const select = byId('descricao_id');

            if (select) {
                select.dataset.selected = '';
            }

            updateDescription();
        });

        byId('classificacao_ocorrencia_id')?.addEventListener('change', () => {
            const select = byId('classificacao_dano_id');

            if (select) {
                select.dataset.selected = '';
            }

            updateDamage();
        });

        byId('classificacao_dano_id')?.addEventListener(
            'change',
            updateDamageTitle
        );

        byId('tipo_incidentes_id')?.addEventListener('change', () => {
            const process = byId('processo_tipo_incidentes_id');
            const problem = byId('problema_tipo_incidente_id');

            if (process) {
                process.dataset.selected = '';
            }

            if (problem) {
                problem.dataset.selected = '';
            }

            updateProcess();
        });

        byId('processo_tipo_incidentes_id')?.addEventListener('change', () => {
            const problem = byId('problema_tipo_incidente_id');

            if (problem) {
                problem.dataset.selected = '';
            }

            updateProblem();
        });
    };

    /**
     * Exibe o campo de anexo secundário.
     */
    const initializeAttachments = () => {
        const button = byId('addAnexo2');
        const container = byId('campoAnexoSecundario');

        if (!button || !container) return;

        button.addEventListener('click', () => {
            container.hidden = false;
            button.hidden = true;
        });
    };

    /**
     * Inicialização da tela.
     */
    initializeSelectedValues();

    updateDescription();
    updateDamage();
    updateProcess();

    initializeEvents();
    initializeAttachments();
});
