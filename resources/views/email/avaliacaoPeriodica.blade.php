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
              <p style="font-size: 16px; margin-top: 0;"><b>Prezados,</b></p>
              <p style="font-size: 16px; line-height: 1.5;">O Setor <b>{{ $processo[0]->descricao }}</b> registrou <b>{{ $totalOcorrencias }} ocorrências</b> com descrição semelhante no periodo de {{ $config[0]->periodo }} dias.</p>
              <p style="font-size: 16px; line-height: 1.5;">Recomendamos Analise da Recorrência para identificação de Possíveis causas sistêmicas ou falhas de processo.</p>
              <p style="font-size: 14px; color: #888888;">Sistema / Portal de Ocorrências</p>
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