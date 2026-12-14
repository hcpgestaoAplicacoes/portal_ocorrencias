<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SolicitacaoDocumentoInterno;
use App\Models\DocumentoInterno;
use App\Models\User;
use Mail;


class ValidadeDoc extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:validadeDoc';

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
        $hoje = date('Y-m-d');
        $qualidade = User::where('funcao_id', 3)->get();

        // Procura Documentos Que Estejam Faltando 30 Dias para o Vencimento
        $antesVencimento = date('Y-m-d', strtotime($hoje. ' + 30 days'));
        $documentosInternosAv = DocumentoInterno::join('solicitacao_documento_interno as sol_doc', 'sol_doc.id', '=', 'documento_interno.solicitacao_documento_id')
                            ->select('documento_interno.*', 'sol_doc.codigo as codigo', 'sol_doc.titulo_documento as titulo', 'sol_doc.processo_id as processo')
                            ->where('documento_interno.validade', '<', $antesVencimento)->where('documento_interno.status', 1)->get();
                  
        // Envia Email para Todos da Qualidade Informando Sobre o Vencimento do Documento Dentro de 30 Dias
        foreach($qualidade as $quali){
            $email = $quali->email;
            foreach($documentosInternosAv as $documento){
                $documentoInterno = DocumentoInterno::join('solicitacao_documento_interno as sol_doc', 'sol_doc.id', '=', 'documento_interno.solicitacao_documento_id')
                            ->select('documento_interno.*', 'sol_doc.codigo as codigo', 'sol_doc.titulo_documento as titulo', 'sol_doc.processo_id as processo')
                            ->where('documento_interno.id', $documento->id)->get();
                Mail::send('email.avisoVencimentoDocumentoInterno', ['documentoInterno' => $documentoInterno], function($m) use ($email, $documentoInterno) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Aviso de Vencimento - Documento Interno');
                    $m->to($email);
                });
            }
        }

        // Procura Documentos Internos Fora da Data de Validade
        $documentosInternos = DocumentoInterno::join('solicitacao_documento_interno as sol_doc', 'sol_doc.id', '=', 'documento_interno.solicitacao_documento_id')
                            ->select('documento_interno.*', 'sol_doc.codigo as codigo', 'sol_doc.titulo_documento as titulo', 'sol_doc.processo_id as processo')
                            ->where('documento_interno.validade', '<', $hoje)->where('documento_interno.status', 1)->get();
        
        // Tira Documento do "Ar" e Envia Email para Todos da Qualidade Informando Sobre o Vencimento
        foreach($qualidade as $quali){
            $email = $quali->email;
            foreach($documentosInternos as $documento){
                $doc = DocumentoInterno::find($documento->id)->update(array('status', 2));
                $documentoInterno = DocumentoInterno::join('solicitacao_documento_interno as sol_doc', 'sol_doc.id', '=', 'documento_interno.solicitacao_documento_id')
                            ->select('documento_interno.*', 'sol_doc.codigo as codigo', 'sol_doc.titulo_documento as titulo', 'sol_doc.processo_id as processo')
                            ->where('documento_interno.id', $documento->id)->get();
                Mail::send('email.vencimentoDocumentoInterno', ['documentoInterno' => $documentoInterno], function($m) use ($email, $documentoInterno) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Vencimento - Documento Interno');
                    $m->to($email);
                });
            }
        }
    }
}
