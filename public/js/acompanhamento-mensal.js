
$(document).ready(function () {

    const $responsaveis = $('#responsaveis_sinalizar');

    if (!$responsaveis.length) {
        return;
    }

    $responsaveis.select2({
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
            },
            removeAllItems: function () {
                return 'Remover todos';
            }
        }
    });

});
