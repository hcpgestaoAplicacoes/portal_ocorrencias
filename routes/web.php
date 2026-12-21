<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/getDescOcorrenciaById/{id}', [IndexController::class, 'getDescOcorrenciaById'])->name('getDescOcorrenciaById');

Route::get('/unidade', [App\Http\Controllers\IndexController::class, 'selecionarUnidade'])->name('selecionarUnidade');

//Questionário
Route::get('/questionario_area/index', [App\Http\Controllers\IndexController::class, 'questionarioCulturaIndex'])->name('questionarioCulturaIndex');
Route::get('/questionario_area/lista', [App\Http\Controllers\IndexController::class, 'questionarioCultura'])->name('questionarioCultura');
Route::get('/questionario_area', [App\Http\Controllers\IndexController::class, 'questionarioCultura1'])->name('questionarioCultura1');
Route::post('/questionario_area', [App\Http\Controllers\IndexController::class, 'storeQuestionarioCultura1'])->name('storeQuestionarioCultura1');
Route::get('/questionario_area/sucesso', [App\Http\Controllers\IndexController::class, 'questionarioCulturaResp'])->name('questionarioCulturaResp');
Route::get('/questionario_area/resposta/{id}', [App\Http\Controllers\IndexController::class, 'questionarioRespondido'])->name('questionarioRespondido');

Route::get('/ocorrencia_anonima/{idU}', [App\Http\Controllers\IndexController::class, 'novaOcorrenciaAnonima'])->name('novaOcorrenciaAnonima');
Route::post('/ocorrencia_anonima/{idU}', [App\Http\Controllers\IndexController::class, 'storeOcorrenciaAnonima'])->name('storeOcorrenciaAnonima');
Route::get('/ocorrencia_anonima_hss/{idU}', [App\Http\Controllers\IndexController::class, 'novaOcorrenciaAnonimaHss'])->name('novaOcorrenciaAnonimaHss');
Route::post('/ocorrencia_anonima_hss/{idU}', [App\Http\Controllers\IndexController::class, 'storeOcorrenciaAnonimaHss'])->name('storeOcorrenciaAnonimaHss');

Route::get('/ocorrencia_codigo/{id}', [App\Http\Controllers\IndexController::class, 'codeOcorrencia'])->name('codeOcorrencia');
Route::get('/ocorrencia_status', [App\Http\Controllers\IndexController::class, 'acompanharOcorrencia'])->name('acompanharOcorrencia');
Route::get('/ocorrencia_status/pesquisar', [App\Http\Controllers\IndexController::class, 'acompanharOcorrenciaPesquisa'])->name('acompanharOcorrenciaPesquisa');
Route::post('/ocorrencia_status/pesquisar', [App\Http\Controllers\IndexController::class, 'acompanharOcorrenciaPesquisa'])->name('acompanharOcorrenciaPesquisa');
// Cadastro de Nova Ocorrência Identificada
Route::get('/identificacaoOcorrencia', [App\Http\Controllers\IndexController::class, 'identificacaoOcorrencia'])->name('identificacaoOcorrencia');
Route::post('/identificacaoOcorrencia', [App\Http\Controllers\IndexController::class, 'storeIdentificacaoOcorrencia'])->name('storeIdentificacaoOcorrencia');
Route::get('/selecionar_unidade/{idU}', [App\Http\Controllers\IndexController::class, 'selecUniOcorrIdent'])->name('selecUniOcorrIdent');
Route::get('/cadastrar_ocorrencia/{idF}/{id}', [App\Http\Controllers\IndexController::class, 'novaOcorrenciaIdentificada'])->name('novaOcorrenciaIdentificada');
Route::post('/cadastrar_ocorrencia/{idF}/{id}', [App\Http\Controllers\IndexController::class, 'storeOcorrenciaIdentificada'])->name('storeOcorrenciaIdentificada');
Route::get('/cadastrar_ocorrencia_hss/{idF}/{id}', [App\Http\Controllers\IndexController::class, 'novaOcorrenciaIdentificadaHss'])->name('novaOcorrenciaIdentificadaHss');
Route::post('/cadastrar_ocorrencia_hss/{idF}/{id}', [App\Http\Controllers\IndexController::class, 'storeOcorrenciaIdentificadaHss'])->name('storeOcorrenciaIdentificadaHss');


Auth::routes();

Route::get('auth/login',[App\Http\Controllers\UserController::class, 'telaLogin'])->name('telaLogin');
Route::get('auth/login/reset',[App\Http\Controllers\UserController::class, 'telaEmail'])->name('telaEmail');
Route::get('auth/passwords/email', [App\Http\Controllers\UserController::class, 'telaEmail'])->name('telaEmail');
Route::post('auth/login', [App\Http\Controllers\UserController::class, 'Login'])->name('Login');
Route::get('auth/login/emailreset', [App\Http\Controllers\UserController::class, 'emailReset'])->name('emailReset');
Route::post('auth/login/emailreset',[App\Http\Controllers\UserController::class, 'emailReset'])->name('emailReset');
Route::get('auth/passwords/reset', [App\Http\Controllers\UserController::class, 'telaReset'])->name('telaReset');
Route::post('auth/passwords/reset', [App\Http\Controllers\UserController::class, 'resetarSenha'])->name('resetarSenha');

Route::middleware(['auth'])->group( function() { 
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
	Route::prefix('home')->group( function() {
	    
        Route::get('/home_cadastros', [App\Http\Controllers\HomeController::class, 'home_cadastros'])->name('home_cadastros');
       
        //Gráficos
        Route::get('index_graphics', [App\Http\Controllers\HomeController::class, 'index_graphics'])->middleware('can:permissao.relatorios.visualizar')->name('index_graphics');
        Route::get('index_graphics/dados', [App\Http\Controllers\HomeController::class, 'graphicsData'])->name('index_graphics.data');
        Route::get('index_graphics/imprimir-rank', [App\Http\Controllers\HomeController::class, 'imprimirRankingSetorNotificante'])->name('index_graphics.imprimir_rank');
        Route::get('index_graphics/gestao-risco/imprimir', [App\Http\Controllers\HomeController::class, 'imprimirGestaoRisco'])->name('index_graphics.gestao_risco.imprimir');
        Route::get('index_graphics/relatorios-farmacia/{tipo}', [App\Http\Controllers\HomeController::class, 'imprimirRelatorioFarmacia'])->name('index_graphics.relatorios_farmacia.imprimir');
        Route::post('index_graphics/gestao-risco/analises', [App\Http\Controllers\HomeController::class, 'salvarAnalisesGestaoRisco'])->name('index_graphics.gestao_risco.salvar');
        $graficosLegados = [
            ['grafico_por_setor_notificante', 'setor_notificante', 'graphics', 'pesq_graphics'],
            ['grafico_por_setor_notificado', 'setor_notificado', 'graphics2', 'pesq_graphics2'],
            ['grafico_por_incidente', 'tipo_incidente', 'graphics3', 'pesq_graphics3'],
            ['grafico_por_tipo_ocorrencia', 'classificacao_dano', 'graphics4', 'pesq_graphics4'],
            ['grafico_por_dano', 'classificacao_ocorrencia', 'graphics5', 'pesq_graphics5'],
            ['grafico_total_notificacoes', 'total_notificacoes', 'graphics6', 'pesq_graphics6'],
            ['grafico_por_evasoes', 'evasoes', 'graphics7', 'pesq_graphics7'],
            ['grafico_por_status', 'status', 'graphics8', 'pesq_graphics8'],
            ['grafico_por_ocorrencia', 'ocorrencia', 'graphics9', 'pesq_graphics9'],
            ['grafico_por_descricao', 'descricao', 'graphics10', 'pesq_graphics10'],
        ];
        foreach ($graficosLegados as [$caminho, $grafico, $nomeGet, $nomePost]) {
            Route::get($caminho, [App\Http\Controllers\HomeController::class, 'redirectLegacyGraphics'])->defaults('grafico', $grafico)->name($nomeGet);
            Route::post($caminho, [App\Http\Controllers\HomeController::class, 'redirectLegacyGraphics'])->defaults('grafico', $grafico)->name($nomePost);
        }

        Route::get('grafico_por_filtros', [App\Http\Controllers\HomeController::class, 'redirectLegacyGraphics'])->defaults('grafico', 'relatorio')->name('graphics11');


        //Processo
        Route::get('/cadastros/processo_cadastro', [App\Http\Controllers\ProcessoController::class, 'tela_processo_cadastro'])->name('tela_processo_cadastro');
        Route::get('/cadastros/processo_cadastro/pesquisa', [App\Http\Controllers\ProcessoController::class, 'tela_processo_pesquisa'])->name('tela_processo_pesquisa');
        Route::post('/cadastros/processo_cadastro/pesquisa', [App\Http\Controllers\ProcessoController::class, 'tela_processo_pesquisa'])->name('tela_processo_pesquisa');
        Route::get('/cadastros/processo_cadastro/novo', [App\Http\Controllers\ProcessoController::class, 'tela_processo_novo'])->name('tela_processo_novo');
        Route::post('/cadastros/processo_cadastro/novo', [App\Http\Controllers\ProcessoController::class, 'store_processo'])->name('store_processo');
        Route::get('/cadastros/processo_cadastro/alterar/{id}', [App\Http\Controllers\ProcessoController::class, 'tela_processo_alterar'])->name('tela_processo_alterar');
        Route::post('/cadastros/processo_cadastro/alterar/{id}', [App\Http\Controllers\ProcessoController::class, 'update_processo'])->name('update_processo');
        Route::get('/cadastros/processo_cadastro/excluir/{id}', [App\Http\Controllers\ProcessoController::class, 'tela_processo_excluir'])->name('tela_processo_excluir');
        Route::post('/cadastros/processo_cadastro/excluir/{id}', [App\Http\Controllers\ProcessoController::class, 'destroy_processo'])->name('destroy_processo');

        //Origem
        Route::get('/cadastros/origem_cadastro', [App\Http\Controllers\OrigemController::class, 'tela_origem_cadastro'])->name('tela_origem_cadastro');
        Route::get('/cadastros/origem_cadastro/pesquisa', [App\Http\Controllers\OrigemController::class, 'tela_origem_pesquisa'])->name('tela_origem_pesquisa');
        Route::post('/cadastros/origem_cadastro/pesquisa', [App\Http\Controllers\OrigemController::class, 'tela_origem_pesquisa'])->name('tela_origem_pesquisa');
        Route::get('/cadastros/origem_cadastro/novo', [App\Http\Controllers\OrigemController::class, 'tela_origem_novo'])->name('tela_origem_novo');
        Route::post('/cadastros/origem_cadastro/novo', [App\Http\Controllers\OrigemController::class, 'store_origem'])->name('store_origem');
        Route::get('/cadastros/origem_cadastro/alterar/{id}', [App\Http\Controllers\OrigemController::class, 'tela_origem_alterar'])->name('tela_origem_alterar');
        Route::post('/cadastros/origem_cadastro/alterar/{id}', [App\Http\Controllers\OrigemController::class, 'update_origem'])->name('update_origem');
        Route::get('/cadastros/origem_cadastro/excluir/{id}', [App\Http\Controllers\OrigemController::class, 'tela_origem_excluir'])->name('tela_origem_excluir');
        Route::post('/cadastros/origem_cadastro/excluir/{id}', [App\Http\Controllers\OrigemController::class, 'destroy_origem'])->name('destroy_origem');

        // Ocorrência
        Route::get('/cadastros/ocorrencia_cadastro', [App\Http\Controllers\OcorrenciaController::class, 'tela_ocorrencia_cadastro'])->name('tela_ocorrencia_cadastro');
        Route::get('/cadastros/ocorrencia_cadastro/pesquisa', [App\Http\Controllers\OcorrenciaController::class, 'tela_ocorrencia_pesquisa'])->name('tela_ocorrencia_pesquisa');
        Route::post('/cadastros/ocorrencia_cadastro/pesquisa', [App\Http\Controllers\OcorrenciaController::class, 'tela_ocorrencia_pesquisa'])->name('tela_ocorrencia_pesquisa');
        Route::get('/cadastros/ocorrencia_cadastro/novo', [App\Http\Controllers\OcorrenciaController::class, 'tela_ocorrencia_novo_'])->name('tela_ocorrencia_novo_');
        Route::post('/cadastros/ocorrencia_cadastro/novo', [App\Http\Controllers\OcorrenciaController::class, 'store_ocorrencia_'])->name('store_ocorrencia_');
        Route::get('/cadastros/ocorrencia_cadastro/alterar/{id}', [App\Http\Controllers\OcorrenciaController::class, 'tela_ocorrencia_alterar'])->name('tela_ocorrencia_alterar');
        Route::post('/cadastros/ocorrencia_cadastro/alterar/{id}', [App\Http\Controllers\OcorrenciaController::class, 'update_ocorrencia'])->name('update_ocorrencia');
        Route::get('/cadastros/ocorrencia_cadastro/excluir/{id}', [App\Http\Controllers\OcorrenciaController::class, 'tela_ocorrencia_excluir'])->name('tela_ocorrencia_excluir');
        Route::post('/cadastros/ocorrencia_cadastro/excluir/{id}', [App\Http\Controllers\OcorrenciaController::class, 'destroy_ocorrencia'])->name('destroy_ocorrencia');

        // Cadastro de Gestores
        Route::get('/cadastro_gestores', [App\Http\Controllers\GestoresController::class, 'cadastroGestores'])->name('cadastroGestores');
        Route::get('/cadastro_gestores/pesquisa', [App\Http\Controllers\GestoresController::class, 'pesquisaGestor'])->name('pesquisaGestor');
        Route::post('/cadastro_gestores/pesquisa', [App\Http\Controllers\GestoresController::class, 'pesquisaGestor'])->name('pesquisaGestor');
        Route::get('/novo_gestor', [App\Http\Controllers\GestoresController::class, 'novoGestor'])->name('novoGestor');
        Route::post('/novo_gestor', [App\Http\Controllers\GestoresController::class, 'storeGestor'])->name('storeGestor');
        Route::get('/alterar_gestor/{id}', [App\Http\Controllers\GestoresController::class, 'alterarGestor'])->name('alterarGestor');
        Route::post('/alterar_gestor/{id}', [App\Http\Controllers\GestoresController::class, 'updateGestor'])->name('updateGestor');
        Route::get('/delete_gestor/{id}', [App\Http\Controllers\GestoresController::class, 'deleteGestor'])->name('deleteGestor');
        Route::post('/delete_gestor/{id}', [App\Http\Controllers\GestoresController::class, 'destroyGestor'])->name('destroyGestor');

        //Descrição Ocorrência
        Route::get('/cadastros/descricao_ocorrencia_cadastro/{id}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'tela_desc_ocorrencia_cadastro'])->name('tela_desc_ocorrencia_cadastro');
        Route::get('/cadastros/descricao_ocorrencia_cadastro/pesquisa/{id}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'tela_desc_ocorrencia_pesquisa'])->name('tela_desc_ocorrencia_pesquisa');
        Route::post('/cadastros/descricao_ocorrencia_cadastro/pesquisa/{id}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'tela_desc_ocorrencia_pesquisa'])->name('tela_desc_ocorrencia_pesquisa');
        Route::get('/cadastros/descricao_ocorrencia_cadastro/novo/{id}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'tela_desc_ocorrencia_novo'])->name('tela_desc_ocorrencia_novo');
        Route::post('/cadastros/descricao_ocorrencia_cadastro/novo/{id}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'store_desc_ocorrencia'])->name('store_desc_ocorrencia');
        Route::get('/cadastros/descricao_ocorrencia_cadastro/alterar/{id}/{idO}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'tela_desc_ocorrencia_alterar'])->name('tela_desc_ocorrencia_alterar');
        Route::post('/cadastros/descricao_ocorrencia_cadastro/alterar/{id}/{idO}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'update_desc_ocorrencia'])->name('update_desc_ocorrencia');
        Route::get('/cadastros/descricao_ocorrencia_cadastro/excluir/{id}/{idO}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'tela_desc_ocorrencia_excluir'])->name('tela_desc_ocorrencia_excluir');
        Route::post('/cadastros/descricao_ocorrencia_cadastro/excluir/{id}/{idO}', [App\Http\Controllers\DescricaoOcorrenciaController::class, 'destroy_desc_ocorrencia'])->name('destroy_desc_ocorrencia');

        //Notificação
        Route::get('/cadastros/notificacao_cadastro', [App\Http\Controllers\NotificacaoController::class, 'tela_notificacao_cadastro'])->name('tela_notificacao_cadastro');
        Route::get('/cadastros/notificacao_cadastro/pesquisa', [App\Http\Controllers\NotificacaoController::class, 'tela_notificacao_pesquisa'])->name('tela_notificacao_pesquisa');
        Route::post('/cadastros/notificacao_cadastro/pesquisa', [App\Http\Controllers\NotificacaoController::class, 'tela_notificacao_pesquisa'])->name('tela_notificacao_pesquisa');
        Route::get('/cadastros/notificacao_cadastro/novo', [App\Http\Controllers\NotificacaoController::class, 'tela_notificacao_novo'])->name('tela_notificacao_novo');
        Route::post('/cadastros/notificacao_cadastro/novo', [App\Http\Controllers\NotificacaoController::class, 'store_notificacao'])->name('store_notificacao');
        Route::get('/cadastros/notificacao_cadastro/alterar/{id}', [App\Http\Controllers\NotificacaoController::class, 'tela_notificacao_alterar'])->name('tela_notificacao_alterar');
        Route::post('/cadastros/notificacao_cadastro/alterar/{id}', [App\Http\Controllers\NotificacaoController::class, 'update_notificacao'])->name('update_notificacao');
        Route::get('/cadastros/notificacao_cadastro/excluir/{id}', [App\Http\Controllers\NotificacaoController::class, 'tela_notificacao_excluir'])->name('tela_notificacao_excluir');
        Route::post('/cadastros/notificacao_cadastro/excluir/{id}', [App\Http\Controllers\NotificacaoController::class, 'destroy_notificacao'])->name('destroy_notificacao');

        //Classificação de Ocorrência
        Route::get('/cadastros/classificacao_ocorrencia_cadastro', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'tela_classificacao_ocorrencia_cadastro'])->name('tela_classificacao_ocorrencia_cadastro');
        Route::get('/cadastros/classificacao_ocorrencia_cadastro/pesquisa', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'tela_classificacao_ocorrencia_pesquisa'])->name('tela_classificacao_ocorrencia_pesquisa');
        Route::post('/cadastros/classificacao_ocorrencia_cadastro/pesquisa', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'tela_classificacao_ocorrencia_pesquisa'])->name('tela_classificacao_ocorrencia_pesquisa');
        Route::get('/cadastros/classificacao_ocorrencia_cadastro/novo', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'tela_classificacao_ocorrencia_novo'])->name('tela_classificacao_ocorrencia_novo');
        Route::post('/cadastros/classificacao_ocorrencia_cadastro/novo', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'store_classificacao_ocorrencia'])->name('store_classificacao_ocorrencia');
        Route::get('/cadastros/classificacao_ocorrencia_cadastro/alterar/{id}', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'tela_classificacao_ocorrencia_alterar'])->name('tela_classificacao_ocorrencia_alterar');
        Route::post('/cadastros/classificacao_ocorrencia_cadastro/alterar/{id}', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'update_classificacao_ocorrencia'])->name('update_classificacao_ocorrencia');
        Route::get('/cadastros/classificacao_ocorrencia_cadastro/excluir/{id}', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'tela_classificacao_ocorrencia_excluir'])->name('tela_classificacao_ocorrencia_excluir');
        Route::post('/cadastros/classificacao_ocorrencia_cadastro/excluir/{id}', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'destroy_classificacao_ocorrencia'])->name('destroy_classificacao_ocorrencia');
        Route::get('/cadastros/classificacao_ocorrencia_cadastro/vincular', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'tela_classificacao_ocorrencia_vincular'])->name('tela_classificacao_ocorrencia_vincular');
        Route::post('/cadastros/classificacao_ocorrencia_cadastro/vincular', [App\Http\Controllers\ClassificacaoOcorrenciaController::class, 'store_vincular_classificacao_ocorrencia'])->name('store_vincular_classificacao_ocorrencia');

        //Classificação de Dano
        Route::get('/cadastros/classificacao_dano_cadastro', [App\Http\Controllers\ClassificacaoDanoController::class, 'tela_classificacao_dano_cadastro'])->name('tela_classificacao_dano_cadastro');
        Route::get('/cadastros/classificacao_dano_cadastro/pesquisa', [App\Http\Controllers\ClassificacaoDanoController::class, 'tela_classificacao_dano_pesquisa'])->name('tela_classificacao_dano_pesquisa');
        Route::post('/cadastros/classificacao_dano_cadastro/pesquisa', [App\Http\Controllers\ClassificacaoDanoController::class, 'tela_classificacao_dano_pesquisa'])->name('tela_classificacao_dano_pesquisa');
        Route::get('/cadastros/classificacao_dano_cadastro/novo', [App\Http\Controllers\ClassificacaoDanoController::class, 'tela_classificacao_dano_novo'])->name('tela_classificacao_dano_novo');
        Route::post('/cadastros/classificacao_dano_cadastro/novo', [App\Http\Controllers\ClassificacaoDanoController::class, 'store_classificacao_dano'])->name('store_classificacao_dano');
        Route::get('/cadastros/classificacao_dano_cadastro/alterar/{id}', [App\Http\Controllers\ClassificacaoDanoController::class, 'tela_classificacao_dano_alterar'])->name('tela_classificacao_dano_alterar');
        Route::post('/cadastros/classificacao_dano_cadastro/alterar/{id}', [App\Http\Controllers\ClassificacaoDanoController::class, 'update_classificacao_dano'])->name('update_classificacao_dano');
        Route::get('/cadastros/classificacao_dano_cadastro/excluir/{id}', [App\Http\Controllers\ClassificacaoDanoController::class, 'tela_classificacao_dano_excluir'])->name('tela_classificacao_dano_excluir');
        Route::post('/cadastros/classificacao_dano_cadastro/excluir/{id}', [App\Http\Controllers\ClassificacaoDanoController::class, 'destroy_classificacao_dano'])->name('destroy_classificacao_dano');

        //Usuários
        Route::get('/cadastros/usuarios_cadastro', [App\Http\Controllers\UserController::class, 'tela_usuarios_cadastro'])->name('tela_usuarios_cadastro');
        Route::get('/cadastros/usuarios_cadastro/pesquisa', [App\Http\Controllers\UserController::class, 'tela_usuarios_pesquisa'])->name('tela_usuarios_pesquisa');
        Route::post('/cadastros/usuarios_cadastro/pesquisa', [App\Http\Controllers\UserController::class, 'tela_usuarios_pesquisa'])->name('tela_usuarios_pesquisa');
        Route::get('/cadastros/usuarios_cadastro/novo', [App\Http\Controllers\UserController::class, 'tela_usuarios_novo'])->name('tela_usuarios_novo');
        Route::post('/cadastros/usuarios_cadastro/novo', [App\Http\Controllers\UserController::class, 'store_usuarios'])->name('store_usuarios');
        Route::get('/cadastros/usuarios_cadastro/alterar/{id}', [App\Http\Controllers\UserController::class, 'tela_usuarios_alterar'])->name('tela_usuarios_alterar');
        Route::post('/cadastros/usuarios_cadastro/alterar/{id}', [App\Http\Controllers\UserController::class, 'update_usuarios'])->name('update_usuarios');
        Route::get('/cadastros/usuarios_cadastro/excluir/{id}', [App\Http\Controllers\UserController::class, 'tela_usuarios_excluir'])->name('tela_usuarios_excluir');
        Route::post('/cadastros/usuarios_cadastro/excluir/{id}', [App\Http\Controllers\UserController::class, 'destroy_usuarios'])->name('destroy_usuarios');
        Route::get('/cadastros/usuarios_cadastro/alterar_senha/{id}', [App\Http\Controllers\UserController::class, 'tela_usuarios_alterar_senha'])->name('tela_usuarios_alterar_senha');
        Route::post('/cadastros/usuarios_cadastro/alterar_senha/{id}', [App\Http\Controllers\UserController::class, 'update_usuarios_senha'])->name('update_usuarios_senha');

        // Cadastro de Nova Ocorrência
        Route::get('/nova_ocorrencia', [App\Http\Controllers\HomeController::class, 'tela_ocorrencia_novo'])->name('tela_ocorrencia_novo');
        Route::post('/nova_ocorrencia', [App\Http\Controllers\HomeController::class, 'store_ocorrencia_novo'])->name('store_ocorrencia_novo');


        //Tipo Incidentes
        Route::get('/cadastros/tipo_incidente_cadastro', [App\Http\Controllers\TipoIncidenteController::class, 'tela_tipo_incidente_cadastro'])->name('tela_tipo_incidente_cadastro');
        Route::get('/cadastros/tipo_incidente_cadastro/pesquisa', [App\Http\Controllers\TipoIncidenteController::class, 'tela_tipo_incidente_pesquisa'])->name('tela_tipo_incidente_pesquisa');
        Route::post('/cadastros/tipo_incidente_cadastro/pesquisa', [App\Http\Controllers\TipoIncidenteController::class, 'tela_tipo_incidente_pesquisa'])->name('tela_tipo_incidente_pesquisa');
        Route::get('/cadastros/tipo_incidente_cadastro/novo', [App\Http\Controllers\TipoIncidenteController::class, 'tela_tipo_incidente_novo'])->name('tela_tipo_incidente_novo');
        Route::post('/cadastros/tipo_incidente_cadastro/novo', [App\Http\Controllers\TipoIncidenteController::class, 'store_tipo_incidente'])->name('store_tipo_incidente');
        Route::get('/cadastros/tipo_incidente_cadastro/alterar/{id}', [App\Http\Controllers\TipoIncidenteController::class, 'tela_tipo_incidente_alterar'])->name('tela_tipo_incidente_alterar');
        Route::post('/cadastros/tipo_incidente_cadastro/alterar/{id}', [App\Http\Controllers\TipoIncidenteController::class, 'update_tipo_incidente'])->name('update_tipo_incidente');
        Route::get('/cadastros/tipo_incidente_cadastro/excluir/{id}', [App\Http\Controllers\TipoIncidenteController::class, 'tela_tipo_incidente_excluir'])->name('tela_tipo_incidente_excluir');
        Route::post('/cadastros/tipo_incidente_cadastro/excluir/{id}', [App\Http\Controllers\TipoIncidenteController::class, 'destroy_tipo_incidente'])->name('destroy_tipo_incidente');

        //Processo Tipo Incidentes
        Route::get('/cadastros/processo_tipo_incidente_cadastro', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'tela_processo_tipo_incidente_cadastro'])->name('tela_processo_tipo_incidente_cadastro');
        Route::get('/cadastros/processo_tipo_incidente_cadastro/pesquisa', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'tela_processo_tipo_incidente_pesquisa'])->name('tela_processo_tipo_incidente_pesquisa');
        Route::post('/cadastros/processo_tipo_incidente_cadastro/pesquisa', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'tela_processo_tipo_incidente_pesquisa'])->name('tela_processo_tipo_incidente_pesquisa');
        Route::get('/cadastros/processo_tipo_incidente_cadastro/novo', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'tela_processo_tipo_incidente_novo'])->name('tela_processo_tipo_incidente_novo');
        Route::post('/cadastros/processo_tipo_incidente_cadastro/novo', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'store_processo_tipo_incidente'])->name('store_processo_tipo_incidente');
        Route::get('/cadastros/processo_tipo_incidente_cadastro/alterar/{id}', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'tela_processo_tipo_incidente_alterar'])->name('tela_processo_tipo_incidente_alterar');
        Route::post('/cadastros/processo_tipo_incidente_cadastro/alterar/{id}', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'update_processo_tipo_incidente'])->name('update_processo_tipo_incidente');
        Route::get('/cadastros/processo_tipo_incidente_cadastro/excluir/{id}', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'tela_processo_tipo_incidente_excluir'])->name('tela_processo_tipo_incidente_excluir');
        Route::post('/cadastros/processo_tipo_incidente_cadastro/excluir/{id}', [App\Http\Controllers\ProcessoTipoIncidenteController::class, 'destroy_processo_tipo_incidente'])->name('destroy_processo_tipo_incidente');

        //Problema Tipo Incidentes
        Route::get('/cadastros/problema_tipo_incidente_cadastro', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'tela_problema_tipo_incidente_cadastro'])->name('tela_problema_tipo_incidente_cadastro');
        Route::get('/cadastros/problema_tipo_incidente_cadastro/pesquisa', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'tela_problema_tipo_incidente_pesquisa'])->name('tela_problema_tipo_incidente_pesquisa');
        Route::post('/cadastros/problema_tipo_incidente_cadastro/pesquisa', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'tela_problema_tipo_incidente_pesquisa'])->name('tela_problema_tipo_incidente_pesquisa');
        Route::get('/cadastros/problema_tipo_incidente_cadastro/novo', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'tela_problema_tipo_incidente_novo'])->name('tela_problema_tipo_incidente_novo');
        Route::post('/cadastros/problema_tipo_incidente_cadastro/novo', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'store_problema_tipo_incidente'])->name('store_problema_tipo_incidente');
        Route::get('/cadastros/problema_tipo_incidente_cadastro/alterar/{id}', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'tela_problema_tipo_incidente_alterar'])->name('tela_problema_tipo_incidente_alterar');
        Route::post('/cadastros/problema_tipo_incidente_cadastro/alterar/{id}', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'update_problema_tipo_incidente'])->name('update_problema_tipo_incidente');
        Route::get('/cadastros/problema_tipo_incidente_cadastro/excluir/{id}', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'tela_problema_tipo_incidente_excluir'])->name('tela_problema_tipo_incidente_excluir');
        Route::post('/cadastros/problema_tipo_incidente_cadastro/excluir/{id}', [App\Http\Controllers\ProblemaTipoIncidenteController::class, 'destroy_problema_tipo_incidente'])->name('destroy_problema_tipo_incidente');

        //                                  CADASTRO DE FUNCIONÁRIOS
        Route::get('/cadastros/funcionarios/cadastro', [App\Http\Controllers\FuncionariosController::class, 'cadastroFuncionarios'])->name('cadastroFuncionarios');
        Route::get('/cadastros/funcionarios/cadastro/pesquisar', [App\Http\Controllers\FuncionariosController::class, 'pesquisar_funcionario'])->name('pesquisar_funcionario');
        Route::post('/cadastros/funcionarios/cadastro/pesquisar', [App\Http\Controllers\FuncionariosController::class, 'pesquisar_funcionario'])->name('pesquisar_funcionario');
        Route::get('cadastros/funcionarios/novo', [App\Http\Controllers\FuncionariosController::class, 'novoFuncionario'])->name('novoFuncionario');
        Route::post('cadastros/funcionarios/novo', [App\Http\Controllers\FuncionariosController::class, 'storeFuncionario'])->name('storeFuncionario');
        Route::get('cadastros/funcionarios/alterar/{id}', [App\Http\Controllers\FuncionariosController::class, 'alterarFuncionario'])->name('alterarFuncionario');
        Route::post('cadastros/funcionarios/alterar/{id}', [App\Http\Controllers\FuncionariosController::class, 'updateFuncionario'])->name('updateFuncionario');
        Route::get('cadastros/funcionarios/delete/{id}', [App\Http\Controllers\FuncionariosController::class, 'deleteFuncionario'])->name('deleteFuncionario');
        Route::post('cadastros/funcionarios/delete/{id}', [App\Http\Controllers\FuncionariosController::class, 'destroyFuncionario'])->name('destroyFuncionario');

        //FLUXO DE OCORRÊNCIAS

        // Listagens de Ocorrências Resgistradas (Tela do Gestor)
        Route::get('/listagem_ocorrencias_registradas', [App\Http\Controllers\GestorOcorrenciaController::class, 'listagemOcorrenciasRegistradas'])->name('listagemOcorrenciasRegistradas');
        Route::get('/listagem_ocorrencias_registradas/pesquisar', [App\Http\Controllers\GestorOcorrenciaController::class, 'listagemOcorrenciasRegistradasPesquisar'])->name('listagemOcorrenciasRegistradasPesquisar');
        Route::post('/listagem_ocorrencias_registradas/pesquisar', [App\Http\Controllers\GestorOcorrenciaController::class, 'listagemOcorrenciasRegistradasPesquisar'])->name('listagemOcorrenciasRegistradasPesquisar');

        // Listagens de Ocorrências Registradas - Validacao (Tela do Gestor)
        Route::get('/listagem_ocorrencias', [App\Http\Controllers\GestorOcorrenciaController::class, 'listagemOcorrencias'])->name('listagemOcorrencias');
        Route::get('/listagem_ocorrencias/pesquisar', [App\Http\Controllers\GestorOcorrenciaController::class, 'listagemOcorrenciasPesquisar'])->name('listagemOcorrenciasPesquisar');
        Route::post('/listagem_ocorrencias/pesquisar', [App\Http\Controllers\GestorOcorrenciaController::class, 'listagemOcorrenciasPesquisar'])->name('listagemOcorrenciasPesquisar');

        // Rota para gerar CSV
        Route::post('/listagem_ocorrencias', [App\Http\Controllers\GestorOcorrenciaController::class, 'generateCSV'])->name('generateCSV');
        Route::post('/listagem_ocorrencias_qualidade', [App\Http\Controllers\SetorQualidadeController::class, 'QualityGenerateCSV'])->name('QualityGenerateCSV');
        Route::post('/grafico_por_filtros', [App\Http\Controllers\HomeController::class, 'QualityGenerateCSVRel'])->name('QualityGenerateCSVRel');

        // Listagem de Ocorrências Finalizadas ou Improcedente
        Route::get('/ocorrencias_encerradas', [App\Http\Controllers\GestorOcorrenciaController::class, 'ocorrenciasEncerradas'])->name('ocorrenciasEncerradas');

        // Listagens de Ocorrências (Setor da Qualidade)
        Route::get('listagem_ocorrencias_qualidade', [App\Http\Controllers\SetorQualidadeController::class, 'listagemOcorrenciasQualidade'])->name('listagemOcorrenciasQualidade');
        Route::get('listagem_ocorrencias_qualidade/pesquisar', [App\Http\Controllers\SetorQualidadeController::class, 'listagemOcorrenciasQualidadePesquisar'])->name('listagemOcorrenciasQualidadePesquisar');
        Route::post('listagem_ocorrencias_qualidade/pesquisar', [App\Http\Controllers\SetorQualidadeController::class, 'listagemOcorrenciasQualidadePesquisar'])->name('listagemOcorrenciasQualidadePesquisar');
        Route::get('/listagem_ocorrencias_qualidade/filtrarAcoes', [App\Http\Controllers\SetorQualidadeController::class, 'filtroAcoesListagem'])->name('filtroAcoesListagem');
        Route::post('/listagem_ocorrencias_qualidade/filtrarAcoes', [App\Http\Controllers\SetorQualidadeController::class, 'filtroAcoesListagem'])->name('filtroAcoesListagem');
        Route::get('/listagem_ocorrencias_qualidade/filtrarRegistro', [App\Http\Controllers\SetorQualidadeController::class, 'filtroRegistroListagem'])->name('filtroRegistroListagem');
        Route::post('/listagem_ocorrencias_qualidade/filtrarRegistro', [App\Http\Controllers\SetorQualidadeController::class, 'filtroRegistroListagem'])->name('filtroRegistroListagem');

        // Listagens de Ocorrências - Validação (Setor da Qualidade)
        Route::get('/listagem_ocorrencias_qualidade_validacao', [App\Http\Controllers\SetorQualidadeController::class, 'listagemOcorrenciasQualidadeValidar'])->name('listagemOcorrenciasQualidadeValidar');
        Route::get('/listagem_ocorrencias_qualidade_validacao/pesquisar', [App\Http\Controllers\SetorQualidadeController::class, 'listagemOcorrenciasQualValPesq'])->name('listagemOcorrenciasQualValPesq');
        Route::post('/listagem_ocorrencias_qualidade_validacao/pesquisar', [App\Http\Controllers\SetorQualidadeController::class, 'listagemOcorrenciasQualValPesq'])->name('listagemOcorrenciasQualValPesq');

        // Tela de Visualização de Ocorrência
        Route::get('/visualizar_ocorrencia/{id}', [App\Http\Controllers\HomeController::class, 'visualizarOcorrencia'])->name('visualizarOcorrencia');
        Route::post('/visualizar_ocorrencia/{id}', [App\Http\Controllers\HomeController::class, 'statusOcorrenciaStore'])->name('statusOcorrenciaStore');

        Route::get('/visualizar_ocorrencia_repetidas/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'visualizarOcorrenciaRep'])->name('visualizarOcorrenciaRep');

        // Filtro de Ocorrências
        Route::get('/listagem_ocorrencias_qualidade_validacao/filtrarRegistro', [App\Http\Controllers\SetorQualidadeController::class, 'filtroRegistroValidacao'])->name('filtroRegistroValidacao');
        Route::post('/listagem_ocorrencias_qualidade_validacao/filtrarRegistro', [App\Http\Controllers\SetorQualidadeController::class, 'filtroRegistroValidacao'])->name('filtroRegistroValidacao');
        Route::get('/listagem_ocorrencias_qualidade_validacao/filtrarAcoes', [App\Http\Controllers\SetorQualidadeController::class, 'filtroAcoesValidar'])->name('filtroAcoesValidar');
        Route::post('/listagem_ocorrencias_qualidade_validacao/filtrarAcoes', [App\Http\Controllers\SetorQualidadeController::class, 'filtroAcoesValidar'])->name('filtroAcoesValidar');
        
        // Analise do Evento
        Route::get('/analiseEvento/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'analise_evento'])->name('analise_evento');
        Route::post('/analiseEvento/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'storeAnaliseEvento'])->name('storeAnaliseEvento');

        // Tela de Validação de Ocorrência (Setor da Qualidade)
        Route::get('/validarAcompanhamento/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'validar_ocorrencia'])->name('validar_ocorrencia');
        Route::post('/validarAcompanhamento/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'valida_ocorrencia_qualidade'])->name('valida_ocorrencia_qualidade');

        // Tela de Alteração de Ocorrência (Setor da Qualidade)
        Route::get('/alterar_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'alterar_ocorrencia'])->name('alterar_ocorrencia');
        Route::post('/alterar_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'update_registro_ocorrencia'])->name('update_registro_ocorrencia');
        
        // Planilha de tratativas e justificativas (Setor da Qualidade)
        Route::post('/exportar_tratativas', [App\Http\Controllers\SetorQualidadeController::class, 'exportarTratativas'])->name('exportarTratativas');

        // Reencaminhamento da ocorrência para outro gestor (Setor da Qualidade)
        Route::post('/reencaminhar_gestor/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'reencaminhar_gestor'])->name('reencaminhar_gestor');

        Route::get('/alterar_ocorrencia_hss/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'alterar_ocorrencia_hss'])->name('alterar_ocorrencia_hss');
        Route::post('/alterar_ocorrencia_hss/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'update_registro_ocorrencia_hss'])->name('update_registro_ocorrencia_hss');


        // Acompanhamento Mensal pelo Processo
        Route::get('/acompanhamento_mensal_processo/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'acompanhamento_mensal_processo'])->name('acompanhamento_mensal_processo');
        Route::post('/acompanhamento_mensal_processo/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'storeAcompanhamentoMensalProcesso'])->name('storeAcompanhamentoMensalProcesso');

        // Analise dos Fatores Contribuintes
        Route::get('/analiseFatoresContribuintes/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'analiseFatoresContribuintes'])->name('analiseFatoresContribuintes');
        Route::post('/analiseFatoresContribuintes/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'storeAnaliseFatoresContribuintes'])->name('storeAnaliseFatoresContribuintes');
        
        Route::get('/tela_finalizar_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'tela_finalizar_ocorrencia'])->name('tela_finalizar_ocorrencia');
        Route::post('/tela_finalizar_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'finalizar_ocorrencia'])->name('finalizar_ocorrencia');

        Route::get('/tela_finalizar_ocorrencia_rep', [App\Http\Controllers\SetorQualidadeController::class, 'tela_finalizar_ocorrencia_rep'])->name('tela_finalizar_ocorrencia_rep');
        Route::post('/tela_finalizar_ocorrencia_rep', [App\Http\Controllers\SetorQualidadeController::class, 'finalizar_ocorrencia_rep'])->name('finalizar_ocorrencia_rep');
        
        // Telas de Análise de Fatores (Gestor imediato)
        Route::get('/cinco_porques/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'cinco_porques'])->name('cinco_porques');
        Route::post('/cinco_porques/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'storePorques'])->name('storePorques');
        Route::get('/5w2h/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'cinco_w_dois_h'])->name('cinco_w_dois_h');
        Route::post('/5w2h/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'storeCinco_w_dois_h'])->name('storeCinco_w_dois_h');
        Route::get('/protocolo_londres/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'protocolo_londres'])->name('protocolo_londres');
        Route::post('/protocolo_londres/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'storeProtocoloLondres'])->name('storeProtocoloLondres');

        // Improcedentes (Setor da Qualidade)
        Route::get('/improcedentes/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'improcedente'])->name('improcedente');
        Route::post('/improcedentes/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'storeImprocedente'])->name('storeImprocedente');
        
        //Análise de Evento
        Route::get('/analiseEvento/validar/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'analise_eventoGest'])->name('analise_eventoGest');
        Route::post('/analiseEvento/validar/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'storeAnaliseEventoGest'])->name('storeAnaliseEventoGest');

        // Reunião de Evento Adverso (Setor da Qualidade)
        Route::get('/reuniao_evento_adverso/{id}', [App\Http\Controllers\SetorQualidadeController::class , 'reuniao_evento_adverso'])->name('reuniao_evento_adverso');
        Route::post('/reuniao_evento_adverso/{id}', [App\Http\Controllers\SetorQualidadeController::class , 'storeReuniaoEventoAdverso'])->name('storeReuniaoEventoAdverso');
        Route::get('/painel_reuniao/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'painel_reuniao'])->name('painel_reuniao');
        Route::post('/painel_reuniao/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'storePainelReuniao'])->name('storePainelReuniao');

        // Finaliza a Ocorrência (Setor da Qualidade)
        Route::get('/finaliza_acompanhamento/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'tela_finaliza_acompanhamento'])->name('tela_finaliza_acompanhamento');
        Route::post('/finaliza_acompanhamento/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'finaliza_acompanhamento'])->name('finaliza_acompanhamento');

        Route::get('/reprova_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'reprovar_acompanhamento'])->name('reprovar_acompanhamento');
        Route::post('/reprova_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'reprovar_acompanhamento'])->name('reprovar_acompanhamento');

        Route::get('/finaliza_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'finalizaOcorrenciaAtrasada'])->name('finalizaOcorrenciaAtrasada');
        Route::post('/finaliza_ocorrencia/{id}', [App\Http\Controllers\SetorQualidadeController::class, 'storeFinalizaOcorrenciaAtrasada'])->name('storeFinalizaOcorrenciaAtrasada');

        // Validar Ocorrência de Status - (Gestor imediato)
        Route::get('/validar_ocorrencia_gestor/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'validarOcorrenciaGestor'])->name('validarOcorrenciaGestor');
        Route::post('/validar_ocorrencia_gestor/{id}', [App\Http\Controllers\GestorOcorrenciaController::class, 'storeValidacaoGestor'])->name('storeValidacaoGestor');

        // Configurações de Notificações de Ocorrências
        Route::get('/configuracoes', [App\Http\Controllers\ConfigSystemController::class, 'configHome'])->name('configHome');
        Route::post('/configuracoes', [App\Http\Controllers\ConfigSystemController::class, 'storeConfig'])->name('storeConfig');

    });
    //                      Portal Documentos
    Route::get('/documentos', [App\Http\Controllers\DocumentosController::class, 'homeDocs'])->name('homeDocs');

    Route::prefix('documentos')->group( function(){
        Route::get('/publicados', [App\Http\Controllers\DocumentosController::class, 'documentosPublicados'])->name('documentosPublicados');
        // Cadastro de Novo Documento Interno
        Route::get('/novoDocumentoInterno', [App\Http\Controllers\DocumentosController::class, 'solicitacaoDocumentoInterno'])->name('solicitacaoDocumentoInterno');
        Route::post('/novoDocumentoInterno', [App\Http\Controllers\DocumentosController::class, 'solicitacaoDocumentoInterno'])->name('solicitacaoDocumentoInterno');

        // Alteração de Solicitação de Documento Interno pelo Gestor
        Route::get('/alteracaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'updateSolicitacaoDocumentoInterno'])->name('updateSolicitacaoDocumentoInterno');
        Route::post('/alteracaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'updateSolicitacaoDocumentoInterno'])->name('updateSolicitacaoDocumentoInterno');

        // Cancelamento de Solicitação de Documento Interno pela Qualidade
        Route::get('/deletarSolicitacaoDocumento/{id}', [App\Http\Controllers\DocumentosController::class, 'destroySolicitacaoDocumento'])->name('destroySolicitacaoDocumento');
        Route::post('/deletarSolicitacaoDocumento/{id}', [App\Http\Controllers\DocumentosController::class, 'destroySolicitacaoDocumento'])->name('destroySolicitacaoDocumento');

        // Função para dar inicio à Elaboração do Documento Interno pelo Gestor
        Route::get('/inicioElaboracaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'inicioElabDocInterno'])->name('inicioElabDocInterno');
        Route::post('/inicioElaboracaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'inicioElabDocInterno'])->name('inicioElabDocInterno');

        // Envio de Documentos Internos (Cadastro de Documento Elaborado pelo Gestor)
        Route::get('/cadastroDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'storeDocumentoInternoGestor'])->name('storeDocumentoInternoGestor');
        Route::post('/cadastroDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'storeDocumentoInternoGestor'])->name('storeDocumentoInternoGestor');

        // Reprovação de Documento Pelo Gestor
        Route::get('/reprovacaoDocumentoGestor/{id}', [App\Http\Controllers\DocumentosController::class, 'reprovacaoDocumentoGestor'])->name('reprovacaoDocumentoGestor');
        Route::post('/reprovacaoDocumentoGestor/{id}', [App\Http\Controllers\DocumentosController::class, 'reprovacaoDocumentoGestor'])->name('reprovacaoDocumentoGestor');

        // Aprovação de Documento pelo Gestor
        Route::get('/aprovacaoDocumentoGestor/{id}', [App\Http\Controllers\DocumentosController::class, 'aprovacaoDocumentoGestor'])->name('aprovacaoDocumentoGestor');
        Route::post('/aprovacaoDocumentoGestor/{id}', [App\Http\Controllers\DocumentosController::class, 'aprovacaoDocumentoGestor'])->name('aprovacaoDocumentoGestor');

        // Reprovação Documentos Internos (Qualidade)
        Route::get('/reprovacaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'reprovacaoDocumentoInterno'])->name('reprovacaoDocumentoInterno');
        Route::post('/reprovacaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'reprovacaoDocumentoInterno'])->name('reprovacaoDocumentoInterno');

        // Aprovação de Documentos Internos (Qualidade)
        Route::get('/aprovacaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'aprovacaoDocumentoInterno'])->name('aprovacaoDocumentoInterno');
        Route::post('/aprovacaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'aprovacaoDocumentoInterno'])->name('aprovacaoDocumentoInterno');

        // Cadastro de Documento Interno Alterado (Gestor - Em Caso de Reprovação)
        Route::get('/cadastroDocumentoInternoAlterado/{id}', [App\Http\Controllers\DocumentosController::class, 'updateDocumentoInterno'])->name('updateDocumentoInterno');
        Route::post('/cadastroDocumentoInternoAlterado/{id}', [App\Http\Controllers\DocumentosController::class, 'updateDocumentoInterno'])->name('updateDocumentoInterno');

        Route::get('/homologacaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'homologacaoDocumentoInterno'])->name('homologacaoDocumentoInterno');
        Route::post('/homologacaoDocumentoInterno/{id}', [App\Http\Controllers\DocumentosController::class, 'homologacaoDocumentoInterno'])->name('homologacaoDocumentoInterno');

        Route::get('/documentosForaValidade', [App\Http\Controllers\DocumentosController::class, 'documentosForaValidade'])->name('documentosForaValidade');
        Route::post('/documentosForaValidade/{id}', [App\Http\Controllers\DocumentosController::class, 'storeDocumentosForaValidade'])->name('storeDocumentosForaValidade');

        // Cadastro de Novo Registro
        Route::get('/novoRegistro', [App\Http\Controllers\DocumentosController::class, 'novoRegistro'])->name('novoRegistro');
        Route::post('/novoRegistro', [App\Http\Controllers\DocumentosController::class, 'storeRegistro'])->name('storeRegistro');

        // Alterar Registro
        Route::get('/alterarRegistro', [App\Http\Controllers\DocumentosController::class, 'alterarRegistro'])->name('alterarRegistro');
        Route::post('/alterarRegistro', [App\Http\Controllers\DocumentosController::class, 'alterarRegistro'])->name('alterarRegistro');

        // Deletar Registro
        Route::get('/deletarRegistro', [App\Http\Controllers\DocumentosController::class, 'destroyRegistro'])->name('destroyRegistro');
        Route::post('/deletarRegistro', [App\Http\Controllers\DocumentosController::class, 'destroyRegistro'])->name('destroyRegistro');

        // Categoria de Documentos
        Route::get('/categorias_documentos', [App\Http\Controllers\CadastrosDocumentosController::class, 'categoriasDocumentoInterno'])->name('categoriasDocumentoInterno');
        Route::post('/categorias_documentos', [App\Http\Controllers\CadastrosDocumentosController::class, 'pesqCategoriaDocInterno'])->name('pesqCategoriaDocInterno');
        Route::get('/nova_categoria_documento', [App\Http\Controllers\CadastrosDocumentosController::class, 'novaCategoriaDocumentoInterno'])->name('novaCategoriaDocumentoInterno');
        Route::post('/nova_categoria_documento', [App\Http\Controllers\CadastrosDocumentosController::class, 'storeCategoriaDocumentoInterno'])->name('storeCategoriaDocumentoInterno');
        Route::get('/alterar_categoria_documento/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'alterarCategoriaDocumentoInterno'])->name('alterarCategoriaDocumentoInterno');
        Route::post('/alterar_categoria_documento/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'updateCategoriaDocumentoInterno'])->name('updateCategoriaDocumentoInterno');
        Route::get('/deletar_categoria_documento/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'deleteCategoriaDocumentoInterno'])->name('deleteCategoriaDocumentoInterno');
        Route::post('/deletar_categoria_documento/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'destroyCategoriaDocumentoInterno'])->name('destroyCategoriaDocumentoInterno');

        // Tipos de Documentos (Norma Zero)
        Route::get('/tipos_documentos', [App\Http\Controllers\CadastrosDocumentosController::class, 'tiposDocumentos'])->name('tiposDocumentos');
        Route::get('/tipos_documentos/novo', [App\Http\Controllers\CadastrosDocumentosController::class, 'novoTipoDocumento'])->name('novoTipoDocumento');
        Route::post('/tipos_documentos/novo', [App\Http\Controllers\CadastrosDocumentosController::class, 'storeTipoDocumento'])->name('storeTipoDocumento');
        Route::get('/tipos_documentos/alterar/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'alterarTipoDocumento'])->name('alterarTipoDocumento');
        Route::post('/tipos_documentos/alterar/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'updateTipoDocumento'])->name('updateTipoDocumento');
        Route::get('/tipos_documentos/delete/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'deleteTipoDocumento'])->name('deleteTipoDocumento');
        Route::post('/tipos_documentos/delete/{id}', [App\Http\Controllers\CadastrosDocumentosController::class, 'destroyTipoDocumento'])->name('destroyTipoDocumento');

        // Consultas
        Route::get('/consulta/documentos_internos', [App\Http\Controllers\DocumentosController::class, 'consultaDocInternos'])->name('consultaDocInternos');
        Route::post('/consulta/documentos_internos', [App\Http\Controllers\DocumentosController::class, 'storeConsultaDocInternos'])->name('storeConsultaDocInternos');

        Route::get('/consulta/documentos_externos', [App\Http\Controllers\DocumentosController::class, 'consultaDocExterno'])->name('consultaDocExterno');
        Route::post('/consulta/documentos_externos', [App\Http\Controllers\DocumentosController::class, 'storeConsultaDocExterno'])->name('storeConsultaDocExterno');

        Route::get('/consulta/registro', [App\Http\Controllers\DocumentosController::class, 'consultaRegistro'])->name('consultaRegistro');
        Route::post('/consulta/registro', [App\Http\Controllers\DocumentosController::class, 'storeConsultaRegistro'])->name('storeConsultaRegistro');

        // Tela de Visualização Segura de Documento Interno
        Route::get('/visualizar_documento/{id}', [App\Http\Controllers\DocumentosController::class, 'visualizarDocumento'])->name('visualizarDocumento');

        // Solicitação de Impressão de Documento Interno por parte do Usuário
        Route::get('/solicitarImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'solicitarImpressao'])->name('solicitarImpressao');
        Route::post('/solicitarImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'solicitarImpressao'])->name('solicitarImpressao');

        // Cancelar solicitação de Impressão de Documento Interno por parte do Usuário
        Route::get('/cancelarSolicitacaoDocumento/{id}', [App\Http\Controllers\DocumentosController::class, 'cancelarSolicitacaoImpressao'])->name('cancelarSolicitacaoImpressao');
        Route::post('/cancelarSolicitacaoDocumento/{id}', [App\Http\Controllers\DocumentosController::class, 'cancelarSolicitacaoImpressao'])->name('cancelarSolicitacaoImpressao');

        // Tela de Solicitação de Impressão Documento Interno
        Route::get('/solicitacoesImpressao', [App\Http\Controllers\DocumentosController::class, 'solicitacoesImpressao'])->name('solicitacoesImpressao');

        // Aprovar Solicitação de Impressão de Documento
        Route::get('/aprovarSolicitacaoImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'aprovarSolicitacaoImpressao'])->name('aprovarSolicitacaoImpressao');
        Route::post('/aprovarSolicitacaoImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'aprovarSolicitacaoImpressao'])->name('aprovarSolicitacaoImpressao');

        // Reprovar Solicitação de Impressão de Documento
        Route::get('/reprovarSolicitacaoImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'reprovarSolicitacaoImpressao'])->name('reprovarSolicitacaoImpressao');
        Route::post('/reprovarSolicitacaoImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'reprovarSolicitacaoImpressao'])->name('reprovarSolicitacaoImpressao');

        // Imprimir Cópia controlada
        Route::get('/imprimirCopiaControlada/{id}', [App\Http\Controllers\DocumentosController::class, 'imprimirCopiaControlada'])->name('imprimirCopiaControlada');
        Route::post('/imprimirCopiaControlada/{id}', [App\Http\Controllers\DocumentosController::class, 'imprimirCopiaControlada'])->name('imprimirCopiaControlada');

        // Confirmar Impressão e Enviar código de Entrega ao Solicitante
        Route::get('/confirmarImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'confirmarImpressao'])->name('confirmarImpressao');
        Route::post('/confirmarImpressao/{id}', [App\Http\Controllers\DocumentosController::class, 'confirmarImpressao'])->name('confirmarImpressao');

        // Confirmar Entrega
        Route::get('/confirmarEntrega/{id}', [App\Http\Controllers\DocumentosController::class, 'confirmarEntrega'])->name('confirmarEntrega');
        Route::post('/confirmarEntrega/{id}', [App\Http\Controllers\DocumentosController::class, 'confirmarEntrega'])->name('confirmarEntrega');

        Route::get('/testeEmail', [App\Http\Controllers\TesteController::class, 'testeEmail'])->name('testeEmail');
        Route::post('/testeEmail', [App\Http\Controllers\TesteController::class, 'testeEmail'])->name('testeEmail');

        // Listagens de Ocorrências Registradas - Validacao (Tela do Gestor)
        //Route::get('/listagem_ocorrencias', [GestorOcorrenciaController::class, 'listagemOcorrencias'])->name('listagemOcorrencias');
        //Route::get('/listagem_ocorrencias/novas', [GestorOcorrenciaController::class, 'novasOcorrencias'])->name('novasOcorrenciasGestor');
        //Route::get('/listagem_ocorrencias/pesquisar', [GestorOcorrenciaController::class, 'listagemOcorrenciasPesquisar'])->name('listagemOcorrenciasPesquisar');
        ///Route::post('/listagem_ocorrencias/pesquisar', [GestorOcorrenciaController::class, 'listagemOcorrenciasPesquisar'])->name('listagemOcorrenciasPesquisar');
    });
});

