<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Logger;
use App\Models\AlterarSenha;
use App\Models\Funcao;
use App\Models\Unidades;
use Spatie\Permission\Models\Role;
use DB;
use Str;
use Hash;
use Validator;
use Mail;
use Auth;

class UserController extends Controller
{
	
	public function tela_usuarios_cadastro()
	{
		$unidade  = Unidades::where('id', Auth::user()->unidade_id)->get();
		$usuarios = User::orderBy('name', 'asc')->where('unidade_id', $unidade[0]->id)->where('status', 0)->get();
		return view('cadastros/usuarios/usuarios_cadastro', compact('usuarios', 'unidade'));
	}

	public function tela_usuarios_pesquisa(Request $request)
	{
		$unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
		$input = $request->all();
		if(empty($input['pesq'])) { $input['pesq'] = ""; }
		$pesq  = $input['pesq'];
		if ($pesq != "") {
			$usuarios = DB::table('users')->where('name','like','%'.$pesq.'%')->where('unidade_id', $unidade[0]->id)->get();
		} else {
			$usuarios = DB::table('users')->where('unidade_id', $unidade[0]->id)->get();
		}
		return view('cadastros/usuarios/usuarios_cadastro', compact('usuarios','pesq', 'unidade'));
	}

	public function tela_usuarios_novo()
	{
		$unidade  = Unidades::where('id', Auth::user()->unidade_id)->get();
		$unidades = Unidades::all();
		return view('cadastros/usuarios/usuarios_novo', compact('unidades', 'unidade'));
	}

	public function store_usuarios(Request $request)
    {
		$input = $request->all();
		$validator = Validator::make($request->all(), [
			'name'     		   => 'required|max:255',
            'email'    		   => 'required|email|unique:users,email',
			'funcao_id'        => 'required|max:255',
			'unidade_id'       => 'required',
            'password' 		   => 'required|max:255',
			'password_confirmation' => 'required|max:255'
    	]);			 
		if ($validator->fails()) {
			return redirect()->route('tela_usuarios_novo')
					  ->withErrors($validator)
                      ->withInput(session()->flashInput($request->input()));						
		} else {
			if($input['password'] != $input['password_confirmation']) {
				$validator = 'A senha tem que ser igual a confirmação da senha!';
				return view('cadastros/usuarios/usuarios_novo')
					  ->withErrors($validator)
                      ->withInput(session()->flashInput($request->input()));
			}
			if($input['funcao_id'] != 3 || $input['funcao_id'] != 1){
				$input['gestao_risco'] = null;
			}
			$input['password'] = Hash::make($input['password']);
			$input['status']    = 0;
			$usuarios  = User::create($input);
			$validator = 'Usuário cadastrado com sucesso!';
			$unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
			$usuarios = User::orderBy('name', 'asc')->where('unidade_id', $unidade[0]->id)->where('status', 0)->get();
			return redirect()->route('tela_usuarios_cadastro')
					->withErrors($validator)
					->with('usuarios');								
		}
    }

	public function tela_usuarios_alterar($id)
	{
		$unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
		$usuarios = User::where('id', $id)->get();
		$unidades = Unidades::all();
		return view('cadastros/usuarios/usuarios_alterar', compact('usuarios', 'unidades', 'unidade')); 
	}

	public function update_usuarios(Request $request, $id)
    {
        $input = $request->all();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
		$validator = Validator::make($request->all(), [
            'name'  => 'required',
            'email' => 'required|email',
			'unidade_id' => 'required'
        ]);
		if($validator->fails()) {
			$usuarios = User::where('id',$id)->get();
			return redirect()->route('tela_usuarios_alterar', [$id])
			->withErrors($validator)
			->withInput(session()->flashInput($request->input()));						
		} else {
			if($input['funcao_id'] != 3 || $input['funcao_id'] != 1){
				$input['gestao_risco'] = null;
			}

			if($input['funcao_id'] == 1){
				$input['gestao_risco'] = 1;
			}
			$usuarios = User::find($id);
			$usuarios->update($input);
			$usuarios = User::orderBy('name', 'asc')->where('unidade_id', $unidade[0]->id)->where('status', 0)->get();
			$validator = "Usuário alterado com sucesso!!";
			return redirect()->route('tela_usuarios_cadastro')
					->withErrors($validator)
					->with('usuarios');				
		}
    }

	public function tela_usuarios_excluir($id)
	{
		$unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
		$usuarios = User::where('id',$id)->get();
		return view('cadastros/usuarios/usuarios_excluir', compact('usuarios', 'unidade'));
	}

	public function destroy_usuarios($id, Request $request)
    {
		$input = $request->all();
		$usuarios = User::find($id);
		if($usuarios['status']== 0) { 
			$input['status'] = 1;
		} else {
			$input['status'] = 0;
		}
		$usuarios->update($input);
		$input['user_id']  = Auth::user()->id;
		$input['idTabela'] = $id;
		$loggers = Logger::create($input);
		$validator = "Usuário excluído com sucesso!!";
		$unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
		$usuarios = User::orderBy('name', 'asc')->where('unidade_id', $unidade[0]->id)->where('status', 0)->get();
        return redirect()->route('tela_usuarios_cadastro')
					->withErrors($validator)
					->with('usuarios');		
    }

	public function tela_usuarios_alterar_senha($id)
	{
		$unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
		$usuarios = User::where('id', $id)->get();
		return view('cadastros/usuarios/usuarios_alterar_senha', compact('usuarios', 'unidade'));
	}

	public function update_usuarios_senha($id, Request $request)
	{ 
		$input = $request->all();		
		$usuarios = User::where('id', $id)->get();
		$validator = Validator::make($request->all(), [
            'password'			    => 'required|same:password_confirmation',
			'password_confirmation' => 'required'
    	]);		
		if ($validator->fails()) {
			return redirect()->route('tela_usuarios_alterar_senha', [$id])
					  ->withErrors($validator)
                      ->withInput(session()->flashInput($request->input()));						
		} else {
			if(!empty($input['password'])){ 
				$input['password'] = Hash::make($input['password']);
			}else{
				$input = array_except($input,array('password'));    
			}
			$usuarios = User::find($id);
			$usuarios->update($input);
			$validator = 'Senha alterada com sucesso!';
			$unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
			$usuarios = User::orderBy('name', 'asc')->where('unidade_id', $unidade[0]->id)->where('status', 0)->get();
			return redirect()->route('tela_usuarios_cadastro')
					->withErrors($validator)
					->with('usuarios');									
		}
	}

	public function telaLogin()
	{
		return view('auth.login');
	}

	public function telaRegistro()
	{
		$unidades = Unidades::all();
		return view('auth.register', compact('unidades'));
	}
	
	public function telaEmail()
	{
		return view('auth.passwords.email');
	}
	
	public function telaReset()
	{
		$token = '';
		return view('auth.passwords.reset', compact('token'));
	}

	public function index(Request $request)
    {
        $data = User::orderBy('id','DESC')->paginate(5);
        return view('users.index',compact('data'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $roles = Role::pluck('name','name')->all();
        return view('users.create', compact('roles'));
    }
	
	public function Login(Request $request)
	{ 
		$input = $request->all();		  
		$validator = Validator::make($request->all(), [
			'email'    => 'required|email',
            'password' => 'required'
		]);		
		if ($validator->fails()) {
			return view('auth.login')
						->withErrors($validator)
						->withInput(session()->flashInput($request->input())); 
		} else {
			$email = $input['email'];
			$senha = $input['password'];		
			$user  = User::where('email', $email)->where('ativo',0)->get();
			$qtd   = sizeof($user); 	 	
			if ( empty($qtd) ) {
				$validator = 'Login Inválido!';
				return view('auth.login')
						->withErrors($validator)
						->withInput(session()->flashInput($request->input())); 	
			} else {
				$unidades = $this->unidade->all();
				Auth::login($user);
				return view('home', compact('unidades','user'))
						->withErrors($validator)
						->withInput(session()->flashInput($request->input())); 							
			}
		}
	}

	public function emailReset(Request $request)
	{  
		$input = $request->all(); 
		$email = $input['email']; 
		$usuarios = User::where('email',$email)->get();
		$qtd = sizeof($usuarios); 
		$validator = Validator::make($request->all(), [
			'email' => 'required|email',
		]);	
		if($validator->fails()){
			return view('auth.passwords.email', compact('email','usuarios'))
			->withErrors($validator)
			->withInput(session()->flashInput($request->input()));
		} else {
			if($qtd > 0){
				$input['token']   = Str::random('40');
				$input['user_id'] = $usuarios[0]->id;
				$alt_senha = AlterarSenha::where('token',$input['token'])->get();
				$qtdAlt = sizeof($alt_senha); 
				if($qtdAlt > 0){
					$validator = 'ESTE TOKEN JÁ FOI CADASTRADO';
					return view('auth.passwords.email', compact('email','usuarios'))
						->withErrors($validator)
						->withInput(session()->flashInput($request->input()));
				} else {
					$alt = AlterarSenha::where('user_id', $input['user_id'])->get();
					$qtdUser = sizeof($alt);
					if($qtdUser > 0){
						DB::statement('DELETE FROM alterar_senha WHERE user_id = '.$input['user_id']);
					}
					$alt_senha = AlterarSenha::create($input);
					$token = DB::table('alterar_senha')->where('user_id', $input['user_id'])->get();
					$token = $token[0]->token;
					$email2 = 'ilton.albuquerque@hcpgestao.org.br';
					Mail::send('email.emailReset', ['token' => $token], function($m) use ($email,$email2,$token) {
						$m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS - QUALIDADE');
						$m->subject('Solicitação de Alteração de Senha');
						$m->to($email);
						$m->cc($email2);
					});		
					$validator = 'ABRA SUA CAIXA DE E-MAIL PARA VALIDAR SUA SENHA NOVA';
					return view('auth.passwords.email', compact('email','usuarios'))
						->withErrors($validator)
						->withInput(session()->flashInput($request->input()));
				}
			}else{ 
				$validator = 'Este E-mail não foi cadastrado no Portal da Assinatura dos Contratos.';
				return view('auth.passwords.email', compact('email','usuarios'))
					->withErrors($validator)
					->withInput(session()->flashInput($request->input()));
			}
		}
	}
	
	public function resetarSenha(Request $request)
	{ 
		$input = $request->all();
		$token = "";
		$validator = Validator::make($request->all(), [
			'email'    => 'required|email',
            'password' => 'required|same:password_confirmation',
			'token_'	   => 'required',
			'password_confirmation' => 'required'
    	]);		
		if ($validator->fails()) {
			return view('auth.passwords/reset', compact('token'))
					  ->withErrors($validator)
                      ->withInput(session()->flashInput($request->input()));						
		} else {
			if(!empty($input['password'])){ 
				$input['password'] = Hash::make($input['password']);
			}else{
				$input = array_except($input,array('password'));    
			}
			$email = $input['email'];
			$token_ = $input['token_'];
			$user = User::where('email',$email)->get();
			if(User::where('email',$email)->exists()){
				if(AlterarSenha::where('token',$token_)->where('user_id',$user[0]->id)->exists()){
					$user = User::find($user[0]->id);
					$user->update($input);
					$validator = 'Senha alterada com sucesso!';
					$unidades  = Unidades::all();
					return redirect()->route('telaLogin')				
						  ->withErrors($validator)
						  ->withInput(session()->flashInput($request->input()));								
				} else {
					$validator = 'Token Inválido!';
					return view('auth.passwords.reset',compact('token'))						
						  ->withErrors($validator)
						  ->withInput(session()->flashInput($request->input()));								
				}
			} else {
				$validator = 'Usuário não existe!';
				$unidades  = Unidade::all();
				$token = '';
				return view('auth.passwords.reset', compact('unidades','user','token'))
					  ->withErrors($validator)
                      ->withInput(session()->flashInput($request->input()));								
			}
		}
	}
	
    public function show($id)
    {
        $user = User::find($id);
        return view('users.show',compact('user'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('name','name')->all();
        $userRole = $user->roles->pluck('name','name')->all();
        return view('users.edit',compact('user','roles','userRole'));
    }

	public function updateSenha(Request $request, $id)
	{
		$input = $request->all(); 
		$users = User::where('id',$id)->get();
		$validator = Validator::make($request->all(), [
			'password' 		   		=> 'required|same:password_confirmation',
			'password_confirmation' => 'required'
    	]);			 
		if ($validator->fails()) {
			return view('users/users_resetar_senha', compact('users'))
					  ->withErrors($validator)
                      ->withInput(session()->flashInput($request->input()));						
		} else {
			$input['password'] = Hash::make($input['password']); 
			$users = User::find($id);
			$users->update($input);
			$users = User::where('id',$id)->get(); 
			$validator = "Senha alterada com sucesso!!";
			return redirect()->route('cadastroUsuarioAlterar',[$id])
					->withErrors($validator)
					->with('users','validator');
		}	
	}

	
}