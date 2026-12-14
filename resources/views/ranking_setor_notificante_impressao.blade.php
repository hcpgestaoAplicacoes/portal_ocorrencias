<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ranking de setores notificantes · {{ $periodo }}</title>
    <style>
        /* Modelo de impressão do ranking. Edite este arquivo para alterar o template. */
        :root {
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #edf2f5;
            color: #0768ad;
            font-family: Arial, Helvetica, sans-serif;
        }

        .rank-toolbar {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 16px;
        }

        .rank-toolbar button {
            padding: 10px 18px;
            border: 0;
            border-radius: 7px;
            background: #096eaf;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .rank-sheet {
            display: flex;
            flex-direction: column;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 25px;
            padding: 19mm 15mm 13mm;
            border-radius: 15px;
            background: #d9effb;
            box-shadow: 0 8px 32px rgba(20, 65, 91, .12);
        }

        .rank-heading {
            text-align: center;
        }

        .rank-heading h1 {
            margin: 0;
            color: #0968ab;
            font-size: 32px;
            font-weight: 900;
            font-style: italic;
            letter-spacing: -.8px;
            line-height: 1.1;
        }

        .rank-heading p {
            margin: 8px 0 18px;
            color: #0968ab;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.18;
        }

        .rank-period {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            max-width: 100%;
            padding: 8px 18px;
            border-radius: 12px;
            background: #096eaf;
            color: #fff;
            font-size: 17px;
            font-weight: 800;
        }

        .rank-period-icon {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            flex: none;
            border: 2px solid #fff;
            border-radius: 50%;
            font-size: 18px;
            line-height: 1;
        }

        .rank-stars {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            gap: 5px;
            margin: 22px 0 -13px;
            color: #ffb648;
            font-size: 40px;
            line-height: 1;
            text-align: center;
            text-shadow: 0 2px #e69e37;
        }

        .rank-stars span:nth-child(2) {
            transform: translateY(-8px);
        }

        .rank-board {
            width: calc(100% - 14mm);
            min-height: 129mm;
            padding: 27px 19px 22px;
            border: 2px solid #096eaf;
            border-radius: 22px;
            background: #fff;
        }

        .rank-stage {
            position: relative;
        }

        .rank-doctor {
            position: absolute;
            z-index: 2;
            right: -11mm;
            bottom: -4mm;
            display: block;
            width: 60mm;
            height: auto;
            pointer-events: none;
        }

        .rank-board-heading {
            margin: 0 0 18px;
            color: #096eaf;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .8px;
            text-align: center;
            text-transform: uppercase;
        }

        .rank-list {
            display: grid;
            gap: 15px;
            max-width: 130mm;
            margin: 0 auto;
            padding: 0;
            list-style: none;
        }

        .rank-item {
            display: flex;
            align-items: stretch;
            min-height: 57px;
            padding-left: 19px;
        }

        .rank-position {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            width: 51px;
            height: 51px;
            flex: none;
            align-self: center;
            margin-right: -14px;
            border: 3px solid #fff;
            border-radius: 50%;
            background: #096eaf;
            color: #fff;
            font-size: 20px;
            font-weight: 900;
            box-shadow: 0 2px 0 #c4dbe8;
        }

        .rank-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            min-width: 0;
            padding: 8px 14px 8px 25px;
            border-radius: 0 13px 13px 0;
            background: #096eaf;
            color: #fff;
            box-shadow: 0 5px 0 #d0e1eb;
        }

        .rank-name {
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .rank-result {
            flex: none;
            min-width: 82px;
            text-align: right;
        }

        .rank-count {
            display: block;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .rank-rating {
            display: block;
            margin-top: 2px;
            color: #ffb648;
            font-size: 13px;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .rank-rating span {
            color: #c4d6e4;
        }

        .rank-empty {
            padding: 35px 15px;
            color: #315e79;
            font-size: 15px;
            text-align: center;
        }

        .rank-message {
            max-width: 158mm;
            margin: 19px auto 0;
            color: #0968ab;
            font-size: 17px;
            font-weight: 800;
            line-height: 1.2;
            text-align: center;
        }

        .rank-notify {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            align-self: center;
            width: 145mm;
            max-width: 100%;
            margin-top: 18px;
            padding: 10px 14px;
            border-radius: 14px;
            background: #096eaf;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.3;
            text-align: left;
        }

        .rank-notify-copy {
            flex: 1;
            min-width: 0;
        }

        .rank-notify strong {
            display: block;
            margin-bottom: 3px;
            font-size: 14px;
        }

        .rank-notify-qr {
            display: block;
            flex: none;
            padding: 4px;
            border-radius: 8px;
            background: #fff;
        }

        .rank-notify-qr img {
            display: block;
            width: 27mm;
            height: 27mm;
            object-fit: contain;
        }

        .rank-footer {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 12px;
            margin-top: auto;
            padding-top: 21px;
        }

        .rank-footer small {
            max-width: 125mm;
            color: #2d688e;
            font-size: 10px;
            line-height: 1.4;
        }

        .rank-footer img {
            display: block;
            width: 104px;
            height: auto;
            object-fit: contain;
        }

        @media screen and (max-width: 820px) {
            .rank-sheet {
                width: min(100%, 210mm);
                min-height: 0;
                padding: 30px 18px;
            }

            .rank-heading h1 {
                font-size: 25px;
            }

            .rank-heading p {
                font-size: 17px;
            }

            .rank-board {
                width: 100%;
                min-height: 0;
                padding: 25px 12px;
            }

            .rank-doctor {
                position: relative;
                right: auto;
                bottom: auto;
                width: min(38%, 150px);
                margin: -40px 0 0 auto;
            }

            .rank-item {
                padding-left: 0;
            }

            .rank-name {
                font-size: 11px;
            }

            .rank-result {
                min-width: 70px;
            }

            .rank-bar {
                gap: 4px;
                padding-right: 8px;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            body {
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .rank-toolbar {
                display: none;
            }

            .rank-sheet {
                width: 210mm;
                height: 297mm;
                min-height: 0;
                margin: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .rank-board,
            .rank-item,
            .rank-footer {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="rank-toolbar"><button type="button" onclick="window.print()">Imprimir rank</button></div>
    <main class="rank-sheet">
        <header class="rank-heading">
            <h1>RANKING DE 5 SETORES</h1>
            <p>que mais notificaram ocorrências</p>
            <div class="rank-period"><span class="rank-period-icon" aria-hidden="true">▣</span><span>PERÍODO: {{ $periodo }}</span></div>
        </header>

        <div class="rank-stars" aria-hidden="true"><span>★</span><span>★</span><span>★</span></div>

        <div class="rank-stage">
        <section class="rank-board" aria-label="Cinco setores com mais notificações">
            <h2 class="rank-board-heading">Setores em destaque</h2>
            @if ($ranking->isNotEmpty())
                <ol class="rank-list">
                    @foreach ($ranking as $indice => $item)
                    <li class="rank-item">
                        <span class="rank-position">{{ $indice + 1 }}º</span>
                        <div class="rank-bar">
                            <span class="rank-name">{{ $item->rotulo }}</span>
                            <span class="rank-result"><span class="rank-count">{{ number_format($item->total, 0, ',', '.') }} {{ $item->total == 1 ? 'ocorrência' : 'ocorrências' }}</span><span class="rank-rating" aria-hidden="true">{{ str_repeat('★', 5 - $indice) }}<span>{{ str_repeat('★', $indice) }}</span></span></span>
                        </div>
                    </li>
                    @endforeach
                </ol>
            @else
            <p class="rank-empty">Nenhum setor notificante registrou ocorrências no período selecionado.</p>
            @endif
        </section>
        <img class="rank-doctor" src="{{ asset('imagens/medico-hcp.png') }}" alt="" aria-hidden="true">
        </div>

        <p class="rank-message">Notificar ocorrências contribui para o cuidado do paciente e para a melhoria contínua. Faça sua parte!</p>
        <div class="rank-notify">
            <div class="rank-notify-copy"><strong>Como notificar?</strong>Acesse o Portal de Ocorrências pela intranet e registre sua notificação. Escaneie o QR code para abrir o registro no celular.</div>
            <a class="rank-notify-qr" href="{{ route('selecionarUnidade') }}" aria-label="Abrir o registro de ocorrências">
                <img src="{{ asset('imagens/qr-code-ocorrencias.png') }}" alt="QR code para registro de ocorrências">
            </a>
        </div>
        <footer class="rank-footer">
            <small>Ranking por quantidade de ocorrências registradas no período. Em caso de empate, os setores são ordenados alfabeticamente.</small>
            <img src="{{ asset('imagens/gestao2.png') }}" alt="HCP · Hospital de Câncer de Pernambuco">
        </footer>
    </main>
</body>

</html>
