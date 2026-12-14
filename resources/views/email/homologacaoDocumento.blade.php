<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Portal da Qualidade</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding: 20px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
          
          <!-- Header -->
          <tr>
            <td align="center" bgcolor="#4A90E2" style="padding: 30px; color: #ffffff;">
              <h1 style="margin: 0; font-size: 24px;">HCP GESTÃO</h1>
            </td>
          </tr>
          
          <!-- Body -->
          <tr>
            <td style="padding: 30px; color: #333333;">
              <p style="font-size: 16px; margin-top: 0;">Olá <strong><?php echo $gestor[0]->nome; ?></b></strong>,</p>
              <p style="font-size: 16px; line-height: 1.5;">
                A Homologação do Documento foi <b>Concluída</b>:
              </p>
              <p style="font-size: 16px; line-height: 1.5;">
                <b>Documento:</b> <?php echo $tituloDoc; ?>
				<br>
				<b>Elaborador:</b> <?php echo $elaborador; ?>
				<br>
				<b>Aprovador:</b> <?php echo $aprovador; ?>
				<br>
				<b>Data de Publicação:</b> <?php $date = date_create($dataPublicacao); echo date_format($date,"d/m/Y"); ?>
				<br>
				<b>Data de Validade:</b> <?php $date = date_create($dataValidade); echo date_format($date,"d/m/Y"); ?>
              </p>
              <p style="text-align: center; margin: 30px 0;">
                <a href="https://portal-qualidade.hcpgestao.org.br/documentos/visualizar_documento/<?php echo $idDocumento; ?>" style="background-color: #4A90E2; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Visualizar</a>
              </p>
              <p style="font-size: 14px; color: #888888;">Se o botão de visualizar não funcionar, clique no link abaixo.</p>
              <p style="font-size: 14px; color: #888888;"><b>Link:</b> <a href="https://portal-qualidade.hcpgestao.org.br/documentos/visualizar_documento/<?php echo $idDocumento; ?>">https://portal-qualidade.hcpgestao.org.br/documentos/visualizar_documento/<?php echo $idDocumento; ?></a></p>
            </td>
          </tr>
          
          <!-- Footer -->
          <tr>
            <td bgcolor="#f0f0f0" style="padding: 20px; text-align: center; font-size: 12px; color: #777;">
              &copy; 2025 HCP GESTÃO. Todos os direitos reservados.<br>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>