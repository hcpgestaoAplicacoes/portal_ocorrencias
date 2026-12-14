<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notificacao;
use App\Models\Logger;
use App\Models\Unidades;
use Validator;
use Auth;

class NotificacaoController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function tela_notificacao_cadastro()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $notificacao = Notificacao::all();
        return view('cadastros/notificacao/notificacao_cadastro', compact('notificacao', 'unidade'));
    }

    public function tela_notificacao_pesquisa(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input  = $request->all();  
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		if(empty($input['pesq2'])) { $input['pesq2'] = ""; }
		$pesq  = $input['pesq'];
		$pesq2 = $input['pesq2']; 
		if($pesq2 == "1") {
			$notificacao = Notificacao::where('descricao','like','%'.$pesq.'%')->get();
		} else {
			$notificacao = Notificacao::all();
		} 
        return view('cadastros/notificacao/notificacao_cadastro', compact('notificacao','pesq','pesq2', 'unidade'));
    }

    public function tela_notificacao_novo()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/notificacao/notificacao_novo', compact('unidade'));
    }

    public function store_notificacao(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/notificacao/notificacao_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $notificacao = Notificacao::create($input);
            $notificacao = Notificacao::all();
            $id = Notificacao::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Notificação Cadastrada com Sucesso!';
            return redirect()->route('tela_notificacao_cadastro')
                ->withErrors($validator)
                ->with('notificacao');
        }
    }

    public function tela_notificacao_alterar($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $notificacao = Notificacao::where('id', $id)->get();
        return view('cadastros/notificacao/notificacao_alterar', compact('notificacao', 'unidade'));
    }

    public function update_notificacao($id, Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|max:255'
        ]);
        if ($validator->fails()) {
            return view('cadastros/notificacao/notificacao_novo')
                ->withErrors($validator)
                ->withInput(session()->flashInput($request->input()));
        } else {
            $notificacao = Notificacao::find($id);
            $notificacao->update($input);
            $notificacao = Notificacao::all();
            $id = Notificacao::all()->max('id');
            $input['idTabela'] = $id;
            $loggers   = Logger::create($input);
            $validator = 'Notificação Alterada com Sucesso!';
            return redirect()->route('tela_notificacao_cadastro')
                ->withErrors($validator)
                ->with('notificacao');
        }
    }

    public function tela_notificacao_excluir($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $notificacao = Notificacao::where('id', $id)->get();
        return view('cadastros/notificacao/notificacao_excluir', compact('notificacao', 'unidade'));
    }

    public function destroy_notificacao($id, Request $request)
    {
        $input = $request->all();
		$data  = Notificacao::find($id);
		$data->delete();
		$notificacao = Notificacao::all();
        $validator = 'Notificação excluída com sucesso!';
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		return redirect()->route('tela_notificacao_cadastro')
			->withErrors($validator)
			->with('notificacao');
    }
}
