document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formCincoPorques');
    if (!form) return;

    const steps = [...form.querySelectorAll('[data-why-step]')];
    const feedback = document.getElementById('cpFormFeedback');

    function updateStep(step) {
        const question = step.querySelector('[data-why-question]');
        const answer = step.querySelector('[data-why-answer]');
        const cause = step.querySelector('[data-root-cause]');
        const hasQuestion = question.value.trim() !== '';
        const hasAnswer = answer.value.trim() !== '';
        const complete = hasQuestion && hasAnswer;

        question.required = hasAnswer;
        answer.required = hasQuestion;
        cause.disabled = !complete;
        if (!complete) cause.checked = false;

        step.classList.toggle('is-complete', complete);
        step.classList.toggle('is-root', cause.checked);
        step.querySelector('[data-step-status]').textContent = cause.checked ? 'Causa raiz' : complete ? 'Preenchida' : 'A preencher';
    }

    steps.forEach((step) => {
        step.querySelectorAll('[data-why-question], [data-why-answer]').forEach((input) => {
            input.addEventListener('input', () => {
                updateStep(step);
                feedback.textContent = '';
            });
        });
        step.querySelector('[data-root-cause]').addEventListener('change', () => {
            updateStep(step);
            feedback.textContent = '';
        });
        updateStep(step);
    });

    form.addEventListener('submit', (event) => {
        steps.forEach(updateStep);
        if (!steps.some((step) => step.querySelector('[data-root-cause]').checked)) {
            event.preventDefault();
            feedback.textContent = 'Preencha uma etapa e marque pelo menos uma resposta como causa raiz.';
            feedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
