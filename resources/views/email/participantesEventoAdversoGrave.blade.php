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
              <p style="font-size: 16px; line-height: 1.5;">A notificação <?php echo $ocorrencia[0]->numero ?> foi classificada como <?php if($ocorrencia[0]->classificacao_dano_id == 4){ echo 'Dano Grave';} elseif($ocorrencia[0]->classificacao_dano_id == 5){ echo 'Óbito';} ?>, e conforme protocolo institucional,</p>
              <p style="font-size: 16px; line-height: 1.5;">será realizada uma Reunião de Análise de Evento Adverso, visando a apuração dos fatos, análise dos fatores contribuintes e definição de ações de melhoria.</p>
              <p style="font-size: 16px; line-height: 1.5;">Convidamos as partes envolvidas para participação na reunião, que ocorrerá conforme os dados abaixo:</p>
              <p style="font-size: 16px; line-height: 1.5;">
				📅<b>DATA:</b> <?php $date = date_create($data); echo date_format($date,"d/m/Y");?>
				<br>
				🕒<b>HORÁRIO:</b> <?php echo $hora; ?>
				<br>
				📍<b>LOCAL:</b> <?php if($formato == 'Local'){ echo $local; } else { ?><a href="{{ $local }}">{{ $local }}<?php }?></a>
			  </p>
              <p style="font-size: 16px; line-height: 1.5;">Sua presença é fundamental para garantir uma análise completa e colaborativa do evento.</p>
              <p style="font-size: 16px; line-height: 1.5;">Atenciosamente, Gestão de Risco</p>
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