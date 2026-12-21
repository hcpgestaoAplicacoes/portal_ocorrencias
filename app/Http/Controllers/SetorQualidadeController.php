<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ocorrencia;
use App\Models\OcorrenciasRegistradas;
use App\Models\ClassificacaoDano;
use App\Models\ClassificacaoOcorrencia;
use App\Models\DescricaoOcorrencia;
use App\Models\Notificacao;
use App\Models\Origem;
use App\Models\Processo;
use App\Models\TipoIncidente;
use App\Models\ProcessoTipoIncidente;
use App\Models\ProblemaTipoIncidente;
use App\Models\User;
use App\Models\Gestor;
use App\Models\AnaliseFatoresContribuintes;
use App\Models\AcompanhamentoMensal;
use App\Models\Improcedente;
use App\Models\ReuniaoEventoAdverso;
use App\Models\ParticipantesEventoAdverso;
use App\Models\ValidacaoOcorrencias;
use App\Models\ProtocoloLondres;
use App\Models\RecomendacoesProtocoloLondres;
use App\Models\ComplementoProtocoloLondres;
use App\Models\AprovacaoOcorrencia;
use App\Models\ReprovacaoOcorrencia;
use App\Models\ValidacaoAcompanhamentoMensal;
use App\Models\CincoPorques;
use App\Models\CincoWDoisH;
use App\Models\Unidades;
use App\Models\ArquivoCWDH;
use App\Models\AnaliseEvento;
use App\Support\DeliberacaoOcorrencia;
use Illuminate\Support\Str;
use Validator;
use Mail;
use DB;
use Auth;
use Log;
use Response;

class SetorQualidadeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) { 
            $qualidade = auth()->user()->funcao_id; 
            if($qualidade == 3 || $qualidade == 1) {
                return $next($request);
            } else {
                return redirect()->route('home');
            }
        });
    }

    public function listagemOcorrenciasQualidade(Request $request)
    {
        $numero = $request->query('numero');
        $filtroAcoes = $request->query('filtroAcoes');
        $filtroRegistro = $request->query('filtroRegistro');
        $ocorren  = Ocorrencia::all();
        $consulta = $filtroRegistro
            ? $this->ocorrFiltroAcoes($filtroRegistro, true)
            : ($filtroAcoes
                ? $this->ocorrFiltroAcoes($filtroAcoes, true)
                : $this->queryOcorrenciasBase($numero));
        $ocorrenciasReg = (clone $consulta)->paginate($filtroRegistro || $filtroAcoes ? 200 : 20)->withQueryString();
        $qtd = $ocorrenciasReg->total();
        // A contagem usa o código derivado, que separa análise do evento e finalizar ocorrência.
        $contagemPorDeliberacao = (clone $consulta)
            ->select(DeliberacaoOcorrencia::selectSql('codigo'))
            ->selectRaw('COUNT(*) as total')
            ->groupByRaw('codigo')
            ->get()
            ->pluck('total', 'codigo');
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $todas_ocorrencias = Ocorrencia::all();
        $deliberacoes = DeliberacaoOcorrencia::descricoes();
        $metricasDeliberacao = collect($deliberacoes)->map(function ($descricao, $codigo) use ($contagemPorDeliberacao) {
            return (object) ['codigo' => $codigo, 'descricao' => $descricao, 'total' => (int) ($contagemPorDeliberacao[$codigo] ?? 0)];
        })->values();
        // A reunião de evento adverso saiu do fluxo: o card não aparece mais na visão
        // geral, e o total dos registros antigos não entra em "outras deliberações".
        $totalReuniaoEvento = (int) ($contagemPorDeliberacao[DeliberacaoOcorrencia::REUNIAO_EVENTO] ?? 0);
        $metricasDeliberacao = $metricasDeliberacao->reject(function ($metrica) {
            return (int) $metrica->codigo === DeliberacaoOcorrencia::REUNIAO_EVENTO;
        })->values();
        $semDeliberacao = (int) ($contagemPorDeliberacao[''] ?? 0);
        $outrasDeliberacoes = $qtd - $metricasDeliberacao->sum('total') - $semDeliberacao - $totalReuniaoEvento;
        $analises = AnaliseFatoresContribuintes::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $reunioes = ReuniaoEventoAdverso::all();
        $origem = Origem::all();
        $origens = Origem::all();
        $processo = Processo::all();
        $todos_processos = Processo::all();
        $descricao_ocorrencias = DescricaoOcorrencia::all();
        $classificacao_ocorrencias = ClassificacaoOcorrencia::all();
        $classificacao_danos = ClassificacaoDano::all();
        $classificacao_tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $notificacoes = Notificacao::all();
        $processoTipoIncidente = ProcessoTipoIncidente::all();
        $problemaTipoIncidente = ProblemaTipoIncidente::all();
        $classificacaoTipoIncidente = TipoIncidente::all();
        return view('fluxo_qualidade/qualidade/listagemOcorrenciasQualidade', compact('processo', 'ocorren', 'gestores', 'analises', 'reunioes', 'ocorrenciasReg', 'todas_ocorrencias', 'origem', 'descricao_ocorrencias', 'classificacao_ocorrencias', 'classificacao_danos', 'classificacao_tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'todos_processos', 'origens', 'notificacoes', 'processoTipoIncidente', 'problemaTipoIncidente', 'classificacaoTipoIncidente','unidade','qtd', 'metricasDeliberacao', 'semDeliberacao', 'outrasDeliberacoes'));
    }

    protected function ocorrReg($numero = null)
    {
        return $this->queryOcorrenciasBase($numero)->paginate(20);
    }
    
    public function listagemOcorrenciasQualidadePesquisar(Request $request)
    {
        $input = $request->all();
        if(!isset($input['numero'])){
            return redirect()->route('listagemOcorrenciasQualidade');
        }
        return redirect()->route('listagemOcorrenciasQualidade', [
            'numero' => $input['numero']
        ]);
    }

    public function filtroAcoesListagem(Request $request) 
    {
        $input = $request->all();

        if(!$input){
            return redirect()->route('listagemOcorrenciasQualidade');
        }

        return redirect()->route('listagemOcorrenciasQualidade', [
            'filtroAcoes' => $input
        ]);
    }

    // $comoQuery = true devolve a consulta sem paginar, para a listagem montar paginação e métricas.
    protected function ocorrFiltroAcoes($input, $comoQuery = false)
    {
        $query = DB::table('ocorrencias_registradas')
            ->join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
            ->leftJoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
            ->leftJoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
            ->leftJoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
            ->leftJoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
            ->leftJoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
            ->leftJoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
            ->leftJoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
            ->leftJoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
            ->leftJoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
            ->leftJoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
            ->leftJoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
            ->select(
                'ocorrencias_registradas.*',
                'unidades.nome as nome_unidade',
                'processo.descricao as processo_desc',
                'origem.descricao as origem_desc',
                'notificacao.descricao as notificacao_desc',
                'ocorrencia.descricao as ocorrencia_desc',
                'descricao_ocorrencia.descricao as descricao_ocorren',
                'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc',
                'classificacao_dano.descricao as classificacao_dano_desc',
                'tipo_incidente.descricao as tipo_incidente_desc',
                'processo_tipo_incidente.descricao as processo_tipo_incidente_desc',
                'problema_tipo_incidente.descricao as problema_tipo_incidente_desc',
                'gestor.nome as nome_gestor',
                'ocorrencias_registradas.data_ocorrencia as data_ocorren',
                DeliberacaoOcorrencia::selectSql()
            );
            
        $query->when($input['data_abertura_inicio'] ?? null, fn($q, $value) =>
            $q->where('ocorrencias_registradas.created_at', '>=', $value)
        );
        
        $query->when($input['data_abertura_fim'] ?? null, fn($q, $value) =>
            $q->where('ocorrencias_registradas.created_at', '<=', $value . ' 23:59:59')
        );
        
        $query->when($input['data_ocorrencia'] ?? null, fn($q, $value) =>
            $q->where('ocorrencias_registradas.data_ocorrencia', '==', $value)
        );

        if (!empty($input['finalizada_data_inicio']) || !empty($input['finalizada_data_fim'])) {
            $query->where('ocorrencias_registradas.concluido', 1);
            if (!empty($input['finalizada_data_inicio'])) {
                $query->where('ocorrencias_registradas.updated_at', '>=', $input['finalizada_data_inicio']);
            }
            if (!empty($input['finalizada_data_fim'])) {
                $query->where('ocorrencias_registradas.updated_at', '<=', $input['finalizada_data_fim'] . ' 23:59:59');
            }
        }
        
        $query->when($input['setor_notificante'] ?? null, fn($q, $value) =>
            $q->where('ocorrencias_registradas.processo_id', $value)
        );

        $query->when($input['setor_notificado'] ?? null, fn($q, $value) =>
            $q->where('ocorrencias_registradas.origem_id', $value)
        );
        
        $query->when($input['statusOcor'] ?? null, fn($q, $value) =>
            $q->where('ocorrencias_registradas.status', $value)
        );

        $query->when($input['responsavel_acao'] ?? null, fn($q, $value) =>
            $q->where('ocorrencias_registradas.responsavel_acao', 'like', $value . '%')
        );
        
        if(Auth::user()->funcao_id != 1){
            $query->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id);
        }

        if($comoQuery){
            return $query;
        }

        $ocorrenciasReg = $query->paginate(500);

        if ($ocorrenciasReg->isEmpty()) {
            return redirect()->back();
        }

        return $ocorrenciasReg;
    }

    private function queryOcorrenciasBase($numero = null, $data = null)
    {
        $usuario = Auth::user();

        return OcorrenciasRegistradas::query()
            ->select(
                'ocorrencias_registradas.*',
                'unidades.nome as nome_unidade',
                'processo.descricao as processo_desc',
                'origem.descricao as origem_desc',
                'notificacao.descricao as notificacao_desc',
                'ocorrencia.descricao as ocorrencia_desc',
                'descricao_ocorrencia.descricao as descricao_ocorren',
                'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc',
                'classificacao_dano.descricao as classificacao_dano_desc',
                'tipo_incidente.descricao as tipo_incidente_desc',
                'processo_tipo_incidente.descricao as processo_tipo_incidente_desc',
                'problema_tipo_incidente.descricao as problema_tipo_incidente_desc',
                'ocorrencias_registradas.data_ocorrencia as data_ocorren',
                'gestor.nome as nome_gestor',
                DeliberacaoOcorrencia::selectSql()
            )
            ->join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
            ->leftJoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
            ->leftJoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
            ->leftJoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
            ->leftJoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
            ->leftJoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
            ->leftJoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
            ->leftJoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
            ->leftJoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
            ->leftJoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
            ->leftJoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
            ->leftJoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')

            // Restrição por unidade.
            ->when($usuario->funcao_id != 1, function ($q) use ($usuario) {
                $q->where('ocorrencias_registradas.unidade_id', $usuario->unidade_id);
            })

            // Filtro por número.
            ->when(!empty($numero), function ($q) use ($numero) {
                $q->where('ocorrencias_registradas.numero', 'like', '%' . $numero . '%');
            })

            // Filtro por data.
            ->when(!empty($data), function ($q) use ($data) {
                $q->where('ocorrencias_registradas.data_ocorrencia', $data);
            });
    }

    public function filtroRegistroListagem(Request $request) 
    {
        $input = $request->all();

        if(!$input) {
            return redirect()->route('listagemOcorrenciasQualidade');
        }

        return redirect()->route('listagemOcorrenciasQualidade', [
            'filtroRegistro' => $input
        ]);
    }

    protected function filtroOcorrReg($input)
    {
        $query = DB::table('ocorrencias_registradas')
        ->join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
        ->leftJoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
        ->leftJoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
        ->leftJoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
        ->leftJoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
        ->leftJoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
        ->leftJoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
        ->leftJoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
        ->leftJoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
        ->leftJoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
        ->leftJoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
        ->leftJoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
        ->select(
            'ocorrencias_registradas.*',
            'unidades.nome as nome_unidade',
            'processo.descricao as processo_desc',
            'origem.descricao as origem_desc',
            'notificacao.descricao as notificacao_desc',
            'ocorrencia.descricao as ocorrencia_desc',
            'descricao_ocorrencia.descricao as descricao_ocorren',
            'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc',
            'classificacao_dano.descricao as classificacao_dano_desc',
            'tipo_incidente.descricao as tipo_incidente_desc',
            'processo_tipo_incidente.descricao as processo_tipo_incidente_desc',
            'problema_tipo_incidente.descricao as problema_tipo_incidente_desc',
            'gestor.nome as nome_gestor'
        );

        if (!empty($input['data_abertura_inicio'])) {
            $query->where('ocorrencias_registradas.created_at', '>=', $input['data_abertura_inicio']);
        }
        if (!empty($input['data_abertura_fim'])) {
            $query->where('ocorrencias_registradas.created_at', '<=', $input['data_abertura_fim'] . ' 23:59:59');
        }

        if (!empty($input['finalizada_data_inicio']) || !empty($input['finalizada_data_fim'])) {
            $query->where('ocorrencias_registradas.concluido', 1);
        }
        if (!empty($input['finalizada_data_inicio'])) {
            $query->where('ocorrencias_registradas.updated_at', '>=', $input['finalizada_data_inicio']);
        }
        if (!empty($input['finalizada_data_fim'])) {
            $query->where('ocorrencias_registradas.updated_at', '<=', $input['finalizada_data_fim'] . ' 23:59:59');
        }

        if (!empty($input['setor_notificante'])) {
            $query->where('ocorrencias_registradas.processo_id', $input['setor_notificante']);
        }
        if (!empty($input['setor_notificado'])) {
            $query->where('ocorrencias_registradas.origem_id', $input['setor_notificado']);
        }
        if (!empty($input['statusOcor'])) {
            $query->where('ocorrencias_registradas.status', $input['statusOcor']);
        }

        if (!empty($input['filtro_registro_acompanhamento_mensal'])) {
            $query->where('ocorrencias_registradas.deliberacao', 1);
        }
        if (!empty($input['filtro_registro_analise_fatores_contribuintes'])) {
            $query->where('ocorrencias_registradas.deliberacao', 2);
        }
        if (!empty($input['filtro_registro_reuniao_evento_adverso'])) {
            $query->where('ocorrencias_registradas.deliberacao', 3);
        }
        if (!empty($input['filtro_registro_improcedente'])) {
            $query->where('ocorrencias_registradas.deliberacao', 4);
        }

        if (!empty($input['ocorrencia_relacionada'])) {
            $query->where('ocorrencias_registradas.ocorrencia_id', $input['ocorrencia_relacionada']);
        }
        if (!empty($input['descricao_ocorrencia'])) {
            $query->where('ocorrencias_registradas.descricao_id', $input['descricao_ocorrencia']);
        }
        if (!empty($input['classificacao_ocorrencia'])) {
            $query->where('ocorrencias_registradas.classificacao_ocorrencia_id', $input['classificacao_ocorrencia']);
        }
        if (!empty($input['classificacao_dano'])) {
            $query->where('ocorrencias_registradas.classificacao_dano_id', $input['classificacao_dano']);
        }
        if (!empty($input['classificacao_tipo_incidente'])) {
            $query->where('ocorrencias_registradas.tipo_incidente_id', $input['classificacao_tipo_incidente']);
        }
        if (!empty($input['processo_tipo_incidente'])) {
            $query->where('ocorrencias_registradas.processo_tipo_incidente_id', $input['processo_tipo_incidente']);
        }
        if (!empty($input['problema_tipo_incidente'])) {
            $query->where('ocorrencias_registradas.problema_tipo_incidente_id', $input['problema_tipo_incidente']);
        }

        if(Auth::user()->funcao_id != 1){
            $query->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id);
        }
        
        $ocorrenciasReg = $query->paginate(200); 

        return $ocorrenciasReg;
    }

    public function listagemOcorrenciasQualidadeValidar(Request $request)
    { 
        $numero = $request->query('numero'); 
        $data   = $request->query('data'); 
        $ocorren  = Ocorrencia::all();
        // Listagem com todas as Ocorrências não validadas 
        $ocorrencias = $this->ocorrenQualiVal($numero, $data);
        $ocorrenciasFinalizar = $this->ocorrenFinalQual($numero, $data); 
        $todas_ocorrencias = Ocorrencia::all();
        $analises = AnaliseFatoresContribuintes::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $reunioes = ReuniaoEventoAdverso::all();
        $descricao_ocorrencias = DescricaoOcorrencia::all();
        $origens = Origem::all();
        $classificacao_danos = ClassificacaoDano::all();
        $processos_tipo_incidentes = ProcessoTipoIncidente::all();
        $classificacao_ocorrencias = ClassificacaoOcorrencia::all();
        $todos_processos = Processo::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/qualidade/validarOcorrenciasQualidade', compact('todos_processos', 'classificacao_ocorrencias',
        'ocorren', 'gestores', 'ocorrenciasFinalizar', 'analises', 'reunioes', 'todas_ocorrencias', 'classificacao_danos',
        'origens', 'descricao_ocorrencias', 'processos_tipo_incidentes', 'ocorrencias', 'unidade'));
    }

    protected function ocorrenFinalQual($numero = null, $data = null)
    { 
        if($numero || $data){
            if(Auth::user()->funcao_id != 1){
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                    ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                    ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                    ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                    ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                    ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                    ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                    ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                    ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                        'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                        'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc',
                        'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                        'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                    ->where('ocorrencias_registradas.concluido', 2)->where('ocorrencias_registradas.fluxo_setor', 2)
                    ->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id)
                    ->when(!empty($numero), function ($q) use ($numero) {
                        $q->where('ocorrencias_registradas.numero', 'like', '%'.$numero.'%');
                    })
                    ->when(!empty($data), function ($q) use ($data) {
                        $q->where('ocorrencias_registradas.data_relato', '=' ,$data);
                    })
                    ->where(
                        function ($q) {
                            $q->where('ocorrencias_registradas.deliberacao', '!=', 4)->where('ocorrencias_registradas.deliberacao', '!=', 1)->where('ocorrencias_registradas.deliberacao', '!=', null);
                        }
                    )
                    ->get();
            } else {
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                    ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                    ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                    ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                    ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                    ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                    ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                    ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                    ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                        'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                        'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                        'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc',
                        'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                    ->when(!empty($numero), function ($q) use ($numero) {
                        $q->where('ocorrencias_registradas.numero', 'like', '%'.$numero.'%');
                    })
                    ->when(!empty($data), function ($q) use ($data) {
                        $q->where('ocorrencias_registradas.data_relato', '=' ,$data);
                    })
                    ->where('ocorrencias_registradas.concluido', 2)
                    ->where('ocorrencias_registradas.fluxo_setor', 2)
                    ->where(
                        function ($q) {
                            $q->where('ocorrencias_registradas.deliberacao', '!=', 4)->where('ocorrencias_registradas.deliberacao', '!=', 1)->where('ocorrencias_registradas.deliberacao', '!=', null);
                        }
                    )
                    ->get();

            }
        } else {
            if(Auth::user()->funcao_id != 1){
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                    'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                    'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                    'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc',
                    'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                ->where('ocorrencias_registradas.concluido', 2)
                ->where('ocorrencias_registradas.fluxo_setor', 2)
                ->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id)
                ->where(
                    function ($q) {
                        $q->where('ocorrencias_registradas.deliberacao', '!=', 4)->where('ocorrencias_registradas.deliberacao', '!=', 1)->where('ocorrencias_registradas.deliberacao', '!=', null);
                    }
                )->get();
            } else {
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                    'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                    'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                    'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc',
                    'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                ->where('ocorrencias_registradas.concluido', 2)->where('ocorrencias_registradas.fluxo_setor', 2)->where(
                    function ($q) {
                        $q->where('ocorrencias_registradas.deliberacao', '!=', 4)->where('ocorrencias_registradas.deliberacao', '!=', 1)->where('ocorrencias_registradas.deliberacao', '!=', null);
                    }
                )->get();
            }
        }
    }

    protected function ocorrenQualiVal($numero = null, $data = null)
    {
        if($numero || $data){
            if(Auth::user()->funcao_id != 1){
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                    ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                    ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                    ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                    ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                    ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                    ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                    ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                    ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                        'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                        'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc',
                        'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                        'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                    ->where('ocorrencias_registradas.concluido', 0)
                    ->where('ocorrencias_registradas.fluxo_setor', 2)
                    ->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id)
                    ->when(!empty($numero), function ($q) use ($numero) {
                        $q->where('ocorrencias_registradas.numero', 'like', '%'.$numero.'%');
                    })
                    ->when(!empty($data), function ($q) use ($data) {
                        $q->where('ocorrencias_registradas.data_relato', '=' ,$data);
                    })
                    ->orderBy('ocorrencias_registradas.deliberacao', 'asc')->get();
            } else {
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                    ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                    ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                    ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                    ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                    ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                    ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                    ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                    ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                        'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                        'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc',
                        'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                        'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                    ->where('ocorrencias_registradas.concluido', 0)
                    ->where('ocorrencias_registradas.fluxo_setor', 2)
                    ->when(!empty($numero), function ($q) use ($numero) {
                        $q->where('ocorrencias_registradas.numero', 'like', '%'.$numero.'%');
                    })
                    ->when(!empty($data), function ($q) use ($data) {
                        $q->where('ocorrencias_registradas.data_relato', '=' ,$data);
                    })
                    ->orderBy('ocorrencias_registradas.deliberacao', 'asc')->get();
            }
        } else {
            if(Auth::user()->funcao_id != 1){
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                    ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                    ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                    ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                    ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                    ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                    ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                    ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                    ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                        'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                        'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc',
                        'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                        'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                    ->where('ocorrencias_registradas.concluido', 0)
                    ->where('ocorrencias_registradas.fluxo_setor', 2)
                    ->where('ocorrencias_registradas.unidade_id', Auth::user()->unidade_id)
                    ->orderBy('ocorrencias_registradas.deliberacao', 'asc')->get();
            } else {
                return OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
                    ->leftjoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
                    ->leftjoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
                    ->leftjoin('notificacao', 'ocorrencias_registradas.notificacao_id', '=', 'notificacao.id')
                    ->leftjoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
                    ->leftjoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
                    ->leftjoin('classificacao_ocorrencia', 'ocorrencias_registradas.classificacao_ocorrencia_id', '=', 'classificacao_ocorrencia.id')
                    ->leftjoin('classificacao_dano', 'ocorrencias_registradas.classificacao_dano_id', '=', 'classificacao_dano.id')
                    ->leftjoin('tipo_incidente', 'ocorrencias_registradas.tipo_incidente_id', '=', 'tipo_incidente.id')
                    ->leftjoin('processo_tipo_incidente', 'ocorrencias_registradas.processo_tipo_incidente_id', '=', 'processo_tipo_incidente.id')
                    ->leftjoin('problema_tipo_incidente', 'ocorrencias_registradas.problema_tipo_incidente_id', '=', 'problema_tipo_incidente.id')
                    ->leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                    ->select('ocorrencias_registradas.*', 'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                        'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc', 'descricao_ocorrencia.descricao as descricao_ocorren',
                        'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc', 'classificacao_dano.descricao as classificacao_dano_desc',
                        'tipo_incidente.descricao as tipo_incidente_desc', 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc','ocorrencias_registradas.data_ocorrencia as data_ocorren',
                        'problema_tipo_incidente.descricao as problema_tipo_incidente_desc','gestor.nome as nome_gestor')
                    ->where('ocorrencias_registradas.concluido', 0)
                    ->where('ocorrencias_registradas.fluxo_setor', 2)
                    ->orderBy('ocorrencias_registradas.deliberacao', 'asc')->get();
            }
        }
    }
    
    public function listagemOcorrenciasQualValPesq(Request $request)
    {
        $input = $request->all(); 
       
        return redirect()->route('listagemOcorrenciasQualidadeValidar', [
            'numero' => $input['numero'],
            'data'   => $input['data_ocorrencia_pesq']
        ]);
    }   

    // FLUXO DE OCORRÊNCIAS QUALIDADE

    // Validar Ocorrência Setor da Qualidade
    public function validar_ocorrencia($id)
    {
        $ocorrencia     = OcorrenciasRegistradas::where('id', $id)->get();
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
        $users = User::where('status', 0)->get();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/qualidade/validar_ocorrencia', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'unidade'));
    }

    public function validar_ocorrencia_repetidas($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $ocorrenciasReg = OcorrenciasRegistradas::all();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $users = User::where('status', 0)->get();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/qualidade/validar_ocorrencia_repetidas', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'unidade'));
    }

    public function valida_ocorrencia_qualidade(Request $request, $id)
    {
        $input = $request->all();
        $validator = 'Ocorrência a ser Validada'; 
        // Sem deliberação escolhida a tela volta com o aviso, em vez de quebrar no switch.
        switch((int) ($input['status'] ?? 0)){
            case 1:
                return redirect()->route('acompanhamento_mensal_processo', $id)
                    ->withErrors($validator);
            case 2:
                return redirect()->route('analiseFatoresContribuintes', $id)
                    ->withErrors($validator);
            case 3:
                return redirect()->route('reuniao_evento_adverso', $id)
                    ->withErrors($validator);
            case 4:
                return redirect()->route('improcedente', $id)
                    ->withErrors($validator);
            case 5:
                return redirect()->route('tela_finalizar_ocorrencia', $id)
                    ->withErrors($validator);
            case 6:
                return redirect()->route('analise_evento', $id)
                    ->withErrors($validator);
            default:
                $validator = 'Deliberação inválida';
                return redirect()->back()
                    ->withErrors($validator);
        }
    }

    /**
     * Reencaminha para outro gestor uma ocorrência que já está no fluxo.
     * A deliberação e as etapas já registradas são mantidas: muda apenas o
     * responsável, que recebe o aviso por e-mail.
     */
    public function reencaminhar_gestor(Request $request, $id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->first();
        if(!$ocorrencia){
            return redirect()->route('listagemOcorrenciasQualidade')
                ->withErrors('Ocorrência não encontrada.');
        }
        if((int) $ocorrencia->concluido === 1){
            return redirect()->back()
                ->withErrors('Ocorrência encerrada: não é possível reencaminhá-la.');
        }
        $validator = Validator::make($request->all(), [
            'gestor' => 'required|exists:gestor,id',
        ], [
            'gestor.required' => 'Selecione o gestor que receberá a ocorrência.',
            'gestor.exists'   => 'Gestor inválido.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }

        $gestor = Gestor::where('id', $request->input('gestor'))->first();
        OcorrenciasRegistradas::where('id', $id)->update(array(
            'gestor'      => $gestor->id,
            'fluxo_setor' => 1,
            'concluido'   => 2,
            'status'      => 2,
        ));
        ValidacaoOcorrencias::create([
            'ocorrencia_id'          => $id,
            'setor'                  => 2,
            'deliberacao_ocorrencia' => $ocorrencia->deliberacao,
        ]);

        $this->avisarGestorReencaminhamento($ocorrencia, $gestor, $request->input('mensagem'));

        return redirect()->route('visualizarOcorrencia', $id)
            ->withErrors('Ocorrência reencaminhada para '.$gestor->nome.'.');
    }

    /**
     * Aviso do reencaminhamento para o novo gestor. Sem e-mail cadastrado nada é
     * enviado, e a falha no envio é registrada em log sem desfazer a troca.
     */
    protected function avisarGestorReencaminhamento($ocorrencia, $gestor, $mensagem)
    {
        if(!filter_var($gestor->email, FILTER_VALIDATE_EMAIL)){
            return;
        }
        try {
            Mail::send('email.reencaminhamentoGestor', [
                'ocorrencia' => $ocorrencia,
                'gestor'     => $gestor->nome,
                'mensagem'   => $mensagem,
            ], function($m) use ($gestor, $ocorrencia) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia->numero);
                $m->to($gestor->email);
            });
        } catch (\Throwable $e) {
            Log::error('Falha ao enviar o e-mail de reencaminhamento da ocorrência '.$ocorrencia->numero.': '.$e->getMessage());
        }
    }

    // Alterar Ocorrência Setor da Qualidade
    public function alterar_ocorrencia($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $ocorrenciasReg = OcorrenciasRegistradas::all();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $users = User::where('status', 0)->get();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ids = array('22','23','24','25','26','27','28','29','30','31','32','33');
        $ocorren  = Ocorrencia::whereIn('id', $ids)->get();
        $descricao_ocorrencia = DescricaoOcorrencia::whereIn('ocorrencia_id', $ids)->get();
        return view('fluxo_qualidade/qualidade/alterar_ocorrencia', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'unidade'));
    }

    public function update_registro_ocorrencia(Request $request, $id)
    {
        $ocorr = OcorrenciasRegistradas::where('id', $id)->get();
        $validator = Validator::make($request->all(), [
            'data_ocorrencia' => 'required',
            'data_relato' => 'required',
            'processo_id' => 'required',
            'origem_id' => 'required',
            'notificacao_id' => 'required',
            'ocorrencia_id' => 'required',
            'descricao_id' => 'required',
            'descricao_evento' => 'required',
            'classificacao_ocorrencia_id' => 'required',
            'anexo' => 'nullable|file|mimes:pdf,jpg,png',
            'anexo_secundario' => 'nullable|file|mimes:pdf,jpg,png'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        }
        $input = $request->except(['anexo', 'anexo_secundario']);

        if ($request->hasFile('anexo') && $request->file('anexo')->isValid()) {
            $uid = Str::uuid();
            $file = $request->file('anexo');
            $filename = $file->getClientOriginalName();
            $filename = $uid.$filename;
            $request->file('anexo')->move('../public/storage/ocorrencias/anexos/', $filename);
    
            if ($ocorr[0]->anexo && file_exists('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo)) {
                unlink('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo);
            }
    
            $input['anexo'] = $filename;
        }
    
        // Anexo secundário
        if ($request->hasFile('anexo_secundario') && $request->file('anexo_secundario')->isValid()) {
            $uid = Str::uuid();
            $file2 = $request->file('anexo_secundario');
            $filename2 = $file2->getClientOriginalName();
            $filename2 = $uid.$filename2;
            $request->file('anexo_secundario')->move('../public/storage/ocorrencias/anexos/', $filename2);
    
            if ($ocorr[0]->anexo_secundario && file_exists('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo_secundario)) {
                unlink('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo_secundario);
            }
    
            $input['anexo_secundario'] = $filename2;
        }
        if($input['classificacao_ocorrencia_id'] != 5){
            $input['classificacao_dano_id'] = null;
        }
        
        if($input['classificacao_ocorrencia_id'] == 4) {
            $input['classificacao_dano_id'] = "1";
        }
        
        $input['gestor'] = $ocorr[0]->gestor;
        $registroOcorrencia = OcorrenciasRegistradas::find($id);
        $registroOcorrencia->update($input);
        $validator = 'Ocorrência Alterada com Sucesso.';
        return redirect()->route('validar_ocorrencia', $id)
            ->withErrors($validator);
    }
    
    // Alterar Ocorrência Setor da Qualidade
    public function alterar_ocorrencia_hss($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $ocorrenciasReg = OcorrenciasRegistradas::all();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $users = User::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ids = array('34','35','36','37','38','39','40','41','42','43','44','45','46','47','48','49','50','51','52','53','54','55','56','57','58','59','60','61','62','63','64','65','66','67','68','69');
        $ocorren  = Ocorrencia::whereIn('id', $ids)->get();
        $descricao_ocorrencia = DescricaoOcorrencia::whereIn('ocorrencia_id', $ids)->get();
        return view('fluxo_qualidade/qualidade/alterar_ocorrencia_hss', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'unidade'));
    }

    public function update_registro_ocorrencia_hss(Request $request, $id)
    { 
        $ocorr = OcorrenciasRegistradas::where('id', $id)->get();
        $validator = Validator::make($request->all(), [
            'data_ocorrencia'  => 'required',
            'data_relato' => 'required',
            'processo_id' => 'required',
            'idade'       => 'required',
            'data_internacao'  => 'required',
            'turno'            => 'required',
            'ocorrencia_id'    => 'required',
            'descricao_evento' => 'required',
            'classificacao_ocorrencia_id' => 'required',
            'anexo' => 'nullable|file|mimes:pdf,jpg,png',
            'anexo_secundario' => 'nullable|file|mimes:pdf,jpg,png',
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        }
        $input = $request->except(['anexo', 'anexo_secundario']);
        
        if($input['classificacao_ocorrencia_id'] == 1 || $input['classificacao_ocorrencia_id'] == 2 || $input['classificacao_ocorrencia_id'] == 3) {
            $input['classificacao_dano_id'] = NULL;
        }

        if ($request->hasFile('anexo') && $request->file('anexo')->isValid()) {
            $uid = Str::uuid();
            $file = $request->file('anexo');
            $filename = $file->getClientOriginalName();
            $filename = $uid.$filename;
            $request->file('anexo')->move('../public/storage/ocorrencias/anexos/', $filename);
    
            if ($ocorr[0]->anexo && file_exists('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo)) {
                unlink('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo);
            }
    
            $input['anexo'] = $filename;
        }
    
        // Anexo secundário
        if ($request->hasFile('anexo_secundario') && $request->file('anexo_secundario')->isValid()) {
            $uid = Str::uuid();
            $file2 = $request->file('anexo_secundario');
            $filename2 = $file2->getClientOriginalName();
            $filename2 = $uid.$filename2;
            $request->file('anexo_secundario')->move('../public/storage/ocorrencias/anexos/', $filename2);
    
            if ($ocorr[0]->anexo_secundario && file_exists('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo_secundario)) {
                unlink('../public/storage/ocorrencias/anexos/'.$ocorr[0]->anexo_secundario);
            }
    
            $input['anexo_secundario'] = $filename2;
        }
        $input['gestor'] = $ocorr[0]->gestor;
        $registroOcorrencia = OcorrenciasRegistradas::find($id);
        $registroOcorrencia->update($input);
        $validator = 'Ocorrência Alterada com Sucesso.';
        return redirect()->route('validar_ocorrencia', $id)
            ->withErrors($validator);
    }
    
    public function tela_finalizar_ocorrencia($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $ocorrenciasReg = OcorrenciasRegistradas::all();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $gestores = Gestor::all();
        return view('fluxo_qualidade/qualidade/tela_finalizar_ocorrencia', compact('gestores','ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function tela_finalizar_ocorrencia_rep(Request $request)
    {
        $ocorrencias = OcorrenciasRegistradas::all();
        $ocorrenciasReg = OcorrenciasRegistradas::all();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $gestores = Gestor::all();

        // Grupo escolhido na tela inicial. Sem ele a tela abriria sempre o primeiro
        // grupo, finalizando ocorrências diferentes das que o usuário selecionou.
        $idsGrupo = array_values(array_filter(array_map(
            'intval',
            explode(',', (string) $request->input('id_ocorrencias'))
        )));

        $grupo = $idsGrupo
            ? OcorrenciasRegistradas::whereIn('id', $idsGrupo)
                ->where('unidade_id', Auth::user()->unidade_id)
                ->where('status', 0)->where('concluido', 0)
                ->orderBy('id', 'asc')->get()
            : collect();

        if($grupo->count() < 2){
            return redirect()->route('home')
                ->withErrors('Selecione um grupo de ocorrências semelhantes que ainda esteja aberto.');
        }

        return view('fluxo_qualidade/qualidade/tela_finalizar_ocorrencia_rep', compact('grupo','gestores','ocorrencias', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    /**
     * Agrupa notificações semelhantes: a primeira do grupo continua aberta e segue
     * para o gestor, e as demais são encerradas como duplicadas, com a justificativa
     * registrada em cada uma. Assim o gestor recebe um único encaminhamento.
     */
    public function finalizar_ocorrencia_rep(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'justificativa' => 'required',
            'ids'           => 'required',
        ], [
            'justificativa.required' => 'Informe a justificativa do agrupamento.',
            'ids.required'           => 'Nenhuma ocorrência foi selecionada.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }

        $ids = array_values(array_filter(array_map('intval', explode(',', (string) $request->input('ids')))));
        $grupo = OcorrenciasRegistradas::whereIn('id', $ids)
            ->where('unidade_id', Auth::user()->unidade_id)
            ->where('status', 0)->where('concluido', 0)
            ->orderBy('id', 'asc')->get();

        if($grupo->count() < 2){
            return redirect()->route('home')
                ->withErrors('Selecione um grupo de ocorrências semelhantes que ainda esteja aberto.');
        }

        // A primeira permanece em aberto para ser tratada pelo gestor.
        $duplicadas = $grupo->slice(1);
        $principal = $grupo->first();

        foreach($duplicadas as $duplicada){
            OcorrenciasRegistradas::where('id', $duplicada->id)
                ->update(array('concluido' => 1, 'deliberacao' => 2, 'status' => 1));
            ValidacaoOcorrencias::create([
                'ocorrencia_id'          => $duplicada->id,
                'setor'                  => 2,
                'deliberacao_ocorrencia' => 2,
            ]);
            // Guarda a justificativa para o gestor e a qualidade consultarem depois.
            AprovacaoOcorrencia::create([
                'ocorrencia_id' => $duplicada->id,
                'deliberacao'   => 2,
                'justificativa' => 'Agrupada na ocorrência '.$principal->numero.'. '.$request->input('justificativa'),
            ]);
        }

        return redirect()->route('home')
            ->withErrors($duplicadas->count().' ocorrência(s) agrupada(s) na '.$principal->numero.'.');
    }

    public function finalizar_ocorrencia(Request $request, $id)
    {
        $input = $request->all();
        $input['ocorrencia_id'] = $id;
        $input['deliberacao_ocorrencia'] = 2;
        $input['status'] = 1;
        $input['concluido'] = 1;
        $input['fluxo_setor'] = 1;
        $input['setor'] = 2;
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $validacao = ValidacaoOcorrencias::create($input);
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('concluido' => 1, 'deliberacao' => 2, 'status' => 1));
        $validator = 'Ocorrência Finalizada com Sucesso.';
        return redirect()->route('listagemOcorrenciasQualidadeValidar')
            ->withErrors($validator);        
    }

    // Acompanhamento mensal pelo processo
    public function acompanhamento_mensal_processo($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $gestores = Gestor::orderBy('nome', 'asc')->where('unidade_id', Auth::user()->unidade_id)->where('status', 'Ativo')->get();
        // Variáveis com informações presentes no Modal
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/qualidade/acompanhamento_mensal_processo', compact('ocorrencia', 'gestores',  'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function storeAcompanhamentoMensalProcesso(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'responsavel' => 'required',
            'frequencia' => 'required',
            'data_revisao' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            
            $input['ocorrencia_id'] = $id;
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 1, 'concluido' => 2, 'gestor' => $input['responsavel'], 'status' => 2));
            $gestor = Gestor::where('id', $input['responsavel'])->get();
            $responsavel = Gestor::where('id', $input['responsavel'])->get();
            $email = $gestor[0]->email;
            $acompanhamento = AcompanhamentoMensal::create($input);
            $input['deliberacao_ocorrencia'] = 1;
            $input['setor'] = 2;
            $validacao = ValidacaoOcorrencias::create($input);
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
            $mensagem = $input['mensagem']; 
            try { 
                Mail::send('email.acompanhamentoMensal', ['ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $ocorrencia, $mensagem, $responsavel) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                    $m->to($email);
                });
            } catch(Throwable $e) {
                $email = 'portal@envio.hcpgestao.org.br';
                Mail::send('email.acompanhamentoMensal', ['ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $ocorrencia, $mensagem, $responsavel) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                    $m->to($email);
                });
            }
            if(isset($input['responsaveis_sinalizar'])){
                $responsaveisSinal = $input['responsaveis_sinalizar'];
                foreach($responsaveisSinal as $resp){
                    $gestor = Gestor::where('id', $resp)->get();
                    $email = $gestor[0]->email;
                    if(sizeof($gestor) <= 0 || $gestor[0]->email == $responsavel[0]->email){
                        continue;
                    }
                    Mail::send('email.acompanhamentoMensal', ['ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $responsavel, $ocorrencia, $mensagem) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                        $m->to($email);
                    });
                }
            }
            $validator = 'Ocorrência Validada com Sucesso.';
            return redirect()->route('listagemOcorrenciasQualidadeValidar')
                ->withErrors($validator);
        }
    }
    
    // Análise de Evento
    public function analise_evento($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $gestores = Gestor::orderBy('nome', 'asc')->where('unidade_id', Auth::user()->unidade_id)->where('status', 'Ativo')->get();

        // Variáveis com informações presentes no Modal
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
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        if(ValidacaoOcorrencias::where('ocorrencia_id', $id)->exists()) {
            $validator = "Validação já realizada";
            return redirect()->route('listagemOcorrencias')->withErrors($validator);
        }
        return view('fluxo_qualidade/qualidade/analiseEvento', compact('ocorrencia', 'gestores', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function storeAnaliseEvento(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'responsavel' => 'required',
            'prazo'       => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $input['ocorrencia_id'] = $id;
            $input['ferramenta_analise'] = 3;
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 2, 'concluido' => 2, 'gestor' => $input['responsavel'], 'status' => 2));
            $input['status'] = 1;
            DB::statement('UPDATE analise_fatores_contribuintes SET status = 0 WHERE ocorrencia_id  = '.$id.';');
            $analise = AnaliseFatoresContribuintes::create($input);
            $input['deliberacao_ocorrencia'] = 2;
            $input['setor'] = 2;
            $validacao = ValidacaoOcorrencias::create($input);
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
            $gestor = Gestor::where('id', $input['responsavel'])->get();
            $email = $gestor[0]->email;
            $mensagem = $input['mensagem'];
            $responsavel = Gestor::where('id', $input['responsavel'])->get();
            Mail::send('email.analiseEvento', ['ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'responsavel' => $responsavel, 'email' => $email], function($m) use ($email, $ocorrencia, $mensagem, $responsavel) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                $m->to($email);
            });
            $validator = 'Ocorrência Validada com Sucesso.';
            return redirect()->route('listagemOcorrenciasQualidadeValidar')
                ->withErrors($validator);
        }
    }

    // Análise de Fatores Contribuintes
    public function analiseFatoresContribuintes($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $gestores = Gestor::orderBy('nome', 'asc')->where('unidade_id', $ocorrencia[0]->unidade_id)->where('status', 'Ativo')->get();
       
        // Variáveis com informações presentes no Modal
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/qualidade/analiseFatoresContribuintes', compact('ocorrencia', 'gestores', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function storeAnaliseFatoresContribuintes(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'responsavel'        => 'required',
            'prazo'              => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $input['ocorrencia_id'] = $id;
            $input['ferramenta_analise'] = 2;
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 2, 'concluido' => 2, 'gestor' => $input['responsavel'], 'status' => 2));
            $input['status'] = 1;
            DB::statement('UPDATE analise_fatores_contribuintes SET status = 0 WHERE ocorrencia_id  = '.$id.';');
            $analise = AnaliseFatoresContribuintes::create($input);
            $input['deliberacao_ocorrencia'] = 2;
            $input['setor'] = 2;
            $validacao = ValidacaoOcorrencias::create($input);
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
            $gestor = Gestor::where('id', $input['responsavel'])->get();
            $responsavel = Gestor::where('id', $input['responsavel'])->get();
            $email = $gestor[0]->email;
            $mensagem = $input['mensagem'];
            Mail::send('email.analiseFatoresContribuintes', ['ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $ocorrencia, $mensagem, $responsavel) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                $m->to($email);
            });
            if(isset($input['responsaveis_sinalizar'])){
                $responsaveisSinal = $input['responsaveis_sinalizar'];
                foreach($responsaveisSinal as $resp){
                    $gestor = Gestor::where('id', $resp)->get();
                    $email = $gestor[0]->email;
                    if(sizeof($gestor) <= 0 || $gestor[0]->email == $responsavel[0]->email){
                        continue;
                    }
                    Mail::send('email.acompanhamentoMensal', ['ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $responsavel, $ocorrencia, $mensagem) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                        $m->to($email);
                    });
                }
            }
            $validator = 'Ocorrência Validada com Sucesso.';
            return redirect()->route('listagemOcorrenciasQualidadeValidar')
                ->withErrors($validator);
        }
    }

    // Tela de Improcedente
    public function improcedente($id)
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
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/qualidade/improcedente', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function storeImprocedente(Request $request, $id)
    {
        $input = $request->all();
        $input['ocorrencia_id'] = $id;
        $improcedente = Improcedente::create($input);
        $input['deliberacao_ocorrencia'] = 4;
        $input['setor'] = 2;
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $validacao = ValidacaoOcorrencias::create($input);
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('concluido' => 1, 'deliberacao' => 4, 'status' => 4));
        $validator = 'Ocorrência Validada como Improcedente com Sucesso.';
        return redirect()->route('listagemOcorrenciasQualidadeValidar')
            ->withErrors($validator);
    }

    // Tela de Reunião de Evento Adverso
    public function reuniao_evento_adverso($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->where('fluxo_Setor', 2)->get(); 
        $gestores = Gestor::orderBy('nome', 'asc')->where('unidade_id', Auth::user()->unidade_id)->where('status', 'Ativo')->get();
        // Variáveis com informações presentes no Modal
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/qualidade/reuniao_evento_adverso', compact('ocorrencia', 'gestores', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function storeReuniaoEventoAdverso(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'responsavel' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        } else {
            $input['ocorrencia_id'] = $id;
            $reuniao = ReuniaoEventoAdverso::create($input);
            $input['deliberacao_ocorrencia'] = 3;
            $input['setor'] = 2;
            $validacao = ValidacaoOcorrencias::create($input);
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('status' => 2, 'deliberacao' => 3, 'concluido' => 2, 'gestor' => $input['responsavel'], 'fluxo_setor' => 1));
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
            $responsavel = Gestor::where('id', $input['responsavel'])->get();
            $mensagem = $input['mensagem'];

            if($ocorrencia[0]->unidade_id == 2){
                $emailsVal = array('gestaoderisco@hmr.org.br', $responsavel[0]->email);
            } else {
                $emailsVal = array($responsavel[0]->email);
            }

            foreach($emailsVal as $email){
                $gestor = Gestor::where('email', $email)->get();
                if(sizeof($gestor) <= 0){
                    continue;
                }
                Mail::send('email.eventoAdversoGrave', ['gestor' => $gestor, 'ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $responsavel, $ocorrencia, $mensagem, $gestor) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                    $m->to($email);
                });
            }

            if(isset($input['responsaveis_sinalizar'])){
                $responsaveisSinal = $input['responsaveis_sinalizar'];
                foreach($responsaveisSinal as $resp){
                    $gestor = Gestor::where('id', $resp)->get();
                    $email = $gestor[0]->email;
                    if(sizeof($gestor) <= 0 || $gestor[0]->email == $responsavel[0]->email){
                        continue;
                    }
                    Mail::send('email.eventoAdversoGrave', ['gestor' => $gestor, 'ocorrencia' => $ocorrencia, 'mensagem' => $mensagem, 'email' => $email, 'responsavel' => $responsavel], function($m) use ($email, $responsavel, $ocorrencia, $mensagem, $gestor) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                        $m->to($email);
                    });
                }
            }
            $validator = 'Ocorrência Validada com Sucesso.';
            return redirect()->route('listagemOcorrenciasQualidadeValidar')
                ->withErrors($validator);
        }
    }

    public function painel_reuniao($id)
    {
        if(ProtocoloLondres::where('ocorrencia_id', $id)->exists()){
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
            $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
            return view('fluxo_qualidade/qualidade/painel_reuniao', compact('ocorrencia', 'unidade'));
        } else {
            return redirect()->route('protocolo_londres', [$id]);
        }
    }

    public function storePainelReuniao(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao_evento' => 'required',
            'fatores_contribuintes' => 'required',
            'ata_descricao' => 'required',
            'upload' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $upload = $_FILES['upload']['name'];
		    $extensao = pathinfo($upload, PATHINFO_EXTENSION);
            if($extensao == 'pdf' || $extensao == 'png' || $extensao == 'jpg' || $extensao == 'jpeg'){
                $uid = Str::uuid();
                $upload = $uid.$upload;
                $request->file('upload')->move('../public/storage/reuniao_evento_adverso/upload/', $upload);
                $input['upload'] = $upload;
                $reuniao = ReuniaoEventoAdverso::where('ocorrencia_id', $id)->get();
                $reuniaoEvento = ReuniaoEventoAdverso::find($reuniao[0]->id);
                $reuniaoEvento->update($input);
                $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('concluido' => 1, 'status' => 1));
                $validator = 'Reunião Finalizada com Sucesso';
                return redirect()->route('listagemOcorrenciasQualidadeValidar')
                    ->withErrors($validator);
            } else {
                $validator = 'O ARQUIVO DEVE SER ENVIADO NO FORMATO PDF, PNG ou JPEG';
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput(session()->flashInput($request->input()));
            }

        }
    }

    public function tela_finaliza_acompanhamento($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $processo = Processo::all();
        $origem = Origem::all();
        $notificacao = Notificacao::all();
        $ocorren = Ocorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $classificacao_dano = ClassificacaoDano::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        // A tela de devolução precisa saber se o fluxo veio da análise do evento, para pedir
        // o novo prazo na reprovação.
        view()->share('fluxoAnaliseEvento', $this->fluxoAnaliseEvento($id));
        view()->share('prazoAnaliseEvento', optional(AnaliseFatoresContribuintes::where('ocorrencia_id', $id)->orderBy('id', 'desc')->first())->prazo);
        if($ocorrencia[0]->concluido != 2){
            $validator = 'Não é possível Finalizar esta Ocorrência.';
            return redirect()->route('listagemOcorrenciasQualidadeValidar')
                ->withErrors($validator);
        } else {
            if($ocorrencia[0]->deliberacao == 3){
                $protocoloLondres = ProtocoloLondres::where('ocorrencia_id', $id)->get();
                $complementoProt = ComplementoProtocoloLondres::where('ocorrencia_id', $id)->get();
                $recomendacoesProt = RecomendacoesProtocoloLondres::where('ocorrencia_id', $id)->get();
                $cincoPqs = CincoPorques::where('ocorrencia_id', $id)->get();
                $cincoWdoisH = CincoWDoisH::where('ocorrencia_id', $id)->get();
                $arquivo = ArquivoCWDH::where('ocorrencia_id', $id)->get();
                $analise = AnaliseEvento::where('ocorrencia_id', $id)->get();
                return view('fluxo_qualidade/qualidade/tela_finaliza_acompanhamento', compact('ocorrencia', 'protocoloLondres', 'complementoProt', 'recomendacoesProt', 'gestores', 'processo', 'origem', 'notificacao', 'ocorren', 'descricao_ocorrencia', 'classificacao_ocorrencia', 'classificacao_dano', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade', 'cincoPqs', 'cincoWdoisH', 'arquivo', 'analise'));
            } elseif($ocorrencia[0]->deliberacao == 2) {
                $protocoloLondres = ProtocoloLondres::where('ocorrencia_id', $id)->get();
                $complementoProt = ComplementoProtocoloLondres::where('ocorrencia_id', $id)->get();
                $recomendacoesProt = RecomendacoesProtocoloLondres::where('ocorrencia_id', $id)->get();
                $cincoPqs = CincoPorques::where('ocorrencia_id', $id)->get();
                $cincoWdoisH = CincoWDoisH::where('ocorrencia_id', $id)->get();
                $arquivo = ArquivoCWDH::where('ocorrencia_id', $id)->get();
                $analise = AnaliseEvento::where('ocorrencia_id', $id)->get();
                return view('fluxo_qualidade/qualidade/tela_finaliza_acompanhamento', compact('ocorrencia', 'gestores', 'processo', 'origem', 'notificacao', 'ocorren', 'descricao_ocorrencia', 'classificacao_ocorrencia', 'classificacao_dano', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'cincoPqs', 'cincoWdoisH', 'protocoloLondres', 'complementoProt', 'recomendacoesProt', 'unidade', 'arquivo', 'analise'));
            } else { 
                $analise = AnaliseEvento::where('ocorrencia_id', $id)->get();
                return view('fluxo_qualidade/qualidade/tela_finaliza_acompanhamento', compact('ocorrencia', 'gestores', 'processo', 'origem', 'notificacao', 'ocorren', 'descricao_ocorrencia', 'classificacao_ocorrencia', 'classificacao_dano', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade', 'analise'));
            }
        }
    }

    public function finaliza_acompanhamento(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'justificativa' => 'required',
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $ocorr = OcorrenciasRegistradas::where('id', $id)->get();
            $input['ocorrencia_id'] = $id;
            $input['deliberacao'] = $ocorr[0]->deliberacao;
            $aprovacao = AprovacaoOcorrencia::create($input);

            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('concluido' => 1, 'status' => 1));

            // Avisa o gestor da aprovação, com a justificativa, como já acontece
            // na reprovação. A falha no envio não impede o encerramento.
            $this->avisarGestorAprovacao($ocorr[0], $aprovacao->justificativa);

            $validator = 'Ocorrência Finalizada com Sucesso';
            return redirect()->route('listagemOcorrenciasQualidadeValidar')
                ->withErrors($validator);
        }
    }

    protected function avisarGestorAprovacao($ocorrencia, $justificativa)
    {
        $gestor = $ocorrencia->gestor ? Gestor::where('id', $ocorrencia->gestor)->first() : null;
        if(!$gestor || !filter_var($gestor->email, FILTER_VALIDATE_EMAIL)){
            return;
        }
        try {
            Mail::send('email.aprovacaoOcorrenciaGestor', [
                'ocorrencia'    => $ocorrencia,
                'gestor'        => $gestor->nome,
                'justificativa' => $justificativa,
            ], function($m) use ($gestor, $ocorrencia) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Portal de Ocorrências - Tratativa aprovada - Ocorrência: '.$ocorrencia->numero);
                $m->to($gestor->email);
            });
        } catch (\Throwable $e) {
            Log::error('Falha ao enviar o e-mail de aprovação da ocorrência '.$ocorrencia->numero.': '.$e->getMessage());
        }
    }

    public function reprovar_acompanhamento(Request $request, $id)
    {
        $input = $request->all();
        $ocorr = OcorrenciasRegistradas::where('id', $id)->get();
        $analiseEvento = $this->fluxoAnaliseEvento($id);
        $regras = ['justificativa' => 'required'];
        $mensagens = [];
        if($analiseEvento){
            $regras['prazo'] = 'required|date';
            $mensagens['prazo.required'] = 'Informe o novo prazo para a análise do evento.';
            $mensagens['prazo.date']     = 'Prazo inválido.';
        }
        $validator = Validator::make($request->all(), $regras, $mensagens);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $input['ocorrencia_id'] = $id;
            $input['deliberacao'] = $ocorr[0]->deliberacao;
            $reprovacao = ReprovacaoOcorrencia::create($input);

            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 2, 'concluido' => 2, 'status' => 2));
            $input['deliberacao_ocorrencia'] = 2;
            $input['setor'] = 2;
            $reprovacao = ValidacaoOcorrencias::create($input);

            if($analiseEvento){
                DB::statement('UPDATE analise_fatores_contribuintes SET status = 0 WHERE ocorrencia_id = '.(int) $id.';');
                AnaliseFatoresContribuintes::create([
                    'ocorrencia_id'      => $id,
                    'mensagem'           => $request->input('justificativa'),
                    'responsavel'        => $ocorr[0]->gestor,
                    'prazo'              => $request->input('prazo'),
                    'ferramenta_analise' => 3,
                    'status'             => 1,
                ]);
            }



            $validator = 'Ocorrência Retornada ao Fluxo com Sucesso';
            return redirect()->route('listagemOcorrenciasQualidadeValidar')
                ->withErrors($validator);
        }
    }

    /**
     * A ocorrência entrou no fluxo pela análise do evento quando a qualidade gravou a
     * ferramenta de análise 3, ou quando o gestor já registrou a análise do evento.
     */
    protected function fluxoAnaliseEvento($id)
    {
        return AnaliseFatoresContribuintes::where('ocorrencia_id', $id)->where('ferramenta_analise', 3)->exists()
            || AnaliseEvento::where('ocorrencia_id', $id)->exists();
    }

    /**
     * Planilha com a tratativa de cada ocorrência (análise do evento, protocolo de
     * Londres, cinco porquês, plano de ação e acompanhamento mensal) e as
     * justificativas da qualidade (aprovação, reprovação e improcedente).
     */
    public function exportarTratativas(Request $request)
    {
        $unidadeId = (int) Auth::user()->unidade_id;
        $ids = array_filter(array_map('intval', (array) $request->input('ocorrenciaId', [])));

        $ocorrencias = OcorrenciasRegistradas::leftJoin('processo', 'ocorrencias_registradas.processo_id', '=', 'processo.id')
            ->leftJoin('origem', 'ocorrencias_registradas.origem_id', '=', 'origem.id')
            ->leftJoin('ocorrencia', 'ocorrencias_registradas.ocorrencia_id', '=', 'ocorrencia.id')
            ->leftJoin('descricao_ocorrencia', 'ocorrencias_registradas.descricao_id', '=', 'descricao_ocorrencia.id')
            ->leftJoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
            ->select(
                'ocorrencias_registradas.*',
                'processo.descricao as processo_desc',
                'origem.descricao as origem_desc',
                'ocorrencia.descricao as ocorrencia_desc',
                'descricao_ocorrencia.descricao as descricao_ocorren',
                'gestor.nome as nome_gestor',
                DB::raw('('.DeliberacaoOcorrencia::expressaoSql().') as deliberacao_codigo')
            )
            ->where('ocorrencias_registradas.unidade_id', $unidadeId)
            ->when($ids, function ($q) use ($ids) {
                $q->whereIn('ocorrencias_registradas.id', $ids);
            })
            ->orderBy('ocorrencias_registradas.id', 'desc')
            ->get();

        $ocorrenciaIds = $ocorrencias->pluck('id')->all();
        $analises      = AnaliseEvento::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');
        $protocolos    = ProtocoloLondres::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');
        $porques       = CincoPorques::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');
        $planos        = CincoWDoisH::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');
        $mensais       = AcompanhamentoMensal::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');
        $aprovacoes    = AprovacaoOcorrencia::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');
        $reprovacoes   = ReprovacaoOcorrencia::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');
        $improcedentes = Improcedente::whereIn('ocorrencia_id', $ocorrenciaIds)->orderBy('id')->get()->groupBy('ocorrencia_id');

        $statusNomes = [
            0 => 'Não iniciada', 1 => 'Encerrada', 2 => 'Em Andamento', 3 => 'Atrasada',
            4 => 'Improcedente', 5 => 'Encerrada Inconclusiva', 6 => 'Reprovada',
        ];
        $data = fn ($valor) => $valor ? date('d/m/Y', strtotime($valor)) : '';
        // Cada item da tratativa vira uma linha dentro da mesma célula do Excel.
        $juntar = fn ($itens) => implode(" \n", array_filter(array_map('trim', $itens), 'strlen'));

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, [
            'Nº da ocorrência', 'Abertura', 'Data da ocorrência', 'Setor notificante', 'Setor notificado',
            'Ocorrência', 'Descrição da ocorrência', 'Descrição do evento', 'Gestor responsável',
            'Deliberação', 'Status', 'Análise do evento', 'Protocolo de Londres', 'Cinco porquês',
            'Causa raiz', 'Plano de ação (5W2H)', 'Acompanhamento mensal',
            'Justificativa da aprovação', 'Justificativa da reprovação', 'Justificativa da improcedência',
        ], ';');

        foreach ($ocorrencias as $ocorrencia) {
            $id = $ocorrencia->id;
            $porquesOcorrencia = $porques->get($id, collect());

            fputcsv($handle, [
                $ocorrencia->numero,
                $data($ocorrencia->created_at),
                $data($ocorrencia->data_ocorrencia),
                $ocorrencia->processo_desc,
                $ocorrencia->origem_desc,
                $ocorrencia->ocorrencia_desc,
                $ocorrencia->descricao_ocorren,
                $ocorrencia->descricao_evento,
                $ocorrencia->nome_gestor,
                DeliberacaoOcorrencia::descricao((int) $ocorrencia->deliberacao_codigo),
                $statusNomes[$ocorrencia->status] ?? $ocorrencia->status,
                $juntar($analises->get($id, collect())->map(fn ($a) => $a->mensagem)->all()),
                $juntar($protocolos->get($id, collect())->map(fn ($p) => trim($p->descricao))->all()),
                $juntar($porquesOcorrencia->map(fn ($p) => $p->pergunta.' -> '.$p->resposta)->all()),
                $juntar($porquesOcorrencia->where('causa_raiz', 1)->map(fn ($p) => $p->resposta)->all()),
                $juntar($planos->get($id, collect())->unique(fn ($p) => $p->what.'|'.$p->when.'|'.$p->who)
                    ->map(fn ($p) => 'O quê: '.$p->what.' | Quem: '.$p->who.' | Quando: '.$p->when.' | Como: '.$p->how)->all()),
                $juntar($mensais->get($id, collect())->map(fn ($m) => trim($data($m->data_revisao).' - '.$m->mensagem, ' -'))->all()),
                $juntar($aprovacoes->get($id, collect())->map(fn ($a) => $a->justificativa)->all()),
                $juntar($reprovacoes->get($id, collect())->map(fn ($r) => $r->justificativa)->all()),
                $juntar($improcedentes->get($id, collect())->map(fn ($i) => $i->justificativa ?? '')->all()),
            ], ';');
        }

        rewind($handle);
        // BOM para o Excel reconhecer o UTF-8 e exibir os acentos corretamente.
        $conteudo = "\xEF\xBB\xBF".stream_get_contents($handle);
        fclose($handle);

        $arquivo = storage_path('app/tratativas_ocorrencias.csv');
        file_put_contents($arquivo, $conteudo);
        return Response::download($arquivo, 'tratativas_ocorrencias.csv')->deleteFileAfterSend(true);
    }

    public function QualityGenerateCSV(Request $request)
    {
        $input = $request->all(); 
        $contentCsv = $this->CsvOcrrQuality($input);
        $filename = storage_path('app/ocorrencias.csv');
        file_put_contents($filename, $contentCsv);
        return Response::download($filename, 'ocorrencias.csv')->deleteFileAfterSend(true);
    }

    protected function CsvOcrrQuality($input)
    {
        $columns = [
            'numeroFilter' => ['label' => 'N°', 'db' => 'numero'],
            'dataOcorrenciaFilter' => ['label' => 'DATA OCORRÊNCIA', 'db' => 'data_ocorrencia'],
            'dataRelatoFilter' => ['label' => 'DATA RELATO', 'db' => 'data_relato'],
            'setorNotificanteFilter' => ['label' => 'SETOR NOTIFICANTE', 'db' => 'processo_id'],
            'setorNotificadoFilter' => ['label' => 'SETOR NOTIFICADO', 'db' => 'origem_id'],
            'nomePacienteFilter' => ['label' => 'NOME PACIENTE', 'db' => 'nome_paciente'],
            'dataNascimentoFilter' => ['label' => 'DATA NASCIMENTO', 'db' => 'data_nascimento'],
            'registroFilter' => ['label' => 'REGISTRO', 'db' => 'registro'],
            'notificacaoFilter' => ['label' => 'NOTIFICAÇÃO', 'db' => 'notificacao_id'],
            'ocorrenciaFilter' => ['label' => 'OCORRÊNCIA', 'db' => 'ocorrencia_id'],
            'descricaoOcorrenciaFilter' => ['label' => 'DESCRIÇÃO OCORRÊNCIA', 'db' => 'descricao_id'],
            'descricaoEventoFilter' => ['label' => 'DESCRIÇÃO EVENTO', 'db' => 'descricao_evento'],
            'acaoCorretivaFilter' => ['label' => 'AÇÃO CORRETIVA', 'db' => 'acao_corretiva'],
            'dataAcaoCorretivaFilter' => ['label' => 'DATA AÇÃO CORRETIVA', 'db' => 'data_acao_corretiva'],
            'responsavelAcaoFilter' => ['label' => 'RESPONSÁVEL AÇÃO', 'db' => 'responsavel_acao'],
            'classificacaoOcorrenciaFilter' => ['label' => 'CLASSIFICAÇÃO OCORRÊNCIA', 'db' => 'classificacao_ocorrencia_id'],
            'classificacaoDanoFilter' => ['label' => 'CLASSIFICAÇÃO DANO', 'db' => 'classificacao_dano_id'],
            'classificacaoTipoIncidenteFilter' => ['label' => 'CLASSIFICAÇÃO TIPO INCIDENTE', 'db' => 'tipo_incidente_id'],
            'processoFilter' => ['label' => 'PROCESSO', 'db' => 'processo_tipo_incidente_id'],
            'problemaFilter' => ['label' => 'PROBLEMA', 'db' => 'problema_tipo_incidente_id'],
            'aberturaFilter' => ['label' => 'ABERTURA', 'db' => 'created_at'],
            'gestorFilter' => ['label' => 'GESTOR', 'db' => 'gestor'],
            'deliberacaoOcorrenciaFilter' => ['label' => 'DELIBERAÇÃO OCORRÊNCIA', 'db' => 'deliberacao'],
            'statusOcorrenciaFilter' => ['label' => 'STATUS', 'db' => 'status']
        ];

        // Exportacao personalizada: o modal envia somente os campos marcados,
        // entao apenas eles entram no CSV. Sem o sinalizador, mantem o
        // comportamento antigo (todos os campos, menos os enviados como "0").
        $personalizada = isset($input['exportacaoPersonalizada'])
            && $input['exportacaoPersonalizada'] != "0";

        $todasColunas = $columns;

        $columns = array_filter($columns, function ($value, $key) use ($input, $personalizada) {
            if ($personalizada) {
                return isset($input[$key]) && $input[$key] != "0";
            }

            return !isset($input[$key]) || $input[$key] != "0";
        }, ARRAY_FILTER_USE_BOTH);

        // Nenhum campo valido selecionado: exporta ao menos a primeira coluna
        // para nao gerar uma consulta sem campos.
        if (empty($columns)) {
            $columns = array_slice($todasColunas, 0, 1, true);
        }

        $selects = [];
        $headers = [];

        foreach ($columns as $col) {
            $field = $col['db'];
            $headers[] = $col['label'];

            // check if this column is a relation that needs alias
            $aliasMap = [
                'processo_id' => 'processo.descricao as processo_desc',
                'origem_id' => 'origem.descricao as origem_desc',
                'notificacao_id' => 'notificacao.descricao as notificacao_desc',
                'ocorrencia_id' => 'ocorrencia.descricao as ocorrencia_desc',
                'descricao_id' => 'descricao_ocorrencia.descricao as descricao_ocorren',
                'classificacao_ocorrencia_id' => 'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc',
                'classificacao_dano_id' => 'classificacao_dano.descricao as classificacao_dano_desc',
                'tipo_incidente_id' => 'tipo_incidente.descricao as tipo_incidente_desc',
                'processo_tipo_incidente_id' => 'processo_tipo_incidente.descricao as processo_tipo_incidente_desc',
                'problema_tipo_incidente_id' => 'problema_tipo_incidente.descricao as problema_tipo_incidente_desc',
                'gestor' => 'gestor.nome as nome_gestor',
                // Mesmo código derivado exibido na coluna "Deliberação da Ocorrência" da listagem.
                'deliberacao' => '('.DeliberacaoOcorrencia::expressaoSql().') as deliberacao',
            ];

            if (isset($aliasMap[$field])) {
                $selects[] = $aliasMap[$field];
            } else {
                $selects[] = "ocorrencias_registradas.$field";
            }
        }

        $selectString = implode(', ', $selects);
        // Somente as ocorrências que a listagem enviou (as exibidas na tela).
        $ids = array_filter(array_map('intval', (array) ($input['ocorrenciaId'] ?? [])));
        $filtroIds = $ids
            ? ' and ocorrencias_registradas.id in (' . implode(', ', $ids) . ')'
            : '';

        $idU = (int) Auth::user()->unidade_id;

        $query = "SELECT $selectString FROM ocorrencias_registradas
                LEFT JOIN processo ON ocorrencias_registradas.processo_id = processo.id
                LEFT JOIN origem ON ocorrencias_registradas.origem_id = origem.id
                LEFT JOIN notificacao ON ocorrencias_registradas.notificacao_id = notificacao.id
                LEFT JOIN ocorrencia ON ocorrencias_registradas.ocorrencia_id = ocorrencia.id
                LEFT JOIN descricao_ocorrencia ON ocorrencias_registradas.descricao_id = descricao_ocorrencia.id
                LEFT JOIN classificacao_ocorrencia ON ocorrencias_registradas.classificacao_ocorrencia_id = classificacao_ocorrencia.id
                LEFT JOIN classificacao_dano ON ocorrencias_registradas.classificacao_dano_id = classificacao_dano.id
                LEFT JOIN tipo_incidente ON ocorrencias_registradas.tipo_incidente_id = tipo_incidente.id
                LEFT JOIN processo_tipo_incidente ON ocorrencias_registradas.processo_tipo_incidente_id = processo_tipo_incidente.id
                LEFT JOIN problema_tipo_incidente ON ocorrencias_registradas.problema_tipo_incidente_id = problema_tipo_incidente.id
                LEFT JOIN gestor ON ocorrencias_registradas.gestor = gestor.id
                where ocorrencias_registradas.unidade_id = " .$idU. $filtroIds;
        $results = DB::select($query);

        $handle = fopen('php://temp', 'r+');

        // Cabeçalhos
        fputcsv($handle, $headers, ';');

        $deliberacoes = DeliberacaoOcorrencia::descricoes();
        $status = [
            0 => 'Não iniciada',
            1 => 'Encerrada',
            2 => 'Em Andamento',
            3 => 'Atrasada',
            4 => 'Improcedente',
            5 => 'Encerrada Inconclusiva',
            6 => 'Reprovada',
        ];
        // Linhas
        foreach ($results as $row) {
            if (isset($row->deliberacao, $deliberacoes[$row->deliberacao])) {
                $row->deliberacao = $deliberacoes[$row->deliberacao];
            }
            // Converte o código do status para o texto exibido na listagem
            if (isset($row->status)) {
                $row->status = $status[$row->status] ?? $row->status;
            }
            if (isset($row->created_at)) {
                $date = date_create($row->created_at);
                $row->created_at = $date ? date_format($date, 'd/m/Y') : '';
            }
            fputcsv($handle, (array) $row, ';');
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return $csvContent;
    }

    public function finalizaOcorrenciaAtrasada($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $hoje = date('Y-m-d');
        $date = $ocorrencia[0]->updated_at;
        $dataAtraso = date('Y-m-d', strtotime($date. ' + 90 days'));
        $classificacaoOcorrencia = ClassificacaoOcorrencia::all();
        $descricaoOcorrencia = DescricaoOcorrencia::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $classificacaoDano = ClassificacaoDano::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        if($hoje >= $dataAtraso && $ocorrencia[0]->status == 3){
            return view('fluxo_qualidade/qualidade/finalizaOcorrenciaAtrasada', compact('ocorrencia', 'classificacaoOcorrencia', 'classificacaoDano', 'descricaoOcorrencia', 'gestores', 'unidade'));
        } else {
            if($ocorrencia[0]->status == 5){
                $validator = 'A Ocorrência se Encontrada Finalizada sem Devolutiva';
            } elseif($ocorrencia[0]->status == 3) {
                $validator = 'A ocorrência está atrasada, mas fora do tempo de Finalizar sem Devolutiva';
            } else {
                $validator = 'O Status da Ocorrência é Diferente de Atrasada';
            }
            return redirect()->to('/')
                ->withErrors($validator);
        }
    }

    public function storeFinalizaOcorrenciaAtrasada(Request $request, $id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('status' => 5, 'concluido' => 1));
        $dadosOcorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $gestor = Gestor::where('id', $dadosOcorrencia[0]->gestor)->get();
        $email = $gestor[0]->email;
        $descricaoOcorrencia = DescricaoOcorrencia::where('id', $dadosOcorrencia[0]->descricao_id)->get();
        $classificacaoOcorrencia = ClassificacaoOcorrencia::where('id', $dadosOcorrencia[0]->classificacao_ocorrencia_id)->get();
        $classificacaoDano = ClassificacaoDano::where('id', $dadosOcorrencia[0]->classificacao_dano_id)->get();
        /*Mail::send('email.ocorrenciaSemDevolutivaGestor', ['ocorrencia' => $dadosOcorrencia, 'gestor' => $gestor, 'descricaoOcorrencia' => $descricaoOcorrencia, 'classificacaoOcorrencia' => $classificacaoOcorrencia, 'classificacaoDano' => $classificacaoDano], function($m) use ($email, $dadosOcorrencia, $gestor, $descricaoOcorrencia, $classificacaoOcorrencia, $classificacaoDano) {
            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
            $m->subject('Notificação Encerrada - 90 Dias de Atraso');
            $m->to($email);
        });*/
        $validator = 'Ocorrência Finalizada sem Devolutiva';
        return redirect()->route('listagemOcorrenciasQualidadeValidar')
            ->withErrors($validator);
    }

    public function visualizarOcorrenciaRep($id)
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
        $gestores = Gestor::where('status', 'Ativo')->get();
        $dataValidacao = ValidacaoOcorrencias::where('ocorrencia_id', $id)->get();
        $aprovacao = AprovacaoOcorrencia::where('ocorrencia_id', $id)->get();
        $qtdAp     = sizeof($aprovacao); 
        $analise_evento = AnaliseEvento::where('ocorrencia_id', $id)->get();
        $analiseFC = AnaliseFatoresContribuintes::where('ocorrencia_id', $id)->get();
        return view('fluxo_qualidade/qualidade/visualizarOcorrenciaRep', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'gestores', 'dataValidacao','aprovacao','analise_evento','analiseFC'));
    }
}
