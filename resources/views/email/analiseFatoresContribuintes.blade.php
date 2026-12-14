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
              @php
                  \Illuminate\Support\Facades\Log::info('Email ocorrência disparado', [
                      'ocorrencia' => $ocorrencia[0]->numero ?? 'N/A',
                      'destino'    => $email ?? 'não informado',
                      'responsavel_email' => $responsavel[0]->email ?? 'não definido'
                  ]);
              @endphp
              <p style="font-size: 16px; margin-top: 0;"><b>Prezado (a),</b></p>
              <p style="font-size: 16px; line-height: 1.5;">Ocorrência <b><?php echo $ocorrencia[0]->numero ?>:</p>
              <p style="font-size: 16px; line-height: 1.5;">
                {{ $mensagem }}
              </p>
              @if($email == ($responsavel[0]->email ?? 'qualidade@hcpgestao.org.br'))
                  <p style="text-align: center; margin: 30px 0;">
                    <a href="https://portal-qualidade.hcpgestao.org.br/home/protocolo_londres/<?php echo $ocorrencia[0]->id; ?>" style="background-color: #FA8072; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Acessar Agora</a>
                  </p>
                  <p style="font-size: 14px; color: #888888;">Se o botão de visualizar não funcionar, clique no link abaixo.</p>
                  <p style="font-size: 14px; color: #888888;"><b>Link:</b> <a href="https://portal-qualidade.hcpgestao.org.br/home/protocolo_londres/<?php echo $ocorrencia[0]->id; ?>">https://portal-qualidade.hcpgestao.org.br/home/protocolo_londres/<?php echo $ocorrencia[0]->id; ?></p>
              @else
                  <p style="text-align: center; margin: 30px 0;">
                    <a href="https://portal-qualidade.hcpgestao.org.br/home/visualizar_ocorrencia/<?php echo $ocorrencia[0]->id; ?>" style="background-color: #FA8072; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Acessar Agora</a>
                  </p>
                  <p style="font-size: 14px; color: #888888;">Se o botão de visualizar não funcionar, clique no link abaixo.</p>
                  <p style="font-size: 14px; color: #888888;"><b>Link:</b> <a href="https://portal-qualidade.hcpgestao.org.br/home/visualizar_ocorrencia/<?php echo $ocorrencia[0]->id; ?>">https://portal-qualidade.hcpgestao.org.br/home/visualizar_ocorrencia/<?php echo $ocorrencia[0]->id; ?></p>
              @endif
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