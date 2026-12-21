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
            <td align="center" bgcolor="#1f9254" style="padding: 30px; color: #ffffff;">
              <h1 style="margin: 0; font-size: 24px;">HCP GESTÃO</h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding: 30px; color: #333333;">
              <p style="font-size: 16px; margin-top: 0;"><b>Prezado (a) {{ $gestor }},</b></p>
              <p style="font-size: 16px; line-height: 1.5;">
                A tratativa da ocorrência <b>{{ $ocorrencia->numero }}</b> foi
                <b>aprovada</b> pelo setor da Qualidade e a ocorrência está encerrada.
              </p>
              <p style="font-size: 16px; line-height: 1.5; margin-bottom: 6px;"><b>Justificativa da aprovação:</b></p>
              <p style="font-size: 16px; line-height: 1.5; background-color: #f4f8f5; border-left: 4px solid #1f9254; padding: 12px 16px; margin-top: 0;">
                {{ $justificativa }}
              </p>
              <p style="text-align: center; margin: 30px 0;">
                <a href="https://portal-qualidade.hcpgestao.org.br/home/visualizar_ocorrencia/{{ $ocorrencia->id }}" style="background-color: #1f9254; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Ver ocorrência</a>
              </p>
              <p style="font-size: 14px; color: #888888;">Se o botão não funcionar, copie o link abaixo.</p>
              <p style="font-size: 14px; color: #888888;"><b>Link:</b> https://portal-qualidade.hcpgestao.org.br/home/visualizar_ocorrencia/{{ $ocorrencia->id }}</p>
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
