<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documentos;
use App\Models\Gestor;
use App\Models\CategoriaDocumentoInterno;
use App\Models\User;
use App\Models\Processo;
use App\Models\CategoriaRegistro;
use App\Models\DocumentosInternos;
use App\Models\SolicitacaoDocumentoInterno;
use App\Models\TipoDocumento;
use App\Models\DocumentoInternoFluxo;
use App\Models\ReprovacaoDocumentoInterno;
use App\Models\AprovacaoDocumentoInterno;
use App\Models\DocumentoInterno;
use App\Models\ImpressaoSolicitadaDocumentoInterno;
use App\Models\ReprovacaoSolicitacaoImpressaoDocumentoInterno;
use App\Models\AprovacaoDocumentoGestor;
use App\Models\ReprovacaoDocumentoGestor;
use App\Models\Unidades;
use Mail;
use Validator;
use Auth;
use setasign\Fpdi\Fpdi;

class DocumentosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tela inicial com Documentos
    public function homeDocs(){
        $categorias = CategoriaDocumentoInterno::all();
        $processos = Processo::all();
        $documentosFluxo = DocumentoInternoFluxo::all();
        $reprovacoes = ReprovacaoDocumentoInterno::all();
        $reprovacoesGestor = ReprovacaoDocumentoGestor::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $hoje = date('Y-m-d');
        $solD = SolicitacaoDocumentoInterno::select('categoria_documento_id')->get();
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $solicitacaoImpressao = ImpressaoSolicitadaDocumentoInterno::where('entregue', 0)->where('unidade_id', $unidade[0]->id)->get();
        $solicitacaoImpressao = sizeof($solicitacaoImpressao);
        if(Auth::user()->funcao_id == 2){
            $elaborador = Gestor::where('email', Auth::user()->email)->get();
            $solicitacoesDocumentosInternos = SolicitacaoDocumentoInterno::where('elaborador_id', $elaborador[0]->id)
                ->where('solicitacao_documento_interno.status', '!=', 1)
                ->get();
            $documentosAprovacaoGestor = SolicitacaoDocumentoInterno::join('documento_interno_fluxo as doc_fluxo', 'doc_fluxo.solicitacao_documento_interno_id', '=', 'solicitacao_documento_interno.id')
                    ->select('solicitacao_documento_interno.*', 'doc_fluxo.documento_interno_pdf')
                    ->where('solicitacao_documento_interno.gestor_imediato', $elaborador[0]->id)
                    ->where('solicitacao_documento_interno.status', 5)
                    ->get();
            return view('homeDocs', compact('categorias', 'processos', 'solicitacoesDocumentosInternos', 'solicitacaoImpressao', 'gestores', 'documentosFluxo', 'reprovacoes', 'solD', 'documentosAprovacaoGestor', 'documentosAprovacaoGestor', 'reprovacoesGestor', 'unidade'));
        } else {
            $solicitacoesDocumentosInternos = SolicitacaoDocumentoInterno::where('status', '!=', 1)->where('unidade_id', $unidade[0]->id)->get();
            $documentosHomologacao = SolicitacaoDocumentoInterno::where('status', 1)->where('publicado', '!=', 1)->where('unidade_id', $unidade[0]->id)->get();
            return view('homeDocs', compact('categorias', 'processos', 'solicitacoesDocumentosInternos', 'gestores', 'documentosFluxo', 'reprovacoes', 'documentosHomologacao', 'solD', 'solicitacaoImpressao', 'reprovacoesGestor', 'unidade'));
        }
    }

    public function documentosPublicados(){
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $categorias = CategoriaDocumentoInterno::all();
        $processos = Processo::all();
        $documentosFluxo = DocumentoInternoFluxo::all();
        $reprovacoes = ReprovacaoDocumentoInterno::all();
        $reprovacoesGestor = ReprovacaoDocumentoGestor::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $solD = SolicitacaoDocumentoInterno::select('categoria_documento_id')->get();
        $hoje = date('Y-m-d');
        $solicitacaoImpressao = ImpressaoSolicitadaDocumentoInterno::where('entregue', 0)->where('unidade_id', $unidade[0]->id)->get();
        $solicitacaoImpressao = sizeof($solicitacaoImpressao);
        $documentoInterno = DocumentoInterno::join('solicitacao_documento_interno as sol_doc', 'sol_doc.id', '=', 'documento_interno.solicitacao_documento_id')
                            ->select('documento_interno.*', 'sol_doc.codigo as codigo', 'sol_doc.titulo_documento as titulo', 'sol_doc.processo_id as processo', 'sol_doc.gestor_imediato')
                            ->where('documento_interno.data_publicacao', '<=', $hoje)->where('documento_interno.validade', '>=', $hoje)->where('sol_doc.unidade_id', $unidade[0]->id)->get();
        return view('documentosPublicados', compact('unidade', 'categorias', 'processos', 'documentosFluxo', 'reprovacoes', 'reprovacoesGestor', 'gestores', 'solD', 'solicitacaoImpressao', 'documentoInterno'));
    }

    // Tela com Documentos Fora de Validade
    public function documentosForaValidade(){
        $solD = SolicitacaoDocumentoInterno::select('categoria_documento_id')->get();
        $processos = Processo::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $categorias = CategoriaDocumentoInterno::all();
        $unidade = Unidades::where('unidade_id', Auth::user()->unidade_id)->get();
        if(Auth::user()->funcao_id == 2){
            $validator = 'Você não tem Permissão para Acessar esta Área.';
            return redirect()->back()
                ->withErrors($validator);
        }
        $hoje = date('Y-m-d');
        $documentos = DocumentoInterno::join('solicitacao_documento_interno as sol_doc', 'sol_doc.id', '=', 'documento_interno.solicitacao_documento_id')
                        ->select('documento_interno.*', 'sol_doc.codigo as codigo', 'sol_doc.titulo_documento as titulo', 'sol_doc.processo_id as process')
                        ->where('documento_interno.validade', '<=', $hoje)->where('documento_interno.status', 2)->where('sold_doc.unidade_id', $unidade[0]->id)->get();
        return view('documentosForaValidade', compact('documentos', 'gestores', 'processos', 'documentos', 'categorias', 'solD', 'unidade'));
    }

    // Qualidade Solicita Documento Interno
    public function solicitacaoDocumentoInterno(Request $request){
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'categoria_documento_id' => 'required|integer',
            'titulo_documento' => 'required|string',
            'codigo' => 'required|string',
            'elaborador_id' => 'required|integer',
            'gestor_imediato' => 'required|integer',
            'processo_id' => 'required|integer',
            'prazo' => 'required|integer'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $gestor = Gestor::where('id', $input['elaborador_id'])->get();
            $processo = Processo::where('id', $input['processo_id'])->get();
            $categoriaDocumento = CategoriaDocumentoInterno::where('id', $input['categoria_documento_id'])->get();
            $tipoDocumento = TipoDocumento::where('id', $categoriaDocumento[0]->tipo_documento_id)->get();
            $email = $gestor[0]->email;
            $input['unidade_id'] = Auth::user()->unidade_id;
            $solicitacaoDocumento = SolicitacaoDocumentoInterno::create($input);
            $solicitacaoId = $solicitacaoDocumento->id;
            $tituloDoc = $input['titulo_documento'];
            $prazo = $input['prazo'];
            $email = 'lucas.figueiredo@hcpgestao.org.br';
            Mail::send('email.solicitacaoDocumentoInterno', ['processo' => $processo, 'tipoDocumento' => $tipoDocumento, 'gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'prazo' => $prazo], function($m) use ($email, $processo, $tipoDocumento, $gestor, $tituloDoc, $prazo) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Solicitação - Elaboração de Documento');
                $m->to($email);
                
                $path = public_path('storage/documentos/norma_zero/'.$tipoDocumento[0]->norma_zero);
                $m->attach($path);
            });
            $validator = 'Documento Solicitado com Sucesso.';
            return redirect()->route('homeDocs')
                ->withErrors($validator);
        }
    }

    // Qualidade Altera Solicitação de Documento
    public function updateSolicitacaoDocumentoInterno(Request $request, $id){
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'categoria_documento_id' => 'required|integer',
            'titulo_documento' => 'required|string',
            'codigo' => 'required|string',
            'elaborador_id' => 'required|integer',
            'gestor_imediato' => 'required|integer',
            'processo_id' => 'required|integer',
            'prazo' => 'required|integer'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $gestor = Gestor::where('id', $input['elaborador_id'])->get();
            $processo = Processo::where('id', $input['processo_id'])->get();
            $categoriaDocumento = CategoriaDocumentoInterno::where('id', $input['categoria_documento_id'])->get();
            $tipoDocumento = TipoDocumento::where('id', $categoriaDocumento[0]->tipo_documento_id)->get();
            $email = $gestor[0]->email;
            $solicitacaoDocumento = SolicitacaoDocumentoInterno::find($id)->update($input);
            $tituloDoc = $input['titulo_documento'];
            $prazo = $input['prazo'];
            $email = 'lucas.figueiredo@hcpgestao.org.br';
            Mail::send('email.alteracaoSolicitacaoDocumentoInterno', ['processo' => $processo, 'tipoDocumento' => $tipoDocumento, 'gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'prazo' => $prazo], function($m) use ($email, $processo, $tipoDocumento, $gestor, $tituloDoc, $prazo) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Alteração na Solicitação - Elaboração de Documento');
                $m->to($email);
                $path = public_path('storage/documentos/norma_zero/'.$tipoDocumento[0]->norma_zero);
                $m->attach($path);
            });
            $validator = 'Documento Solicitado Alterado com Sucesso.';
            return redirect()->route('homeDocs')
                ->withErrors($validator);
        }
    }

    // Qualidade Cancela Solicitação de Documento Interno
    public function destroySolicitacaoDocumento($id){
        $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->get();
        $gestor = Gestor::where('id', $solicitacaoDocumento[0]->elaborador_id)->get();
        $processo = Processo::where('id', $solicitacaoDocumento[0]->processo_id)->get();
        $categoriaDocumento = CategoriaDocumentoInterno::where('id', $solicitacaoDocumento[0]->categoria_documento_id)->get();
        $tipoDocumento = TipoDocumento::where('id', $categoriaDocumento[0]->tipo_documento_id)->get();
        $email = $gestor[0]->email;
        $tituloDoc = $solicitacaoDocumento[0]->titulo_documento;
        $prazo = $solicitacaoDocumento[0]->prazo;

        $email = 'lucas.figueiredo@hcpgestao.org.br';
        $solicitacaoDocumento = SolicitacaoDocumentoInterno::find($id)->delete();
        Mail::send('email.deleteSolicitacaoDocumentoInterno', ['processo' => $processo, 'tipoDocumento' => $tipoDocumento, 'gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'prazo' => $prazo], function($m) use ($email, $processo, $tipoDocumento, $gestor, $tituloDoc, $prazo) {
            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
            $m->subject('Solicitação Deletada - Elaboração de Documento');
            $m->to($email);
        });
        $validator = 'Solicitação de Documento Deletada com Sucesso';
        return redirect()->route('homeDocs')
            ->withErrors($validator);
    }

    // Elaborador Inicia Elaboração de Documento Interno
    public function inicioElabDocInterno(Request $request, $id){
        $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->get();
        $gestor = Gestor::where('id', $solicitacaoDocumento[0]->elaborador_id)->get();
        $email = $gestor[0]->email;
        $tituloDoc = $solicitacaoDocumento[0]->titulo_documento;
        Mail::send('email.inicioElabDocInterno', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $tituloDoc) {
            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
            $m->subject('Elaboração de Documento Iniciada');
            $m->to($email);
        });
        
        $usersQualidade = User::where('funcao_id', 3)->get();
        foreach($usersQualidade as $user){
            $gestor = Gestor::where('email', $user->email)->get();
            if(sizeof($gestor) <= 0){
                continue;
            } else {
                $email = $user->email;
                Mail::send('email.inicioElabDocInterno', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $tituloDoc) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Elaboração de Documento Iniciada');
                    $m->to($email);
                });
            }
        }
        $inicioElab = SolicitacaoDocumentoInterno::where('id', $id)->update(array('status' => 3));
        $validator = 'Elaboração de Documento Iniciada com Sucesso';
        return redirect()->route('homeDocs')
            ->withErrors($validator);
    }

    // Elaborador Envia Documento Interno
    public function storeDocumentoInternoGestor($id, Request $request){
        $input = $request->except(['documento_interno']);
        $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->get();
        $validator = Validator::make($request->all(), [
            'documento_interno' => 'required|file'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if ($request->hasFile('documento_interno') && $request->file('documento_interno')->isValid()) {
                $file = $request->file('documento_interno');
                $filename = $file->getClientOriginalName();
                $nomeArquivo = pathinfo($filename, PATHINFO_FILENAME);
                $request->file('documento_interno')->move('../public/storage/documentos_internos/fluxo/', $filename);

                $filePath = public_path('storage/documentos_internos/fluxo/'.$filename);
                $outputPath = public_path('storage/documentos_internos/fluxo/pdf');

                // $libreOfficePath = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';

                // $command = "{$libreOfficePath} --headless --convert-to pdf --outdir \"{$outputPath}\" \"{$filePath}\"";
                // exec($command);
                $libreOfficePath = '/bin/libreoffice'; // or `soffice` if that’s the installed binary
                
                $command = "{$libreOfficePath} --headless --convert-to pdf --outdir \"{$outputPath}\" \"{$filePath}\"";
                exec($command, $output, $resultCode);
                
                if ($resultCode !== 0) {
                    return redirect()->back()
                        ->withErrors("Error converting file.");
                } else {
                    $validator = "Conversion successful!";
                    return redirect()->back()
                        ->with('success', $validator);
                }


                $input['solicitacao_documento_interno_id'] = $id;
                $input['documento_interno'] = $filename;
                $input['documento_interno_pdf'] = $nomeArquivo.'.pdf';
                $gestor = Gestor::where('id', $solicitacaoDocumento[0]->elaborador_id)->get();
                $tituloDoc = $solicitacaoDocumento[0]->titulo_documento;
                $documentoInterno = DocumentoInternoFluxo::create($input);
                if(AprovacaoDocumentoGestor::where('solicitacao_documento_id', $id)->exists()){
                    // Redireciona Direto para o Setor da Qualidade
                    $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->update(array('status' => 4));
                } else {
                    // Redireciona Direto para o Gestor Imediato Realizar a Aprovação
                    $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->update(array('status' => 5));
                }
                $email = $gestor[0]->email;
                Mail::send('email.cadastroDocumento', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $tituloDoc) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Documento Cadastrado');
                    $m->to($email);
                });
                $emailGest = User::where('funcao_id', 3)->get();
                foreach($emailGest as $gest){
                    $email = $gest->email;
                    $gestor = Gestor::where('id', $gest->id)->get();
                    Mail::send('email.cadastroDocumento', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $tituloDoc) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Documento Cadastrado');
                        $m->to($email);
                    });
                }
                $validator = 'Documento Interno Enviado com Sucesso.';
                return redirect()->route('homeDocs')
                    ->withErrors($validator);
            } else {
                $validator = 'Documento Interno Inválido.';
                return redirect()->back()
                    ->withErrors($validator);
            }
        }
    }

    // Reprovação de Documento Interno Gestor
    public function reprovacaoDocumentoGestor(Request $request, $id){
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'justificativa' => 'required|string'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $solicitacao = SolicitacaoDocumentoInterno::where('id', $id)->get();
            $input['solicitacao_documento_id'] = $id;
            $input['gestor_imediato'] = $solicitacao[0]->gestor_imediato;
            $justificativaReprovacao = $input['justificativa'];
            $reprovacao = ReprovacaoDocumentoGestor::create($input);
            $gestor = Gestor::where('id', $solicitacao[0]->elaborador_id)->get();
            $tituloDoc = $solicitacao[0]->titulo_documento;
            $email = $gestor[0]->email;
            $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->get();
            Mail::send('email.reprovacaoDocumentoGestor', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'justificativaReprovacao' => $justificativaReprovacao, 'solicitacaoDocumento' => $solicitacaoDocumento], function($m) use ($email, $gestor, $tituloDoc, $justificativaReprovacao, $solicitacaoDocumento) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Documento Reprovado');
                $m->to($email);
            });
            $solicitacaoDoc = SolicitacaoDocumentoInterno::find($id)->update(array('status' => 2));
            $validator = 'Documento Reprovado com Sucesso.';
            return redirect()->route('homeDocs')
                ->withErrors($validator);
        }
    }

    // Aprovação de Documento Interno Gestor
    public function aprovacaoDocumentoGestor(Request $request, $id){
        $solicitacao = SolicitacaoDocumentoInterno::where('id', $id)->get();
        $input['gestor_imediato'] = $solicitacao[0]->gestor_imediato;
        $input['solicitacao_documento_id'] = $id;
        $aprovacao = AprovacaoDocumentoGestor::create($input);
        $gestor = Gestor::where('id', $solicitacao[0]->elaborador_id)->get();
        $email = $gestor[0]->email;
        $tituloDoc = $solicitacao[0]->titulo_documento;
        $aprovacaoDoc = SolicitacaoDocumentoInterno::find($id)->update(array('status' => 4, 'aprovacao_gestor' => 1));
        Mail::send('email.aprovacaoDocumentoGestor', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $tituloDoc) {
            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
            $m->subject('Documento Aprovado');
            $m->to($email);
        });
        $validator = 'Documento Aprovado com Sucesso.';
        return redirect()->route('homeDocs')
            ->withErrors($validator);
    }

    // Reprovação de Documento Interno pela Qualidade
    public function reprovacaoDocumentoInterno($id, Request $request){
        $input = $request->all();
        $input['solicitacao_documento_interno_id'] = $id;
        $validator = Validator::make($request->all(), [
            'justificativa' => 'required|string'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $reprovacaoDocumento = ReprovacaoDocumentoInterno::create($input);
            $documentoInternoFluxo = DocumentoInternoFluxo::where('solicitacao_documento_interno_id', $id)->get();
            $solicitacao = SolicitacaoDocumentoInterno::where('id', $id)->update(array('status' => 2));
            $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->get();
            $gestor = Gestor::where('id', $solicitacaoDocumento[0]->elaborador_id)->get();
            $email = $gestor[0]->email;
            $justificativaReprovacao = $input['justificativa'];
            Mail::send('email.reprovacaoDocumentoInterno', ['solicitacaoDocumento' => $solicitacaoDocumento, 'documentoInternoFluxo' => $documentoInternoFluxo, 'justificativaReprovacao' => $justificativaReprovacao, 'gestor' => $gestor], function($m) use ($email, $solicitacaoDocumento, $documentoInternoFluxo, $justificativaReprovacao, $gestor) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Reprovação - Elaboração de Documento');
                $m->to($email);
                
                $path = public_path('storage/documentos_internos/fluxo/'.$documentoInternoFluxo[0]->documento_interno);
                $m->attach($path);
            });
            $validator = 'Documento Reprovado com Sucesso';
            return redirect()->route('homeDocs')
                ->withErrors($validator);
        }
    }

    // Aprovação de Documento Interno pela Qualidade
    public function aprovacaoDocumentoInterno(Request $request, $id){
        $input = $request->all();
        $input['solicitacao_documento_id'] = $id;
        $solicitacao = SolicitacaoDocumentoInterno::where('id', $id)->get();
        $input['elaborador_id'] = $solicitacao[0]->elaborador_id;
        $userEmail = Auth::user()->email;
        $gestorAprovador = Gestor::where('email', $userEmail)->get();
        if(sizeof($gestorAprovador) <= 0){
            $validator = 'Você não se Encontra Cadastrado como Gestor, por isso não é possível Aprovar este Documento.';
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $input['aprovador_id'] = $gestorAprovador[0]->id;
            $tituloDoc = $solicitacao[0]->titulo_documento;
            $gestor = Gestor::where('id', $solicitacao[0]->elaborador_id)->get();
            $email = $gestor[0]->email;
            $solicitacaoDocumentoInterno = SolicitacaoDocumentoInterno::where('id', $id)->update(array('status' => 1, 'aprovacao_qualidade' => 1));
            if(AprovacaoDocumentoInterno::where('solicitacao_documento_id', $id)->doesntExist()){
                $aprovacaoDocumento = AprovacaoDocumentoInterno::create($input);
            }
            $user = Auth::user()->email;
            $elaborador = $gestor[0]->nome;
            $aprovador = Gestor::where('email', $user)->get();
            Mail::send('email.aprovacaoDocumentoInterno', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'elaborador' => $elaborador, 'aprovador' => $aprovador], function($m) use ($email, $gestor, $tituloDoc, $elaborador, $aprovador) {
                $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                $m->subject('Documento Aprovado');
                $m->to($email);
            });
            $emailGest = User::where('funcao_id', 3)->get();
            foreach($emailGest as $gest){
                $email = $gest->email;
                $gestor = Gestor::where('id', $gest->id)->get();
                Mail::send('email.aprovacaoDocumentoInterno', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'elaborador' => $elaborador, 'aprovador' => $aprovador], function($m) use ($email, $gestor, $tituloDoc, $elaborador, $aprovador) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Documento Aprovado');
                    $m->to($email);
                });
            }
            $validator = 'Documento Aprovado com Sucesso';
            return redirect()->route('homeDocs')
                ->withErrors($validator);
        }
    }

    // Elaborador Envia Documento com os devidos Ajustes Solicitados
    public function updateDocumentoInterno(Request $request, $id){
        $input = $request->except(['documento_interno']);
        $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->get();
        $validator = Validator::make($request->all(), [
            'documento_interno' => 'required|file'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if ($request->hasFile('documento_interno') && $request->file('documento_interno')->isValid()) {
                $documentoInternoFluxo = DocumentoInternoFluxo::where('solicitacao_documento_interno_id', $id)->get();
                unlink('../public/storage/documentos_internos/fluxo/'.$documentoInternoFluxo[0]->documento_interno);
                unlink('../public/storage/documentos_internos/fluxo/pdf/'.$documentoInternoFluxo[0]->documento_interno_pdf);
                $documentoInternoFluxo = DocumentoInternoFluxo::where('solicitacao_documento_interno_id', $id)->delete();


                $file = $request->file('documento_interno');
                $filename = $file->getClientOriginalName();
                $nomeArquivo = pathinfo($filename, PATHINFO_FILENAME);
                $request->file('documento_interno')->move('../public/storage/documentos_internos/fluxo/', $filename);

                $filePath = public_path('storage/documentos_internos/fluxo/'.$filename);
                $outputPath = public_path('storage/documentos_internos/fluxo/pdf');

                $libreOfficePath = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';

                $command = "{$libreOfficePath} --headless --convert-to pdf --outdir \"{$outputPath}\" \"{$filePath}\"";
                exec($command);

                $input['solicitacao_documento_interno_id'] = $id;
                $input['documento_interno'] = $filename;
                $input['documento_interno_pdf'] = $nomeArquivo.'.pdf';
                $documentoInterno = DocumentoInternoFluxo::create($input);
                if(AprovacaoDocumentoGestor::where('solicitacao_documento_id', $id)->exists()){
                    $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->update(array('status' => 4));
                } else {
                    $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->update(array('status' => 5));
                }

                $solicitacaoDocumento = SolicitacaoDocumentoInterno::where('id', $id)->get();
                $gestor = Gestor::where('id', $solicitacaoDocumento[0]->elaborador_id)->get();
                $tituloDoc = $solicitacaoDocumento[0]->titulo_documento;
                $email = $gestor[0]->email;
                Mail::send('email.cadastroDocumento', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $tituloDoc) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Documento Cadastrado');
                    $m->to($email);
                });
                $emailGest = User::where('funcao_id', 3)->get();
                $documentoInternoFluxo = DocumentoInternoFluxo::where('solicitacao_documento_interno_id', $id)->get();
                $filename = $documentoInternoFluxo[0]->documento_interno;
                foreach($emailGest as $gest){
                    $email = $gest->email;
                    $gestor = Gestor::where('email', $gest->email)->get();
                    if(sizeof($gestor) <= 0){
                        break;
                    }
                    Mail::send('email.cadastroDocumento', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'filename' => $filename], function($m) use ($email, $gestor, $tituloDoc, $filename) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Documento Cadastrado');

                        $path = public_path('storage/documentos_internos/fluxo/'.$filename);
                        $m->attach($path);

                        $m->to($email);
                    });
                }
                $validator = 'Documento Interno Enviado com Sucesso.';
                return redirect()->route('homeDocs')
                    ->withErrors($validator);
            } else {
                $validator = 'Documento Interno Inválido.';
                return redirect()->back()
                    ->withErrors($validator);
            }
        }
    }

    //  Código | Título | Processo | Elaborador | Aprovador | 
    // Data de Emissão | Versão | Revisão | Validade | Status
    public function homologacaoDocumentoInterno(Request $request, $id){
        $input = $request->except(['documento_interno']);
        $validator = Validator::make($request->all(), [
            'documento_interno' => 'required|file',
            'versao' => 'required|string',
            'data_publicacao' => 'required|date',
            'validade' => 'required|date',
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if ($request->hasFile('documento_interno') && $request->file('documento_interno')->isValid()) {
                $file = $request->file('documento_interno');
                $filename = $file->getClientOriginalName();
                $nomeArquivo = pathinfo($filename, PATHINFO_FILENAME);
                $request->file('documento_interno')->move('../public/storage/documentos_internos/', $filename);

                $filePath = public_path('storage/documentos_internos/'.$filename);
                $outputPath = public_path('storage/documentos_internos/pdf');

                $libreOfficePath = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';

                $command = "{$libreOfficePath} --headless --convert-to pdf --outdir \"{$outputPath}\" \"{$filePath}\"";
                exec($command);
                $solicitacao = SolicitacaoDocumentoInterno::where('id', $id)->get();
                $aprovacao = AprovacaoDocumentoInterno::where('solicitacao_documento_id', $id)->get();
                $input['solicitacao_documento_id'] = $id;
                $input['documento_interno'] = $filename;
                $input['documento_interno_pdf'] = $nomeArquivo.'.pdf';
                $input['titulo_documento'] = $solicitacao[0]->titulo_documento;
                $input['elaborador_id'] = $solicitacao[0]->elaborador_id;
                $input['aprovador_id'] = $aprovacao[0]->aprovador_id;
                $input['data_emissao'] = $solicitacao[0]->created_at;
                $input['revisao'] = 'Qualidade';
                $input['status'] = 1;
                $documentoInterno = DocumentoInterno::create($input);
                $solic = SolicitacaoDocumentoInterno::where('id', $id)->update(array('publicado' => 1));
                if(DocumentoInternoFluxo::where('solicitacao_documento_interno_id', $id)->exists()){
                    $docFluxo = DocumentoInternoFluxo::where('solicitacao_documento_interno_id', $id)->get();

                    $caminhoArquivo = '../public/storage/documentos_internos/fluxo/' . $docFluxo[0]->documento_interno;
                    if (file_exists($caminhoArquivo)) {
                        unlink($caminhoArquivo);
                    }

                    $caminhoArquivo2 = '../public/storage/documentos_internos/fluxo/pdf/' . $docFluxo[0]->documento_interno_pdf;
                    if (file_exists($caminhoArquivo2)) {
                        unlink($caminhoArquivo2);
                    }

                    $doc = DocumentoInternoFluxo::where('solicitacao_documento_interno_id', $id)->delete();
                }
                $idDocumento = $documentoInterno->id;
                $tituloDoc = $input['titulo_documento'];
                $dataPublicacao = $input['data_publicacao'];
                $dataValidade = $input['validade'];
                $gestor = Gestor::where('id', $solicitacao[0]->elaborador_id)->get();
                $elaborador = $gestor[0]->nome;
                $aprovador = Gestor::where('id', $input['aprovador_id'])->get();
                $aprovador = $aprovador[0]->nome;
                $email = $gestor[0]->email;
                Mail::send('email.homologacaoDocumento', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'dataPublicacao' => $dataPublicacao, 'dataValidade' => $dataValidade, 'elaborador' => $elaborador, 'aprovador' => $aprovador, 'idDocumento' => $idDocumento], function($m) use ($email, $gestor, $tituloDoc, $dataPublicacao, $dataValidade, $elaborador, $aprovador, $idDocumento) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Documento Homologado');
                    $m->to($email);
                });
                $qualidade = User::where('funcao_id', 3)->get();
                foreach($qualidade as $quali){
                    $gestor = Gestor::where('email', $quali->email)->get();
                    if(sizeof($gestor) <= 0){
                        continue;
                    }
                    $email = $gestor[0]->email;
                    Mail::send('email.homologacaoDocumento', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'dataPublicacao' => $dataPublicacao, 'dataValidade' => $dataValidade, 'elaborador' => $elaborador, 'aprovador' => $aprovador, 'idDocumento' => $idDocumento], function($m) use ($email, $gestor, $tituloDoc, $dataPublicacao, $dataValidade, $elaborador, $aprovador, $idDocumento) {
                        $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                        $m->subject('Documento Homologado');
                        $m->to($email);
                    });
                }
                $validator = 'Documento Homologado com Sucesso';
                return redirect()->route('homeDocs')
                    ->withErrors($validator);
            } else {
                $validator = 'Tipo de Documento Inválido';
                return redirect()->back()
                    ->withErrors($validator);
            }
        }
    }

    // Tela para Visualização Controlada do Documento
    public function visualizarDocumento($id){
        $documento = DocumentoInterno::join('solicitacao_documento_interno as sol_doc', 'sol_doc.id', '=', 'documento_interno.solicitacao_documento_id')
                            ->select('documento_interno.*', 'sol_doc.codigo as codigo', 'sol_doc.titulo_documento as titulo', 'sol_doc.processo_id as processo')
                            ->where('documento_interno.id', $id)->get();
        $hoje = date('Y-m-d');
        $elaborador = Gestor::where('id', $documento[0]->elaborador_id)->get();
        $solicitacao = ImpressaoSolicitadaDocumentoInterno::where('documento_interno_id', $id)->where('user_id', Auth::user()->id)->get();
        $sizeSol = sizeof($solicitacao);
        if($documento[0]->validade < $hoje){
            $validator = 'Documento Fora de Validade';
            return redirect()->back()
                ->withErrors($validator);
        }
        if($documento[0]->data_publicacao > $hoje){
            if(Auth::user()->funcao_id == 3 || Auth::user()->email == $elaborador[0]->email || Auth::user()->funcao_id == 1){
                return view('visualizarDocumento', compact('documento'));
            } else {
                $validator = 'Apenas o Setor da Qualidade e o Elaborador do Documento tem a permissão de Visualizar o Documento Antes da Data de Publicação.';
                return redirect()->route('homeDocs')
                    ->withErrors($validator);
            }
        } else {
            return view('visualizarDocumento', compact('documento', 'solicitacao', 'sizeSol'));
        }
    }

    // Solicitação de Impressão pelo Usuário
    public function solicitarImpressao($id){
        if(ImpressaoSolicitadaDocumentoInterno::where('user_id', Auth::user()->id)->where('documento_interno_id', $id)->exists()){
            $validator = 'A impressão do Documento já foi Solicitada, Aguarde o Retorno do Setor da Qualidade';
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $input['user_id'] = Auth::user()->id;
            $input['documento_interno_id'] = $id;
            $input['unidade_id'] = Auth::user()->unidade_id;
            $solicitacaoImpressao = ImpressaoSolicitadaDocumentoInterno::create($input);
            $validator = 'Solicitação de Impressão Enviada com Sucesso, aguarde um retorno no seu e-mail.';
            return redirect()->back()
                ->withErrors($validator);
        }
    }

    // Cancelar Solicitação de Impressão
    public function cancelarSolicitacaoImpressao($id){
        $solicitacao = ImpressaoSolicitadaDocumentoInterno::find($id)->delete();
        $validator = 'Solicitação de Impressão Cancelada.';
        return redirect()->back()
            ->withErrors($validator);
    }

    // Tela com Todas as Solicitações de Impressão
    public function solicitacoesImpressao(){
        $unidade = Unidades::where('id', Auth::user()->unidade_id)->get();
        $solicitacoesImpressao = ImpressaoSolicitadaDocumentoInterno::join('users', 'impressao_solicitada_documento_interno.user_id', '=', 'users.id')
                ->leftjoin('documento_interno', 'impressao_solicitada_documento_interno.documento_interno_id', '=', 'documento_interno.id')
                ->leftjoin('solicitacao_documento_interno as sol_doc', 'documento_interno.solicitacao_documento_id', 'sol_doc.id')
                ->select('impressao_solicitada_documento_interno.*', 'users.name', 'users.email', 'sol_doc.titulo_documento')
                ->where('impressao_solicitada_documento_interno.entregue', 0)->where('impressao_solicitada_documento_interno.status', '!=', 2)->get();
        $solicitacaoImpressao = sizeof($solicitacoesImpressao);
        $categorias = CategoriaDocumentoInterno::all();
        $processos = Processo::all();
        $gestores = Gestor::where('status', 'Ativo')->get();
        $solD = SolicitacaoDocumentoInterno::select('categoria_documento_id')->get();
        return view('solicitacoesImpressao', compact('solicitacoesImpressao', 'solicitacaoImpressao', 'categorias', 'processos', 'gestores', 'solD', 'unidade'));
    }

    // Qualidade Avalia e Aprova a Solicitação de Impressão
    public function aprovarSolicitacaoImpressao($id){
        $solicitacao = ImpressaoSolicitadaDocumentoInterno::find($id)->update(array('status' => 1));
        $solicitacao = ImpressaoSolicitadaDocumentoInterno::where('id', $id)->get();
        $idDoc = $solicitacao[0]->documento_interno_id;
        $documentoInterno = DocumentoInterno::join('solicitacao_documento_interno', 'documento_interno.solicitacao_documento_id', '=', 'solicitacao_documento_interno.id')
                            ->select('solicitacao_documento_interno.titulo_documento as titulo', 'documento_interno.*')
                            ->where('documento_interno.id', $idDoc)->get();
        $sol = ImpressaoSolicitadaDocumentoInterno::where('id', $id)->get();
        $gestor = User::where('id', $sol[0]->user_id)->get();
        $email = $gestor[0]->email;
        $tituloDoc = $documentoInterno[0]->titulo;
        Mail::send('email.aprovacaoImpressao', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $tituloDoc) {
            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
            $m->subject('Solicitação de Impressão de Documento Aprovada');
            $m->to($email);
        });
        $validator = 'Solicitação de Impressão Aprovada com Sucesso';
        return redirect()->route('solicitacoesImpressao')
            ->withErrors($validator);
    }

    // Qualidade Avalia e Reprova a Solicitação de Impressão
    public function reprovarSolicitacaoImpressao(Request $request, $id){
        $input = $request->all();
        $solicitacao = ImpressaoSolicitadaDocumentoInterno::find($id)->update(array('status' => 2));
        $input['documento_id'] = $id;
        $justificativa = $input['justificativa'];
        $gestor = Gestor::where('email', Auth::user()->email)->get();
        $input['gestor_aprovador'] = $gestor[0]->id;
        if(sizeof($gestor) <= 0){
            $validator = 'Gestor não encontrado.';
            return redirect()->back()
                ->withErrors($validator);
        }
        $documentoInterno = DocumentoInterno::join('solicitacao_documento_interno', 'documento_interno.solicitacao_documento_id', '=', 'solicitacao_documento_interno.id')
        ->select('solicitacao_documento_interno.titulo_documento as titulo', 'documento_interno.*')
        ->where('documento_interno.id', $id)->get();
        $sol = ImpressaoSolicitadaDocumentoInterno::where('id', $id)->get();
        $input['user_id'] = $sol[0]->user_id;
        $justificativaRepSol = ReprovacaoSolicitacaoImpressaoDocumentoInterno::create($input);
        $gestor = User::where('id', $sol[0]->user_id)->get();
        $email = $gestor[0]->email;
        $tituloDoc = $documentoInterno[0]->titulo;
        Mail::send('email.reprovacaoImpressao', ['gestor' => $gestor, 'tituloDoc' => $tituloDoc, 'justificativa' => $justificativa], function($m) use ($email, $gestor, $tituloDoc, $justificativa) {
            $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
            $m->subject('Solicitação de Impressão de Documento Negada');
            $m->to($email);
        });
        $validator = 'Solicitação de Impressao Negada com Sucesso';
        return redirect()->route('solicitacoesImpressao')
            ->withErrors($validator);
    }

    // Geração de Cópia Controlada para Impressão
    public function imprimirCopiaControlada($id){
        // Extendendo Classe Criada Para Rotação de Marca d'agua
        require_once app_path('Libraries/FPDFWithRotate.php');

        $solicitacao = ImpressaoSolicitadaDocumentoInterno::join('documento_interno', 'impressao_solicitada_documento_interno.documento_interno_id', '=', 'documento_interno.id')
                        ->select('impressao_solicitada_documento_interno.*', 'documento_interno.documento_interno_pdf as arquivo')
                        ->where('impressao_solicitada_documento_interno.id', $id)->get();

        // Gerando Código de Rastreio
        if($solicitacao[0]->codigo_rastreio == ''){
            $codigo = 'DOC-' . str_pad($solicitacao[0]->id.$solicitacao[0]->documento_interno_id, 6, '0', STR_PAD_LEFT); // Ex: DOC-000123
            while(ImpressaoSolicitadaDocumentoInterno::where('codigo_rastreio', $codigo)->exists()){
                $codigo = 'DOC-' . str_pad($solicitacao[0]->id.$solicitacao[0]->documento_interno_id, 6, '0', STR_PAD_LEFT); // Ex: DOC-000123
            }
        } else {
            $codigo = $solicitacao[0]->codigo_rastreio;
        }

        // Vinculando Código de Rastreio ao Usuário
        $solicitacaoCodeRastreio = ImpressaoSolicitadaDocumentoInterno::find($id)->update(array('codigo_rastreio' => $codigo));
        $pdf = new \FPDFWithRotate();

        $file = public_path('storage/documentos_internos/pdf/'.$solicitacao[0]->arquivo);
        $pageCount = $pdf->setSourceFile($file);

        for ($i = 1; $i <= $pageCount; $i++) {
            $templateId = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($templateId);

            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($templateId);

            // Adicionando Código de Rastreio
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->SetTextColor(0, 0, 0); // Preto
            $pdf->Rotate(0, 70, 320);
            $pdf->Text(130, 10, $codigo);
            $pdf->Rotate(0); // Resetar rotação

            // Adicionando a marca d'água com rotação
            $pdf->SetFont('Arial', 'B', 40);
            $pdf->SetTextColor(230, 230, 230); // Cinza claro
            $pdf->Rotate(45, 70, 320);
            $pdf->Text(60, 190, 'DOCUMENTO CONTROLADO');
            $pdf->Rotate(0); // Resetar rotação
        }

        $pdf->Output('I', $solicitacao[0]->arquivo);
    }

    // Confirmação da Impressão pela Qualidade
    public function confirmarImpressao(Request $request, $id){
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'codigo_rastreio' => 'required|string'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if(ImpressaoSolicitadaDocumentoInterno::where('id', $id)->where('codigo_rastreio', $input['codigo_rastreio'])->exists()){
                $impressao = ImpressaoSolicitadaDocumentoInterno::find($id)->update(array('impresso' => 1));
                $sol = ImpressaoSolicitadaDocumentoInterno::where('id', $id)->get();
                $gestor = User::where('id', $sol[0]->user_id)->get();
                $email = $gestor[0]->email;
                $codigo = $sol[0]->codigo_rastreio;
                $doc = DocumentoInterno::join('solicitacao_documento_interno', 'documento_interno.solicitacao_documento_id', '=', 'solicitacao_documento_interno.id')
                            ->select('documento_interno.*', 'solicitacao_documento_interno.titulo_documento')
                            ->where('documento_interno.id', $sol[0]->documento_interno_id)->get();
                $tituloDoc = $doc[0]->titulo_documento;
                Mail::send('email.confirmarImpressao', ['gestor' => $gestor, 'codigo' => $codigo, 'tituloDoc' => $tituloDoc], function($m) use ($email, $gestor, $codigo, $tituloDoc) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Documento Solicitado Impresso');
                    $m->to($email);
                });
                $validator = 'Impressão Confirmada com Sucesso.';
                return redirect()->route('solicitacoesImpressao')
                    ->withErrors($validator);
            } else {
                $validator = 'Código de Rastreio Inválido.';
                return redirect()->route('solicitacoesImpressao')
                    ->withErrors($validator);
            }
        }
    }

    // Confirmação de Entrega do Documento pela Qualidade
    public function confirmarEntrega(Request $request, $id){
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'codigo_rastreio' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if(ImpressaoSolicitadaDocumentoInterno::where('id', $id)->where('codigo_rastreio', $input['codigo_rastreio'])->exists()){
                $sol = ImpressaoSolicitadaDocumentoInterno::find($id)->update(array('entregue' => 1));
                $solicitacao = ImpressaoSolicitadaDocumentoInterno::where('id', $id)->get();
                $codigo = $solicitacao[0]->codigo_rastreio;
                $gestor = User::where('id', $solicitacao[0]->user_id)->get();
                $email = $gestor[0]->email;
                Mail::send('email.confirmarEntrega', ['gestor' => $gestor, 'codigo' => $codigo], function($m) use ($email, $gestor, $codigo) {
                    $m->from('portal@envio.hcpgestao.org.br', 'PORTAL DE OCORRÊNCIAS');
                    $m->subject('Documento Entregue');
                    $m->to($email);
                });
                $validator = 'Entrega confirmada com Sucesso.';
                return redirect()->route('solicitacoesImpressao')
                    ->withErrors($validator);
            } else {
                $validator = 'Código Inválido.';
                return redirect()->route('solicitacoesImpressao')
                    ->withErrors($validator);
            }
        }
    }
}
