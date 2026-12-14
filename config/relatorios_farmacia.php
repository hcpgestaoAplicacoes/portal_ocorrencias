<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Modelos de relatório de medicamentos e farmácia
    |--------------------------------------------------------------------------
    |
    | Cada chave é um modelo da aba "Medicamentos e farmácia" da tela de
    | gráficos e da rota index_graphics.relatorios_farmacia.imprimir.
    | A chave entra na URL, então não deve ser alterada sem ajustar os links.
    |
    | titulo        : título do cartão e do relatório impresso.
    | descricao     : texto auxiliar exibido no cartão.
    | origem_ids    : ids em `origem` (setor notificado) que o relatório
    |                 considera. Vazio = todos os setores da unidade.
    | descricao_ids : ids em `descricao_ocorrencia` que o relatório considera.
    |                 Vazio = todas as descrições.
    |
    | Dois modelos têm tratamento próprio no HomeController:
    | 'medicamentos_nao_localizados' compara com o ano anterior e abre o
    | total por setor; 'farmacovigilancia_oncologica' resume os eventos pela
    | classificação informada na ocorrência.
    |
    */

    'tipos' => [

        'medicamentos_nao_localizados' => [
            'titulo' => 'Medicamentos não localizados',
            'descricao' => 'Ocorrências de medicamentos não localizados no mês, com comparativo do ano anterior e total por setor.',
            'origem_ids' => [],
            'descricao_ids' => [],
        ],

        'farmacovigilancia_oncologica' => [
            'titulo' => 'Farmacovigilância oncológica',
            'descricao' => 'Eventos de farmacovigilância da oncologia no mês, agrupados pela classificação registrada na ocorrência.',
            'origem_ids' => [],
            'descricao_ids' => [],
        ],

    ],

];
