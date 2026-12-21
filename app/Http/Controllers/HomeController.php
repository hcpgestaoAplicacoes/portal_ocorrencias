<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassificacaoDano;
use App\Models\ClassificacaoOcorrencia;
use App\Models\DescricaoOcorrencia;
use App\Models\Notificacao;
use App\Models\Ocorrencia;
use App\Models\Origem;
use App\Models\Processo;
use App\Models\TipoIncidente;
use App\Models\ProcessoTipoIncidente;
use App\Models\ProblemaTipoIncidente;
use App\Models\OcorrenciasRegistradas;
use App\Models\User;
use App\Models\Gestor;
use App\Models\AnaliseFatoresContribuintes;
use App\Models\ValidacaoOcorrencias;
use App\Models\ValidacaoAcompanhamentoMensal;
use App\Models\CincoPorques;
use App\Models\CincoWDoisH;
use App\Models\ProtocoloLondres;
use App\Models\RecomendacoesProtocoloLondres;
use App\Models\ComplementoProtocoloLondres;
use App\Models\ArquivoCWDH;
use App\Models\AprovacaoOcorrencia;
use App\Models\Unidades;
use App\Models\AnaliseEvento;
use App\Models\AcompanhamentoMensal;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $unidade  = Unidades::where('id', Auth::user()->unidade_id)->get();
        $dataAlvo = now()->addDays(30);

        $ocorrenciasAnalise2 = DB::table('ocorrencias_registradas')
            ->leftjoin('analise_fatores_contribuintes', 'analise_fatores_contribuintes.ocorrencia_id', '=', 'ocorrencias_registradas.id')
            ->select('ocorrencias_registradas.id as ID', 'ocorrencias_registradas.*','analise_fatores_contribuintes.*')
            ->where('ocorrencias_registradas.concluido', '!=', 1)
            ->where('analise_fatores_contribuintes.prazo', '>', $dataAlvo)
            ->where('ocorrencias_registradas.unidade_id', $unidade[0]->id)
            ->get();
    
        foreach($ocorrenciasAnalise2 as $ocorrencia){ 
            $ocorr = OcorrenciasRegistradas::find($ocorrencia->ID);
            $ocorr->update(array('status' => 3));
        } 
        
        $ocorrenciasMensal2 = DB::table('ocorrencias_registradas')
            ->leftjoin('acompanhamento_mensal', 'acompanhamento_mensal.ocorrencia_id', '=', 'ocorrencias_registradas.id')
            ->select('ocorrencias_registradas.id as ID', 'ocorrencias_registradas.*','acompanhamento_mensal.*')
            ->where('ocorrencias_registradas.concluido', '!=', 1)
            ->where('acompanhamento_mensal.data_revisao', '>', $dataAlvo)
            ->where('ocorrencias_registradas.unidade_id', $unidade[0]->id)
            ->get(); 
        $qtd = sizeof($ocorrenciasMensal2);
        if($qtd > 0) {
            foreach($ocorrenciasMensal2 as $ocorrencia){
                $ocorr = OcorrenciasRegistradas::find($ocorrencia->ID);
                $ocorr->update(array('status' => 3));
            }
        }

        $ocorrenciasAnalise = DB::table('ocorrencias_registradas')
            ->join('analise_fatores_contribuintes', 'analise_fatores_contribuintes.ocorrencia_id', '=', 'ocorrencias_registradas.id')
            ->join('classificacao_ocorrencia', 'classificacao_ocorrencia.id', '=', 'ocorrencias_registradas.classificacao_ocorrencia_id')
            ->select('ocorrencias_registradas.*', 'analise_fatores_contribuintes.prazo as prazo', 'classificacao_ocorrencia.descricao as descricaoCO')
            ->where('ocorrencias_registradas.status', 3)
            ->where('ocorrencias_registradas.concluido', '!=', 1)
            ->where('ocorrencias_registradas.unidade_id', $unidade[0]->id)
            ->get();
       
        $ocorrenciasMensal = DB::table('ocorrencias_registradas')
            ->join('acompanhamento_mensal', 'acompanhamento_mensal.ocorrencia_id', '=', 'ocorrencias_registradas.id')
            ->join('classificacao_ocorrencia', 'classificacao_ocorrencia.id', '=', 'ocorrencias_registradas.classificacao_ocorrencia_id')
            ->select('ocorrencias_registradas.id as ID', 'ocorrencias_registradas.*', 'acompanhamento_mensal.data_revisao as prazo', 'classificacao_ocorrencia.descricao as descricaoCO')
            ->where('ocorrencias_registradas.status', 3)
            ->where('ocorrencias_registradas.concluido', '!=', 1)
            ->where('ocorrencias_registradas.unidade_id', $unidade[0]->id)
            ->get();
            
        foreach($ocorrenciasMensal as $ocorrencia){
            $ocorr = OcorrenciasRegistradas::find($ocorrencia->ID);
            $ocorr->update(array('status' => 1));
            $ocorr->update(array('concluido' => 1));
        }
        
        $ocorrenciasMensal = DB::table('ocorrencias_registradas')
            ->join('acompanhamento_mensal', 'acompanhamento_mensal.ocorrencia_id', '=', 'ocorrencias_registradas.id')
            ->join('classificacao_ocorrencia', 'classificacao_ocorrencia.id', '=', 'ocorrencias_registradas.classificacao_ocorrencia_id')
            ->select('ocorrencias_registradas.*', 'acompanhamento_mensal.data_revisao as prazo', 'classificacao_ocorrencia.descricao as descricaoCO')
            ->where('ocorrencias_registradas.status', 3)
            ->where('ocorrencias_registradas.concluido', '!=', 1)
            ->where('ocorrencias_registradas.unidade_id', $unidade[0]->id)
            ->get();
        
        $repetidas = DB::table('ocorrencias_registradas')
            ->select('unidade', 'descricao_evento', DB::raw('COUNT(*) as total'), 'data_relato','data_ocorrencia','processo_id','origem_id','notificacao_id','descricao_id','classificacao_ocorrencia_id','data_acao_corretiva', DB::raw('GROUP_CONCAT(numero) as ids_ocorrencias'), DB::raw('GROUP_CONCAT(id) as id_ocorrencias'))
            ->groupBy('unidade', 'descricao_evento', 'data_relato','data_ocorrencia','processo_id','origem_id','notificacao_id','descricao_id','classificacao_ocorrencia_id','data_acao_corretiva')
            ->where('status', '=', 0)->where('concluido', '=', 0)->where('unidade', $unidade[0]->nome)
            ->having('total', '>', 1)
            ->get();
            
        $qtd = sizeof($repetidas);
        
        $gestores = Gestor::all();
        return view('home', compact('unidade', 'ocorrenciasAnalise', 'ocorrenciasMensal', 'gestores', 'repetidas', 'qtd'));
    }

    public function home_cadastros()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('home_cadastros', compact('unidade'));
    }

    public function tela_ocorrencia_novo()
    {
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->get();
        $notificacao = Notificacao::all();
        $ocorrencia  = Ocorrencia::all();
        $origem = Origem::orderBy('descricao', 'asc')->get();
        $processo    = Processo::orderBy('descricao', 'asc')->get();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        return view('nova_ocorrencia', compact('classificacao_dano','classificacao_ocorrencia','descricao_ocorrencia',
                    'notificacao','ocorrencia','origem','processo','tipo_incidentes','processo_tipo_incidentes','problema_tipo_incidentes'));
    }

    public function store_ocorrencia_novo(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(),[
            'data_ocorrencia' => 'required',
            'data_relato' => 'required',
            'processo_id' => 'required',
            'origem_id' => 'required',
            'notificacao_id' => 'required',
            'ocorrencia_id' => 'required',
            'descricao_id' => 'required',
            'descricao_evento' => 'required',
            'acao_corretiva' => 'required',
            'data_acao_corretiva' => 'required',
            'classificacao_ocorrencia_id' => 'required'
        ]);

        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        }

        $input['unidade'] = 'Hospital da Mulher do Recife';
        $id = OcorrenciasRegistradas::max('id');
        $id++;
        $ano = date('Y');
        $input['numero'] = 'HMR'.$id.'/'.$ano;

        $anexo 	  = $_FILES['anexo']['name'];
		$extensao = pathinfo($anexo, PATHINFO_EXTENSION);

        if(!$anexo){
            $ocorrencias = OcorrenciasRegistradas::create($input);
            $validator = 'Ocorrência Cadastrada com Sucesso.';
            return redirect()->route('home')
                ->withErrors($validator);
        }

        if($extensao == 'pdf' || $extensao == 'jpg' || $extensao == 'png'){
            $request->file('anexo')->move('../public/storage/ocorrencias/anexos/', $anexo);
            $input['anexo'] = $anexo;
            $ocorrencias = OcorrenciasRegistradas::create($input);
            $validator = 'Ocorrência Cadastrada com Sucesso.';
            return redirect()->route('home')
                ->withErrors($validator);
        } else {
            $validator = 'O ANEXO DEVE SER ENVIADO NO FORMATO PDF, JPG ou PNG';
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        }
    }


    public function visualizarOcorrencia($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $ocorrenciasReg = OcorrenciasRegistradas::all();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $ocorren     = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $users    = User::all();
        //$gestores = Gestor::where('status', 'Ativo')->get();
        $gestores = Gestor::orderBy('nome', 'asc')->where('unidade_id', $ocorrencia[0]->unidade_id)->where('status', 'Ativo')->get();
        $dataValidacao = ValidacaoOcorrencias::where('ocorrencia_id', $id)->get();
        $aprovacao = AprovacaoOcorrencia::where('ocorrencia_id', $id)->get();
        $qtdAp     = sizeof($aprovacao); 
        $analise_evento = AnaliseEvento::where('ocorrencia_id', $id)->get();
        $analiseFC = AnaliseFatoresContribuintes::where('ocorrencia_id', $id)->get();
        if($qtdAp == 0) { $qtd = 0; } else { $qtd = 1; }
        if($ocorrencia[0]->deliberacao == 1){
            $validacaoGestor = ValidacaoAcompanhamentoMensal::where('ocorrencia_id', $id)->get();
            $acompanhamentoM = AcompanhamentoMensal::where('ocorrencia_id', $id)->get();
            return view('fluxo_qualidade/qualidade/visualizarOcorrencia', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'gestores', 'dataValidacao', 'validacaoGestor','aprovacao','qtd','analise_evento','acompanhamentoM','analiseFC'));
        } elseif($ocorrencia[0]->deliberacao == 2){
            $analiseFatores = AnaliseFatoresContribuintes::where('ocorrencia_id', $id)->get();
            $porques = CincoPorques::where('ocorrencia_id', $id)->get();
            $cincoW = CincoWDoisH::where('ocorrencia_id', $id)->get();
            $arquivo = ArquivoCWDH::where('ocorrencia_id', $id)->get();
            $protocoloLondres = ProtocoloLondres::where('ocorrencia_id', $id)->get();
            $recomendacoesProt = RecomendacoesProtocoloLondres::where('ocorrencia_id', $id)->get();
            $complementoProt = ComplementoProtocoloLondres::where('ocorrencia_id', $id)->get();
            return view('fluxo_qualidade/qualidade/visualizarOcorrencia', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'gestores', 'dataValidacao', 'analiseFatores', 'porques', 'cincoW', 'arquivo', 'protocoloLondres', 'recomendacoesProt', 'complementoProt','aprovacao','qtd','analise_evento','analiseFC'));
        } elseif($ocorrencia[0]->deliberacao == 3){
            $porques = CincoPorques::where('ocorrencia_id', $id)->get();
            $cincoW = CincoWDoisH::where('ocorrencia_id', $id)->get();
            $arquivo = ArquivoCWDH::where('ocorrencia_id', $id)->get();
            $protocoloLondres = ProtocoloLondres::where('ocorrencia_id', $id)->get();
            $recomendacoesProt = RecomendacoesProtocoloLondres::where('ocorrencia_id', $id)->get();
            $complementoProt = ComplementoProtocoloLondres::where('ocorrencia_id', $id)->get();
            return view('fluxo_qualidade/qualidade/visualizarOcorrencia', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'gestores', 'dataValidacao', 'protocoloLondres', 'recomendacoesProt', 'complementoProt', 'porques', 'cincoW', 'arquivo','aprovacao','qtd','analise_evento','analiseFC'));
        }
        // Ocorrências ainda sem deliberação (ou com um código fora da lista) também
        // precisam abrir: é por esta tela que a qualidade altera e reencaminha o registro.
        return view('fluxo_qualidade/qualidade/visualizarOcorrencia', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'gestores', 'dataValidacao','aprovacao','qtd','analise_evento','analiseFC'));
    }
    
    public function statusOcorrenciaStore($id, Request $request)
    {
        $input = $request->all();
        if ($request->input('status') == null) {
            $valida = 'Selecione um Status';
            return redirect()->back()->withErrors($valida);
        } else { 
            $status = $request->input('status');
            $oco_selecionada = OcorrenciasRegistradas::where('id', $id)->get();
            // Quando o formulário não traz responsável (ex.: marcar como improcedente),
            // o gestor atual da ocorrência é mantido.
            $responsavelId = $input['responsavel'] ?? $oco_selecionada[0]->gestor;
            $gestor = Gestor::where('id', $responsavelId)->get();
            if($gestor->isEmpty()){
                return redirect()->back()->withErrors('Selecione o gestor responsável pela ocorrência.');
            }
            $responsavel = $gestor;
            $email = $gestor[0]->email;
            $mensagem = $request->input('mensagem');
            $input['deliberacao_ocorrencia'] = $request->input('deliberacao_ocorrencia');
            $input['setor'] = $request->input('setor');
            if ($status == 1) {
                OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 1, 'concluido' => 2, 'status' => 2, 'gestor' => $gestor[0]->id));
                $input['deliberacao_ocorrencia'] = 1;
                $input['setor'] = 2;
                Mail::send('email.acompanhamentoMensal', ['ocorrencia' => $oco_selecionada, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $oco_selecionada, $mensagem, $responsavel) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Portal de Ocorrências - Ocorrência: '.$oco_selecionada[0]->numero);
                    $m->to($email);
                });
            } else if ($status == 2) {
                OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 2, 'concluido' => 2, 'status' => 2, 'gestor' => $gestor[0]->id));
                $input['deliberacao_ocorrencia'] = 2;
                $input['setor'] = 2;
                Mail::send('email.analiseFatoresContribuintes', ['ocorrencia' => $oco_selecionada, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $oco_selecionada, $mensagem, $responsavel) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Portal de Ocorrências - Ocorrência: '.$oco_selecionada[0]->numero);
                    $m->to($email);
                });
            } else if ($status == 3) {
                OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 3, 'concluido' => 2, 'status' => 2, 'gestor' => $gestor[0]->id));
                $input['deliberacao_ocorrencia'] = 3;
                $input['setor'] = 2;
                Mail::send('email.eventoAdversoGrave', ['gestor' => $gestor, 'ocorrencia' => $oco_selecionada, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $responsavel, $oco_selecionada, $mensagem, $gestor) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Portal de Ocorrências - Ocorrência: '.$oco_selecionada[0]->numero);
                    $m->to($email);
                });
            } else if ($status == 4) {
                OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 2, 'concluido' => 2, 'status' => 2, 'gestor' => $gestor[0]->id));
                $input['deliberacao_ocorrencia'] = 2;
                $input['setor'] = 2;
                Mail::send('email.analiseEvento', ['ocorrencia' => $oco_selecionada, 'mensagem' => $mensagem, 'responsavel' => $responsavel, 'email' => $email], function($m) use ($email, $oco_selecionada, $mensagem, $responsavel) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Portal de Ocorrências - Ocorrência: '.$oco_selecionada[0]->numero);
                    $m->to($email);
                });
            } else if ($status == 5) {
                OcorrenciasRegistradas::where('id', $id)->update(array('concluido' => 1, 'deliberacao' => 4, 'status' => 4, 'gestor' => $gestor[0]->id));
                $input['deliberacao_ocorrencia'] = 4;
                $input['setor'] = 2;
            }
            $input['ocorrencia_id'] = $id;
            $validacao = ValidacaoOcorrencias::create($input);
            return redirect()->route('home');
        }
    }
    
    public function graphics()
    {
        $id_unidade = Auth::user()->unidade_id;
        $chartSetorNotificante = DB::table('ocorrencias_registradas')
            ->join('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
            ->select(
                'ocorrencias_registradas.processo_id', 
                DB::raw('count(*) as total'), 
                'processo.descricao as descricao'
            )
            ->where('ocorrencias_registradas.unidade_id', $id_unidade)
            ->groupBy('ocorrencias_registradas.processo_id', 'processo.descricao')
            ->get();           
        $mes = null;
        $ano = null;
        return view('graphics', compact('chartSetorNotificante', 'mes', 'ano'));
    }
    
    public function pesq_graphics(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
            $chartSetorNotificante = DB::table('ocorrencias_registradas')
                ->join('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                ->select(
                    'ocorrencias_registradas.processo_id', 
                    DB::raw('count(*) as total'), 
                    'processo.descricao as descricao'
                )
                ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                ->groupBy('ocorrencias_registradas.processo_id', 'processo.descricao')
                ->get();        
        } else {
            $chartSetorNotificante = DB::table('ocorrencias_registradas')
                ->join('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                ->select(
                    'ocorrencias_registradas.processo_id', 
                    DB::raw('count(*) as total'), 
                    'processo.descricao as descricao'
                )
                ->whereMonth('ocorrencias_registradas.data_relato', $mes)
                ->whereYear('ocorrencias_registradas.data_relato', $ano)
                ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                ->groupBy('ocorrencias_registradas.processo_id', 'processo.descricao')
                ->get();        
        } 
        return view('graphics', compact('chartSetorNotificante', 'mes', 'ano'));
    }

    public function graphics2()
    {
        $id_unidade = Auth::user()->unidade_id;
        $chartSetorNotificado = DB::table('ocorrencias_registradas')
            ->join('processo', 'ocorrencias_registradas.origem_id', '=', 'processo.id')
            ->select(
                'ocorrencias_registradas.origem_id', 
                DB::raw('count(*) as total'), 
                'processo.descricao as descricao'
            )
            ->where('ocorrencias_registradas.unidade_id', $id_unidade)
            ->groupBy('ocorrencias_registradas.origem_id', 'processo.descricao')
            ->get();
        $mes = null;
        $ano = null;
        return view('graphics2', compact('chartSetorNotificado', 'mes', 'ano'));
    }
    
    public function pesq_graphics2(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
            $chartSetorNotificado = DB::table('ocorrencias_registradas')
                ->join('processo', 'ocorrencias_registradas.origem_id', '=', 'processo.id')
                ->select(
                    'ocorrencias_registradas.origem_id', 
                    DB::raw('count(*) as total'), 
                    'processo.descricao as descricao'
                )
                ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                ->groupBy('ocorrencias_registradas.origem_id', 'processo.descricao')
                ->get();
        } else {
            $chartSetorNotificado = DB::table('ocorrencias_registradas')
                ->join('processo', 'ocorrencias_registradas.origem_id', '=', 'processo.id')
                ->select(
                    'ocorrencias_registradas.origem_id', 
                    DB::raw('count(*) as total'), 
                    'processo.descricao as descricao'
                )
                ->whereMonth('ocorrencias_registradas.data_relato', $mes)
                ->whereYear('ocorrencias_registradas.data_relato', $ano)
                ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                ->groupBy('ocorrencias_registradas.origem_id', 'processo.descricao')
                ->get();
        }
        

        return view('graphics2', compact('chartSetorNotificado', 'mes', 'ano'))
        ->withInput(session()->flashInput($request->input()));
    }

    public function graphics3()
    {
        $id_unidade = Auth::user()->unidade_id;
        $setores = DB::table('ocorrencias_registradas')
        ->join('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.tipo_incidente_id')
        ->select('tipo_incidente.descricao', DB::raw('count(*) as total'))
        ->where('ocorrencias_registradas.unidade_id', $id_unidade)
        ->groupBy('tipo_incidente.descricao')
        ->orderBy('tipo_incidente.descricao','ASC')
        ->get();

        $totalGeral = $setores->sum('total');
        $acumulado = 0;
        
        $dadosFormatados = $setores->map(function($item) use (&$acumulado, $totalGeral) {
            $acumulado += $item->total;
            return [
                'nome' => $item->descricao,
                'total' => $item->total,
                'percentual_acumulado' => round(($acumulado / $totalGeral) * 100, 2)
            ];
        });
        $mes = null;
        $ano = null;
        return view('graphics3', ['dados' => $dadosFormatados, 'mes' => $mes, 'ano' => $ano]);
    }
    
    public function pesq_graphics3(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
            $setores = DB::table('ocorrencias_registradas')
                ->join('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.tipo_incidente_id')
                ->select('tipo_incidente.descricao', DB::raw('count(*) as total'))
                ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                ->groupBy('tipo_incidente.descricao')
                ->orderBy('tipo_incidente.descricao','ASC')
                ->get();
        } else {
            $setores = DB::table('ocorrencias_registradas')
                ->join('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.tipo_incidente_id')
                ->select('tipo_incidente.descricao', DB::raw('count(*) as total'))
                ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                ->whereMonth('data_relato', $mes)
                ->whereYear('data_relato', $ano)
                ->groupBy('tipo_incidente.descricao')
                ->orderBy('tipo_incidente.descricao','ASC')
                ->get();
        }
        $totalGeral = $setores->sum('total');
        $acumulado = 0;
        
        $dadosFormatados = $setores->map(function($item) use (&$acumulado, $totalGeral) {
            $acumulado += $item->total;
            return [
                'nome' => $item->descricao,
                'total' => $item->total,
                'percentual_acumulado' => round(($acumulado / $totalGeral) * 100, 2)
            ];
        });

        return view('graphics3', ['dados' => $dadosFormatados, 'mes' => $mes, 'ano' => $ano]);
    }

    public function graphics4()
    {
        $id_unidade = Auth::user()->unidade_id;
        $porDano = OcorrenciasRegistradas::select('classificacao_dano_id', DB::raw('count(*) as total'))
                    ->join('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->select(
                        'ocorrencias_registradas.classificacao_dano_id', 
                        DB::raw('count(*) as total'), 
                        'classificacao_dano.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('classificacao_dano_id', 'descricao')
                    ->get();
        $mes = null;
        $ano = null;
        return view('graphics4', compact('porDano','mes','ano'));
    }
    
    public function pesq_graphics4(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
           $porDano = OcorrenciasRegistradas::select('classificacao_dano_id', DB::raw('count(*) as total'))
                    ->join('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->select(
                        'ocorrencias_registradas.classificacao_dano_id', 
                        DB::raw('count(*) as total'), 
                        'classificacao_dano.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('classificacao_dano_id', 'descricao')
                    ->get();
        } else {
            $porDano = OcorrenciasRegistradas::select('classificacao_dano_id', DB::raw('count(*) as total'))
                    ->join('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->select(
                        'ocorrencias_registradas.classificacao_dano_id', 
                        DB::raw('count(*) as total'), 
                        'classificacao_dano.descricao as descricao'
                    )
                    ->whereMonth('data_relato', $mes)
                    ->whereYear('data_relato', $ano)
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('classificacao_dano_id', 'descricao')
                    ->get();
        }
        return view('graphics4', compact('porDano','mes','ano'));
    }
    
    public function graphics5()
    {
        $id_unidade = Auth::user()->unidade_id;
        $porTipo = OcorrenciasRegistradas::select('classificacao_ocorrencia_id', DB::raw('count(*) as total'))
                    ->join('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.classificacao_ocorrencia_id', 
                        DB::raw('count(*) as total'), 
                        'classificacao_ocorrencia.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('classificacao_ocorrencia_id', 'descricao')
                    ->get();
        $mes = null;
        $ano = null;
        return view('graphics5', compact('porTipo','mes','ano'));
    }
    
    public function pesq_graphics5(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
           $porTipo = OcorrenciasRegistradas::select('classificacao_ocorrencia_id', DB::raw('count(*) as total'))
                    ->join('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.classificacao_ocorrencia_id', 
                        DB::raw('count(*) as total'), 
                        'classificacao_ocorrencia.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('classificacao_ocorrencia_id', 'descricao')
                    ->get(); 
        } else {
            $porTipo = OcorrenciasRegistradas::select('classificacao_ocorrencia_id', DB::raw('count(*) as total'))
                    ->join('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.classificacao_ocorrencia_id', 
                        DB::raw('count(*) as total'), 
                        'classificacao_ocorrencia.descricao as descricao'
                    )
                    ->whereMonth('data_relato', $mes)
                    ->whereYear('data_relato', $ano)
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('classificacao_ocorrencia_id', 'descricao')
                    ->get();
        }
        return view('graphics5', compact('porTipo','mes','ano'));
    }
    
    public function graphics6()
    {
        $id_unidade = Auth::user()->unidade_id;
        $totalOcorrencias = OcorrenciasRegistradas::where('unidade_id', $id_unidade)->count();
        $mes = null;
        $ano = null;
        return view('graphics6', compact('totalOcorrencias', 'mes', 'ano'));
    }
    
    public function pesq_graphics6(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
            $totalOcorrencias = OcorrenciasRegistradas::where('unidade_id', $id_unidade)->count();
        } else {
            $totalOcorrencias = OcorrenciasRegistradas::where('unidade_id', $id_unidade)
                                        ->whereMonth('data_relato', $mes)->whereYear('data_relato', $ano)->count();     
        } 
        return view('graphics6', compact('totalOcorrencias', 'mes', 'ano'));
    }
    
    public function graphics7()
    {
        $id_unidade = Auth::user()->unidade_id;
        $totalOcorrencias = OcorrenciasRegistradas::where('unidade_id', $id_unidade)->where('descricao_id', 763)->count();
        $mes = null;
        $ano = null;
        return view('graphics7', compact('totalOcorrencias', 'mes', 'ano'));
    }
    
    public function pesq_graphics7(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
            $totalOcorrencias = OcorrenciasRegistradas::where('unidade_id', $id_unidade)->where('descricao_id', 763)->count();
        } else {
            $totalOcorrencias = OcorrenciasRegistradas::where('unidade_id', $id_unidade)->where('descricao_id', 763)
                                        ->whereMonth('data_relato', $mes)->whereYear('data_relato', $ano)->count();     
        } 
        return view('graphics7', compact('totalOcorrencias', 'mes', 'ano'));
    }
    
    public function graphics8()
    {
        $id_unidade = Auth::user()->unidade_id;
        
        $porStatus = OcorrenciasRegistradas::select(
            DB::raw('SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as nao_iniciada'),
            DB::raw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as encerrada'),
            DB::raw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as em_andamento'),
            DB::raw('SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) as atrasada'),
            DB::raw('SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as cancelada'),
            DB::raw('SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as finalizada')
        )
        ->where('unidade_id', $id_unidade)
        ->first();
                    
        $mes = null;
        $ano = null;
        return view('graphics8', compact('porStatus','mes','ano'));
    }
    
    public function pesq_graphics8(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
           $porStatus = OcorrenciasRegistradas::select(
                DB::raw('SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as nao_iniciada'),
                DB::raw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as encerrada'),
                DB::raw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as em_andamento'),
                DB::raw('SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) as atrasada'),
                DB::raw('SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as cancelada'),
                DB::raw('SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as finalizada')
            )
            ->where('unidade_id', $id_unidade)
            ->first();
        } else {
            $porStatus = OcorrenciasRegistradas::select(
                DB::raw('SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as nao_iniciada'),
                DB::raw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as encerrada'),
                DB::raw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as em_andamento'),
                DB::raw('SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) as atrasada'),
                DB::raw('SUM(CASE WHEN status = 4 THEN 1 ELSE 0 END) as cancelada'),
                DB::raw('SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as finalizada')
            )
            ->whereMonth('data_relato', $mes)
            ->whereYear('data_relato', $ano)
            ->where('unidade_id', $id_unidade)
            ->first();
        }
        return view('graphics8', compact('porStatus','mes','ano'));
    }
    
    public function graphics9()
    {
        $id_unidade = Auth::user()->unidade_id;
        $porOcorrencia = OcorrenciasRegistradas::select('ocorrencia_id', DB::raw('count(*) as total'))
                    ->join('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.ocorrencia_id', 
                        DB::raw('count(*) as total'), 
                        'ocorrencia.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('ocorrencia_id', 'descricao')
                    ->get();
        $mes = null;
        $ano = null;
        return view('graphics9', compact('porOcorrencia','mes','ano'));
    }
    
    public function pesq_graphics9(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
            $porOcorrencia = OcorrenciasRegistradas::select('ocorrencia_id', DB::raw('count(*) as total'))
                    ->join('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.ocorrencia_id', 
                        DB::raw('count(*) as total'), 
                        'ocorrencia.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('ocorrencia_id', 'descricao')
                    ->get();
        } else {
            $porOcorrencia = OcorrenciasRegistradas::select('ocorrencia_id', DB::raw('count(*) as total'))
                    ->join('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.ocorrencia_id', 
                        DB::raw('count(*) as total'), 
                        'ocorrencia.descricao as descricao'
                    )
                    ->whereMonth('data_relato', $mes)->whereYear('data_relato', $ano)
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('ocorrencia_id', 'descricao')
                    ->get();    
        } 
        return view('graphics9', compact('porOcorrencia', 'mes', 'ano'));
    }
    
    public function graphics10()
    {
        $id_unidade = Auth::user()->unidade_id;
        $porTipo = OcorrenciasRegistradas::select('descricao_ocorrencia', DB::raw('count(*) as total'))
                    ->join('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.descricao_id', 
                        DB::raw('count(*) as total'), 
                        'descricao_ocorrencia.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('descricao_id', 'descricao')
                    ->orderBy('total', 'desc')
                    ->limit(20)
                    ->get();
        $mes = null;
        $ano = null;
        return view('graphics10', compact('porTipo','mes','ano'));
    }
    
    public function pesq_graphics10(Request $request)
    {
        $id_unidade = Auth::user()->unidade_id;
        $mes = $request->get('mes', date('m'));
        $ano = $request->get('ano', date('Y'));
        if($mes == null && $ano == null) {
            $porTipo = OcorrenciasRegistradas::select('descricao_ocorrencia', DB::raw('count(*) as total'))
                    ->join('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.descricao_id', 
                        DB::raw('count(*) as total'), 
                        'descricao_ocorrencia.descricao as descricao'
                    )
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('descricao_id', 'descricao')
                    ->orderBy('total', 'desc')
                    ->limit(20)
                    ->get();
        } else {
            $porTipo = OcorrenciasRegistradas::select('descricao_ocorrencia', DB::raw('count(*) as total'))
                    ->join('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->select(
                        'ocorrencias_registradas.descricao_id', 
                        DB::raw('count(*) as total'), 
                        'descricao_ocorrencia.descricao as descricao'
                    )
                    ->whereMonth('data_relato', $mes)->whereYear('data_relato', $ano)
                    ->where('ocorrencias_registradas.unidade_id', $id_unidade)
                    ->groupBy('descricao_id', 'descricao')
                    ->orderBy('total', 'desc')
                    ->limit(20)
                    ->get(); 
        } 
        return view('graphics10', compact('porTipo', 'mes', 'ano'));
    }
    
    public function graphics11(Request $request) 
    {
        $input = $request->all();
        $idU = Auth::user()->unidade_id;
        $query = OcorrenciasRegistradas::query()
            ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
            ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
            ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
            ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
            ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
            ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
            ->where('ocorrencias_registradas.unidade_id', $idU)
            ->when(!empty($input['origem_id']), function ($q) use ($input) {
                $q->where('ocorrencias_registradas.origem_id', '=', $input['origem_id']);
            })
            ->when(!empty($input['classificacao_ocorrencia_id']), function ($q) use ($input) {
                $q->where('ocorrencias_registradas.classificacao_ocorrencia_id', '=', $input['classificacao_ocorrencia_id']);
            })
            ->when(!empty($input['processo_id']), function ($q) use ($input) {
                $q->where('ocorrencias_registradas.processo_id', '=', $input['processo_id']);
            })
            ->when(!empty($input['ocorrencia_id']), function ($q) use ($input) {
                $q->where('ocorrencias_registradas.ocorrencia_id', '=', $input['ocorrencia_id']);
            })
            ->when(!empty($input['descricao_id']), function ($q) use ($input) {
                $q->where('ocorrencias_registradas.descricao_id', '=', $input['descricao_id']);
            })
            ->when(!empty($input['classificacao_dano_id']), function ($q) use ($input) {
                $q->where('ocorrencias_registradas.classificacao_dano_id', '=', $input['classificacao_dano_id']);  
            })
            ->when(!empty($input['data_ocorrencia']) && !empty($input['pesq']), function ($q) use ($input) {
                $data = Carbon::createFromFormat('Y-m', $input['data_ocorrencia']);

                switch ($input['pesq']) {
                    case 'mensal':
                        $inicio = $data->copy()->startOfMonth();
                        $fim    = $data->copy()->endOfMonth();
                        break;

                    case 'trimestral':
                        $inicio = $data->copy()->startOfQuarter();
                        $fim    = $data->copy()->endOfQuarter();
                        break;

                    case 'anual':
                        $inicio = $data->copy()->startOfYear();
                        $fim    = $data->copy()->endOfYear();
                        break;

                    default:
                        return;
                }

                $q->whereBetween('ocorrencias_registradas.data_relato', [$inicio, $fim]);
            });

        // 2. Busca os dados agrupados por "número" ou "classificação" para montar as barras do gráfico
        $dadosGrafico = (clone $query)
            ->select('ocorrencias_registradas.numero')
            ->selectRaw('COUNT(ocorrencias_registradas.id) as total')
            ->groupBy('ocorrencias_registradas.numero')
            ->get();

        // 3. Pega o número total de registros filtrados (para o card de topo)
        $totalRegistros = (clone $query)->count();

        // 4. Prepara os dados para enviar para a View
        $labels = $dadosGrafico->pluck('numero'); // Rótulos do gráfico (eixo Y/X)
        $totais = $dadosGrafico->pluck('total');  // Valores numéricos de cada barra

        $todasOcorrencias = (clone $query)
        ->select(
            'ocorrencias_registradas.*',
            'origem.descricao as origem_nome',
            'processo.descricao as processo_nome',
            'ocorrencia.descricao as ocorrencia_nome',
            'descricao_ocorrencia.descricao as descricao_nome',
            'classificacao_ocorrencia.descricao as classificacao_nome',
            'classificacao_dano.descricao as classificacao_dano'
        )
        ->orderBy('ocorrencias_registradas.data_relato', 'desc') // Ou pela coluna de data que preferir
        ->paginate(50); // Ou ->paginate(15) se forem muitos registros
        $todasOcorrencias->setPath(route('graphics11'));
        $origem      = Origem::all();
        $processo    = Processo::all();
        $ocorrencia  = Ocorrencia::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia     = DescricaoOcorrencia::where('status', 0)->get(); 
        $classificacao_dano = ClassificacaoDano::all();
        return view('graphics11', compact('query','totalRegistros','labels','totais','input','todasOcorrencias','origem','processo','ocorrencia','classificacao_ocorrencia','descricao_ocorrencia','classificacao_dano'));
    }

    public function index_graphics(): View
    {
        try {
            $unidade = Unidades::whereKey(Auth::user()->unidade_id)->get();
            $origens = Origem::orderBy('descricao')->get(['id', 'descricao']);
            $processos = $origens;
            $tiposOcorrencia = Ocorrencia::orderBy('descricao')->get(['id', 'descricao']);
            $descricoes = DescricaoOcorrencia::orderBy('descricao')->get(['id', 'descricao']);
            $classificacoes = ClassificacaoOcorrencia::orderBy('descricao')->get(['id', 'descricao']);
            $setoresRisco = config('gestao_risco.setores', []);
            $relatoriosFarmacia = config('relatorios_farmacia.tipos', []);

            return view('index_graphics', compact('unidade', 'origens', 'processos', 'tiposOcorrencia', 'descricoes', 'classificacoes', 'setoresRisco', 'relatoriosFarmacia'));
        } catch (Throwable $e) {
            report($e);
            abort(503, 'Não foi possível carregar os gráficos.');
        }
    }

    public function imprimirRelatorioFarmacia(Request $request, string $tipo)
    {
        $configuracao = config('relatorios_farmacia.tipos', [])[$tipo] ?? null;
        abort_unless(is_array($configuracao), 404);

        $filtros = $request->validate([
            'mes' => 'required|integer|between:1,12',
            'ano' => 'required|integer|between:2000,2100',
        ]);
        $mes = (int) $filtros['mes'];
        $ano = (int) $filtros['ano'];
        $inicioMes = Carbon::create($ano, $mes, 1)->startOfDay();
        $fimMes = $inicioMes->copy()->endOfMonth()->endOfDay();
        $inicioAno = Carbon::create($ano, 1, 1)->startOfDay();
        $fimAno = $inicioAno->copy()->endOfYear()->endOfDay();

        $consulta = DB::table('ocorrencias_registradas as registro')
            ->where('registro.unidade_id', Auth::user()->unidade_id);
        if (!empty($configuracao['origem_ids'])) {
            $consulta->whereIn('registro.origem_id', $configuracao['origem_ids']);
        }
        if (!empty($configuracao['descricao_ids'])) {
            $consulta->whereIn('registro.descricao_id', $configuracao['descricao_ids']);
        }

        $registros = (clone $consulta)
            ->leftJoin('origem as setor', 'registro.origem_id', '=', 'setor.id')
            ->leftJoin('descricao_ocorrencia as descricao', 'registro.descricao_id', '=', 'descricao.id')
            ->whereBetween('registro.data_ocorrencia', [$inicioMes, $fimMes])
            ->select('registro.numero', 'registro.nome_paciente', 'registro.data_ocorrencia', 'registro.descricao_evento', 'registro.acao_corretiva', 'registro.tipo_classificacao_descricao',
                'setor.descricao as setor', 'descricao.descricao as evento')
            ->orderBy('registro.data_ocorrencia')
            ->orderBy('registro.id')
            ->get();

        $eventoResumo = $tipo === 'farmacovigilancia_oncologica'
            ? "COALESCE(NULLIF(TRIM(registro.tipo_classificacao_descricao), ''), descricao.descricao, 'Não informado')"
            : "COALESCE(descricao.descricao, 'Não informado')";
        $contagens = (clone $consulta)
            ->leftJoin('descricao_ocorrencia as descricao', 'registro.descricao_id', '=', 'descricao.id')
            ->whereBetween('registro.data_ocorrencia', [$inicioAno, $fimAno])
            ->selectRaw($eventoResumo . ' as evento')
            ->selectRaw('MONTH(registro.data_ocorrencia) as mes, COUNT(*) as total')
            ->groupBy('evento', DB::raw('MONTH(registro.data_ocorrencia)'))
            ->get();

        $totaisMes = array_fill(1, 12, 0);
        $porEvento = [];
        foreach ($contagens as $linha) {
            $mesLinha = (int) $linha->mes;
            $quantidade = (int) $linha->total;
            $evento = trim($linha->evento ?: 'Não informado');
            $totaisMes[$mesLinha] += $quantidade;
            $porEvento[$evento] ??= array_fill(1, 12, 0);
            $porEvento[$evento][$mesLinha] += $quantidade;
        }
        uasort($porEvento, fn ($a, $b) => array_sum($b) <=> array_sum($a));
        $eventosPrincipais = array_slice($porEvento, 0, 8, true);
        $demaisEventos = array_slice($porEvento, 8, null, true);
        if ($demaisEventos) {
            $eventosPrincipais['Demais eventos'] = array_fill(1, 12, 0);
            foreach ($demaisEventos as $mesesDoEvento) {
                foreach ($mesesDoEvento as $mesNumero => $quantidade) {
                    $eventosPrincipais['Demais eventos'][$mesNumero] += $quantidade;
                }
            }
        }

        $totaisAnoAnterior = array_fill(1, 12, 0);
        $totaisPorSetor = [];
        if ($tipo === 'medicamentos_nao_localizados') {
            $contagensAnoAnterior = (clone $consulta)
                ->whereBetween('registro.data_ocorrencia', [$inicioAno->copy()->subYear(), $fimAno->copy()->subYear()])
                ->selectRaw('MONTH(registro.data_ocorrencia) as mes, COUNT(*) as total')
                ->groupByRaw('MONTH(registro.data_ocorrencia)')
                ->get();
            foreach ($contagensAnoAnterior as $linha) {
                $totaisAnoAnterior[(int) $linha->mes] = (int) $linha->total;
            }

            $contagensPorSetor = (clone $consulta)
                ->leftJoin('origem as setor', 'registro.origem_id', '=', 'setor.id')
                ->whereBetween('registro.data_ocorrencia', [$inicioAno, $fimAno])
                ->selectRaw("COALESCE(setor.descricao, 'Não informado') as setor, MONTH(registro.data_ocorrencia) as mes, COUNT(*) as total")
                ->groupBy('setor.descricao', DB::raw('MONTH(registro.data_ocorrencia)'))
                ->get();
            foreach ($contagensPorSetor as $linha) {
                $setor = $linha->setor;
                $totaisPorSetor[$setor] ??= array_fill(1, 12, 0);
                $totaisPorSetor[$setor][(int) $linha->mes] = (int) $linha->total;
            }
            uasort($totaisPorSetor, fn ($a, $b) => array_sum($b) <=> array_sum($a));
        }

        return view('relatorio_farmacia_impressao', [
            'tipo' => $tipo,
            'configuracao' => $configuracao,
            'mes' => $mes,
            'ano' => $ano,
            'registros' => $registros,
            'totaisMes' => $totaisMes,
            'eventosPrincipais' => $eventosPrincipais,
            'totaisAnoAnterior' => $totaisAnoAnterior,
            'totaisPorSetor' => $totaisPorSetor,
        ]);
    }

    public function imprimirGestaoRisco(Request $request)
    {
        $filtros = $request->validate([
            'mes' => 'nullable|integer|between:1,12',
            'ano' => 'nullable|integer|between:2000,2100',
            'origem_id' => 'nullable|integer|min:1',
        ]);

        $dados = $this->montarDadosGestaoRisco($filtros);
        $analises = DB::table('gestao_risco_analises')
            ->where('unidade_id', Auth::user()->unidade_id)
            ->where('mes', $dados['mes'])
            ->where('ano', $dados['ano'])
            ->pluck('texto', 'setor_chave');

        foreach ($dados['setores'] as &$setor) {
            $setor['chave'] = Str::slug($setor['titulo']);
            $setor['analise'] = $analises->get($setor['chave'], '');
        }
        unset($setor);

        return view('gestao_risco_impressao', $dados);
    }

    public function salvarAnalisesGestaoRisco(Request $request)
    {
        $dados = $request->validate([
            'mes' => 'required|integer|between:1,12',
            'ano' => 'required|integer|between:2000,2100',
            'origem_id' => 'nullable|integer|min:1',
            'analises' => 'required|array',
            'analises.*' => 'nullable|string|max:600',
        ]);

        $chavesValidas = collect(config('gestao_risco.setores', []))
            ->map(fn ($setor) => Str::slug($setor['titulo']))
            ->all();
        $agora = now();
        $registros = [];
        foreach ($dados['analises'] as $chave => $texto) {
            abort_unless(in_array($chave, $chavesValidas, true), 422, 'Setor inválido.');
            $registros[] = [
                'unidade_id' => Auth::user()->unidade_id,
                'setor_chave' => $chave,
                'mes' => (int) $dados['mes'],
                'ano' => (int) $dados['ano'],
                'texto' => trim((string) $texto) ?: null,
                'created_at' => $agora,
                'updated_at' => $agora,
            ];
        }

        if ($registros) {
            DB::table('gestao_risco_analises')->upsert(
                $registros,
                ['unidade_id', 'setor_chave', 'mes', 'ano'],
                ['texto', 'updated_at']
            );
        }

        return redirect()->route('index_graphics.gestao_risco.imprimir', array_filter([
            'mes' => $dados['mes'],
            'ano' => $dados['ano'],
            'origem_id' => $dados['origem_id'] ?? null,
        ], fn ($valor) => $valor !== null))->with('status', 'Análises salvas.');
    }

    public function imprimirRankingSetorNotificante(Request $request)
    {
        $filtros = $request->validate([
            'mes' => 'nullable|integer|between:1,12',
            'ano' => 'nullable|integer|between:2000,2100',
        ]);

        $consulta = DB::table('ocorrencias_registradas')
            ->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id);

        if (!empty($filtros['mes'])) {
            $consulta->whereMonth('ocorrencias_registradas.data_ocorrencia', $filtros['mes']);
        }
        if (!empty($filtros['ano'])) {
            $consulta->whereYear('ocorrencias_registradas.data_ocorrencia', $filtros['ano']);
        }

        $ranking = $this->itensPorCategoria($consulta, 'setor_notificante')
            ->filter(fn ($item) => is_string($item->rotulo) && trim($item->rotulo) !== '')
            ->take(5)
            ->values();

        $meses = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
        $mes = isset($filtros['mes']) ? (int) $filtros['mes'] : null;
        $ano = isset($filtros['ano']) ? (int) $filtros['ano'] : null;
        $periodo = $mes && $ano ? $meses[$mes] . ' de ' . $ano : ($mes ? $meses[$mes] . ' · todos os anos' : ($ano ? 'Ano de ' . $ano : 'Todos os períodos'));

        return view('ranking_setor_notificante_impressao', compact('ranking', 'periodo'));
    }

    public function redirectLegacyGraphics(Request $request)
    {
        $grafico = $request->route('grafico');
        $filtros = $grafico === 'relatorio'
            ? array_merge(
                $request->only('origem_id', 'processo_id', 'ocorrencia_id', 'descricao_id', 'classificacao_ocorrencia_id'),
                ['periodo' => $request->input('pesq'), 'referencia' => $request->input('data_ocorrencia')]
            )
            : $request->only('mes', 'ano');
        $filtros['grafico'] = $grafico;
        $filtros = array_filter($filtros, fn ($valor) => is_scalar($valor) && $valor !== '');

        return redirect()->route('index_graphics', $filtros, $request->isMethod('post') ? 303 : 302);
    }

    public function graphicsData(Request $request)
    {
        $dados = $request->validate([
            'grafico' => 'required|in:total_notificacoes,classificacao_ocorrencia,classificacao_dano,tipo_incidente,setor_notificante,setor_notificado,evasoes,status,ocorrencia,descricao,relatorio,gestao_risco',
            'mes' => 'nullable|integer|between:1,12',
            'ano' => 'nullable|integer|between:2000,2100',
            'periodo' => 'nullable|required_with:referencia|in:mensal,trimestral,anual',
            'referencia' => 'nullable|required_with:periodo|date_format:Y-m',
            'origem_id' => 'nullable|integer|min:1',
            'processo_id' => 'nullable|integer|min:1',
            'ocorrencia_id' => 'nullable|integer|min:1',
            'descricao_id' => 'nullable|integer|min:1',
            'classificacao_ocorrencia_id' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
        ]);

        $grafico = $dados['grafico'];
        if ($grafico === 'gestao_risco') {
            return response()->json($this->montarDadosGestaoRisco($dados));
        }

        $query = DB::table('ocorrencias_registradas')
            ->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id);

        if ($grafico === 'relatorio') {
            foreach (['origem_id', 'processo_id', 'ocorrencia_id', 'descricao_id', 'classificacao_ocorrencia_id'] as $campo) {
                if (!empty($dados[$campo])) {
                    $query->where('ocorrencias_registradas.' . $campo, $dados[$campo]);
                }
            }

            if (!empty($dados['periodo']) && !empty($dados['referencia'])) {
                $referencia = Carbon::createFromFormat('!Y-m', $dados['referencia']);
                $inicio = match ($dados['periodo']) {
                    'trimestral' => $referencia->copy()->startOfQuarter(),
                    'anual' => $referencia->copy()->startOfYear(),
                    default => $referencia->copy()->startOfMonth(),
                };
                $fim = match ($dados['periodo']) {
                    'trimestral' => $referencia->copy()->endOfQuarter(),
                    'anual' => $referencia->copy()->endOfYear(),
                    default => $referencia->copy()->endOfMonth(),
                };
                $query->whereBetween('ocorrencias_registradas.data_ocorrencia', [$inicio->startOfDay(), $fim->endOfDay()]);
            }

            $total = (clone $query)->count();
            $registros = $query
                ->leftJoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                ->leftJoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                ->leftJoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                ->leftJoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                ->leftJoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                ->select(
                    'ocorrencias_registradas.numero', 'ocorrencias_registradas.data_ocorrencia',
                    'origem.descricao as origem', 'processo.descricao as processo',
                    'ocorrencia.descricao as ocorrencia', 'descricao_ocorrencia.descricao as descricao',
                    'classificacao_ocorrencia.descricao as classificacao'
                )
                ->orderByDesc('ocorrencias_registradas.created_at')
                ->paginate(25);

            return response()->json([
                'tipo' => 'relatorio',
                'total' => $total,
                'registros' => $registros->items(),
                'pagina' => $registros->currentPage(),
                'paginas' => $registros->lastPage(),
            ]);
        }

        if (!empty($dados['mes'])) {
            $query->whereMonth('ocorrencias_registradas.data_ocorrencia', $dados['mes']);
        }
        if (!empty($dados['ano'])) {
            $query->whereYear('ocorrencias_registradas.data_ocorrencia', $dados['ano']);
        }

        if ($grafico === 'evasoes') {
            $query->where('ocorrencias_registradas.descricao_id', 763);
        }

        if (in_array($grafico, ['total_notificacoes', 'evasoes'], true)) {
            return response()->json([
                'tipo' => 'total',
                'total' => $query->count(),
            ]);
        }

        if ($grafico === 'status') {
            $nomes = [0 => 'Não iniciada', 1 => 'Encerrada', 2 => 'Em andamento', 3 => 'Atrasada', 4 => 'Improcedente', 5 => 'Encerrada inconclusiva', 6 => 'Reprovada'];
            $contagens = $query->select('ocorrencias_registradas.status')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('ocorrencias_registradas.status')
                ->pluck('total', 'status');

            return response()->json([
                'tipo' => 'categorias',
                'rotulos' => array_values($nomes),
                'valores' => array_map(fn ($codigo) => (int) ($contagens[$codigo] ?? 0), array_keys($nomes)),
            ]);
        }

        $itens = $this->itensPorCategoria($query, $grafico);

        $resposta = [
            'tipo' => 'categorias',
            'rotulos' => $itens->map(fn ($item) => $item->rotulo ?: 'Não informado')->all(),
            'valores' => $itens->map(fn ($item) => (int) $item->total)->all(),
        ];

        if ($grafico === 'setor_notificante') {
            $resposta['ranking'] = $itens
                ->filter(fn ($item) => is_string($item->rotulo) && trim($item->rotulo) !== '')
                ->take(5)
                ->values()
                ->map(fn ($item) => ['setor' => $item->rotulo, 'total' => (int) $item->total])
                ->all();
        }

        return response()->json($resposta);
    }

    private function montarDadosGestaoRisco(array $filtros): array
    {
        $hoje = now('America/Recife');
        $mes = (int) ($filtros['mes'] ?? $hoje->month);
        $ano = (int) ($filtros['ano'] ?? $hoje->year);
        $setores = config('gestao_risco.setores', []);
        $ids = collect($setores)
            ->flatMap(fn ($setor) => $this->idsDoSetorGestaoRisco($setor))
            ->unique()
            ->values()
            ->all();
        $setorSelecionado = isset($filtros['origem_id']) ? (int) $filtros['origem_id'] : null;
        $setorDoFiltro = $setorSelecionado === null ? null : collect($setores)
            ->first(fn ($setor) => in_array($setorSelecionado, $this->idsDoSetorGestaoRisco($setor), true));

        if ($setorSelecionado !== null && $setorDoFiltro === null) {
            abort(422, 'Setor não incluído no relatório de gestão de risco.');
        }

        $idsDisponiveis = Origem::where('unidade_id', Auth::user()->unidade_id)
            ->whereIn('id', $ids)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $inicio = Carbon::create($ano, $mes, 1)->startOfDay();
        $fim = $inicio->copy()->endOfMonth()->endOfDay();
        $linhas = DB::table('ocorrencias_registradas as registro')
            ->leftJoin('descricao_ocorrencia as descricao', 'registro.descricao_id', '=', 'descricao.id')
            ->leftJoin('ocorrencia as ocorrencia', 'registro.ocorrencia_id', '=', 'ocorrencia.id')
            ->where('registro.unidade_id', Auth::user()->unidade_id)
            ->whereIn('registro.origem_id', $setorDoFiltro ? $this->idsDoSetorGestaoRisco($setorDoFiltro) : $idsDisponiveis)
            ->whereBetween('registro.data_ocorrencia', [$inicio, $fim])
            ->select('registro.origem_id', 'registro.classificacao_ocorrencia_id', 'descricao.descricao as indicador', 'ocorrencia.descricao as categoria')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('registro.origem_id', 'registro.classificacao_ocorrencia_id', 'descricao.descricao', 'ocorrencia.descricao')
            ->get()
            ->groupBy('origem_id');

        $classificacoes = [
            2 => 'Circunstância de risco',
            4 => 'Incidente sem dano',
            5 => 'Incidente com dano',
            3 => 'Quase erro',
        ];

        $panoramas = [];
        foreach ($setores as $setor) {
            $id = $setor['origem_id'];
            $idsDoSetor = $this->idsDoSetorGestaoRisco($setor);
            if ($setorSelecionado !== null && !in_array($setorSelecionado, $idsDoSetor, true)) {
                continue;
            }

            $disponivel = $idsDoSetor !== [] && array_diff($idsDoSetor, $idsDisponiveis) === [];
            $contagens = array_fill_keys(array_keys($classificacoes), 0);
            $indicadores = [];
            $total = 0;

            if ($disponivel) {
                foreach ($idsDoSetor as $origemId) {
                    foreach ($linhas->get($origemId, collect()) as $linha) {
                        $quantidade = (int) $linha->total;
                        $total += $quantidade;
                        $classe = (int) $linha->classificacao_ocorrencia_id;
                        $contagens[$classe] = ($contagens[$classe] ?? 0) + $quantidade;
                        $nomeIndicador = trim($linha->indicador ?: ($linha->categoria ?: 'Não informado'));
                        $indicadores[$nomeIndicador] = ($indicadores[$nomeIndicador] ?? 0) + $quantidade;
                    }
                }
            }

            $itensIndicadores = collect($indicadores)
                ->map(fn ($quantidade, $nome) => ['nome' => $nome, 'total' => $quantidade])
                ->sort(fn ($a, $b) => ($b['total'] <=> $a['total']) ?: strcasecmp($a['nome'], $b['nome']))
                ->values()
                ->all();

            $itensClassificacao = collect($contagens)
                ->map(fn ($quantidade, $classe) => [
                    'nome' => $classificacoes[$classe] ?? 'Outra classificação (ID ' . $classe . ')',
                    'total' => $quantidade,
                ])
                ->values()
                ->all();

            $panoramas[] = [
                'titulo' => $setor['titulo'],
                'origem_id' => $id,
                'origem_ids' => $idsDoSetor,
                'disponivel' => $disponivel,
                'total' => $disponivel ? $total : null,
                'classificacoes' => $disponivel ? $itensClassificacao : [],
                'indicadores' => $disponivel ? $itensIndicadores : [],
            ];
        }

        return [
            'tipo' => 'gestao_risco',
            'mes' => $mes,
            'ano' => $ano,
            'setores' => $panoramas,
        ];
    }

    private function idsDoSetorGestaoRisco(array $setor): array
    {
        return array_map('intval', $setor['origem_ids'] ?? ($setor['origem_id'] === null ? [] : [$setor['origem_id']]));
    }

    private function itensPorCategoria($query, string $grafico)
    {
        $relacoes = [
            'classificacao_ocorrencia' => ['classificacao_ocorrencia', 'classificacao_ocorrencia_id'],
            'classificacao_dano' => ['classificacao_dano', 'classificacao_dano_id'],
            'tipo_incidente' => ['tipo_incidente', 'tipo_incidente_id'],
            'setor_notificante' => ['processo', 'processo_id'],
            'setor_notificado' => ['origem', 'origem_id'],
            'ocorrencia' => ['ocorrencia', 'ocorrencia_id'],
            'descricao' => ['descricao_ocorrencia', 'descricao_id'],
        ];
        [$tabela, $chave] = $relacoes[$grafico];
        return $query
            ->leftJoin($tabela, 'ocorrencias_registradas.' . $chave, '=', $tabela . '.id')
            ->select($tabela . '.descricao as rotulo')
            ->selectRaw('COUNT(*) as total')
            ->groupBy($tabela . '.id', $tabela . '.descricao')
            ->orderByDesc('total')
            ->orderBy($tabela . '.descricao')
            ->when($grafico === 'descricao', fn ($consulta) => $consulta->limit(20))
            ->get();
    }
}