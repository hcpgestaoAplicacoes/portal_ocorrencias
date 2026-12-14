<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ConfigAvaliacaoPeriodica;
use App\Models\OcorrenciasRegistradas;
use App\Models\Processo;
use App\Models\Ocorrencia;
use App\Models\DescricaoOcorrencia;
use DB;
use Mail;

class ConfigSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:configSystem';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $config = ConfigAvaliacaoPeriodica::where('id', 1)->get();
        $hoje = date('Y-m-d');
        $dataFimPeriodo = date('Y-m-d', strtotime($hoje. ' - '.$config[0]->periodo.' days'));

        $completamenteIguais = DB::table('ocorrencias_registradas')
                ->select('processo_id', 'ocorrencia_id', 'descricao_id',DB::raw('COUNT(*) as total_ocorrencias'))
                ->whereBetween('data_ocorrencia', [$dataFimPeriodo, $hoje])
                ->where(function($q){
                    $q->where('classificacao_ocorrencia_id', 2)->orWhere('classificacao_ocorrencia_id', 3);
                })
                ->groupBy('processo_id', 'ocorrencia_id', 'descricao_id')
                ->having('total_ocorrencias', '>=', $config[0]->quantidade)
                ->orderBy('processo_id')
                ->orderBy('ocorrencia_id')
                ->get();
        $ocorrenciaSemelhante = DB::table('ocorrencias_registradas')
                ->select('processo_id', 'ocorrencia_id',DB::raw('COUNT(*) as total_ocorrencias'))
                ->whereBetween('data_ocorrencia', [$dataFimPeriodo, $hoje])
                ->where(function($q){
                    $q->where('classificacao_ocorrencia_id', 2)->orWhere('classificacao_ocorrencia_id', 3);
                })
                ->groupBy('processo_id', 'ocorrencia_id')
                ->having('total_ocorrencias', '>=', $config[0]->quantidade)
                ->orderBy('processo_id')
                ->orderBy('ocorrencia_id')
                ->get();
        $descricaoSemelhante = DB::table('ocorrencias_registradas')
            ->select('processo_id', 'descricao_id',DB::raw('COUNT(*) as total_ocorrencias'))
            ->whereBetween('data_ocorrencia', [$dataFimPeriodo, $hoje])
            ->where(function($q){
                $q->where('classificacao_ocorrencia_id', 2)->orWhere('classificacao_ocorrencia_id', 3);
            })
            ->groupBy('processo_id', 'descricao_id')
            ->having('total_ocorrencias', '>=', $config[0]->quantidade)
            ->orderBy('processo_id')
            ->orderBy('ocorrencia_id')
            ->get();
        $email = 'gestaoderisco@hmr.org.br';
        $email2 = 'lucas.figueiredo@hcpgestao.org.br';

        // Condição Geral de Disparo de Emails:
        // 1 - A ocorrência precisa estar dentro do período
        // 2 - A ocorrência precisa ser do tipo Near Miss ou Circunstância de Risco
        // 3 - A ocorrência registrada pelo setor X precisa atingir a quantidade definida nas Configurações do Sistema (Tabela: ConfigAvaliacaoPeriodica)


        // Dispara Email das Ocorrências Completamente iguais
        foreach($completamenteIguais as $c){
            $processo = Processo::where('id', $c->processo_id)->get();
            $ocorrencia = Ocorrencia::where('id', $c->ocorrencia_id)->get();
            $descricaoOcorrencia = DescricaoOcorrencia::where('id', $c->descricao_id)->get();
            $totalOcorrencias = $c->total_ocorrencias;
            Mail::send('email.avaliacaoPeriodica', ['processo' => $processo, 'ocorrencia' => $ocorrencia, 'descricaoOcorrencia' => $descricaoOcorrencia, 'totalOcorrencias' => $totalOcorrencias, 'config' => $config], function($m) use ($email, $ocorrencia, $processo, $descricaoOcorrencia, $totalOcorrencias, $config) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Avaliação Periódica');
                $m->to($email);
            });
        }

        // Dispara Quando apenas a Ocorrênca é Semelhante
        foreach($ocorrenciaSemelhante as $ocorr){
            $processo = Processo::where('id', $ocorr->processo_id)->get();
            $ocorrencia = Ocorrencia::where('id', $ocorr->ocorrencia_id)->get();
            $totalOcorrencias = $ocorr->total_ocorrencias;
            Mail::send('email.avaliacaoPeriodica', ['processo' => $processo, 'ocorrencia' => $ocorrencia, 'totalOcorrencias' => $totalOcorrencias, 'config' => $config], function($m) use ($email, $ocorrencia, $processo, $totalOcorrencias, $config) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Avaliação Periódica');
                $m->to($email);
            });
        }

        // Dispara quando apenas a Descrição da Ocorrência é semelhante
        foreach($descricaoSemelhante as $descS){
            $processo = Processo::where('id', $descS->processo_id)->get();
            $descricaoOcorrencia = DescricaoOcorrencia::where('id', $descS->descricao_id)->get();
            $totalOcorrencias = $descS->total_ocorrencias;
            Mail::send('email.avaliacaoPeriodica', ['processo' => $processo, 'descricaoOcorrencia' => $descricaoOcorrencia, 'totalOcorrencias' => $totalOcorrencias, 'config' => $config], function($m) use ($email, $processo, $descricaoOcorrencia, $totalOcorrencias, $config) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Avaliação Periódica');
                $m->to($email);
            });
        }

        
    }
}
