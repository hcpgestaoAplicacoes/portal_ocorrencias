<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Setores do relatório de gestão de risco
    |--------------------------------------------------------------------------
    |
    | Cada item é um setor do panorama mensal da tela de gráficos
    | ("Gestão de risco por setor") e do relatório impresso.
    |
    | titulo     : nome exibido no relatório e usado para gerar a chave das
    |              análises salvas em gestao_risco_analises.setor_chave
    |              (Str::slug do título — mudar o título desvincula as
    |              análises já gravadas).
    | origem_id  : id em `origem` do setor notificado. Use null enquanto o
    |              setor ainda não tiver cadastro; ele aparece no filtro como
    |              "ID pendente" e sem dados.
    | origem_ids : opcional. Quando o setor reúne vários cadastros de `origem`,
    |              liste todos aqui. Omitido, vale apenas o origem_id.
    |
    | Os setores só entram no relatório de uma unidade se os ids estiverem
    | cadastrados em `origem` para aquela unidade.
    |
    | Exemplo:
    | [
    |     'titulo' => 'Farmácia',
    |     'origem_id' => 235,
    |     'origem_ids' => [235, 236, 237, 238],
    | ],
    |
    */

    'setores' => [
        //
    ],

];
