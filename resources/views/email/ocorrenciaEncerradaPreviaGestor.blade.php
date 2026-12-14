<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Notificação</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding: 20px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
          
          <!-- Header -->
          <tr>
            <td align="center" bgcolor="#FA8072" style="padding: 30px; color: #ffffff;">
              <h1 style="margin: 0; font-size: 24px;">HCP GESTÃO</h1>
            </td>
          </tr>
          
          <!-- Body -->
          <tr>
            <td style="padding: 30px; color: #333333;">
              <p style="font-size: 16px; margin-top: 0;"><b>Prezado (a), <?php echo $gestor[0]->nome; ?></b></p>
              <p style="font-size: 16px; line-height: 1.5;">Ocorrência <b><?php echo $ocorrencia[0]->numero ?>:</p>
              <p style="font-size: 16px; line-height: 1.5;">Informamos que a Notificação <b><?php echo $ocorrencia[0]->numero ?></b>, referente à <b><?php echo $ocorrenciaDesc[0]->descricao; ?></b>, Classificada como <b><?php echo $classificacao_ocorrencia[0]->descricao; ?></b>, <?php if($classificacao_dano){ echo 'e como <b>'.$classificacao_dano[0]->descricao.'</b>, '; } ?> Encontra-se há 83 Dias em Atraso e <b>Será Encerrada como Inconclusiva</b> Automaticamente pelo Sistema em 7 dias.</p>
			  <p style="font-size: 14px; color: #888888;">Caso Haja Alguma Dúvida ou Necessidade de Reabertura, Pedimos que Entre em Contato com a Gestão de Risco Antes do Encerramento.</p>
			  <p style="font-size: 14px; color: #888888; margin-top: 20px;">Sistema / Portal de Ocorrências</p>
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