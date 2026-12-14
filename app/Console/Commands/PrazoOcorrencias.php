<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OcorrenciasRegistradas;
use App\Models\Gestor;
use App\Models\ClassificacaoDano;
use App\Models\ClassificacaoOcorrencia;
use App\Models\DescricaoOcorrencia;
use DB;
use Mail;

class PrazoOcorrencias extends Command
{
    protected $signature = 'portalQualidade:cron'; 

    protected $description = 'Command description';
    
    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $hoje = date('Y-m-d');
        $ocorrenciasAnalise = DB::table('ocorrencias_registradas')
            ->leftjoin('analise_fatores_contribuintes', 'analise_fatores_contribuintes.ocorrencia_id', '=', 'ocorrencias_registradas.id')
            ->select('ocorrencias_registradas.*', 'analise_fatores_contribuintes.prazo')
            ->where('ocorrencias_registradas.concluido', '!=', 1)
            ->where('analise_fatores_contribuintes.prazo', '<', $hoje)
            ->get();
        foreach($ocorrenciasAnalise as $ocorrencia){
            $ocorr = OcorrenciasRegistradas::find($ocorrencia->id);
            $ocorr->update(array('status' => 3));
            $gestor = Gestor::where('id', $ocorrencia->gestor)->get();
            $email = $gestor[0]->email;
            $ocorrencia = OcorrenciasRegistradas::where('id', $ocorrencia->id)->get();
            $email2 = 'ilton.albuquerque@hcpgestao.org.br';
            // Email informando Atraso de Ocorrência aos Gestores
            Mail::send('email.ocorrenciaAtrasada', ['ocorrencia' => $ocorrencia], function($m) use ($email, $email2,$ocorrencia) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Portal de Ocorrências - OCORRÊNCIA ATRASADA');
                $m->to($email);
                $m->cc($email2);
            });
        }

        $ocorrenciasAtrasadas = OcorrenciasRegistradas::where('status', 3)->get();

        foreach($ocorrenciasAtrasadas as $ocorre){
            $date = $ocorre->updated_at;
            $ocorrencia = OcorrenciasRegistradas::where('id', $ocorre->id)->get();
            $gestor = Gestor::where('id', $ocorrencia[0]->gestor)->get();
            $classificacao_dano = ClassificacaoDano::where('id', $ocorre->classificacao_dano_id)->get();
            $classificacao_ocorrencia = ClassificacaoOcorrencia::where('id', $ocorre->classificacao_ocorrencia_id)->get();
            $ocorrenciaDesc = DescricaoOcorrencia::where('id', $ocorre->descricao_id)->get();
            $email2 = 'ilton.albuquerque@hcpgestao.org.br';
            $emailGestor = $gestor[0]->email;
            
            // Email de Aviso Aos Gestores,
            // Informando que a Ocorrência Atrasada será Finalizada por Falta de Devolutiva Após uma Semana.
            $dataAtrasoGestor = date('Y-m-d', strtotime($date. ' + 83 days'));
            if($hoje == $dataAtrasoGestor){
                Mail::send('email.ocorrenciaEncerradaPreviaGestor', ['ocorrencia' => $ocorrencia, 'gestor' => $gestor, 'classificacao_dano' => $classificacao_dano,'classificacao_ocorrencia' => $classificacao_ocorrencia, 'ocorrenciaDesc' => $ocorrenciaDesc], function($m) use ($email2, $ocorrencia, $gestor, $classificacao_dano, $ocorrenciaDesc, $classificacao_ocorrencia) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Aviso de Pendência - 7 Dias para Encerramento');
                    $m->to($emailGestor);
                });
            }
            
            if($ocorrencia[0]->unidade_id == 2){
                $email = 'gestaoderisco@hmr.org.br';
                // Email para a A Gestão de Risco Encerrar a Ocorrência Atrasada a 90 dias ou mais
                $dataAtraso = date('Y-m-d', strtotime($date. ' + 90 days'));
                if($hoje >= $dataAtraso){
                    Mail::send('email.ocorrenciaAtrasada2', ['ocorrencia' => $ocorrencia, 'gestor' => $gestor, 'classificacao_dano' => $classificacao_dano,'classificacao_ocorrencia' => $classificacao_ocorrencia, 'ocorrenciaDesc' => $ocorrenciaDesc], function($m) use ($email, $ocorrencia, $gestor, $classificacao_dano, $ocorrenciaDesc, $classificacao_ocorrencia) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Encerramento de Ocorrência '.$ocorrencia[0]->numero.' - Atraso de 90 Dias');
                        $m->to($email);
                    });
                }
            } else {
                $qualidade = User::where('funcao_id', 3)->where('unidade_id', $ocorrencia[0]->unidade_id)->get();
                $email = $qualidade[0]->email;
                $dataAtraso = date('Y-m-d', strtotime($date. ' + 90 days'));
                if($hoje >= $dataAtraso){
                    Mail::send('email.ocorrenciaAtrasada2', ['ocorrencia' => $ocorrencia, 'gestor' => $gestor, 'classificacao_dano' => $classificacao_dano,'classificacao_ocorrencia' => $classificacao_ocorrencia, 'ocorrenciaDesc' => $ocorrenciaDesc], function($m) use ($email, $ocorrencia, $gestor, $classificacao_dano, $ocorrenciaDesc, $classificacao_ocorrencia) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Encerramento de Ocorrência '.$ocorrencia[0]->numero.' - Atraso de 90 Dias');
                        $m->to($email);
                    });
                }
            }
        }
    }
}
