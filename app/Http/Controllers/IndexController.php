<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OcorrenciasRegistradas;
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
use App\Models\Funcionario;
use App\Models\Gestor;
use App\Models\Unidades;
use App\Models\Setor;
use App\Models\Macroarea;
use App\Models\Cargo;
use App\Models\Grupo;
use App\Models\Questionario;
use App\Models\AprovacaoOcorrencia;
use Validator;
use DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;

class IndexController extends Controller
{
    public function selecionarUnidade()
    {
        $unidades = Unidades::all();
        return view('selecionarUnidade', compact('unidades'));
    }

    public function novaOcorrenciaAnonima($id)
    {
        if($id == 7 || $id == 8 || $id == 9 || $id == 2 || $id == 10) {
            $ids = array(22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 71, 72, 73, 74, 75, 76, 77, 78, 79);
            $processo = Processo::orderBy('descricao', 'asc')->where('unidade_id', $id)->get();    
            $origem   = Origem::orderBy('descricao', 'asc')->where('unidade_id', $id)->get();
        } else {
            $ids = array('22','23','24','25','26','27','28','29','30','31','32','33');
            $processo = Processo::orderBy('descricao', 'asc')->get();
            $origem   = Origem::orderBy('descricao', 'asc')->get();
        }
        $ocorrencia  = Ocorrencia::whereIn('id', $ids)->get();
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->whereIn('ocorrencia_id', $ids)->orderBy('descricao', 'asc')->get();
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', $id)->get();
        $classificacao_dano = ClassificacaoDano::all();
        if($id == 9) {
            $classificacao_ocorrencia = ClassificacaoOcorrencia::whereIN('id', [3,4,5,6])->get();   
            $notificacao = Notificacao::where('id', 2)->get();
        } else {
            $classificacao_ocorrencia = ClassificacaoOcorrencia::whereIN('id', [1,2,3,4,5])->get();    
            $notificacao = Notificacao::all();
        }
        return view('nova_ocorrencia_anonima', compact('classificacao_dano','classificacao_ocorrencia','descricao_ocorrencia',
                    'notificacao','ocorrencia','origem','processo','tipo_incidentes','processo_tipo_incidentes','problema_tipo_incidentes', 'unidade'));
    }

    public function storeOcorrenciaAnonima(Request $request, $id)
    {
        $input = $request->except(['anexo', 'anexo_secundario']);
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
            'anexo' => 'nullable|file',
            'anexo_secundario' => 'nullable|file',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        if($input['origem_id'] == 108 || $input['origem_id'] == 49 && $input['chamados'] == "") {
            $validator = "Você deve informar qual chamado foi aberto no GLPI!";
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        /*if($input['data_ocorrencia'] > date('Y-m-d')){
            $validator = 'A data da Ocorrência não pode ser Maior que o dia Atual';
            return redirect()->back()
                ->withErrors($validator);
        }*/
        
        if($input['classificacao_ocorrencia_id'] == 4) {
            $input['classificacao_dano_id'] = "1";
        }
        
        $unidade = Unidades::where('id', $id)->get();
        $input['unidade'] = $unidade[0]->nome;
        $input['unidade_id'] = $unidade[0]->id;
        
        $nextId = OcorrenciasRegistradas::max('id') + 1;
        $ano = date('Y');
        $sigla = $unidade[0]->sigla;
        $input['numero'] = "{$sigla}{$nextId}/{$ano}";
        $input['code_reference'] = "{$sigla}/{$ano}.{$nextId}/" . date('H_i_s');
        $input['funcionario_id'] = 0;

        // Salva o anexo principal
        if ($request->hasFile('anexo')) {
            $uid = Str::uuid();
            $anexo = $request->file('anexo')->getClientOriginalName();
            $anexo = $uid.$anexo;
            $request->file('anexo')->move('../public/storage/ocorrencias/anexos/', $anexo);
            $input['anexo'] = $anexo;
        }

        // Salva o anexo secundário, se existir
        if ($request->hasFile('anexo_secundario')) {
            $uid = Str::uuid();
            $anexo2 = $request->file('anexo_secundario')->getClientOriginalName();
            $anexo2 = $uid.$anexo2;
            $request->file('anexo_secundario')->move('../public/storage/ocorrencias/anexos/', $anexo2);
            $input['anexo_secundario'] = $anexo2;
        }
        
        $ocorrencia = OcorrenciasRegistradas::create($input); 

        return redirect()->route('codeOcorrencia', [$ocorrencia->id])
            ->with('success', 'Ocorrência Cadastrada com Sucesso.');
    }
    
    public function novaOcorrenciaAnonimaHss($id) 
    {
        $unidade = Unidades::where('id', $id)->get();
        $classificacao_dano = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::whereIN('id', [1,2,3,4,5,6])->get();
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->get();
        $origem = Origem::orderby('descricao','ASC')->where('unidade_id', 7)->get();
        $ids = array('34','35','36','37','38','39','40','41','42','43','44','45','46','47','48','49','50','51','52','53','54','55','56','57','58','59','60','61','62','63','64','65','66','67','68','69');
        $descricao_ocorrencia = DescricaoOcorrencia::whereIn('ocorrencia_id', $ids)->orderBy('descricao', 'asc')->get();
        $ocorrencia  = Ocorrencia::whereIn('id', $ids)->orderby('descricao', 'ASC')->get();
        $notificacao = Notificacao::all();
        $tipo_incidentes = TipoIncidente::all();
        return view('nova_ocorrencia_anonima_hss', compact('classificacao_dano','classificacao_ocorrencia','descricao_ocorrencia',
                    'ocorrencia','origem','tipo_incidentes','unidade'));
    }

    public function storeOcorrenciaAnonimaHss(Request $request, $id)
    {
        $input = $request->all();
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

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if ($input['ocorrencia_id'] == 34 || $input['ocorrencia_id'] == 39 || $input['ocorrencia_id'] == 40 || $input['ocorrencia_id'] == 41 || $input['ocorrencia_id'] == 42 || $input['ocorrencia_id'] == 47 
         || $input['ocorrencia_id'] == 48 || $input['ocorrencia_id'] == 53 || $input['ocorrencia_id'] == 55 || $input['ocorrencia_id'] == 57 || $input['ocorrencia_id'] == 58 || $input['ocorrencia_id'] == 59 
         || $input['ocorrencia_id'] == 64 || $input['ocorrencia_id'] == 65 || $input['ocorrencia_id'] == 66 || $input['ocorrencia_id'] == 67 || $input['ocorrencia_id'] == 68) {
            if($input['tipo_classificacao_descricao'] == '') {
                $validator = "Informe a Classificação do Tipo do Evento!";
                return redirect()->back()->withErrors($validator)->withInput();
            }
        }

        /*if($input['descricao_id'] == 848 || $input['descricao_id'] == 854 || $input['descricao_id'] == 858 || $input['descricao_id'] == 864 || $input['descricao_id'] == 867 || $input['descricao_id'] == 871 
        || $input['descricao_id'] == 876 || $input['descricao_id'] == 881 || $input['descricao_id'] == 889 || $input['descricao_id'] == 897 || $input['descricao_id'] == 903 || $input['descricao_id'] == 909 
        || $input['descricao_id'] == 913 || $input['descricao_id'] == 919 || $input['descricao_id'] == 927 || $input['descricao_id'] == 933 || $input['descricao_id'] == 940) {
            if(isset($input['tipo_classificacao_descricao'])) {
                $validator = "Informe a Classificação do Tipo do Evento!";
                return redirect()->back()->withErrors($validator)->withInput();
            }
        }*/

        $unidade = Unidades::where('id', $id)->get();
        $input = $request->except(['anexo', 'anexo_secundario']);
        $input['unidade'] = $unidade[0]->nome;
        $input['unidade_id'] = $unidade[0]->id;

        $input['origem_id'] = 0;
        $input['notificacao_id'] = 0;
        $input['processo_tipo_incidente_id'] = 0;
        $input['problema_tipo_incidente_id'] = 0;
        $input['chamados'] = null;
        
        $nextId = OcorrenciasRegistradas::max('id') + 1;
        $ano = date('Y');
        $sigla = $unidade[0]->sigla;
        $input['numero'] = "{$sigla}{$nextId}/{$ano}";
        $input['code_reference'] = "{$sigla}/{$ano}.{$nextId}/" . date('H_i_s');
        $input['funcionario_id'] = 0;

        // Salva o anexo principal
        if ($request->hasFile('anexo')) {
            $uid = Str::uuid();
            $anexo = $request->file('anexo')->getClientOriginalName();
            $anexo = $uid.$anexo;
            $request->file('anexo')->move('../public/storage/ocorrencias/anexos/', $anexo);
            $input['anexo'] = $anexo;
        }

        // Salva o anexo secundário, se existir
        if ($request->hasFile('anexo_secundario')) {
            $uid = Str::uuid();
            $anexo2 = $request->file('anexo_secundario')->getClientOriginalName();
            $anexo2 = $uid.$anexo2;
            $request->file('anexo_secundario')->move('../public/storage/ocorrencias/anexos/', $anexo2);
            $input['anexo_secundario'] = $anexo2;
        }

        $ocorrencia = OcorrenciasRegistradas::create($input);

        return redirect()->route('codeOcorrencia', [$ocorrencia->id])
            ->with('success', 'Ocorrência Cadastrada com Sucesso.');
    }


    public function codeOcorrencia($id)
    {
        $ocorrencia = OcorrenciasRegistradas::where('id', $id)->get();
        return view('codeOcorrencia', compact('ocorrencia'));
    }

    public function acompanharOcorrencia()
    {
        $ocorrencia = '';
        return view('ocorrenciaStatus', compact('ocorrencia'));
    }

    public function acompanharOcorrenciaPesquisa(Request $request)
    {
        $input = $request->all();
        if(OcorrenciasRegistradas::where('numero', $input['code_reference'])->exists()){
            $ocorrencia = OcorrenciasRegistradas::leftjoin('gestor', 'ocorrencias_registradas.gestor', '=', 'gestor.id')
                    ->select('ocorrencias_registradas.*', 'gestor.nome as nomeGestor')
                    ->where('numero', $input['code_reference'])
                    ->get();
            return view('ocorrenciaStatus', compact('ocorrencia'));
        } else {
            $validator = 'Nenhuma Ocorrência Encontrada.';
            return redirect()->back()
                ->withErrors($validator);
        }
    }

    public function getDescOcorrenciaById(int $id) { dd(1);
        $ids = array('22','23','24','25','26','27','28','29','30','31','32','33');
        $descricao_ocorrencia = DescricaoOcorrencia::whereIn('ocorrencia_id', $ids)
            ->where('ocorrencia_id', $id)
            ->orderby('descricao', 'ASC')
            ->get();
        return response()->json($descricao_ocorrencia);
    }

    public function identificacaoOcorrencia()
    {
        return view('identificacao');
    }

    public function storeIdentificacaoOcorrencia(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'identificacao' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $identificacao = $input['identificacao'];
            $encrypted = Crypt::encryptString($identificacao);
            return redirect()->route('selecUniOcorrIdent', [$encrypted]);
        }
    }

    public function selecUniOcorrIdent($idF)
    {
        $funcionario = $idF;
        $unidades = Unidades::all();
        return view('selecionarUnidade2', compact('funcionario', 'unidades'));
    }

    public function novaOcorrenciaIdentificada($idF, $idU)
    {
        $classificacao_dano = ClassificacaoDano::all();
        if($idU == 9) {
            $classificacao_ocorrencia = ClassificacaoOcorrencia::whereIN('id', [3,4,5,6])->get();   
            $notificacao = Notificacao::where('id', 2)->get();
        } else {
            $classificacao_ocorrencia = ClassificacaoOcorrencia::whereIN('id', [1,2,3,4,5])->get();
            $notificacao = Notificacao::all();
        }
        $ids = array('22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '71', '72', '73', '74', '75', '76', '77', '78', '79');
        $descricao_ocorrencia = DescricaoOcorrencia::where('status', 0)->whereIn('ocorrencia_id', $ids)->orderBy('descricao', 'asc')->get();
        $ocorrencia  = Ocorrencia::whereIn('id', $ids)->get();
        if($idU == 7 || $idU == 8 || $idU == 2 || $idU == 9 || $idU == 10) {
            $processo = Processo::orderBy('descricao', 'asc')->where('unidade_id', $idU)->get();    
            $origem   = Origem::orderBy('descricao', 'asc')->where('unidade_id', $idU)->get();
        } else {
           $processo = Processo::orderBy('descricao', 'asc')->get();
           $origem   = Origem::orderBy('descricao', 'asc')->get();
        }
        $tipo_incidentes = TipoIncidente::all();
        $processo_tipo_incidentes = ProcessoTipoIncidente::all();
        $problema_tipo_incidentes = ProblemaTipoIncidente::all();
        $unidade = Unidades::where('id', $idU)->get();
        $funcionario = $idF;
        return view('nova_ocorrencia_identificada', compact('classificacao_dano','classificacao_ocorrencia','descricao_ocorrencia',
                    'notificacao','ocorrencia','origem','processo','tipo_incidentes','processo_tipo_incidentes','problema_tipo_incidentes', 'funcionario', 'unidade'));
    }

    public function storeOcorrenciaIdentificada(Request $request, $idF, $idU)
    {
        $input = $request->except(['anexo', 'anexo_secundario']);
        $validator = Validator::make($request->all(), [
            'data_ocorrencia' => 'required|date',
            'data_relato' => 'required|date',
            'processo_id' => 'required|integer',
            'origem_id' => 'required|integer',
            'notificacao_id' => 'required|integer',
            'ocorrencia_id' => 'required|integer',
            'descricao_id' => 'required|integer',
            'descricao_evento' => 'required|string',
            'classificacao_ocorrencia_id' => 'required|integer',
            'anexo' => 'nullable|file',
            'anexo_secundario' => 'nullable|file',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        if($input['origem_id'] == 108 || $input['origem_id'] == 49 && $input['chamados'] == "") {
            $validator = "Você deve informar qual chamado foi aberto no GLPI!";
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        /*if($input['data_ocorrencia'] > date('Y-m-d')){
            $validator = 'A data da Ocorrência não pode ser Maior que o dia Atual';
            return redirect()->back()
                ->withErrors($validator);
        }*/
        $identificacao = $this->descriptografarIdentificacao($idF);
        $dadosIdentificacao = json_decode($identificacao, true);
        $unidade = Unidades::where('id', $idU)->get();
        $input['unidade'] = $unidade[0]->nome;
        $input['unidade_id'] = $unidade[0]->id;

        $nextId = OcorrenciasRegistradas::max('id') + 1;
        $ano = date('Y');
        $sigla = $unidade[0]->sigla;
        $input['numero'] = "{$sigla}{$nextId}/{$ano}";
        $input['code_reference'] = "{$sigla}/{$ano}.{$nextId}/" . date('H_i_s');
        $input['funcionario_id'] = $idF;
        
        if($input['classificacao_ocorrencia_id'] == 4) {
            $input['classificacao_dano_id'] = "1";
        }

        $anexoPrincipal = $request->file('anexo');
        $anexoSecundario = $request->file('anexo_secundario');

        if ($anexoPrincipal) {
            $uid = Str::uuid();
            $nomeAnexo = $anexoPrincipal->getClientOriginalName();
            $nomeAnexo = $uid.$nomeAnexo;
            $request->file('anexo')->move('../public/storage/ocorrencias/anexos/', $nomeAnexo);
            $input['anexo'] = $nomeAnexo;
        }

        if ($anexoSecundario) {
            $uid = Str::uuid();
            $nomeAnexo2 = $anexoSecundario->getClientOriginalName();
            $nomeAnexo2 = $uid.$nomeAnexo2;
            $request->file('anexo_secundario')->move('../public/storage/ocorrencias/anexos/', $nomeAnexo2);
            $input['anexo_secundario'] = $nomeAnexo2;
        }
      
        $ocorrencia = OcorrenciasRegistradas::create($input);

        return redirect()->route('codeOcorrencia', [$ocorrencia->id])
            ->with('success', 'Ocorrência Cadastrada com Sucesso.');
    }

    private function descriptografarIdentificacao(string $codigo): string
    {
        $valor = strtr($codigo, '-_', '+/');
        $valor .= str_repeat('=', (4 - strlen($valor) % 4) % 4);

        return Crypt::decryptString($valor);
    }
    
    public function novaOcorrenciaIdentificadaHss($idF, $idU)
    {
        $classificacao_dano = ClassificacaoDano::all();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::whereIN('id', [1,2,3,4,5,6])->get();
        $origem      = Origem::orderby('descricao','ASC')->get();
        $ids = array('34','35','36','37','38','39','40','41','42','43','44','45','46','47','48','49','50','51','52','53','54','55','56','57','58','59','60','61','62','63','64','65','66','67','68','69');
        $ocorrencia  = Ocorrencia::whereIn('id', $ids)->orderby('descricao', 'ASC')->get();
        $descricao_ocorrencia = DescricaoOcorrencia::whereIn('ocorrencia_id', $ids)->where('status', 0)->get();
        $tipo_incidentes = TipoIncidente::all();
        $unidade = Unidades::where('id', $idU)->get();
        $funcionario = $idF;
        $processo = Processo::orderBy('descricao', 'asc')->where('unidade_id', 7)->get(); 
        $notificacao = Notificacao::all();
        return view('nova_ocorrencia_identificada_hss', compact('classificacao_dano','classificacao_ocorrencia','descricao_ocorrencia',
                    'ocorrencia','origem','tipo_incidentes','unidade','funcionario','processo','notificacao'));
    }

    public function storeOcorrenciaIdentificadaHss(Request $request, $idF, $idU)
    {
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

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $input = $request->except(['anexo', 'anexo_secundario']);
        $idF = $input['funcionario_id'];
        $idF = Crypt::decryptString($idF);
        $unidade = Unidades::where('id', $idU)->get();
        $input['unidade'] = $unidade[0]->nome;
        $input['unidade_id'] = $unidade[0]->id;

        $nextId = OcorrenciasRegistradas::max('id') + 1;
        $ano = date('Y');
        $sigla = $unidade[0]->sigla;
        $input['numero'] = "{$sigla}{$nextId}/{$ano}";
        $input['code_reference'] = "{$sigla}/{$ano}.{$nextId}/" . date('H_i_s');
        $input['funcionario_id'] = $idF;

        $anexoPrincipal = $request->file('anexo');
        $anexoSecundario = $request->file('anexo_secundario');

        if ($anexoPrincipal) {
            $uid = Str::uuid();
            $nomeAnexo = $anexoPrincipal->getClientOriginalName();
            $nomeAnexo = $uid.$nomeAnexo;
            $request->file('anexo')->move('../public/storage/ocorrencias/anexos/', $nomeAnexo);
            $input['anexo'] = $nomeAnexo;
        }

        if ($anexoSecundario) {
            $uid = Str::uuid();
            $nomeAnexo2 = $anexoSecundario->getClientOriginalName();
            $nomeAnexo2 = $uid.$nomeAnexo2;
            $request->file('anexo_secundario')->move('../public/storage/ocorrencias/anexos/', $nomeAnexo2);
            $input['anexo_secundario'] = $nomeAnexo2;
        }

        $input['origem_id'] = 0;
        $input['notificacao_id'] = 0;
        $input['processo_tipo_incidente_id'] = 0;
        $input['problema_tipo_incidente_id'] = 0;
        $input['chamados'] = null;

        $ocorrencia = OcorrenciasRegistradas::create($input);

        return redirect()->route('codeOcorrencia', [$ocorrencia->id])
            ->with('success', 'Ocorrência Cadastrada com Sucesso.');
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
        $users   = User::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ids = array('34','35','36','37','38','39','40','41','42','43','44','45','46','47','48','49','50','51','52','53','54','55','56','57','58','59','60','61','62','63','64','65','66','67','68');
        $ocorren  = Ocorrencia::whereIn('id', $ids)->get();
        $descricao_ocorrencia = DescricaoOcorrencia::whereIn('ocorrencia_id', $ids)->where('status', 0)->get();
        return view('fluxo_qualidade/qualidade/alterar_ocorrencia_hss', compact('ocorrencia', 'ocorrenciasReg', 'classificacao_dano', 'classificacao_ocorrencia', 'descricao_ocorrencia', 'notificacao', 'ocorren', 'origem', 'processo', 'tipo_incidentes', 'processo_tipo_incidentes', 'problema_tipo_incidentes', 'users', 'unidade'));
    }

    public function update_registro_ocorrencia_hss(Request $request, $id)
    { 
        $ocorr = OcorrenciasRegistradas::where('id', $id)->get();
        $validator = Validator::make($request->all(), [
            'nome_paciente'    => 'required',
            'registro'         => 'required',
            'idade'            => 'required',
            'data_internacao'  => 'required',
            'data_relato'      => 'required',
            'data_ocorrencia'  => 'required',
            'turno'            => 'required',
            'processo_id'      => 'required',
            'ocorrencia_id'    => 'required',
            'descricao_id'     => 'required',
            'descricao_evento' => 'required',
            'acao_corretiva'   => 'required',
            'classificacao_ocorrencia_id' => 'required',
            'classificacao_dano_id' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        }
        $input = $request->except(['anexo', 'anexo_secundario']); 
        
        if($input['classificacao_ocorrencia_id'] == 1 || $input['classificacao_ocorrencia_id'] == 2 || $input['classificacao_ocorrencia_id'] == 3) {
            $input['classificacao_dano_id'] = '';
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
    
    public function questionarioCultura1() 
    {
        $setores = Setor::orderby('nome','ASC')->get();
        $macroareas = Macroarea::orderby('nome','ASC')->get();
        $cargos = Cargo::orderby('nome','ASC')->get();
        $grupos = Grupo::orderby('nome','ASC')->get();
        return view('questionarioCultura1', compact('setores','macroareas','cargos','grupos'));
    }

    public function storeQuestionarioCultura1(Request $request) 
    {
        
        $input = $request->all();  
        $validator = Validator::make($request->all(), [  
            'macroarea_id' => 'required', 
            'grupo_id' => 'required',
            'etapa2_3' => 'required',
            'etapa2_4' => 'required',
            'etapa2_5' => 'required',
            'etapa2_6' => 'required',
            'etapa2_7' => 'required',
            'etapa2_8' => 'required',
            'etapa2_9' => 'required',
            'etapa3_1' => 'required',
            'etapa3_2' => 'required',
            'etapa3_3' => 'required',
            'etapa3_4' => 'required',
            'etapa3_5' => 'required',
            'etapa3_6' => 'required',
            'etapa3_7' => 'required',
            'etapa3_8' => 'required',
            'etapa3_9' => 'required',
            'etapa3_10' => 'required',
            'etapa3_11' => 'required',
            'etapa3_12' => 'required',
            'etapa3_13' => 'required',
            'etapa3_14' => 'required',
            'etapa3_15' => 'required',
            'etapa3_16' => 'required',
            'etapa3_17' => 'required',
            'etapa3_18' => 'required',
            'etapa3_19' => 'required',
            'etapa3_20' => 'required',
            'etapa3_21' => 'required',
            'etapa3_22' => 'required',
            'etapa3_23' => 'required',
            'etapa3_24' => 'required',
            'etapa3_25' => 'required',
            'etapa3_26' => 'required',
            'etapa3_27' => 'required',
            'etapa3_28' => 'required',
            'etapa3_29' => 'required',
            'etapa3_30' => 'required',
            'etapa3_31' => 'required',
            'etapa3_32' => 'required',
            'etapa3_33' => 'required',
            'etapa3_34' => 'required',
            'etapa3_35' => 'required',
            'etapa3_36' => 'required',
            'etapa3_37' => 'required',
            'etapa3_38' => 'required',
            'etapa3_39' => 'required',
            'etapa3_40' => 'required',
            'etapa4_41' => 'required',
            'etapa4_42' => 'required',
            'etapa4_43' => 'required',
            'etapa5_1' => 'required',
            'etapa5_2' => 'required',
            'etapa5_3' => 'required',
            'etapa5_4' => 'required',
            'etapa5_5' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {

            
            if($input['macroarea_id'] != 7) {
                $input['setor_ot'] = '';
            } 

            if($input['grupo_id'] != 7) {
                $input['cargo_ot'] = '';
            } 
            
            $setor_id = $input['setor_id'] ?? null;
            $cargo_id = $input['cargo_id'] ?? null;
            $setor_ot = $input['setor_ot'] ?? null;
            $cargo_ot = $input['cargo_ot'] ?? null;
            
            if($input['grupo_id'] == 7) {
                $input['cargo_ot'] = $cargo_ot;
            }
            
            if($input['macroarea_id'] == 7) {
                $input['setor_id'] = $setor_ot;
            }

            if($setor_id == '' && $setor_ot == '') {
                $validator = "Você deve informar o Setor Específico, se o campo estiver desativado selecione novamente o Setor Atuação.";
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput(session()->flashInput($request->input()));
            }

            if($cargo_id == '' && $cargo_ot == '') {
                $validator = "Você deve informar o Cargo/Função, se o campo estiver desativado selecione novamente o Grupo Profissional.";
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput(session()->flashInput($request->input()));
            }  
            
            $pontuacao = 0;
            $qtd = 40;
           
            for($a = 1; $a <= $qtd; $a++) {
                if($a == 7  || $a == 10 || $a == 11 || $a == 16 || $a == 17 || $a == 18 ||
                   $a == 30 || $a == 33 || $a == 34 || $a == 35 || $a == 39) {
                    if ($input['etapa3_'.$a] == "A") {
                        $pontuacao += 5;
                    } else if ($input['etapa3_'.$a] == "B") {
                        $pontuacao += 4;
                    } else if ($input['etapa3_'.$a] == "C") {
                        $pontuacao += 3;
                    } else if ($input['etapa3_'.$a] == "D") {
                        $pontuacao += 2;
                    } else if ($input['etapa3_'.$a] == "E") {
                        $pontuacao += 1;
                    }
                } else {
                    if ($input['etapa3_'.$a] == "A") {
                        $pontuacao += 1;
                    } else if ($input['etapa3_'.$a] == "B") {
                        $pontuacao += 2;
                    } else if ($input['etapa3_'.$a] == "C") {
                        $pontuacao += 3;
                    } else if ($input['etapa3_'.$a] == "D") {
                        $pontuacao += 4;
                    } else if ($input['etapa3_'.$a] == "E") {
                        $pontuacao += 5;
                    }
                }
            }

            for($b = 41; $b <= 43; $b++) {
                if ($input['etapa4_'.$a] == "A") {
                    $pontuacao += 1;
                } else if ($input['etapa4_'.$a] == "B") {
                    $pontuacao += 2;
                } else if ($input['etapa4_'.$a] == "C") {
                    $pontuacao += 3;
                } else if ($input['etapa4_'.$a] == "D") {
                    $pontuacao += 4;
                } else if ($input['etapa4_'.$a] == "E") {
                    $pontuacao += 5;
                }
            }
        }
        
        $input['pontuacao'] = $pontuacao; 
        $questionario = Questionario::create($input);
        $validator = "Questionário enviado com sucesso!!";
        return redirect()->route('questionarioCulturaResp')->withErrors($validator);
    }
    
    public function questionarioCulturaResp()
    {
        return view('questionarioCulturaResposta');
    }

    public function questionarioCultura()
    {
        $questionarios = DB::table('questionario')
        ->join('macroareas','macroareas.id','=','questionario.macroarea_id')
        ->leftjoin('setores','setores.id','=','questionario.setor_id')
        ->leftjoin('grupos','grupos.id','=','questionario.grupo_id')
        ->leftjoin('cargos','cargos.id','=','questionario.cargo_id')
        ->select('macroareas.nome as nomeM', 'setores.nome as nomeS','grupos.nome as nomeG',
                 'cargos.nome as nomeC','questionario.pontuacao as pontuacao', 'questionario.*')->paginate(30);
        return view('questionarioCultura', compact('questionarios'));
    }

    public function questionarioCulturaIndex()
    {
        return view('questionarioCulturaIndex');
    }
    
    public function questionarioRespondido($id)
    {
        $setores = Setor::orderby('nome','ASC')->get();
        $macroareas = Macroarea::orderby('nome','ASC')->get();
        $cargos = Cargo::orderby('nome','ASC')->get();
        $grupos = Grupo::orderby('nome','ASC')->get();
        $questionario = DB::table('questionario')
        ->join('macroareas','macroareas.id','=','questionario.macroarea_id')
        ->leftjoin('setores','setores.id','=','questionario.setor_id')
        ->leftjoin('grupos','grupos.id','=','questionario.grupo_id')
        ->leftjoin('cargos','cargos.id','=','questionario.cargo_id')
        ->where('questionario.id', $id)
        ->select('macroareas.nome as nomeM', 'setores.nome as nomeS','grupos.nome as nomeG',
                 'cargos.nome as nomeC','questionario.pontuacao as pontuacao', 'questionario.*')->get();
                 
        return view('questionarioRespondido', compact('setores','macroareas','cargos','grupos','questionario'));
    }

}
