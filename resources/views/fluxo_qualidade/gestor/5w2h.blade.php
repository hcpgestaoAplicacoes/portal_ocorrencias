@extends('layouts.app3')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/protocolo-londres.css') }}?v={{ filemtime(public_path('css/protocolo-londres.css')) }}">
<link rel="stylesheet" href="{{ asset('css/plano-5w2h.css') }}?v={{ filemtime(public_path('css/plano-5w2h.css')) }}">
@endpush

@push('scripts')
<script src="{{ asset('js/plano-5w2h.js') }}?v={{ filemtime(public_path('js/plano-5w2h.js')) }}"></script>
@endpush

@php
$registro = $ocorrencia[0];
$causas = collect($cincos);
$planosSalvos = collect($planosExistentes ?? [])->values();
$quantidadeAcoes = max(1, (int) old('size', $planosSalvos->count() ?: 1));
$camposPlano = [
'what' => ['titulo' => 'O quê?', 'original' => 'WHAT', 'dica' => 'Qual ação será realizada?'],
'why' => ['titulo' => 'Por quê?', 'original' => 'WHY', 'dica' => 'Por que essa ação é necessária?'],
'where' => ['titulo' => 'Onde?', 'original' => 'WHERE', 'dica' => 'Onde a ação será realizada?'],
'when' => ['titulo' => 'Quando?', 'original' => 'WHEN', 'dica' => 'Qual é o prazo ou período?'],
'who' => ['titulo' => 'Quem?', 'original' => 'WHO', 'dica' => 'Quem será responsável?'],
'how' => ['titulo' => 'Como?', 'original' => 'HOW', 'dica' => 'Como a ação será executada?'],
'how_much' => ['titulo' => 'Quanto custa?', 'original' => 'HOW MUCH', 'dica' => 'Qual é o custo estimado?'],
];
@endphp

@section('content')
<div class="pl-page w2h-page">
    <header class="pl-header">
        <div class="pl-header-main">
            <span class="pl-header-icon"><i class="bi bi-list-check"></i></span>
            <div><span class="pl-eyebrow">GESTÃO DE OCORRÊNCIAS</span>
                <h1>Plano de ação 5W2H</h1>
                <p>Defina as ações para tratar as causas raiz identificadas nos cinco porquês.</p>
            </div>
        </div>
        <a href="{{ route('listagemOcorrencias') }}" class="hcp-btn hcp-btn-outline"><i class="bi bi-arrow-left"></i> Voltar</a>
    </header>

    @if($errors->any())
    <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle-fill"></i>
        <div><strong>Revise as informações do plano.</strong>
            <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    </div>
    @endif

    <section class="pl-context" aria-label="Ocorrência selecionada">
        <div class="pl-context-id"><span>Ocorrência em análise</span><strong>{{ $registro->numero }}</strong></div>
        <span class="w2h-context-count">{{ $causas->count() }} {{ $causas->count() === 1 ? 'causa raiz selecionada' : 'causas raiz selecionadas' }}</span>
    </section>

    @if($causas->isEmpty())
    <div class="w2h-empty"><i class="bi bi-exclamation-circle"></i>
        <div><strong>Nenhuma causa raiz selecionada.</strong>
            <p>Marque ao menos uma resposta nos cinco porquês antes de elaborar o plano de ação.</p><a href="{{ route('cinco_porques', $registro->id) }}" class="hcp-btn hcp-btn-primary">Ir para os cinco porquês</a>
        </div>
    </div>
    @else
    <section class="w2h-causes" aria-labelledby="w2h-causes-title">
        <div class="w2h-section-heading">
            <div><span class="pl-eyebrow">BASE DO PLANO</span>
                <h2 id="w2h-causes-title">Causas raiz identificadas</h2>
            </div>
        </div>
        <div class="w2h-cause-list">
            @foreach($causas as $indice => $causa)
            <div class="w2h-cause"><span class="w2h-cause-number">{{ str_pad($indice + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div><small>{{ $causa->pergunta }}</small><strong>{{ $causa->resposta }}</strong></div>
            </div>
            @endforeach
        </div>
    </section>

    <div class="pl-intro"><i class="bi bi-info-circle"></i>
        <p>Descreva uma ou mais ações 5W2H ou anexe o plano de ação em PDF. As ações registradas serão relacionadas às causas raiz acima.</p>
    </div>

    <form action="{{ route('storeCinco_w_dois_h', $registro->id) }}" method="POST" enctype="multipart/form-data" id="form5w2h" data-existing-file="{{ $arquivoExistente ? '1' : '0' }}">
        @csrf
        @foreach($causas as $causa)<input type="hidden" name="cinco_porques_id[]" value="{{ $causa->id }}">@endforeach
        <input type="hidden" name="size" id="size" value="{{ $quantidadeAcoes }}">

        <section class="w2h-actions" aria-labelledby="w2h-actions-title">
            <div class="w2h-section-heading">
                <div><span class="pl-eyebrow">PLANEJAMENTO</span>
                    <h2 id="w2h-actions-title">Ações 5W2H</h2>
                    <p>Preencha os sete campos de cada ação que desejar registrar.</p>
                </div><button type="button" class="pl-btn pl-btn-outline" id="btnNew"><i class="bi bi-plus-lg"></i> Adicionar ação</button>
            </div>
            <div id="w2hActionList" class="w2h-action-list">
                @for($numero = 1; $numero <= $quantidadeAcoes; $numero++)
                    @php $planoSalvo=$planosSalvos->get($numero - 1); @endphp
                    <article class="w2h-action" data-action-card>
                        <div class="w2h-action-heading"><span class="w2h-action-number" data-action-number>AÇÃO {{ str_pad($numero, 2, '0', STR_PAD_LEFT) }}</span><button type="button" class="w2h-remove" data-remove-action aria-label="Remover ação {{ $numero }}"><i class="bi bi-trash3"></i> Remover</button></div>
                        <div class="w2h-fields">
                            @foreach($camposPlano as $nome => $campo)
                            <div class="w2h-field"><label for="{{ $nome }}_{{ $numero }}">{{ $campo['titulo'] }} <span>{{ $campo['original'] }}</span></label><textarea class="hcp-form-control" name="{{ $nome }}_{{ $numero }}" id="{{ $nome }}_{{ $numero }}" rows="2" placeholder="{{ $campo['dica'] }}" data-field="{{ $nome }}">{{ old($nome . '_' . $numero, $planoSalvo->{$nome} ?? '') }}</textarea></div>
                            @endforeach
                        </div>
                    </article>
                    @endfor
            </div>
        </section>

        <section class="w2h-attachment" aria-labelledby="w2h-attachment-title">
            <span class="w2h-attachment-icon"><i class="bi bi-file-earmark-pdf"></i></span>
            <div class="w2h-attachment-content">
                <h2 id="w2h-attachment-title">Plano de ação em PDF</h2>
                <p>Você pode anexar um documento no lugar das ações preenchidas acima.</p>
                @if($arquivoExistente)<p class="w2h-existing-file"><i class="bi bi-check-circle"></i> Documento já anexado: {{ $arquivoExistente->arquivo }}</p>@endif
                <input type="file" name="arquivo" id="arquivo" class="hcp-form-control w2h-file-input" accept=".pdf,application/pdf" aria-describedby="w2h-file-help">
                <small id="w2h-file-help">Formato aceito: PDF.</small>
            </div>
        </section>

        <p class="pl-form-feedback" id="w2hFeedback" role="alert" aria-live="polite"></p>
        <div class="pl-form-actions w2h-form-actions">
            <a href="{{ route('listagemOcorrencias') }}" class="hcp-btn w2h-action-cancel"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancelar</a>
            <button type="submit" class="hcp-btn w2h-action-save"><i class="bi bi-check2-circle" aria-hidden="true"></i> Salvar plano de ação</button>
        </div>
    </form>
    @endif
</div>

<template id="w2hActionTemplate">
    <article class="w2h-action" data-action-card>
        <div class="w2h-action-heading"><span class="w2h-action-number" data-action-number>AÇÃO</span><button type="button" class="w2h-remove" data-remove-action><i class="bi bi-trash3"></i> Remover</button></div>
        <div class="w2h-fields">
    @foreach($camposPlano as $nome => $campo)<div class="w2h-field"><label>{{ $campo['titulo'] }} <span>{{ $campo['original'] }}</span></label><textarea class="hcp-form-control" rows="2" placeholder="{{ $campo['dica'] }}" data-field="{{ $nome }}"></textarea></div>@endforeach
        </div>
    </article>
</template>
@endsection
