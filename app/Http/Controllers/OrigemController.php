<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Origem;
use App\Models\Logger;
use App\Models\Unidades;
use Auth;
use Validator;

class OrigemController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_origem_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $origem = Origem::all();
        return view('cadastros/origem/origem_cadastro', compact('origem', 'unidade'));
    }

    public function tela_origem_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$origem = Origem::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$origem = Origem::all();
		} 
        return view('cadastros/origem/origem_cadastro', compact('origem','pesq','pesq2', 'unidade'));
    }

    public function tela_origem_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/origem/origem_novo', compact('unidade'));
    }

    public function store_origem(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/origem/origem_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $origem = Origem::create($input);
            $origem = Origem::all();
            $id = Origem::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Origem Cadastrada com Sucesso!';
            return redirect()->route('tela_origem_cadastro')
                ->withErrors($validator)
                ->with('origem');
        }
    }

    public function tela_origem_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $origem = Origem::where('id', $id)->get();
        return view('cadastros/origem/origem_alterar', compact('origem', 'unidade'));
    }

    public function update_origem($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/origem/origem_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $origem = Origem::find($id);
            $origem->update($input);
            $origem = Origem::all();
            $id = Origem::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Origem Alterada com Sucesso!';
            return redirect()->route('tela_origem_cadastro')
                ->withErrors($validator)
                ->with('origem');
        }
    }

    public function tela_origem_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $origem = Origem::where('id', $id)->get();
        return view('cadastros/origem/origem_excluir', compact('origem', 'unidade'));
    }

    public function destroy_origem($id, Request $request)
    {
        $input = $request->all();
		$data  = Origem::find($id);
		$data->delete();
		$origem = Origem::all();
        $validator = 'Origem excluída com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_origem_cadastro')
			->withErrors($validator)
			->with('origem');
    }
}
