<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Documento Interno</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <style>
    body {
      font-family: sans-serif;
      text-align: center;
      padding: 20px;
    }

    #pdf-render {
      border: 1px solid #ccc;
      margin: 20px auto;
      max-width: 100%;
    }

    #navigation {
      margin-top: 10px;
    }

    button {
      padding: 8px 12px;
      margin: 0 5px;
      font-size: 16px;
    }

    @media print {
      body * {
        display: none !important;
      }
    }
  </style>
</head>
<body>

  <h2>DOCUMENTO INTERNO - <?php echo $documento[0]->titulo; ?></h2>

  <div id="navigation">
    <button class="btn btn-info" onclick="zoomOut()"><i class="bi bi-zoom-out"></i></button>
    <button class="btn btn-info" onclick="zoomIn()"><i class="bi bi-zoom-in"></i></button>
    @if(isset($solicitacao))
      @if(sizeof($solicitacao) > 0)
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelarImpressao" title="Cancelar Impressão">
          Cancelar Impressão <i class="bi bi-x-circle"></i>
        </button>

        <div class="modal fade" id="cancelarImpressao" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Cancelar Impressão</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <p style="color: red;">Deseja Cancelar a Impressão do Documento?</p>
              </div>
              <form action="{{ route('cancelarSolicitacaoImpressao', $solicitacao[0]->id) }}" method="post">
                @csrf
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-danger">Cancelar Impressão</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      @else
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#solicitarImpressao" title="Solicitar Impressão">
          Solicitar Impressão <i class="bi bi-printer"></i>
        </button>

        <!-- Modal -->
        <div class="modal fade" id="solicitarImpressao" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Solicitar Impressão</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <p style="color: green;">Deseja Solicitar a Impressão do Documento?</p>
                <span><b>*Sua solicitação será enviada ao setor da qualidade para que seja avaliado e impresso, fique atento ao seu endereço de e-mail*</b></span>
              </div>
              <form action="{{ route('solicitarImpressao', $documento[0]->id) }}" method="post">
                @csrf
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Solicitar Impressão</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      @endif
    @endif
  </div>
  <canvas id="pdf-render"></canvas>

  <div id="navigation">
    <button class="btn btn-info" onclick="prevPage()">◀ Anterior</button>
    <span>Página <span id="page-num">1</span> de <span id="page-count">?</span></span>
    <button class="btn btn-info" onclick="nextPage()">Próxima ▶</button>
  </div>

  <script>
    const url = '<?php echo "../../storage/documentos_internos/pdf/".$documento[0]->documento_interno_pdf; ?>';

    let pdfDoc = null,
        pageNum = 1,
        pageCount = 0,
        pageIsRendering = false,
        pageNumIsPending = null,
        scale = 1.2,
        canvas = document.getElementById('pdf-render'),
        ctx = canvas.getContext('2d');

    // Configuração do worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    // Renderizar página
    function renderPage(num) {
      pageIsRendering = true;

      pdfDoc.getPage(num).then(page => {
        const viewport = page.getViewport({ scale });
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        const renderCtx = {
          canvasContext: ctx,
          viewport
        };

        page.render(renderCtx).promise.then(() => {
          pageIsRendering = false;

          if (pageNumIsPending !== null) {
            renderPage(pageNumIsPending);
            pageNumIsPending = null;
          }
        });

        document.getElementById('page-num').textContent = num;
      });
    }

    // Trocar página
    function queueRenderPage(num) {
      if (pageIsRendering) {
        pageNumIsPending = num;
      } else {
        renderPage(num);
      }
    }

    function prevPage() {
      if (pageNum <= 1) return;
      pageNum--;
      queueRenderPage(pageNum);
    }

    function nextPage() {
      if (pageNum >= pdfDoc.numPages) return;
      pageNum++;
      queueRenderPage(pageNum);
    }

    function zoomIn() {
      scale += 0.2;
      queueRenderPage(pageNum);
    }

    function zoomOut() {
      if (scale > 0.4) {
        scale -= 0.2;
        queueRenderPage(pageNum);
      }
    }

    // Carregar PDF
    pdfjsLib.getDocument(url).promise.then(pdfDoc_ => {
      pdfDoc = pdfDoc_;
      document.getElementById('page-count').textContent = pdfDoc.numPages;
      renderPage(pageNum);
    }).catch(err => {
      alert("Erro ao carregar o PDF: " + err.message);
    });
  </script>

  <script>
    document.addEventListener('keydown', function(event) {
        // Bloqueia todas as teclas
        event.preventDefault();
    });
    document.addEventListener('contextmenu', function(event) {
      // Prevent the default context menu
      event.preventDefault(); 

      // Your custom logic here (e.g., display a custom menu)
      console.log('Right-click detected!');
    });
  </script>

</body>
</html>

