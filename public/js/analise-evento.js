document.addEventListener('DOMContentLoaded', function () {
    if (!window.jQuery) return;

    window.jQuery('.js-select2-responsaveis').select2({
        width: '100%',
        placeholder: 'Pesquise e selecione os responsáveis',
        closeOnSelect: false,
        allowClear: true,
        language: {
            noResults: function () {
                return 'Nenhum responsável encontrado';
            },
            searching: function () {
                return 'Pesquisando...';
            }
        }
    });
});
