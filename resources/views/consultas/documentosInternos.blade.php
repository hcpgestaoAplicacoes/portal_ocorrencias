@extends('layouts.docs')

@section('content')
    <main id="main">
        <div class="row justify-content-center m-0 p-4 pt-0">
            <div class="d-flex justify-content-between">
                <h2 class="pt-0">Documentos Internos</h2>
                <div class="dropstart align-content-center">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Documentos Internos
                    </button>
                    <div class="dropdown-menu" style="width: 400px;">
                       <form action="" method="POST">
                            @csrf
                            <table>
                                <tr>
                                    <td><b>Título:</b> <input type="text" name="titulo" id="titulo" class="form form-control form-control-sm"></td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Processo:</b>
                                        <select name="processo" id="processo" class="form form-select form-select-sm">
                                            <option value=""></option>
                                            @foreach($processos as $processo)
                                                <option value="{{ $processo->id }}">{{ $processo->descricao }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Categoria:</b>
                                        <select name="categoria" id="categoria" class="form form-select form-select-sm">
                                            <option value=""></option>
                                            @foreach($categorias as $categoria)
                                                <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Status:</b>
                                        <select name="status" id="status" class="form form-select form-select-sm">
                                            <option value=""></option>
                                            <option value="0">Todos</option>
                                            <option value="1">Publicados</option>
                                            <option value="2">Somente Vencidos</option>
                                            <option value="3">Somente Inativados</option>
                                            <option value="4">Sem Revisão Publicada</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Aprovador Área Técnica:</b>
                                        <select name="aprovador_area_tecnica" id="aprovador_area_tecnica" class="form form-select form-select-sm">
                                            <option value=""></option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Homologador:</b>
                                        <select name="homologador" id="homologador" class="form form-select form-select-sm">
                                            <option value=""></option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                       </form>
                       <center><button type="submit" id="filtrar" class="btn btn-primary">Filtrar</button></center>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between">
                <sub>3 Documentos</sub>
                <div class="">
                    <a href="" class="btn btn-outline-info me-1">Exportar</a>
                    <a href="" class="btn btn-outline-info ms-1">Matriz de Visualização</a>
                </div>
            </div>
            <table class="table mt-3">
                <thead>
                    <th>Código</th>
                    <th>Documento</th>
                    <th>Processo</th>
                    <th>Publicação</th>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
@endsection