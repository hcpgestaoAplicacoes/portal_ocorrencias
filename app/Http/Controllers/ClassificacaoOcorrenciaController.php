<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassificacaoOcorrencia;
use App\Models\ClassificacaoDano;
use App\Models\ClassificacaoOcorrenciaDano;
use App\Models\Ocorrencia;
use App\Models\Logger;
use App\Models\Unidades;
use Validator;
use Auth;

class ClassificacaoOcorrenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_classificacao_ocorrencia_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_cadastro', compact('classificacao_ocorrencia', 'unidade'));
    }

    public function tela_classificacao_ocorrencia_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$classificacao_ocorrencia = ClassificacaoOcorrencia::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$classificacao_ocorrencia = ClassificacaoOcorrencia::all();
		} 
        return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_cadastro', compact('classificacao_ocorrencia','pesq','pesq2', 'unidade'));
    }

    public function tela_classificacao_ocorrencia_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_novo', compact('unidade'));
    }

    public function store_classificacao_ocorrencia(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255',
            'texto'     => 'required|max:500'
        ]);
        if ($validator->fails()) {
            return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $classificacao_ocorrencia = ClassificacaoOcorrencia::create($input);
            $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
            $id = ClassificacaoOcorrencia::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Classificação da Ocorrência Cadastrada com Sucesso!';
            return redirect()->route('tela_classificacao_ocorrencia_cadastro')
                ->withErrors($validator)
                ->with('classificacao_ocorrencia');
        }
    }

    public function tela_classificacao_ocorrencia_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::where('id', $id)->get();
        return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_alterar', compact('classificacao_ocorrencia', 'unidade'));
    }

    public function update_classificacao_ocorrencia($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255',
            'texto'     => 'required|max:500'
        ]);
        if ($validator->fails()) {
            return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $classificacao_ocorrencia = ClassificacaoOcorrencia::find($id);
            $classificacao_ocorrencia->update($input);
            $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
            $id = ClassificacaoOcorrencia::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Classificação da Ocorrência Alterada com Sucesso!';
            return redirect()->route('tela_classificacao_ocorrencia_cadastro')
                ->withErrors($validator)
                ->with('classificacao_ocorrencia');
        }
    }

    public function tela_classificacao_ocorrencia_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::where('id', $id)->get();
        return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_excluir', compact('classificacao_ocorrencia', 'unidade'));
    }

    public function destroy_classificacao_ocorrencia($id, Request $request)
    {
        $input = $request->all();
		$data  = ClassificacaoOcorrencia::find($id);
		$data->delete();
		$classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $validator = 'Classificação da Ocorrência excluída com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_classificacao_ocorrencia_cadastro')
			->withErrors($validator)
			->with('classificacao_ocorrencia');
    }

    public function tela_classificacao_ocorrencia_vincular()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $classificacao_dano = ClassificacaoDano::all();
        $classificacao_ocorrencia_dano = ClassificacaoOcorrenciaDano::all();
        $qtd = sizeof($classificacao_ocorrencia_dano);
        return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_vincular', compact('classificacao_ocorrencia','classificacao_dano','classificacao_ocorrencia_dano','qtd', 'unidade'));
    }

    public function store_vincular_classificacao_ocorrencia(Request $request)
    {
        $input = $request->all(); 
        $classificacao_ocorrencia = ClassificacaoOcorrencia::all();
        $classificacao_dano = ClassificacaoDano::all();
        $validator = Validator::make($request->all(), [
            'classificacao_ocorrencia_id' => 'required|max:255',
            'classificacao_dano_id'       => 'required|max:500'
        ]);
        if ($validator->fails()) {
            return view('cadastros/classificacao_ocorrencia/classificacao_ocorrencia_vincular', compact('classificacao_ocorrencia','classificacao_dano'))
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $classificacao_ocorrencia_dano = ClassificacaoOcorrenciaDano::create($input);
            $classificacao_ocorrencia_dano = ClassificacaoOcorrenciaDano::all();
            $id = ClassificacaoOcorrenciaDano::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Vínculo Classificação da Ocorrência X Dano Cadastrada com Sucesso!';
            return redirect()->route('tela_classificacao_ocorrencia_vincular')
                ->withErrors($validator)
                ->with('classificacao_ocorrencia', 'classificacao_dano', 'classificacao_ocorrencia_dano');
        }
    }
}
