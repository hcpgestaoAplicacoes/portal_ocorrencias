<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConfigAvaliacaoPeriodica;
use App\Models\Unidades;
use Validator;
class ConfigSystemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $qualidade = auth()->user()->funcao_id;
            if($qualidade == 3 || $qualidade == 1){
                return $next($request);
            } else {
                return redirect()->route('home');
            }
        });
    }

    public function configHome($id){
        if($id > 0 || $id <= 9){
            $config = ConfigAvaliacaoPeriodica::where('unidade_id', $id)->get();
            return view('configSystem', compact('config'));
        } else {
            $validator = 'Unidade Inválida';
            return redirect()->back()
                ->withErrors($validator);
        }
    }

    public function storeConfig(Request $request, $id){
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'periodo' => 'required',
            'quantidade' => 'required'
        ]);
        $input['unidade_id'] = $id;
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if(ConfigAvaliacaoPeriodica::where('unidade_id', $id)->exists()){
                $config = ConfigAvaliacaoPeriodica::where('unidade_id', $id)->get();
                $config = ConfigAvaliacaoPeriodica::find($config[0]->id)->update($input);
            } else {
                $config = ConfigAvaliacaoPeriodica::create($input);
            }
            $validator = 'Configurações Definidas Com Sucesso.';
            return redirect()->route('configHome', $id)
                ->withErrors($validator);
        }
    }
}
