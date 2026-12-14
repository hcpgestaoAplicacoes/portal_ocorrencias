<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoDocumento;
use App\Models\SolicitacaoDocumento;
use App\Models\CategoriaDocumentoInterno;
use App\Models\Gestor;
use Mail;
use PhpOffice\PhpWord\IOFactory;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;
use Validator;

class CadastrosDocumentosController extends Controller
{
    // Cadastro de Tipo de Documento
    public function tiposDocumentos(){
        $tiposDocumentos = TipoDocumento::all();
        return view('cadastros/tipos_documentos/cadastro', compact('tiposDocumentos'));
    }

    public function pesqTipoDocumento(Request $request){
        $input = $request->all();
        $pesq1 = $input['pesq'];
        $pesq2 = $input['pesq2'];

        if($pesq1 == ''){
            return redirect()->route('tiposDocumentos');
        } else {
            if($pesq2 == 'descricao' && $pesq1 != ''){
                $tiposDocumentos = TipoDocumento::where('descricao', 'like', "%$pesq1%")->get();
            }

            if($pesq2 == 'sigla' && $pesq1 != ''){
                $tiposDocumentos = TipoDocumento::where('sigla', 'like', "%$pesq1%")->get();
            }
            return view('cadastros/tipos_documentos/cadastro', compact('tiposDocumentos'));
        }

    }

    public function novoTipoDocumento(){
        return view('cadastros/tipos_documentos/novo');
    }

    public function storeTipoDocumento(Request $request){
        $input = $request->except(['norma_zero']);
        $validator = Validator::make($request->all(), [
            'descricao' => 'required',
            'norma_zero' => 'required|file'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $normaZero = $_FILES['norma_zero']['name'];
		    $extensao = pathinfo($normaZero, PATHINFO_EXTENSION);
		    $nomeArquivo = pathinfo($normaZero, PATHINFO_FILENAME);
            $input['norma_zero'] = $normaZero;
            if($extensao == 'docx' || $extensao == 'rtf'){
                $request->file('norma_zero')->move('../public/storage/documentos/norma_zero/', $normaZero);
                
                if (!file_exists('storage/documentos/norma_zero/pdf')) {
                    mkdir('storage/documentos/norma_zero/pdf/', 0775, true);
                }

                $filePath = public_path('storage/documentos/norma_zero/'.$normaZero);
                $outputPath = public_path('storage/documentos/norma_zero/pdf');

                $libreOfficePath = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';

                $command = "{$libreOfficePath} --headless --convert-to pdf --outdir \"{$outputPath}\" \"{$filePath}\"";
                exec($command);

                $input['norma_zero_pdf'] = $nomeArquivo.'.pdf';

                $tipoDocumento = TipoDocumento::create($input);
                $validator = 'Tipo de Documento Cadastrado com Sucesso';
                return redirect()->route('tiposDocumentos')
                    ->withErrors($validator);
            } else {
                $validator = 'É Suportado Apenas Arquivos com Extensão .docx e .rtf';
                return redirect()->back()
                    ->withErrors($validator);
            }
        }
    }

    public function alterarTipoDocumento($id){
        $tipoDocumento = TipoDocumento::where('id', $id)->get();
        return view('cadastros/tipos_documentos/alterar', compact('tipoDocumento'));
    }

    public function updateTipoDocumento(Request $request, $id){
        $input = $request->all();
        $tipoDocumento = TipoDocumento::where('id', $id)->get();
        if($input['descricao'] == ''){
            $validator = 'Para Alterar o Tipo de Documento, os campos precisam ser preenchidos';
            return redirect()->back()
                ->withErrors($validator);
        } else {
            if(isset($input['norma_zero'])){
                $normaZero 	  = $_FILES['norma_zero']['name'];
                $input['norma_zero'] = $normaZero;
                $extensao = pathinfo($normaZero, PATHINFO_EXTENSION);
                $nomeArquivo = pathinfo($normaZero, PATHINFO_FILENAME);
                if($extensao == 'docx' || $extensao == 'rtf'){
                    unlink('../public/storage/documentos/norma_zero/'.$tipoDocumento[0]->norma_zero);
                    unlink('../public/storage/documentos/norma_zero/pdf/'.$tipoDocumento[0]->norma_zero_pdf);
                    $request->file('norma_zero')->move('../public/storage/documentos/norma_zero/', $normaZero);

                    $filePath = public_path('storage/documentos/norma_zero/'.$normaZero);
                    $outputPath = public_path('storage/documentos/norma_zero/pdf');

                    $libreOfficePath = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';

                    $command = "{$libreOfficePath} --headless --convert-to pdf --outdir \"{$outputPath}\" \"{$filePath}\"";
                    exec($command);

                    $input['norma_zero_pdf'] = $nomeArquivo.'.pdf';

                    $tipoDocumento = TipoDocumento::find($id)->update($input);
                    $validator = 'Tipo de Documento Alterado com Sucesso';
                    return redirect()->route('tiposDocumentos')
                        ->withErrors($validator);
                } else {
                    $validator = 'É Suportado Apenas Arquivos com Extensão .docx e .rtf';
                    return redirect()->back()
                        ->withErrors($validator);
                }
            } else {
                $tipoDocumento = TipoDocumento::find($id)->update($input);
                $validator = 'Tipo de Documento Alterado com Sucesso';
                return redirect()->route('tiposDocumentos')
                    ->withErrors($validator);
            }
        }
    }

    public function deleteTipoDocumento($id)
    {
        $tipoDocumento = TipoDocumento::where('id', $id)->get();
        return view('cadastros/tipos_documentos/deletar', compact('tipoDocumento'));
    }

    public function destroyTipoDocumento($id)
    {
        $tipoDocumento = TipoDocumento::where('id', $id)->get();
        unlink('../public/storage/documentos/norma_zero/'.$tipoDocumento[0]->norma_zero);
        unlink('../public/storage/documentos/norma_zero/pdf/'.$tipoDocumento[0]->norma_zero_pdf);
        $tipoDocumento = TipoDocumento::find($id)->delete();
        $validator = 'Tipo de Documento Deletado com Sucesso';
        return redirect()->route('tiposDocumentos')
            ->withErrors($validator);
    }

    public function categoriasDocumentoInterno()
    {
        $categoriaDocumentosInternos = CategoriaDocumentoInterno::all();
        return view('cadastros/categorias_documentos_internos/cadastro', compact('categoriaDocumentosInternos'));
    }

    public function novaCategoriaDocumentoInterno()
    {
        $gestores = Gestor::where('status','Ativo')->get();
        $tiposDocumentos = TipoDocumento::all();
        return view('cadastros/categorias_documentos_internos/novo', compact('gestores', 'tiposDocumentos'));
    }

    public function storeCategoriaDocumentoInterno(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required',
            'sigla' => 'required',
            'tipo_documento_id' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $categoriaDocumentoInterno = CategoriaDocumentoInterno::create($input);
            $validator = 'Titulo de Documento Criado com Sucesso';
            return redirect()->route('categoriasDocumentoInterno')
                ->withErrors($validator);
        }
    }

    public function alterarCategoriaDocumentoInterno($id){
        if(CategoriaDocumentoInterno::where('id', $id)->doesntExist()){
            $validator = 'Categoria de Documento não encontrada.';
            return redirect()->route('categoriasDocumentoInterno')
                ->withErrors($validator);
        }
        $categoriaDocumentoInterno = CategoriaDocumentoInterno::where('id', $id)->get();
        $tiposDocumentos = TipoDocumento::all();
        return view('cadastros/categorias_documentos_internos/alterar', compact('categoriaDocumentoInterno', 'tiposDocumentos'));
    }

    public function updateCategoriaDocumentoInterno(Request $request, $id){
        $input = $request->all();
        $validator = Validator::make($request->all(), [
            'descricao' => 'required',
            'tipo_documento_id' => 'required'
        ]);
        if($validator->fails()){
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $categoriaDocumentoInterno = CategoriaDocumentoInterno::find($id)->update($input);
            $validator = 'Titulo de Documento Alterado com Sucesso';
            return redirect()->route('categoriasDocumentoInterno')
                ->withErrors($validator);
        }
    }

    public function deleteCategoriaDocumentoInterno($id){
        if(CategoriaDocumentoInterno::where('id', $id)->doesntExist()){
            $validator = 'Categoria de Documento não encontrada, ou já se encontra Deletada.';
            return redirect()->route('categoriasDocumentoInterno')
                ->withErrors($validator);
        }
        $categoriaDocumentoInterno = CategoriaDocumentoInterno::where('id', $id)->get();
        $tiposDocumentos = TipoDocumento::all();
        return view('cadastros/categorias_documentos_internos/delete', compact('categoriaDocumentoInterno', 'tiposDocumentos'));
    }

    public function destroyCategoriaDocumentoInterno($id){
        if(CategoriaDocumentoInterno::where('id', $id)->doesntExist()){
            $validator = 'Categoria de Documento não encontrada, ou já se encontra Deletada.';
            return redirect()->route('categoriasDocumentoInterno')
                ->withErrors($validator);
        }
        $categoriaDocumentoInterno = CategoriaDocumentoInterno::find($id)->delete();
        $validator = 'Titulo de Documento Deletado com Sucesso';
        return redirect()->route('categoriasDocumentoInterno')
            ->withErrors($validator);
    }

}


