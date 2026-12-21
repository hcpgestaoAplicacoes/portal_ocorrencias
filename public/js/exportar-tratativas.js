/**
 * Exportação da planilha de tratativas e justificativas.
 *
 * O formulário marcado com data-exportar-tratativas é enviado com os ids das
 * ocorrências que estão listadas na tela (as linhas escondidas por um filtro
 * ficam de fora), para a planilha trazer exatamente o que o usuário vê.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var formulario = document.querySelector('[data-exportar-tratativas]');

        if (!formulario) {
            return;
        }

        formulario.addEventListener('submit', function () {
            Array.prototype.forEach.call(
                formulario.querySelectorAll('[data-ocorrencia-exportada]'),
                function (campo) {
                    campo.remove();
                }
            );

            var linhas = document.querySelectorAll(
                '.ov-table tbody tr[data-ocorrencia-id]:not(.ov-row-hidden)'
            );
            var enviados = {};

            Array.prototype.forEach.call(linhas, function (linha) {
                var id = linha.dataset.ocorrenciaId;
                if (!id || enviados[id]) {
                    return;
                }
                enviados[id] = true;

                var campo = document.createElement('input');
                campo.type = 'hidden';
                campo.name = 'ocorrenciaId[]';
                campo.value = id;
                campo.setAttribute('data-ocorrencia-exportada', '');
                formulario.appendChild(campo);
            });
        });
    });
})();
