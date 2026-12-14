<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gestor;
use App\Models\User;
use App\Models\SolicitacaoDocumentoInterno;
use App\Models\OcorrenciasRegistradas;
use App\Models\ConfigAvaliacaoPeriodica;
use App\Models\Processo;
use App\Models\ClassificacaoOcorrencia;
use App\Models\ClassificacaoDano;
use App\Models\DescricaoOcorrencia;
use Mail;

class TesteController extends Controller
{
    // Teste de Corpo de Email
    public function testeEmail(){
        $email = 'lucas.figueiredo@hcpgestao.org.br';
        $gestor = Gestor::where('email', $email)->get();
        $aprovador = Gestor::where('email', $email)->get();
        // $gestor = User::where('email', $email)->get();
        $tituloDoc = 'Teste de Titulo de Documento';

        $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', 4)->get();

        $sizeSolicitacoes = 10;
        $userName = $gestor[0]->nome;
        $prazo = 7;
        $justificativa = 'Teste de Justificativa';
        $justificativaReprovacao = 'Teste de Justificativa';
        $elaborador = 'Lucas Figueiredo';
        // $aprovador = 'Lucas Figueiredo';
        $dataPublicacao = date('Y-m-d');
        $dataValidade = date('Y-m-d');
        $idDocumento = 4;
        $codigo = '003DCO';
        $ocorrencia = OcorrenciasRegistradas::where('id', 103)->get();
        $mensagem = 'asdasd asd asdksadksdka kdask kasdkas ksadks adksakd aksdka dkasdkaskd askdkas dkas dkaskd akskasd kasdaskdaskdkasd kasd asd aksdksad kaskd askdak dakdkasdas adksd kas daksdkadkadas dak dka';
        $totalOcorrencias = 4203;
        $processo = Processo::all();
        $config = ConfigAvaliacaoPeriodica::all();
        $responsavel = Gestor::where('email', $email)->get();
        $descricaoOcorrencia = DescricaoOcorrencia::all();
        $classificacaoOcorrencia = ClassificacaoOcorrencia::all();
        $classificacaoDano = ClassificacaoDano::all();
        $local = 'Páteo';
        $formato = 'Local';
        $data = date('Y-m-d');
        $hora = date('H:m:s');
        Mail::send('email.participantesEventoAdversoGrave', ['ocorrencia' => $ocorrencia, 'formato' => $formato, 'local' => $local, 'data' => $data, 'gestor' => $gestor, 'hora' => $hora], function($m) use ($email) {
            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
            $m->subject('Teste de Email');
            $m->to($email);
        });
    }
}
