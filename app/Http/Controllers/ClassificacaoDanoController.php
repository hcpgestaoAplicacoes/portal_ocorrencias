<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassificacaoDano;
use App\Models\ClassificacaoOcorrencia;
use App\Models\Logger;
use App\Models\Unidades;
use Validator;
use Auth;

class ClassificacaoDanoController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_classificacao_dano_cadastro()
    {
        $classificacao_dano = ClassificacaoDano::all();
        $ocorrencias = ClassificacaoOcorrencia::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/classificacao_dano/classificacao_dano_cadastro', compact('classificacao_dano', 'ocorrencias', 'unidade'));
    }

    public function tela_classificacao_dano_pesquisa(Request $request)
    {
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$classificacao_dano = ClassificacaoDano::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$classificacao_dano = ClassificacaoDano::all();
		} 
        $ocorrencias = ClassificacaoOcorrencia::all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/classificacao_dano/classificacao_dano_cadastro', compact('classificacao_dano','pesq','pesq2','ocorrencias', 'unidade'));
    }

    public function tela_classificacao_dano_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ocorrencias = ClassificacaoOcorrencia::all();
        return view('cadastros/classificacao_dano/classificacao_dano_novo', compact('ocorrencias', 'unidade'));
    }

    public function store_classificacao_dano(Request $request)
    {
        $input = $request->all();
        $ocorrencias = ClassificacaoOcorrencia::all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255',
            'texto'     => 'required|max:500'
        ]);
        if ($validator->fails()) {
            return view('cadastros/classificacao_dano/classificacao_dano_novo', 'ocorrencias')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $classificacao_dano = ClassificacaoDano::create($input);
            $classificacao_dano = ClassificacaoDano::all();
            $id = ClassificacaoDano::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Classificação do Dano Cadastrado com Sucesso!';
            return redirect()->route('tela_classificacao_dano_cadastro')
                ->withErrors($validator)
                ->with('classificacao_dano', 'ocorrencias');
        }
    }

    public function tela_classificacao_dano_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $classificacao_dano = ClassificacaoDano::where('id', $id)->get();
        $ocorrencias = ClassificacaoOcorrencia::all();
        return view('cadastros/classificacao_dano/classificacao_dano_alterar', compact('classificacao_dano', 'ocorrencias', 'unidade'));
    }

    public function update_classificacao_dano($id, Request $request)
    {
        $input = $request->all();
        $ocorrencias = ClassificacaoOcorrencia::all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/classificacao_dano/classificacao_dano_novo', compact('ocorrencias'))
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $classificacao_dano = ClassificacaoDano::find($id);
            $classificacao_dano->update($input);
            $classificacao_dano = ClassificacaoDano::all();
            $id = ClassificacaoDano::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Classificação do Dano Alterado com Sucesso!';
            return redirect()->route('tela_classificacao_dano_cadastro')
                ->withErrors($validator)
                ->with('classificacao_dano', 'ocorrencias');
        }
    }

    public function tela_classificacao_dano_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $classificacao_dano = ClassificacaoDano::where('id', $id)->get();
        $ocorrencias = ClassificacaoOcorrencia::all();
        return view('cadastros/classificacao_dano/classificacao_dano_excluir', compact('classificacao_dano', 'ocorrencias', 'unidade'));
    }

    public function destroy_classificacao_dano($id, Request $request)
    {
        $input = $request->all();
		$data  = ClassificacaoDano::find($id);
		$data->delete();
		$classificacao_dano = ClassificacaoDano::all();
        $validator = 'Classificação do Dano excluído com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
        $ocorrencias = ClassificacaoOcorrencia::all();
		return redirect()->route('tela_classificacao_dano_cadastro')
			->withErrors($validator)
			->with('classificacao_dano', 'ocorrencias');
    }
}