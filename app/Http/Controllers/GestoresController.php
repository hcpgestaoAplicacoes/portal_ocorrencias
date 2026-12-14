<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gestor;
use App\Models\Unidades;
use Validator;
use Auth;

class GestoresController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }
    
    public function cadastroGestores()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $gestores = Gestor::paginate(10);
        return view('cadastros/gestores/gestores_cadastro', compact('gestores', 'unidade'));
    }

    public function pesquisaGestor(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input = $request->all();
        if($input['pesq2'] == 1){
            $gestores = Gestor::where('nome', 'like', $input['pesq'].'%')->paginate(10);
        } elseif ($input['pesq2'] == 2){
            $gestores = Gestor::where('email', 'like', $input['pesq'].'%')->paginate(10);
        } elseif ($input['pesq2'] == 3){
            $gestores = Gestor::where('status', 'like', '%'.$input['pesq'].'%')->paginate(10);
        } else {
            $gestores = Gestor::paginate(10);
        }
        return view('cadastros/gestores/gestores_cadastro', compact('gestores', 'unidade'));
    }

    public function novoGestor()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $unidades = Unidades::all();
        return view('cadastros/gestores/novoGestor', compact('unidade', 'unidades'));
    }

    public function storeGestor(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'nome' => 'required',
            'email' => 'required',
            'nivel' => 'required',
            'status' => 'required',
            'unidade_id' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if(Gestor::where('email', $input['email'])->exists()){
                $validator = 'Já Existe um Gestor Cadastrado com Este mesmo E-mail.';
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput(session()->flashInput($request->input()));
            } elseif(Gestor::where('nome', $input['nome'])->exists()){
                $validator = 'Já Existe um Gestor Cadastrado com Este mesmo Nome.';
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput(session()->flashInput($request->input()));
            } else {
                $gestor = Gestor::create($input);
                $validator = 'Gestor Criado com Sucesso';
                return redirect()->route('cadastroGestores')
                    ->withErrors($validator);
            }
        }
    }

    public function alterarGestor($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $gestor = Gestor::where('id', $id)->where('status', 'Ativo')->get();
        $unidades = Unidades::all();
        return view('cadastros/gestores/alterarGestor', compact('gestor','unidade', 'unidades'));
    }

    public function updateGestor(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'nome' => 'required',
            'email' => 'required',
            'nivel' => 'required',
            'status' => 'required',
            'unidade_id' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $gestor = Gestor::find($id);
            $gestor->update($input);
            $validator = 'Gestor Atualizado com Sucesso.';
            return redirect()->route('cadastroGestores')
                ->withErrors($validator);
        }
        
    }

    public function deleteGestor($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $gestor  = Gestor::where('id', $id)->where('status', 'Ativo')->get();
        return view('cadastros/gestores/deleteGestor', compact('gestor', 'unidade'));
    }

    public function destroyGestor($id)
    {
        $gestor = Gestor::find($id);
        $gestor->delete();
        $validator = 'Gestor Deletado com Sucesso.';
        return redirect()->route('cadastroGestores')
            ->withErrors($validator);
    }
}
