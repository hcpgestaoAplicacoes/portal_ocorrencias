<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Deliberações da ocorrência.
 *
 * A coluna ocorrencias_registradas.deliberacao não separa três encaminhamentos que a
 * qualidade grava como deliberação 2 ("Análise dos Fatores Contribuintes"):
 *
 *  - Análise do Evento: cria um registro em analise_fatores_contribuintes com
 *    ferramenta_analise = 3 e, quando o gestor conclui a etapa, um registro em analise_evento;
 *  - Finalizar Ocorrência: encerra a ocorrência (concluido = 1) sem nenhuma análise;
 *  - Análise dos Fatores Contribuintes: o caso restante.
 *
 * Esta classe deriva o código real da deliberação a partir desses registros, sem alterar
 * o que já está gravado nas ocorrências.
 */
class DeliberacaoOcorrencia
{
    const ACOMPANHAMENTO_MENSAL = 1;
    const ANALISE_FATORES       = 2;
    const REUNIAO_EVENTO        = 3;
    const IMPROCEDENTE          = 4;
    const FINALIZAR_OCORRENCIA  = 5;
    const ANALISE_EVENTO        = 6;

    public static function descricoes()
    {
        return [
            self::ACOMPANHAMENTO_MENSAL => 'Acompanhamento Mensal pelo Processo',
            self::ANALISE_EVENTO        => 'Análise do Evento',
            self::ANALISE_FATORES       => 'Análise dos Fatores Contribuintes',
            self::REUNIAO_EVENTO        => 'Reunião de Evento Adverso',
            self::IMPROCEDENTE          => 'Improcedente',
            self::FINALIZAR_OCORRENCIA  => 'Finalizar Ocorrência',
        ];
    }

    public static function icones()
    {
        return [
            self::ACOMPANHAMENTO_MENSAL => 'bi-calendar-check',
            self::ANALISE_EVENTO        => 'bi-clipboard-pulse',
            self::ANALISE_FATORES       => 'bi-diagram-3',
            self::REUNIAO_EVENTO        => 'bi-people',
            self::IMPROCEDENTE          => 'bi-x-circle',
            self::FINALIZAR_OCORRENCIA  => 'bi-check2-circle',
        ];
    }

    public static function descricao($codigo)
    {
        return self::descricoes()[(int) $codigo] ?? 'Sem deliberação';
    }

    public static function icone($codigo)
    {
        return self::icones()[(int) $codigo] ?? 'bi-dash-circle';
    }

    public static function codigos()
    {
        return array_keys(self::descricoes());
    }

    // Expressão SQL que resolve o código da deliberação de cada ocorrência.
    public static function expressaoSql($tabela = 'ocorrencias_registradas')
    {
        return 'CASE'
            .' WHEN '.$tabela.'.deliberacao = '.self::ANALISE_FATORES
            .' AND (EXISTS (SELECT 1 FROM analise_fatores_contribuintes afc_del'
            .' WHERE afc_del.ocorrencia_id = '.$tabela.'.id AND afc_del.ferramenta_analise = 3)'
            .' OR EXISTS (SELECT 1 FROM analise_evento ae_del WHERE ae_del.ocorrencia_id = '.$tabela.'.id))'
            .' THEN '.self::ANALISE_EVENTO
            .' WHEN '.$tabela.'.deliberacao = '.self::ANALISE_FATORES
            .' AND '.$tabela.'.concluido = 1'
            .' AND NOT EXISTS (SELECT 1 FROM analise_fatores_contribuintes afc_fin'
            .' WHERE afc_fin.ocorrencia_id = '.$tabela.'.id)'
            .' THEN '.self::FINALIZAR_OCORRENCIA
            .' ELSE '.$tabela.'.deliberacao'
            .' END';
    }

    // Coluna derivada para usar no select das consultas de listagem.
    public static function selectSql($alias = 'deliberacao_codigo', $tabela = 'ocorrencias_registradas')
    {
        return DB::raw('('.self::expressaoSql($tabela).') as '.$alias);
    }
}
