<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ImpressaoSolicitadaDocumentoInterno;
use App\Models\User;
use DB;
use Mail;

class SolicitacoesImpressao extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:solicitacoesImpressao';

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
        if(ImpressaoSolicitadaDocumentoInterno::where('entregue', 0)->exists()){
            $solicitacoes = ImpressaoSolicitadaDocumentoInterno::where('entregue', 0)->get();
            $sizeSolicitacoes = sizeof($solicitacoes);

            if($sizeSolicitacoes > 0){
                $usuariosQualidade = User::where('funcao_id', 3)->get();
                foreach($usuariosQualidade as $qualidade){
                    $email = $qualidade->email;
                    $userName = $qualidade->name;
                    Mail::send('email.solicitacoesImpressaoDocumento', ['userName' => $userName, 'sizeSolicitacoes' => $sizeSolicitacoes], function($m) use ($email, $userName, $sizeSolicitacoes) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Solicitações de Documentos');
                        $m->to($email);
                    });
                }
            }
        }
    }
}
