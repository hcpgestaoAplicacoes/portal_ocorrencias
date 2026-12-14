<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProblemaTipoIncidente;
use App\Models\Logger;
use App\Models\Unidades;
use Auth;
use Validator;

class ProblemaTipoIncidenteController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_problema_tipo_incidente_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $problema_incidentes = ProblemaTipoIncidente::all();
        return view('cadastros/problema_incidente/problema_incidente_cadastro', compact('problema_incidentes', 'unidade'));
    }

    public function tela_problema_tipo_incidente_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$problema_incidentes = ProblemaTipoIncidente::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$problema_incidentes = ProblemaTipoIncidente::all();
		} 
        return view('cadastros/problema_incidente/problema_incidente_cadastro', compact('problema_incidentes','pesq','pesq2', 'unidade'));
    }

    public function tela_problema_tipo_incidente_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/problema_incidente/problema_incidente_novo', compact('unidade'));
    }

    public function store_problema_tipo_incidente(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/problema_incidente/problema_incidente_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $id_u = ProblemaTipoIncidente::all()->max('id');
            if($id_u == null) { $id_u = 1; } else { $id_u += 1; }
            $input['problema_id'] = $id_u;
            $problema_incidentes = ProblemaTipoIncidente::create($input);
            $problema_incidentes = ProblemaTipoIncidente::all();
            $id = ProblemaTipoIncidente::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Problema de Incidente Cadastrado com Sucesso!';
            return redirect()->route('tela_problema_tipo_incidente_cadastro')
                ->withErrors($validator)
                ->with('problema_incidentes');
        }
    }

    public function tela_problema_tipo_incidente_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $problema_incidentes = ProblemaTipoIncidente::where('id', $id)->get();
        return view('cadastros/problema_incidente/problema_incidente_alterar', compact('problema_incidentes', 'unidade'));
    }

    public function update_problema_tipo_incidente($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/problema_incidente/problema_incidente_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $problema_incidentes = ProblemaTipoIncidente::find($id);
            $problema_incidentes->update($input);
            $problema_incidentes = ProblemaTipoIncidente::all();
            $id = ProblemaTipoIncidente::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Problema de Incidente Alterado com Sucesso!';
            return redirect()->route('tela_problema_tipo_incidente_cadastro')
                ->withErrors($validator)
                ->with('problema_incidentes');
        }
    }

    public function tela_problema_tipo_incidente_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $problema_incidentes = ProblemaTipoIncidente::where('id', $id)->get();
        return view('cadastros/problema_incidente/problema_incidente_excluir', compact('problema_incidentes', 'unidade'));
    }

    public function destroy_problema_tipo_incidente($id, Request $request)
    {
        $input = $request->all();
		$data  = ProblemaTipoIncidente::find($id);
		$data->delete();
		$problema_incidentes = ProblemaTipoIncidente::all();
        $validator = 'Problema de Incidente Excluído com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_problema_tipo_incidente_cadastro')
			->withErrors($validator)
			->with('problema_incidentes');
    }
}
