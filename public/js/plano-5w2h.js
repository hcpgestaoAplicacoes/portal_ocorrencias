document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form5w2h');
    if (!form) return;

    const list = document.getElementById('w2hActionList');
    const template = document.getElementById('w2hActionTemplate');
    const size = document.getElementById('size');
    const file = document.getElementById('arquivo');
    const feedback = document.getElementById('w2hFeedback');
    const hasExistingFile = form.dataset.existingFile === '1';

    function cards() { return [...list.querySelectorAll('[data-action-card]')]; }

    function updateRequirements() {
        let hasCompleteAction = false;
        cards().forEach((card) => {
            const fields = [...card.querySelectorAll('[data-field]')];
            const started = fields.some((field) => field.value.trim() !== '');
            fields.forEach((field) => { field.required = started; });
            if (started && fields.every((field) => field.value.trim() !== '')) hasCompleteAction = true;
        });
        file.required = !hasExistingFile && !file.files.length && !hasCompleteAction;
    }

    function renumber() {
        cards().forEach((card, index) => {
            const number = index + 1;
            card.querySelector('[data-action-number]').textContent = `AÇÃO ${String(number).padStart(2, '0')}`;
            card.querySelector('[data-remove-action]').setAttribute('aria-label', `Remover ação ${number}`);
            card.querySelectorAll('[data-field]').forEach((field) => {
                const name = field.dataset.field;
                field.name = `${name}_${number}`;
                field.id = `${name}_${number}`;
                field.closest('.w2h-field').querySelector('label').htmlFor = field.id;
            });
        });
        size.value = cards().length;
        updateRequirements();
    }

    document.getElementById('btnNew').addEventListener('click', () => {
        list.appendChild(template.content.cloneNode(true));
        renumber();
        cards().at(-1).querySelector('[data-field]').focus();
        feedback.textContent = '';
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-action]');
        if (!button) return;
        const card = button.closest('[data-action-card]');
        if (cards().length === 1) card.querySelectorAll('[data-field]').forEach((field) => { field.value = ''; });
        else card.remove();
        renumber();
        feedback.textContent = '';
    });

    list.addEventListener('input', (event) => {
        if (!event.target.matches('[data-field]')) return;
        updateRequirements();
        feedback.textContent = '';
    });
    file.addEventListener('change', () => { updateRequirements(); feedback.textContent = ''; });
    form.addEventListener('submit', (event) => {
        updateRequirements();
        const hasAction = cards().some((card) => [...card.querySelectorAll('[data-field]')].every((field) => field.value.trim() !== ''));
        if (!hasAction && !file.files.length && !hasExistingFile) {
            event.preventDefault();
            feedback.textContent = 'Preencha uma ação 5W2H ou anexe o plano de ação em PDF.';
            feedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    renumber();
});
