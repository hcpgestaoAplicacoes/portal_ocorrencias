<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Relatório de Ocorrências</title>

    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('assets/img/favico.png') }}" />
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background-color: #f8f9fa; font-family: 'Nunito', sans-serif; }
        .card { border: none; border-radius: 12px; }
        @media print {
            .no-print { display: none !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        }
    </style>
</head>  
<body>

<div class="container py-4" >

    <!-- Cabeçalho & Filtros -->
    <div class="card shadow-sm mb-4 no-print">
        <div class="card-header bg-white py-3">
            <h4 class="card-title mb-0 fw-bold text-primary">
                <i class="bi bi-funnel-fill me-2"></i>Filtros do Relatório
            </h4>
        </div>
        <div class="card-body">
            <!-- Método alterado para GET -->
            <form action="{{ route('graphics11') }}" method="GET">
				<input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row g-3">
                    <!-- Período -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Tipo de Período</label>
                        <select class="form-select form-select-sm" name="pesq" id="pesq">
                            <option value="">Selecione...</option>
                            <option value="mensal" {{ request('pesq') == 'mensal' ? 'selected' : '' }}>Mensal</option>
                            <option value="trimestral" {{ request('pesq') == 'trimestral' ? 'selected' : '' }}>Trimestral</option>
                            <option value="anual" {{ request('pesq') == 'anual' ? 'selected' : '' }}>Anual</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Mês/Ano Referência</label>
                        <input type="month" id="data_ocorrencia" name="data_ocorrencia" value="{{ request('data_ocorrencia') }}" class="form-control form-control-sm" />
                    </div>

                    <!-- Setor Notificado -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Setor Notificado</label>
                        <select class="form-select form-select-sm" name="origem_id">
                            <option value="">Todos</option>
                            @foreach($origem as $item)
                                <option value="{{ $item->id }}" {{ request('origem_id') == $item->id ? 'selected' : '' }}>{{ $item->descricao }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Setor Notificante -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Setor Notificante</label>
                        <select class="form-select form-select-sm" name="processo_id">
                            <option value="">Todos</option>
                            @foreach($processo as $item)
                                <option value="{{ $item->id }}" {{ request('processo_id') == $item->id ? 'selected' : '' }}>{{ $item->descricao }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Ocorrência Relacionada -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Ocorrência Relacionada</label>
                        <select class="form-select form-select-sm" name="ocorrencia_id">
                            <option value="">Todas</option>
                            @foreach($ocorrencia as $item)
                                <option value="{{ $item->id }}" {{ request('ocorrencia_id') == $item->id ? 'selected' : '' }}>{{ $item->descricao }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Descrição da Ocorrência -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Descrição</label>
                        <select class="form-select form-select-sm" name="descricao_id">
                            <option value="">Todas</option>
                            @foreach($descricao_ocorrencia as $item)
                                <option value="{{ $item->id }}" {{ request('descricao_id') == $item->id ? 'selected' : '' }}>{{ $item->descricao }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Classificação -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Classificação</label>
                        <select class="form-select form-select-sm" name="classificacao_ocorrencia_id">
                            <option value="">Todas</option>
                            @foreach($classificacao_ocorrencia as $item)
                                <option value="{{ $item->id }}" title="{{ $item->texto }}" {{ request('classificacao_ocorrencia_id') == $item->id ? 'selected' : '' }}>{{ $item->descricao }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Classificação -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-semibold">Classificação do Dano</label>
                        <select class="form-select form-select-sm" name="classificacao_dano_id">
                            <option value="">Todas</option>
                            @foreach($classificacao_dano as $item)
                                <option value="{{ $item->id }}" title="{{ $item->texto }}" {{ request('classificacao_dano_id') == $item->id ? 'selected' : '' }}>{{ $item->descricao }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Botão de Ação -->
                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-search me-1"></i> Pesquisar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Indicador Resumo -->
    <div class="row mb-4">
        <div class="col-md-12 mb-2">
            <div class="card shadow-sm h-100 bg-primary text-white">
                <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                    <h6 class="text-uppercase fw-bold text-white-50">Total de Ocorrências</h6>
                    <h1 class="display-4 fw-bold my-2">{{ method_exists($todasOcorrencias, 'total') ? $todasOcorrencias->total() : $todasOcorrencias->count() }}</h1>
                    <span class="badge bg-light text-primary">Registros Encontrados</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Botões de Ação na Impressão -->
    <div class="text-center no-print my-4">
        
        <button onclick="window.print()" class="btn btn-info btn-sm text-white me-2 px-3">
            <i class="bi bi-printer-fill me-1"></i> Imprimir
        </button>
        <a href="{{ route('index_graphics') }}" class="btn btn-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Voltar
        </a>
    </div>

    <!-- Tabela Detalhada -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="bi bi-list-check me-2"></i>Listagem Detalhada de Ocorrências
            </h5>
            <span class="badge bg-secondary">
                {{ method_exists($todasOcorrencias, 'total') ? $todasOcorrencias->total() : $todasOcorrencias->count() }} registro(s)
            </span>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3"><center># Nº</center></th>
                            <th scope="col"><center>Data</center></th>
                            <th scope="col"><center>Setor Notificado</center></th>
                            <th scope="col"><center>Setor Notificante</center></th>
                            <th scope="col"><center>Ocorrência</center></th>
                            <th scope="col"><center>Descrição</center></th>
                            <th scope="col"><center>Classificação</center></th>
                            <th scope="col"><center>Classificação Dano</center></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($todasOcorrencias as $item)
                            <tr>
                                <td class="ps-1 fw-bold text-primary"><center>{{ $item->numero ?? $item->id }}</center></td>
                                <td>
                                    <center>{{ $item->data_ocorrencia ? \Carbon\Carbon::parse($item->data_ocorrencia)->format('d/m/Y') : '-' }}</center>
                                </td>
                                <td title="{{ $item->origem_nome }}"><center>{{ substr($item->origem_nome ?? '-', 0, 25) }}</center></td>
                                <td title="{{ $item->processo_nome }}"><center>{{ substr($item->processo_nome ?? '-', 0, 25) }}</center></td>
                                <td><center>{{ $item->ocorrencia_nome ?? '-' }}</center></td>
                                <td title="{{ $item->descricao_nome }}"><center>{{ $item->descricao_nome ?? '-' }}</center></td>
                                <td><center>
                                    <span class="badge bg-info text-dark">
                                        {{ $item->classificacao_nome ?? 'N/A' }}
                                    </span></center>
                                </td>
                                <td><center>
                                    <span class="badge bg-info text-dark">
                                        {{ $item->classificacao_dano ?? 'N/A' }}
                                    </span></center>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Nenhuma ocorrência encontrada com os filtros selecionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Links da Paginação -->
        @if(method_exists($todasOcorrencias, 'hasPages') && $todasOcorrencias->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center no-print py-3">
                {{ $todasOcorrencias->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

</div>

</body>
</html>