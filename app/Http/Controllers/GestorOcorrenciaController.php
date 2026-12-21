<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OcorrenciasRegistradas;
use App\Models\AnaliseFatoresContribuintes;
use App\Models\ClassificacaoDano;
use App\Models\ClassificacaoOcorrencia;
use App\Models\DescricaoOcorrencia;
use App\Models\Notificacao;
use App\Models\Ocorrencia;
use App\Models\Origem;
use App\Models\Gestor;
use App\Models\Processo;
use App\Models\TipoIncidente;
use App\Models\ProcessoTipoIncidente;
use App\Models\ProblemaTipoIncidente;
use App\Models\AnaliseEvento;
use App\Models\CincoPorques;
use App\Models\CincoWDoisH;
use App\Models\AcompanhamentoMensal;
use App\Models\ProtocoloLondres;
use App\Models\RecomendacoesProtocoloLondres;
use App\Models\ComplementoProtocoloLondres;
use App\Models\ValidacaoOcorrencias;
use App\Models\ReprovacaoOcorrencia;
use App\Models\AprovacaoOcorrencia;
use App\Models\ValidacaoAcompanhamentoMensal;
use App\Models\ArquivoCWDH;
use App\Models\Unidades;
use App\Support\DeliberacaoOcorrencia;
use Illuminate\Support\Str;
use Validator;
use Auth;
use Response;
use DB;
use Mail;

class GestorOcorrenciaController extends Controller
{
    /** Unidade HSS: única com o destaque de próxima atualização vencida. */
    public const UNIDADE_HSS = 7;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $gestor = auth()->user()->funcao_id;
            if($gestor == 2 || $gestor == 1){
                return $next($request);
            } else {
                return redirect()->route('home');
            }
        });
    }
    
    // Listagem de Ocorrências Gestor
    public function listagemOcorrencias(Request $request)
    {
        $numero = $request->query('numero');
        if(Gestor::where('email', Auth::user()->email)->doesntExist()){
            $validator = 'Entre em contato com o administrador do sistema para configurar você como Gestor.';
            return redirect()->route('home')
                ->withErrors($validator);
        }
        $gestor = Gestor::where('email', Auth::user()->email)->first();

        $ocorrenciasImprocedente = $this->ocorrenciasImprocedente($gestor->id, $numero, $gestor->unidade_id);
        $ocorrenciasAnalise      = $this->ocorrenciasAnalise($gestor->id, $numero, $gestor->unidade_id);
        $ocorrenciasMensal       = $this->ocorrenciasMensal($gestor->id, $numero, $gestor->unidade_id);

        $idsMensal  = $ocorrenciasMensal->pluck('id')->all() ?: [0];
        $idsAnalise = $ocorrenciasAnalise->pluck('id')->all() ?: [0];

        $acompanhamentosMensais = AcompanhamentoMensal::whereIn('ocorrencia_id', $idsMensal)->get();
        $analises2 = AnaliseFatoresContribuintes::whereIn('ocorrencia_id', $idsAnalise)->orderBy('id', 'desc')->get();

        // Última análise cadastrada de cada ocorrência: define a ferramenta de análise atual
        // (3 = reunião de evento adverso, 2 = protocolo de londres, 1 = protocolo já concluído).
        $analisesAtivas = $analises2->groupBy('ocorrencia_id')->map(function ($itens) {
            return $itens->firstWhere('status', 1) ?: $itens->first();
        });

        // Data da última execução de cada etapa pelo gestor.
        $eventosRealizados    = $this->ultimaExecucaoEtapa(AnaliseEvento::class, $idsAnalise);
        $protocolosRealizados = $this->ultimaExecucaoEtapa(ProtocoloLondres::class, $idsAnalise);
        $porquesRealizados    = $this->ultimaExecucaoEtapa(CincoPorques::class, $idsAnalise);

        $registros = collect()
            ->concat($ocorrenciasImprocedente->map(fn ($ocorrencia) => ['ocorrencia' => $ocorrencia, 'fluxo' => 'improcedente']))
            ->concat($ocorrenciasAnalise->map(function ($ocorrencia) {
                // O código derivado da deliberação distingue análise do evento de análise de fatores.
                $fluxo = (int) $ocorrencia->deliberacao_codigo === DeliberacaoOcorrencia::ANALISE_EVENTO ? 'evento' : 'fatores';
                return ['ocorrencia' => $ocorrencia, 'fluxo' => $fluxo];
            }))
            ->concat($ocorrenciasMensal->map(fn ($ocorrencia) => ['ocorrencia' => $ocorrencia, 'fluxo' => 'mensal']))
            ->unique(fn ($item) => $item['ocorrencia']->id)
            ->map(function ($item) use ($analisesAtivas, $acompanhamentosMensais, $eventosRealizados, $protocolosRealizados, $porquesRealizados) {
                $ocorrencia = $item['ocorrencia'];
                $item['tipo']  = (int) ($ocorrencia->deliberacao_codigo ?: 0);
                $item['etapa'] = $this->proximaEtapaGestor(
                    $item['fluxo'],
                    $ocorrencia,
                    $analisesAtivas->get($ocorrencia->id),
                    $acompanhamentosMensais->firstWhere('ocorrencia_id', $ocorrencia->id),
                    $eventosRealizados,
                    $protocolosRealizados,
                    $porquesRealizados,
                    in_array($item['fluxo'], ['fatores', 'evento'], true) ? $this->reprovacaoVigente($ocorrencia->id) : null
                );
                return $item;
            });

        $codigosDeliberacao = array_map('strval', DeliberacaoOcorrencia::codigos());
        $deliberacao = $request->query('deliberacao');
        $status = $request->query('status');
        if (in_array($deliberacao, $codigosDeliberacao, true)) {
            $registros = $registros->filter(fn ($item) => (string) $item['tipo'] === $deliberacao);
        }
        if (in_array($status, ['0', '1', '2', '3', '4', '5', '6'], true)) {
            $registros = $registros->filter(fn ($item) => (string) $item['ocorrencia']->status === $status);
        }
        $registros = $registros->values();
        $qtd = $registros->count();
        $metricas = $registros->groupBy(fn ($item) => $item['tipo'])->map->count();
        $deliberacoes = DeliberacaoOcorrencia::descricoes();
        return view('fluxo_qualidade/gestor/listagem_ocorrencias', compact('registros', 'metricas', 'qtd', 'acompanhamentosMensais', 'analises2', 'deliberacoes'));
    }

    // Data da última execução de cada etapa, por ocorrência (a chave existir significa que a etapa já foi feita).
    protected function ultimaExecucaoEtapa($model, array $ids)
    {
        return $model::whereIn('ocorrencia_id', $ids)->get()
            ->groupBy('ocorrencia_id')
            ->map(fn ($registros) => $registros->max('created_at'));
    }

    /**
     * Reprovação vigente da ocorrência: a última reprovação feita pela qualidade, desde que
     * não exista aprovação posterior a ela. Enquanto houver reprovação vigente o gestor refaz
     * as etapas do fluxo, por isso as etapas anteriores à reprovação não contam como concluídas.
     */
    protected function reprovacaoVigente($ocorrenciaId)
    {
        $reprovacao = ReprovacaoOcorrencia::where('ocorrencia_id', $ocorrenciaId)->orderBy('id', 'desc')->first();
        if(!$reprovacao){
            return null;
        }
        $aprovacao = AprovacaoOcorrencia::where('ocorrencia_id', $ocorrenciaId)->orderBy('id', 'desc')->first();
        if($aprovacao && $aprovacao->created_at && $reprovacao->created_at && $aprovacao->created_at >= $reprovacao->created_at){
            return null;
        }
        return $reprovacao;
    }

    // Uma etapa só conta como concluída se foi executada depois da reprovação vigente (quando houver).
    protected function etapaConcluida($etapasRealizadas, $ocorrenciaId, $reprovacao)
    {
        if(!$etapasRealizadas->has($ocorrenciaId)){
            return false;
        }
        if(!$reprovacao){
            return true;
        }
        $ultimaExecucao = $etapasRealizadas->get($ocorrenciaId);
        return $ultimaExecucao && $reprovacao->created_at && $ultimaExecucao >= $reprovacao->created_at;
    }

    /**
     * Define a próxima etapa do fluxo do gestor, respeitando as etapas já concluídas.
     *
     * Acompanhamento mensal     -> validar_ocorrencia_gestor
     * Análise de fatores        -> protocolo de londres -> 5 porquês -> 5w2h
     * Reunião de evento adverso -> análise do evento -> protocolo de londres -> 5 porquês -> 5w2h
     *
     * Em caso de reprovação pela qualidade, as etapas feitas antes da reprovação são refeitas.
     */
    protected function proximaEtapaGestor($fluxo, $ocorrencia, $analiseAtiva, $revisao, $eventosRealizados, $protocolosRealizados, $porquesRealizados, $reprovacao = null)
    {
        if($fluxo === 'improcedente'){
            return ['rota' => null, 'rotulo' => 'Ocorrência improcedente', 'disponivel' => false, 'pendencia' => 'Somente consulta'];
        }

        if($fluxo === 'mensal'){
            $dataRevisao = $revisao && $revisao->data_revisao
                ? date('Y-m-d', strtotime($revisao->data_revisao))
                : null;
            $hoje = date('Y-m-d');
            $ehHss = (int) $ocorrencia->unidade_id === self::UNIDADE_HSS;
            // No HSS o gestor valida o acompanhamento a qualquer momento;
            // nas outras unidades o botão só libera na data da revisão.
            $aguardaRevisao = !$ehHss && $dataRevisao && $dataRevisao > $hoje;
            // No HSS a próxima atualização vencida é destacada na listagem:
            // botão em amarelo e a data em vermelho.
            $revisaoVencida = $ehHss && $dataRevisao && $dataRevisao < $hoje;

            return [
                'rota'            => 'validarOcorrenciaGestor',
                'rotulo'          => 'Validar acompanhamento',
                'disponivel'      => !$aguardaRevisao,
                'pendencia'       => 'Aguardar revisão',
                'revisaoVencida'  => $revisaoVencida,
            ];
        }

        $ferramenta = (int) optional($analiseAtiva)->ferramenta_analise;
        $reprovada = (bool) $reprovacao;

        // Fluxo iniciado pela análise do evento: enquanto a etapa não estiver concluída (ou
        // tiver sido devolvida pela qualidade) ela é a próxima, mesmo que a ferramenta de
        // análise já tenha avançado para o protocolo de Londres.
        if(($fluxo === 'evento' || $ferramenta === 3) && !$this->etapaConcluida($eventosRealizados, $ocorrencia->id, $reprovacao)){
            return ['rota' => 'analise_eventoGest', 'rotulo' => 'Análise do evento', 'disponivel' => true, 'pendencia' => null, 'reprovada' => $reprovada];
        }
        if(!$this->etapaConcluida($protocolosRealizados, $ocorrencia->id, $reprovacao)){
            return ['rota' => 'protocolo_londres', 'rotulo' => 'Protocolo de Londres', 'disponivel' => true, 'pendencia' => null, 'reprovada' => $reprovada];
        }
        if(!$this->etapaConcluida($porquesRealizados, $ocorrencia->id, $reprovacao)){
            return ['rota' => 'cinco_porques', 'rotulo' => '5 Porquês', 'disponivel' => true, 'pendencia' => null, 'reprovada' => $reprovada];
        }
        return ['rota' => 'cinco_w_dois_h', 'rotulo' => 'Plano de ação (5W2H)', 'disponivel' => true, 'pendencia' => null, 'reprovada' => $reprovada];
    }

    // Consulta base das ocorrências do gestor (os filtros de fluxo são aplicados pelos métodos abaixo).
    protected function baseQueryOcorrenciasGestor($gestorId, $numero, $unidade_id)
    {
        $query = OcorrenciasRegistradas::join('unidades', 'ocorrencias_registradas.unidade_id', '=', 'unidades.id')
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
            ->select('ocorrencias_registradas.*', 'ocorrencias_registradas.ocorrencia_id as id_ocorrencia',
                'unidades.nome as nome_unidade', 'processo.descricao as processo_desc', 'origem.descricao as origem_desc',
                'processo.descricao as setor_notificante_desc', 'origem.descricao as setor_notificado_desc',
                'notificacao.descricao as notificacao_desc', 'ocorrencia.descricao as ocorrencia_desc',
                'descricao_ocorrencia.descricao as descricao_ocorren', 'classificacao_ocorrencia.descricao as classificacao_ocorrencia_desc',
                'classificacao_dano.descricao as classificacao_dano_desc', 'tipo_incidente.descricao as tipo_incidente_desc',
                'processo_tipo_incidente.descricao as processo_tipo_incidente_desc', 'problema_tipo_incidente.descricao as problema_tipo_incidente_desc',
                'gestor.nome as nome_gestor',
                DeliberacaoOcorrencia::selectSql()
            )
            ->where('ocorrencias_registradas.unidade_id', $unidade_id);
        // Ocorrências em andamento são filtradas pelo gestor responsável; as encerradas
        // (improcedentes e finalizadas) não têm gestor atribuído e ficam visíveis por unidade.
        if($gestorId){
            $query->where('ocorrencias_registradas.gestor', $gestorId);
        }
        if($numero){
            $query->where('ocorrencias_registradas.numero', 'like', '%'.$numero.'%');
        }
        return $query;
    }

    // Ocorrências improcedentes (somente consulta)
    protected function ocorrenciasImprocedente($gestorId, $numero = null, $unidade_id = null){
        return $this->baseQueryOcorrenciasGestor($gestorId, $numero, $unidade_id)
            ->where('ocorrencias_registradas.deliberacao', 4)
            ->where('ocorrencias_registradas.fluxo_setor', 2)
            ->where('ocorrencias_registradas.concluido', 1)
            ->where('ocorrencias_registradas.status', 4)
            ->get();
    }

    // Ocorrências em análise: análise de fatores contribuintes e reunião de evento adverso
    protected function ocorrenciasAnalise($gestorId, $numero = null, $unidade_id = null){
        return $this->baseQueryOcorrenciasGestor($gestorId, $numero, $unidade_id)
            ->where('ocorrencias_registradas.deliberacao', 2)
            ->where('ocorrencias_registradas.fluxo_setor', 1)
            ->where('ocorrencias_registradas.concluido', 2)
            ->whereIn('ocorrencias_registradas.status', [2, 3])
            ->get();
    }

    // Ocorrências de acompanhamento mensal
    protected function ocorrenciasMensal($gestorId, $numero = null, $unidade_id = null){
        return $this->baseQueryOcorrenciasGestor($gestorId, $numero, $unidade_id)
            ->where('ocorrencias_registradas.deliberacao', 1)
            ->where('ocorrencias_registradas.fluxo_setor', 1)
            ->where('ocorrencias_registradas.concluido', 2)
            ->whereIn('ocorrencias_registradas.status', [2, 3])
            ->get();
    }
    
    public function listagemOcorrenciasPesquisar(Request $request) // Pesquisar de Ocorrências Gestor
    {
        $input = $request->all();
        if(!isset($input['numero'])){
            return redirect()->route('listagemOcorrencias');
        }
        return redirect()->route('listagemOcorrencias', [
            'numero' => $input['numero']
        ]);
    }

    public function listagemOcorrenciasRegistradas(Request $request){
        $numero = $request->query('numero');
        if(Gestor::where('email', Auth::user()->email)->doesntExist()){
            $validator = 'Entre em contato com o administrador do sistema para configurar você como Gestor.';
            return redirect()->route('home')
                ->withErrors($validator);
        }
        $gestor = Gestor::where('email', Auth::user()->email)->first();
        $ocorrenciasReg = $this->ocorrRegGest($gestor->id, $numero, $gestor->unidade_id);

        // Filtros da tela (o código da deliberação é o derivado, não o gravado na ocorrência).
        $codigosDeliberacao = array_map('strval', DeliberacaoOcorrencia::codigos());
        $deliberacao = $request->query('deliberacao');
        $status = $request->query('status');
        if (in_array($deliberacao, $codigosDeliberacao, true)) {
            $ocorrenciasReg = $ocorrenciasReg->filter(fn ($ocorrencia) => (string) $ocorrencia->deliberacao_codigo === $deliberacao);
        }
        if (in_array($status, ['0', '1', '2', '3', '4', '5', '6'], true)) {
            $ocorrenciasReg = $ocorrenciasReg->filter(fn ($ocorrencia) => (string) $ocorrencia->status === $status);
        }
        $ocorrenciasReg = $ocorrenciasReg->values();

        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $qtd = $ocorrenciasReg->count();
        $metricas = $ocorrenciasReg->groupBy(fn ($ocorrencia) => (int) $ocorrencia->deliberacao_codigo)->map->count();
        $deliberacoes = DeliberacaoOcorrencia::descricoes();
        $devolutivas = $this->devolutivasQualidade($ocorrenciasReg->pluck('id')->all());
        return view('fluxo_qualidade/gestor/ocorrencias_registradas', compact('ocorrenciasReg', 'unidade', 'qtd', 'metricas', 'deliberacoes', 'devolutivas'));
    }

    /**
     * Última devolutiva da qualidade de cada ocorrência: a aprovação ou a reprovação
     * mais recente, o que valer agora. A reprovação o gestor já recebe nas telas do
     * fluxo; a aprovação só aparece aqui, depois que a ocorrência é encerrada.
     */
    protected function devolutivasQualidade(array $ocorrenciaIds)
    {
        if(!$ocorrenciaIds){
            return collect();
        }
        $aprovacoes = AprovacaoOcorrencia::whereIn('ocorrencia_id', $ocorrenciaIds)
            ->orderBy('id', 'desc')->get()->unique('ocorrencia_id')->keyBy('ocorrencia_id');
        $reprovacoes = ReprovacaoOcorrencia::whereIn('ocorrencia_id', $ocorrenciaIds)
            ->orderBy('id', 'desc')->get()->unique('ocorrencia_id')->keyBy('ocorrencia_id');

        return collect($ocorrenciaIds)->mapWithKeys(function ($ocorrenciaId) use ($aprovacoes, $reprovacoes) {
            $aprovacao = $aprovacoes->get($ocorrenciaId);
            $reprovacao = $reprovacoes->get($ocorrenciaId);
            $registro = $aprovacao;
            $tipo = 'aprovada';
            if($reprovacao && (!$aprovacao || $reprovacao->created_at > $aprovacao->created_at)){
                $registro = $reprovacao;
                $tipo = 'reprovada';
            }
            if(!$registro || !filled($registro->justificativa)){
                return [$ocorrenciaId => null];
            }
            return [$ocorrenciaId => [
                'tipo'          => $tipo,
                'justificativa' => $registro->justificativa,
                'data'          => $registro->created_at,
            ]];
        })->filter();
    }

    /**
     * Histórico de ocorrências da tela de consulta do gestor: as ocorrências sob sua
     * responsabilidade e também as encerradas pela qualidade (improcedentes e finalizadas),
     * que ficam sem gestor atribuído e por isso são trazidas pela unidade.
     */
    protected function ocorrRegGest($gestorId, $numero = null, $unidade_id = null){
        return $this->baseQueryOcorrenciasGestor(null, $numero, $unidade_id)
            ->where(function ($query) use ($gestorId) {
                $query->where('ocorrencias_registradas.gestor', $gestorId)
                    ->orWhere(function ($encerradas) {
                        $encerradas->where('ocorrencias_registradas.concluido', 1)
                            ->whereIn('ocorrencias_registradas.status', [1, 4, 5]);
                    });
            })
            ->orderBy('ocorrencias_registradas.id', 'desc')
            ->get();
    }
    
    public function listagemOcorrenciasRegistradasPesquisar(Request $request){
        $input = $request->all();
        if(!isset($input['numero'])){
            return redirect()->route('listagemOcorrenciasRegistradas');
        }
        return redirect()->route('listagemOcorrenciasRegistradas', [
            'numero' => $input['numero']
        ]);
    }

    public function generateCSV(Request $request)
    {
        $input = $request->all(); 
        $contentCsv = $this->CsvOcrr($input);
        $filename = storage_path('app/ocorrencias.csv');
        file_put_contents($filename, $contentCsv);

        return Response::download($filename, 'ocorrencias.csv')->deleteFileAfterSend(true);
    }

    protected function CsvOcrr($input)
    {
        $columns = [
            'numeroFilter' => ['label' => 'N°', 'db' => 'numero'],
            'dataOcorrenciaFilter' => ['label' => 'DATA OCORRÊNCIA', 'db' => 'data_ocorrencia'],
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
                // Mesmo código derivado exibido na coluna "Deliberação" da listagem.
                'deliberacao' => '('.DeliberacaoOcorrencia::expressaoSql().') as deliberacao',
            ];

            if (isset($aliasMap[$field])) {
                $selects[] = $aliasMap[$field];
            } else {
                $selects[] = "ocorrencias_registradas.$field";
            }
        }

        $selectString = implode(', ', $selects);
        
        $idsSelecionados = array_filter(array_map('intval', (array) ($input['ocorrenciaId'] ?? [])));

        if($idsSelecionados) {
            $ids = implode(', ', $idsSelecionados);
            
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
                WHERE ocorrencias_registradas.id IN ($ids)";
                
            $results = DB::select($query);
    
            $handle = fopen('php://temp', 'r+');
    
            // Cabeçalhos
            fputcsv($handle, $headers, ';');
    
            $deliberacoes = DeliberacaoOcorrencia::descricoes();
            $status = array(
                0 => 'Não Iniciada',
                1 => 'Encerrada',
                2 => 'Em Andamento',
                3 => 'Atrasada',
                4 => 'Improcedente',
                5 => 'Encerrada Inconclusiva',
                6 => 'Reprovada',
            );
            // Linhas
            foreach ($results as $row) {
                if(isset($row->deliberacao)){
                    $row->deliberacao = $deliberacoes[$row->deliberacao] ?? $row->deliberacao;
                }
                // Só converte as colunas que foram selecionadas, para não
                // acrescentar campos que o cabeçalho não tem.
                if (isset($row->status)) {
                    $row->status = $status[$row->status] ?? $row->status;
                }
                if (isset($row->created_at)) {
                    $timestamp = strtotime($row->created_at);
                    $row->created_at = $timestamp ? date('d/m/Y', $timestamp) : '';
                }
                fputcsv($handle, (array) $row, ';');
            }
    
            rewind($handle);
            $csvContent = stream_get_contents($handle);
            fclose($handle);
    
            return $csvContent;
        } else {
            return redirect()->route('listagemOcorrencias');
        }
    }


    public function cinco_porques($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $gestores = Gestor::where('status', 'Ativo')->get();
        // Variáveis com informações presentes no Modal
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->get();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        // Com reprovação vigente o gestor refaz as etapas, por isso o bloqueio não se aplica.
        if(CincoPorques::where('ocorrencia_id', $id)->exists() && !$this->reprovacaoVigente($id)){
            $validator = "Validação do Cinco Porques já realizada";
            return redirect()->route('cinco_w_dois_h', [$id])->withErrors($validator);
        }
        // Respostas já enviadas: ao refazer a etapa o gestor revisa o que escreveu
        // em vez de digitar tudo de novo.
        $cincoPorques = CincoPorques::where('ocorrencia_id', $id)->orderBy('id', 'asc')->get();
        return view('fluxo_qualidade/gestor/porques', compact('ocorrencia', 'gestores',  'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade', 'cincoPorques'));
    }

    public function storePorques(Request $request, $id)
    {
        $input = $request->all();
        if(isset($input['causa_raiz0']) == false && isset($input['causa_raiz1']) == false && isset($input['causa_raiz2']) == false && isset($input['causa_raiz3']) == false && isset($input['causa_raiz4']) == false){
            $validator = Validator::make($request->all(), [
                'causa_raiz' => 'required'
            ]);
            if($validator->fails()){
                return redirect()->back()
                    ->withErrors($validator);
            }
        }
        $sizePorques = sizeof($input['pergunta']);
        $pergunta = $input['pergunta'];
        $resposta = $input['resposta'];
        $input['ocorrencia_id'] = $id;
        if(CincoPorques::where('ocorrencia_id', $id)->exists()){
           CincoPorques::where('ocorrencia_id', $id)->delete();
        }
        for($a=0; $a <= ($sizePorques - 1); $a++){
            $input['pergunta'] = $pergunta[$a];
            $input['resposta'] = $resposta[$a];
            if(isset($input['causa_raiz'.$a])){
                $input['causa_raiz'] = 1;
            } else {
                $input['causa_raiz'] = null;
            }
            if($pergunta[$a] == '' || $resposta[$a] == ''){
                $a++;
            } else {
                $porque = CincoPorques::create($input);
            }
        }
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $input['deliberacao_ocorrencia'] = $ocorrencia[0]->deliberacao;
        $input['setor'] = 1;
        $validacao = ValidacaoOcorrencias::create($input);
        $validator = '"Cinco Por Quês" Cadastrados com Sucesso';
        return redirect()->route('cinco_w_dois_h', $id)
            ->withErrors($validator);
        
    }

    public function cinco_w_dois_h($id)
    {
        if(CincoWDoisH::where('ocorrencia_id', $id)->exists() && !$this->reprovacaoVigente($id)){
            return redirect()->route('listagemOcorrencias');
        }
        $gestores = Gestor::where('status', 'Ativo')->get();
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $cincos = CincoPorques::where('ocorrencia_id', $id)->where('causa_raiz', 1)->get();
        // O plano é gravado uma vez por causa raiz, então basta um dos grupos para
        // remontar as ações. Não dá para filtrar por cinco_porques_id da causa atual:
        // ao refazer os cinco porquês as linhas são recriadas com novos ids e o
        // plano anterior ficaria invisível.
        $planosExistentes = CincoWDoisH::where('ocorrencia_id', $id)->orderBy('id', 'asc')->get()
            ->groupBy('cinco_porques_id')->first() ?? collect();
        $arquivoExistente = ArquivoCWDH::where('ocorrencia_id', $id)->first();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/gestor/5w2h', compact('gestores', 'ocorrencia', 'cincos', 'planosExistentes', 'arquivoExistente', 'unidade'));
    }

    public function storeCinco_w_dois_h(Request $request, $id)
    {
        $input = $request->except(['arquivo']);
        $size = $input['size'];
        $pqIds = $input['cinco_porques_id'];
        $validator = Validator::make($request->all(), [
            'arquivo' => 'nullable|file|mimes:pdf'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        }
        if ($request->hasFile('arquivo') && $request->file('arquivo')->isValid()) {
            $file = $request->file('arquivo');
            $filename = $file->getClientOriginalName();
            $uid = Str::uuid();
            $filename = $uid.$filename;
            $nomeArquivo = pathinfo($filename, PATHINFO_FILENAME);
            $request->file('arquivo')->move('../public/storage/ocorrencias/plano_acao/', $filename);
            $input['ocorrencia_id'] = $id;
            $input['arquivo'] = $filename;
            if(ArquivoCWDH::where('ocorrencia_id', $id)->exists()){
                ArquivoCWDH::where('ocorrencia_id', $id)->delete();
            }
            $arquivoPlanoAcao = ArquivoCWDH::create($input);
        }
        if(CincoWDoisH::where('ocorrencia_id', $id)->exists()){
            CincoWDoisH::where('ocorrencia_id', $id)->delete();
        }
        foreach($pqIds as $pqId){
            for($i = 1; $i <= $size; $i++) {
                if(!empty($input['what_'.$i])) {
                    $input['what']     = $input['what_'.$i];
                    $input['why']      = $input['why_'.$i]; 
                    $input['where']    = $input['where_'.$i]; 
                    $input['when']     = $input['when_'.$i]; 
                    $input['who']      = $input['who_'.$i]; 
                    $input['how']      = $input['how_'.$i]; 
                    $input['how_much'] = $input['how_much_'.$i];
                    $input['ocorrencia_id']    = $id;
                    $input['cinco_porques_id'] = $pqId;
                    $resp = CincoWDoisH::create($input);
                }
            }
        }
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 2, 'concluido' => 2));
        $validator = 'Cinco "W" Dois "H" Cadastrados com Sucesso';
        return redirect()->route('listagemOcorrencias')
            ->withErrors($validator);
    }
    
    // Análise de Evento
    public function analise_eventoGest($id)
    {
        if(AnaliseEvento::where('ocorrencia_id', $id)->exists() && !$this->reprovacaoVigente($id)){
            return redirect()->route('listagemOcorrencias');
        }
        $gestores = Gestor::all();
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $analiseEv  = AnaliseEvento::where('ocorrencia_id', $id)->get();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->get();
        $notificacao = Notificacao::all();
        $ocorren     = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('fluxo_qualidade/gestor/analiseEvento', compact('gestores', 'ocorrencia', 'analiseEv', 'unidade', 'processo', 'origem', 'notificacao', 'ocorren', 'origem', 
        'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes','descricao_ocorrencia','classificacao_ocorrencia','classificacao_dano'));
    }

    public function storeAnaliseEventoGest(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'mensagem' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $input['ocorrencia_id'] = $id;
            $input['ferramenta_analise'] = 2;
            $analise = AnaliseFatoresContribuintes::where('ocorrencia_id', $id)->get();
            $input['responsavel'] = $analise[0]->responsavel;
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('fluxo_setor' => 1, 'deliberacao' => 2, 'concluido' => 2, 'gestor' => $input['responsavel'], 'status' => 2));
            $input['prazo'] = date('Y-m-d', strtotime('now'));
            $input['status'] = 1;
            DB::statement('UPDATE analise_fatores_contribuintes SET status = 0 WHERE ocorrencia_id  = '.$id.';');
            $analise = AnaliseFatoresContribuintes::create($input);
            $input['deliberacao_ocorrencia'] = 2;
            $input['setor'] = 2;
            $analise = AnaliseEvento::create($input);
            $idAnalise = $analise::where('ocorrencia_id', $id)->max('id');
            $validacao = ValidacaoOcorrencias::create($input);
            $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
            $gestor = Gestor::where('id', $input['responsavel'])->get();
            $email = $gestor[0]->email;
            $mensagem = $input['mensagem'];
            $responsavel = $gestor;
            if($ocorrencia[0]->unidade_id == 2) {
                $email2 = 'carla.souza@hmr.org.br';
                $email3 = 'brunna.aragao@hmr.org.br';    
            } else if($ocorrencia[0]->unidade_id == 7) {
                $email2 = 'edla.silva@hss.org.br';
            } else if($ocorrencia[0]->unidade_id == 8) {
                $email2 = 'sandra.assis@upaigarassu.org.br';
            } else if($ocorrencia[0]->unidade_id == 9) {
                $email2 = 'karolina.marques@upaepalmares.org.br';
            } else if($ocorrencia[0]->unidade_id == 10) {
                $email2 = 'vivian.sobral@hma.org.br';
            } else if($ocorrencia[0]->unidade_id == 1) {
                $email2 = 'ilton.albuquerque@hcpgestao.org.br';
            }
            if($ocorrencia[0]->unidade_id == 2) {
                Mail::send('email.analiseEvento', [
                    'ocorrencia' => $ocorrencia, 'mensagem' => $mensagem,
                    'email' => $email, 'email2'=> $email2, 'email3' => $email3,
                    'responsavel' => $responsavel
                ], function($m) use ($email, $email2, $email3, $ocorrencia, $mensagem) {
                            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                            $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                            $m->to($email);
                            $m->cc($email2);
                            $m->cc($email3);
                });
            } else {
                Mail::send('email.analiseEvento', [
                    'ocorrencia' => $ocorrencia, 'mensagem' => $mensagem,
                    'email' => $email, 'email2'=> $email2, 'responsavel' => $responsavel
                ], function($m) use ($email, $email2, $ocorrencia, $mensagem) {
                            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                            $m->subject('Portal de Ocorrências - Ocorrência: '.$ocorrencia[0]->numero);
                            $m->to($email);
                            $m->cc($email2);
                });    
            }
            $validator = 'Ocorrência Validada com Sucesso.';
            return redirect()->route('protocolo_londres', [$id])
                        ->withErrors($validator);
        }
    }

    public function validarOcorrenciaGestor($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $ocorrenciasReg = OcorrenciasRegistradas::all();
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->get();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        /*if(ValidacaoAcompanhamentoMensal::where('ocorrencia_id', $id)->exists()) {
            $validator = "Validação já realizada";
            return redirect()->route('listagemOcorrencias')->withErrors($validator);
        }*/
        return view('fluxo_qualidade/gestor/validar_ocorrencia_gestor', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function storeValidacaoGestor(Request $request, $id)
    {
        $input = $request->all();
        if ($request->hasFile('evidencias') && $request->file('evidencias')->isValid()) {
            $file = $request->file('evidencias');
            $filename = $file->getClientOriginalName();
            $uid = Str::uuid();
            $filename = $uid.$filename;
            $nomeArquivo = pathinfo($filename, PATHINFO_FILENAME);
            $request->file('evidencias')->move('../public/storage/ocorrencias/acompanhamento_mensal/evidencias/', $filename);
            $input['evidencias'] = $filename;
        }
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->update(array('concluido' => 1, 'status' => 1));
        $ocorr = OcorrenciasRegistradas::where('id', $id)->get();
        $input['ocorrencia_id'] = $id;
        $input['gestor_id'] = $ocorr[0]->gestor;
        $validacao = ValidacaoAcompanhamentoMensal::create($input);
        $validator = 'Ocorrências Finalizada com Sucesso.';
        return redirect()->route('listagemOcorrencias')
            ->withErrors($validator);
    }

    public function ocorrenciasEncerradas()
    {
        $ocorrenciasFinalizadas = OcorrenciasRegistradas::where('concluido', 1)->orderBy('updated_at', 'asc')->get();
        $ocorrenciasImprocedentes = OcorrenciasRegistradas::where('deliberacao', 4)->orderBy('updated_at', 'asc')->get();
        $ocorrencias = Ocorrencia::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('listagem_ocorrencias_encerradas', compact('ocorrenciasFinalizadas', 'ocorrenciasImprocedentes', 'ocorrencias', 'gestores', 'unidade'));
    }

    public function protocolo_londres($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        $gestores = Gestor::where('status', 'Ativo')->get();
        // Variáveis com informações presentes no Modal
        $classificacao_dano   = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->get();
        $notificacao = Notificacao::all();
        $ocorren  = Ocorrencia::all();
        $origem      = Origem::all();
        $processo    = Processo::all();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get(); 
        $reprovacao = $this->reprovacaoVigente($id);
        if(ProtocoloLondres::where('ocorrencia_id', $id)->exists() == true && !$reprovacao){
            $validator = 'O Protocolo de Londres já se Encontra Cadastrado';
            return redirect()->route('cinco_porques', [$id])
                        ->withErrors($validator);
        }
        if($reprovacao) {
            // Para permitir alteração do Protocolo de Londres caso ele seja reprovado
            // (a reprovação vigente, mais recente, é a primeira da lista).
            $reprovacao = ReprovacaoOcorrencia::where('ocorrencia_id', $id)->orderBy('id', 'desc')->get();
            $protocolo = ProtocoloLondres::where('ocorrencia_id', $id)->get();
            $recomendacoesProt = RecomendacoesProtocoloLondres::where('ocorrencia_id', $id)->get();
            $complementoProt = ComplementoProtocoloLondres::where('ocorrencia_id', $id)->get();
            return view('fluxo_qualidade/gestor/protocolo_londres', compact('protocolo', 'recomendacoesProt', 'complementoProt', 'ocorrencia', 'gestores', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'reprovacao', 'unidade'));
        }
        return view('fluxo_qualidade/gestor/protocolo_londres', compact('ocorrencia', 'gestores', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'unidade'));
    }

    public function storeProtocoloLondres(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'tipos_fatores' => 'required',
            'descricao' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $input['ocorrencia_id'] = $id;
            $descricao = $input['descricao'];
            $tiposFatores = $input['tipos_fatores'];

            if(ProtocoloLondres::where('ocorrencia_id', $id)->exists()){
                $oldProt = ProtocoloLondres::where('ocorrencia_id', $id)->delete();
            }
            $e = 0;
            foreach ($tiposFatores as $tipoFator){
                if($tipoFator == 1){
                    $input['tipos_fatores'] = $tipoFator;
                    $fatores = implode(',', $input['fatores_contribuintes']);
                    $input['fatores_contribuintes'] = $fatores;
                    if(sizeof($descricao) >= 1){
                        $input['descricao'] = $descricao[$e];
                        if($input['descricao']){
                            $protocolo = ProtocoloLondres::create($input);
                            $e++;
                        }
                    }
                } else {
                    $input['tipos_fatores'] = $tipoFator;
                    $input['fatores_contribuintes'] = $input['fatores_contribuintes'.$tipoFator];
                    $fatores = implode(',', $input['fatores_contribuintes']);
                    $input['fatores_contribuintes'] = $fatores;
                    if(sizeof($descricao) >= 1){
                        $input['descricao'] = $descricao[$e];
                        if($input['descricao']){
                            $protocolo = ProtocoloLondres::create($input);
                            $e++;
                        }
                    }
                }
            }
            $validator = 'Protocolo de Londres Cadastrado com Sucesso';
            $ocorr = OcorrenciasRegistradas::where('id', $id)->get();
            if($ocorr[0]->deliberacao == 2){
                $analiseFat = AnaliseFatoresContribuintes::where('ocorrencia_id', $id)->update(array('ferramenta_analise' => 1));
            }
            // A ocorrência permanece com o gestor (fluxo_setor 1) até o envio do 5W2H,
            // inclusive quando ela voltou ao fluxo por reprovação da qualidade.
            return redirect()->route('cinco_porques', [$id])
                ->withErrors($validator);
        }
    }
}
