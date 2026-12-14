<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DescricaoOcorrencia;
use App\Models\Ocorrencia;
use App\Models\Logger;
use App\Models\Unidades;
use Validator;
use Auth;

class DescricaoOcorrenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_desc_ocorrencia_cadastro($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $descricao_ocorrencia = DescricaoOcorrencia::where('ocorrencia_id', $id)->where('status', 0)->get();
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        return view('cadastros/descricao_ocorrencia/descricao_ocorrencia_cadastro', compact('descricao_ocorrencia', 'ocorrencia', 'unidade'));
    }

    public function tela_desc_ocorrencia_pesquisa(Request $request, $id)
    {
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$descricao_ocorrencia = DescricaoOcorrencia::where('descricao','like','%'.$pesq.'%')->where('status', 0)->where('ocorrencia_id', $id)->get();
		} else {
			$descricao_ocorrencia = DescricaoOcorrencia::where('ocorrencia_id', $id)->where('status', 0)->get();
		} 
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        return view('cadastros/descricao_ocorrencia/descricao_ocorrencia_cadastro', compact('descricao_ocorrencia','ocorrencia'));
    }

    public function tela_desc_ocorrencia_novo($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        return view('cadastros/descricao_ocorrencia/descricao_ocorrencia_novo', compact('ocorrencia', 'unidade'));
    }

    public function store_desc_ocorrencia(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $input['ocorrencia_id'] = $id;
            $descricao_ocorrencia = DescricaoOcorrencia::create($input);
            $idx = DescricaoOcorrencia::all()->max('id');
            $input['idTabela'] = $idx;
            $loggers   = Logger::create($input);
            return redirect()->route('tela_desc_ocorrencia_cadastro', [$id])
                ->with('success', 'Descrição da Ocorrência Cadastrada com Sucesso!');
        }
    }

    public function tela_desc_ocorrencia_alterar($id, $idO)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $descricao_ocorrencia = DescricaoOcorrencia::where('id', $idO)->where('status', 0)->get();
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        return view('cadastros/descricao_ocorrencia/descricao_ocorrencia_alterar', compact('descricao_ocorrencia', 'ocorrencia', 'unidade'));
    }

    public function update_desc_ocorrencia(Request $request, $id, $idO)
    {
        $input = $request->all();
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $descricao_ocorrencia = DescricaoOcorrencia::find($idO)->update($input);
            $input['idTabela'] = $idO;
            $loggers   = Logger::create($input);
            return redirect()->route('tela_desc_ocorrencia_cadastro', [$id])
                ->with('success', 'Descrição da Ocorrência Alterada com Sucesso!');
        }
    }

    public function tela_desc_ocorrencia_excluir($id, $idO)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $descricao_ocorrencia = DescricaoOcorrencia::where('id', $idO)->get();
        $ocorrencia = Ocorrencia::where('id', $id)->get();
        return view('cadastros/descricao_ocorrencia/descricao_ocorrencia_excluir', compact('descricao_ocorrencia', 'ocorrencia', 'unidade'));
    }

    public function destroy_desc_ocorrencia(Request $request, $id, $idO)
    {
        $input = $request->all();
		$data  = DescricaoOcorrencia::find($idO)->delete();
		$input['idTabela'] = $idO;
		$loggers = Logger::create($input);
		return redirect()->route('tela_desc_ocorrencia_cadastro', [$id])
			->with('success', 'Descrição da Ocorrência excluída com sucesso!');
    }
}