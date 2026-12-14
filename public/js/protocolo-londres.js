document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formProtocoloLondres');
    const groups = Array.from(document.querySelectorAll('[data-factor-group]'));
    const feedback = document.getElementById('plFormFeedback');

    function syncGroup(group) {
        const toggle = group.querySelector('[data-group-toggle]');
        const options = Array.from(group.querySelectorAll('[data-factor-option]'));
        const description = group.querySelector('[data-group-description]');
        const active = toggle.checked;

        group.classList.toggle('is-active', active);
        group.querySelector('.pl-group-state').textContent = active ? 'Selecionado' : 'Opcional';
        options.forEach(option => {
            option.disabled = !active;
            option.setCustomValidity('');
        });
        description.disabled = !active;
        description.required = active;

        if (active && options.length && !options.some(option => option.checked)) {
            options[0].setCustomValidity('Selecione ao menos um fator contribuinte.');
        }
    }

    groups.forEach(group => {
        group.querySelector('[data-group-toggle]').addEventListener('change', () => {
            syncGroup(group);
            if (feedback) feedback.textContent = '';
        });
        group.querySelectorAll('[data-factor-option]').forEach(option => {
            option.addEventListener('change', () => syncGroup(group));
        });
        syncGroup(group);
    });

    form?.addEventListener('submit', event => {
        if (!groups.some(group => group.querySelector('[data-group-toggle]').checked)) {
            event.preventDefault();
            if (feedback) feedback.textContent = 'Selecione ao menos um grupo de fatores.';
            groups[0]?.querySelector('[data-group-toggle]').focus();
            return;
        }

        groups.forEach(syncGroup);
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
        }
    });

    const rejectedModal = document.querySelector('[data-show-on-load="true"]');
    if (rejectedModal && window.bootstrap?.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(rejectedModal).show();
    }
});
