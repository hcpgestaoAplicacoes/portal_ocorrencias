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
use App\Models\Logger;
use App\Models\User;
use App\Models\Unidades;
use Auth;
use Validator;

class OcorrenciaController extends Controller
{
    public function tela_ocorrencia_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ocorrencia = Ocorrencia::all();
        return view('cadastros/ocorrencia/ocorrencia_cadastro', compact('ocorrencia', 'unidade'));
    }

    public function tela_ocorrencia_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$ocorrencia = Ocorrencia::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$ocorrencia = Ocorrencia::all();
		} 
        return view('cadastros/ocorrencia/ocorrencia_cadastro', compact('ocorrencia','pesq','pesq2', 'unidade'));
    }

    public function tela_ocorrencia_novo_()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/ocorrencia/ocorrencia_novo', compact('unidade'));
    }

    public function store_ocorrencia_(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/ocorrencia/ocorrencia_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $ocorrencia = Ocorrencia::create($input);
            $ocorrencia = Ocorrencia::all();
            $id = Ocorrencia::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Ocorrência Cadastrada com Sucesso!';
            return redirect()->route('tela_ocorrencia_cadastro')
                ->withErrors($validator)
                ->with('ocorrencia');
        }
    }

    public function tela_ocorrencia_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        return view('cadastros/ocorrencia/ocorrencia_alterar', compact('ocorrencia', 'unidade'));
    }

    public function update_ocorrencia($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/ocorrencia/ocorrencia_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $ocorrencia = Ocorrencia::find($id);
            $ocorrencia->update($input);
            $ocorrencia = Ocorrencia::all();
            $id = Ocorrencia::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Ocorrência Alterada com Sucesso!';
            return redirect()->route('tela_ocorrencia_cadastro')
                ->withErrors($validator)
                ->with('ocorrencia');
        }
    }

    public function tela_ocorrencia_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        return view('cadastros/ocorrencia/ocorrencia_excluir', compact('ocorrencia', 'unidade'));
    }

    public function destroy_ocorrencia($id, Request $request)
    {
        $input = $request->all();
		$data  = Ocorrencia::find($id);
		$data->delete();
		$ocorrencia = Ocorrencia::all();
        $validator = 'Ocorrência excluída com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_ocorrencia_cadastro')
			->withErrors($validator)
			->with('ocorrencia');
    }

    
}