/**
 * Filtro de situação da tela "Ocorrências para validação".
 *
 * As linhas da tabela são marcadas no Blade com data-situacao="aguardando"
 * (ainda sem validação da qualidade) ou data-situacao="acompanhamento"
 * (já devolvidas pelo gestor, em acompanhamento). O filtro apenas esconde as
 * linhas das demais situações, sem recarregar a página.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var filtro = document.querySelector('[data-situacao-filtro]');
        var tabela = document.querySelector('.ov-table');

        if (!filtro || !tabela) {
            return;
        }

        var opcoes = Array.prototype.slice.call(
            filtro.querySelectorAll('[data-situacao-opcao]')
        );
        var linhas = Array.prototype.slice.call(
            tabela.querySelectorAll('tbody tr[data-situacao]')
        );
        var linhaVazia = tabela.querySelector('[data-situacao-vazio]');

        function aplicar(situacao) {
            var visiveis = 0;

            linhas.forEach(function (linha) {
                var exibir = situacao === 'todas' || linha.dataset.situacao === situacao;
                linha.classList.toggle('ov-row-hidden', !exibir);
                linha.hidden = !exibir;
                if (exibir) {
                    visiveis++;
                }
            });

            opcoes.forEach(function (opcao) {
                var ativa = opcao.dataset.situacaoOpcao === situacao;
                opcao.classList.toggle('is-active', ativa);
                opcao.setAttribute('aria-pressed', ativa ? 'true' : 'false');
            });

            // A mensagem do filtro só aparece quando existem linhas na tabela,
            // para não duplicar o aviso de "nenhuma ocorrência encontrada".
            if (linhaVazia) {
                linhaVazia.hidden = !(linhas.length > 0 && visiveis === 0);
            }
        }

        opcoes.forEach(function (opcao) {
            opcao.addEventListener('click', function () {
                aplicar(opcao.dataset.situacaoOpcao || 'todas');
            });
        });

        // Permite chegar à tela já filtrada pelos cartões do resumo.
        var cartoes = document.querySelectorAll('[data-situacao-atalho]');
        Array.prototype.forEach.call(cartoes, function (cartao) {
            function acionar() {
                aplicar(cartao.dataset.situacaoAtalho || 'todas');
                filtro.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }

            cartao.addEventListener('click', acionar);
            cartao.addEventListener('keydown', function (evento) {
                if (evento.key === 'Enter' || evento.key === ' ') {
                    evento.preventDefault();
                    acionar();
                }
            });
        });

        aplicar('todas');
    });
})();
