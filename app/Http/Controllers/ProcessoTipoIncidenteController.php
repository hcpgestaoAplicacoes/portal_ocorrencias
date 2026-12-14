<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProcessoTipoIncidente;
use App\Models\TipoIncidente;
use App\Models\Logger;
use App\Models\Unidades;
use Auth;
use Validator;

class ProcessoTipoIncidenteController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_processo_tipo_incidente_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $processo_incidentes = ProcessoTipoIncidente::all();
        return view('cadastros/processo_incidente/processo_incidente_cadastro', compact('processo_incidentes', 'unidade'));
    }

    public function tela_processo_tipo_incidente_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$processo_incidentes = ProcessoTipoIncidente::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$processo_incidentes = ProcessoTipoIncidente::all();
		} 
        return view('cadastros/processo_incidente/processo_incidente_cadastro', compact('processo_incidentes','pesq','pesq2', 'unidade'));
    }

    public function tela_processo_tipo_incidente_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $incidentes = TipoIncidente::all();
        return view('cadastros/processo_incidente/processo_incidente_novo', compact('incidentes', 'unidade'));
    }

    public function store_processo_tipo_incidente(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/processo_incidente/processo_incidente_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $id = ProcessoTipoIncidente::all()->max('id');
            if($id == null) { $id = 1; } else { $id += 1; }
            $input['problema_id'] = $id;
            $processo_incidentes = ProcessoTipoIncidente::create($input);
            $processo_incidentes = ProcessoTipoIncidente::all();
            $id = ProcessoTipoIncidente::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Processo de Incidente Cadastrado com Sucesso!';
            return redirect()->route('tela_processo_tipo_incidente_cadastro')
                ->withErrors($validator)
                ->with('processo_incidentes');
        }
    }

    public function tela_processo_tipo_incidente_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $processo_incidentes = ProcessoTipoIncidente::where('id', $id)->get();
        return view('cadastros/processo_incidente/processo_incidente_alterar', compact('processo_incidentes', 'unidade'));
    }

    public function update_processo_tipo_incidente($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/processo_incidente/processo_incidente_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $processo_incidentes = ProcessoTipoIncidente::find($id);
            $processo_incidentes->update($input);
            $processo_incidentes = ProcessoTipoIncidente::all();
            $id = ProcessoTipoIncidente::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Processo de Incidente Alterado com Sucesso!';
            return redirect()->route('tela_processo_tipo_incidente_cadastro')
                ->withErrors($validator)
                ->with('processo_incidentes');
        }
    }

    public function tela_processo_tipo_incidente_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $processo_incidentes = ProcessoTipoIncidente::where('id', $id)->get();
        return view('cadastros/processo_incidente/processo_incidente_excluir', compact('processo_incidentes', 'unidade'));
    }

    public function destroy_processo_tipo_incidente($id, Request $request)
    {
        $input = $request->all();
		$data  = ProcessoTipoIncidente::find($id);
		$data->delete();
		$processo_incidentes = ProcessoTipoIncidente::all();
        $validator = 'Processo de Incidente Excluído com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_processo_tipo_incidente_cadastro')
			->withErrors($validator)
			->with('processo_incidentes');
    }
}
