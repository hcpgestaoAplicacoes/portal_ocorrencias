<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReprovacaoSolicitacaoImpressaoDocumentoInterno extends Model
{
    protected $table = 'reprovacao_solicitacao_impressao_documento_interno';

    protected $fillable = [
        'documento_id',
        'user_id',
        'justificativa',
        'gestor_aprovador'
    ];
}
