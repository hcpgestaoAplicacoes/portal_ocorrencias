@extends('layouts.docs')

@section('content')
    <main id="main">
        <div class="row justify-content-center m-0 p-4 pt-0">
            <div class="d-flex justify-content-between">
                <h2 class="pt-0">Documentos Externos</h2>
                <div class="dropstart align-content-center">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Documentos Externos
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
                                        <b>Responsável:</b>
                                        <select name="categoria" id="categoria" class="form form-select form-select-sm">
                                            <option value=""></option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Validade:</b>
                                        <br>
                                        <div class="d-flex">
                                            De:
                                            <input type="date" name="" id="" class="form form-control ms-1 me-1">
                                            até
                                            <input type="date" name="" id="" class="form form-control ms-1">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ativo <input type="checkbox" name="" id="" class="input-checkbox"></td>
                                </tr>
                                <tr>
                                    <td>Inativos <input type="checkbox" name="" id="" class="input-check"></td>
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
                    <th>Título</th>
                    <th>Distribuição</th>
                    <th>Localização</th>
                    <th>Validade</th>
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