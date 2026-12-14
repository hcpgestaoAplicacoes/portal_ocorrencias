<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoIncidente;
use App\Models\Logger;
use App\Models\Unidades;
use Auth;
use Validator;

class TipoIncidenteController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_tipo_incidente_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $incidentes = TipoIncidente::all();
        return view('cadastros/incidente/incidente_cadastro', compact('incidentes', 'unidade'));
    }

    public function tela_tipo_incidente_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$incidentes = TipoIncidente::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$incidentes = TipoIncidente::all();
		} 
        return view('cadastros/incidente/incidente_cadastro', compact('incidentes','pesq','pesq2', 'unidade'));
    }

    public function tela_tipo_incidente_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/incidente/incidente_novo', compact('unidade'));
    }

    public function store_tipo_incidente(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/incidente/incidente_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $id = TipoIncidente::all()->max('id');
            if($id == null) { $id = 1; } else { $id += 1; }
            $input['tipo_incidente_id'] = $id;
            $incidentes = TipoIncidente::create($input);
            $incidentes = TipoIncidente::all();
            $id = TipoIncidente::all()->max('id');
            $input['tipo_incidente_id'] = $id;
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Tipo de Incidente Cadastrado com Sucesso!';
            return redirect()->route('tela_tipo_incidente_cadastro')
                ->withErrors($validator)
                ->with('incidentes');
        }
    }

    public function tela_tipo_incidente_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $incidentes = TipoIncidente::where('id', $id)->get();
        return view('cadastros/incidente/incidente_alterar', compact('incidentes', 'unidade'));
    }

    public function update_tipo_incidente($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/incidente/incidente_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $incidentes = TipoIncidente::find($id);
            $incidentes->update($input);
            $incidentes = TipoIncidente::all();
            $id = TipoIncidente::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Tipo de Incidente Alterado com Sucesso!';
            return redirect()->route('tela_tipo_incidente_cadastro')
                ->withErrors($validator)
                ->with('incidentes');
        }
    }

    public function tela_tipo_incidente_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $incidentes = TipoIncidente::where('id', $id)->get();
        return view('cadastros/incidente/incidente_excluir', compact('incidentes', 'unidade'));
    }

    public function destroy_tipo_incidente($id, Request $request)
    {
        $input = $request->all();
		$data  = TipoIncidente::find($id);
		$data->delete();
		$incidentes = TipoIncidente::all();
        $validator = 'Tipo de Incidente Excluído com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_tipo_incidente_cadastro')
			->withErrors($validator)
			->with('incidentes');
    }
}
