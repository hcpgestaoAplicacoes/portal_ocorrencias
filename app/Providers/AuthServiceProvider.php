<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Funções com acesso à gestão (gráficos, indicadores e relatórios).
     * Mesma regra usada no menu da home para exibir os atalhos de gestão.
     */
    public const FUNCOES_GESTAO = [1, 3];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Usada pela rota index_graphics (middleware can:). Sem esta definição
        // o Gate nega a permissão para todos e a tela de gráficos responde 403.
        Gate::define('permissao.relatorios.visualizar', function ($user) {
            return in_array((int) $user->funcao_id, self::FUNCOES_GESTAO, true);
        });
    }
}
