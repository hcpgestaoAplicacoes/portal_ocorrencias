<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Processo;
use App\Models\Logger;
use App\Models\Unidades;
use Auth;
use Validator;

class ProcessoController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_processo_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $processos = Processo::all();
        return view('cadastros/processo/processo_cadastro', compact('processos', 'unidade'));
    }

    public function tela_processo_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$processos = Processo::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$processos = Processo::all();
		} 
        return view('cadastros/processo/processo_cadastro', compact('processos','pesq','pesq2', 'unidade'));
    }

    public function tela_processo_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/processo/processo_novo', compact('unidade'));
    }

    public function store_processo(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/processo/processo_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $processos = Processo::create($input);
            $processos = Processo::all();
            $id = Processo::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Processo Cadastrado com Sucesso!';
            return redirect()->route('tela_processo_cadastro')
                ->withErrors($validator)
                ->with('processos');
        }
    }

    public function tela_processo_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $processos = Processo::where('id', $id)->get();
        return view('cadastros/processo/processo_alterar', compact('processos', 'unidade'));
    }

    public function update_processo($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/processo/processo_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $processos = Processo::find($id);
            $processos->update($input);
            $processos = Processo::all();
            $id = Processo::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Processo Alterado com Sucesso!';
            return redirect()->route('tela_processo_cadastro')
                ->withErrors($validator)
                ->with('processos');
        }
    }

    public function tela_processo_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $processos = Processo::where('id', $id)->get();
        return view('cadastros/processo/processo_excluir', compact('processos', 'unidade'));
    }

    public function destroy_processo($id, Request $request)
    {
        $input = $request->all();
		$data  = Processo::find($id);
		$data->delete();
		$processos = Processo::all();
        $validator = 'Processo excluído com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_processo_cadastro')
			->withErrors($validator)
			->with('processos');
    }
}