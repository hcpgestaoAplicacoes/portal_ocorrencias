<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;
use App\Models\Logger;
use App\Models\Unidades;
use Validator;
use Auth;

class FuncionariosController extends Controller
{
    public function __construct()
    {
        $this->middleware('quality');
    }

    public function cadastroFuncionarios()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $funcionarios = Funcionario::all();
        return view('cadastros/funcionarios/cadastro', compact('funcionarios', 'unidade'));
    }

    public function pesquisar_funcionario(Request $request)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $input = $request->all();
        if($input['pesq2'] == 1 && $input['pesq'] != ''){
            $funcionarios = Funcionario::where('nome_completo', 'like', '%'.$input['pesq'].'%')->get();
            return view('cadastros/funcionarios/cadastro', compact('funcionarios', 'unidade'));
        }elseif($input['pesq2'] == 2 && $input['pesq'] != ''){
            $funcionarios = Funcionario::where('matricula', $input['pesq'].'%')->get();
            return view('cadastros/funcionarios/cadastro', compact('funcionarios', 'unidade'));
        } else {
            return redirect()->route('cadastroFuncionarios');
        }
    }

    public function novoFuncionario()
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        return view('cadastros/funcionarios/novo', compact('unidade'));
    }

    public function storeFuncionario(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(),[
            'nome_completo' => 'required',
            'matricula' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if(Funcionario::where('matricula', $input['matricula'])->exists()){
                $validator = 'O Número de Matrícula deve ser único.';
                return redirect()->back()
                    ->withErrors($validator);
            }
            $nome = strtoupper($input['nome_completo']);
            $input['nome_completo'] = $nome;
            $funcionario = Funcionario::create($input);
            $id = Funcionario::max('id');
            $input['idTabela'] = $id;
            $logger = Logger::create($input);
            $validator = 'Funcionário Cadastrado com Sucesso.';
            return redirect()->route('cadastroFuncionarios')
                ->withErrors($validator);
        }
    }

    public function alterarFuncionario($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $funcionario = Funcionario::where('id', $id)->get();
        return view('cadastros/funcionarios/alterar', compact('funcionario', 'unidade'));
    }

    public function updateFuncionario(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(),[
            'nome_completo' => 'required',
            'matricula' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if(Funcionario::where('matricula', $input['matricula'])->exists()){
                $validator = 'O Número de Matrícula deve ser único.';
                return redirect()->back()
                    ->withErrors($validator);
            } else {
                $funcionario = Funcionario::where('id', $id)->get();
                if($input['nome_completo'] != $funcionario[0]->nome_completo){
                    $nome = strtoupper($input['nome_completo']);
                    $input['nome_completo'] = $nome;
                }
                $funcionario = Funcionario::find($id)->update($input);
                $input['idTabela'] = $id;
                $logger = Logger::create($input);
                $validator = 'Funcionário Atualizado com Sucesso';
                return redirect()->route('cadastroFuncionarios')
                    ->withErrors($validator);
            }
        }
    }

    public function deleteFuncionario($id)
    {
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $funcionario = Funcionario::where('id', $id)->get();
        return view('cadastros/funcionarios/delete', compact('funcionario', 'unidade'));
    }

    public function destroyFuncionario($id)
    {
        $funcionario = Funcionario::find($id)->delete();
        $validator = 'Funcionário Deletado Com Sucesso.';
        return redirect()->route('cadastroFuncionarios')
            ->withErrors($validator);
    }
}
