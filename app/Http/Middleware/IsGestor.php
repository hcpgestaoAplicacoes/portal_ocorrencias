<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;
use App\Models\User;

class IsGestor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $userId = Auth::user();
        if($userId == false){
            return redirect()->route('login');
        }
        $usersAdmin = User::where('funcao_id', 1)->get();
        $users = User::where('funcao_id', 2)->get();
        $isGestor = false;
        foreach($users as $user)
        {
            if($user->id == $userId['id'])
            {
                $isGestor = true;
            }
        }

        foreach($usersAdmin as $userAdm)
        {
            if($userAdm->id == $userId['id'])
            {
                $isGestor = true;
            }
        }

        if($isGestor == false)
        {
            $validator = 'Você não tem permissão para acessar esta área.';
            return redirect()->back()
                ->withErrors($validator);            
        } else {
            return $next($request);
        }
    }
}
